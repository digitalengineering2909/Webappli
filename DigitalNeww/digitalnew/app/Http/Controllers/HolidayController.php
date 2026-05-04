<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller
{
    /**
     * Display a listing of holidays (master list).
     */
    public function index(Request $request)
    {
        $this->ensureHrAccess();

        $search = $request->get('search', '');

        $query = Holiday::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('holiday_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $holidays = $query->orderBy('holiday_name')->paginate(50);

        return view('hr.holidays.index', compact('holidays', 'search'));
    }

    /**
     * Show the form for creating a new holiday.
     */
    public function create()
    {
        $this->ensureHrAccess();
        return view('hr.holidays.create');
    }

    /**
     * Store a newly created holiday in storage.
     */
    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'holiday_name' => ['required', 'string', 'max:255', 'unique:holidays,holiday_name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Holiday::create($validated);

        return redirect()
            ->route('hr.holidays.index')
            ->with('success', 'Holiday created successfully.');
    }

    /**
     * Show the form for editing the specified holiday.
     */
    public function edit(Holiday $holiday)
    {
        $this->ensureHrAccess();
        return view('hr.holidays.edit', compact('holiday'));
    }

    /**
     * Update the specified holiday in storage.
     */
    public function update(Request $request, Holiday $holiday)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'holiday_name' => ['required', 'string', 'max:255', 'unique:holidays,holiday_name,' . $holiday->id],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $holiday->update($validated);

        return redirect()
            ->route('hr.holidays.index')
            ->with('success', 'Holiday updated successfully.');
    }

    /**
     * Remove the specified holiday from storage.
     */
    public function destroy(Holiday $holiday)
    {
        $this->ensureHrAccess();

        $holiday->delete();

        return redirect()
            ->route('hr.holidays.index')
            ->with('success', 'Holiday deleted successfully.');
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to manage holidays.');
        }
    }
}
