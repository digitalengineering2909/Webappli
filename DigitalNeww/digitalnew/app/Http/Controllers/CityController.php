<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $states = State::orderBy('state_name')->get();
        $cities = City::with('state')->orderBy('city_name')->get();

        return view('dd_menu.city', compact('states', 'cities'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $validated = $request->validate([
            'state_id' => 'required|exists:states,id',
            'city_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        City::create($validated);

        return redirect()->back()->with('success', 'City added successfully');
    }

    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'state_id' => 'required|exists:states,id',
            'city_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        $city->update($validated);

        return response()->json(['success' => true]);
    }

    public function destroy(City $city)
    {
        $city->delete();

        return redirect()->back()->with('success', 'City deleted successfully');
    }
}

