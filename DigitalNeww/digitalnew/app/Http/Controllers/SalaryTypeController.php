<?php

namespace App\Http\Controllers;

use App\Models\SalaryType;
use App\Models\SalaryRun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalaryTypeController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureHrAccess();

        // Get all salary types (not filtered by month)
        $types = SalaryType::orderBy('entry_type')
            ->orderBy('name')
            ->get();

        // Get all months that have salary runs already created
        $existingSalaryRunMonths = SalaryRun::select('run_month')
            ->get()
            ->map(function ($run) {
                return \Carbon\Carbon::parse($run->run_month)->format('Y-m');
            })
            ->toArray();

        return view('hr.salary-types.index', compact('types', 'existingSalaryRunMonths'));
    }

    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'entry_type' => ['required', 'in:debit,credit'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_selected' => ['nullable', 'boolean'],
        ]);

        SalaryType::create([
            'entry_type' => $validated['entry_type'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'amount' => 0, // Default to 0, amounts will be set via percentage in override page
            'is_selected' => $request->boolean('is_selected'),
            'created_by' => Auth::id(),
            'created_for_month' => now()->startOfMonth()->format('Y-m-d'), // Default to current month for backward compatibility
        ]);

        return redirect()
            ->route('hr.salary-types.index')
            ->with('success', 'Salary type created successfully.');
    }

    public function toggle(Request $request, SalaryType $salaryType)
    {
        $this->ensureHrAccess();

        $request->validate([
            'is_selected' => ['required', 'boolean'],
        ]);

        $isSelected = $request->boolean('is_selected');
        $salaryType->update([
            'is_selected' => $isSelected,
        ]);

        return redirect()
            ->route('hr.salary-types.index')
            ->with('success', 'Salary type ' . ($isSelected ? 'enabled' : 'disabled') . ' successfully. Types with toggle ON will appear on salary slips.');
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to access HR functions.');
        }
    }
}

