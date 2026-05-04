<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Denom;

class DenomController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $denoms = Denom::orderBy('created_date', 'desc')->get();

        return view('dd_menu.denom', compact('denoms'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'denom_name' => 'required|alpha',
            'denom_shortname' => 'required|alpha',
            'denom_description' => 'required|string',
        ]);

        Denom::create([
            'denom_name' => strtoupper($request->denom_name),
            'denom_shortname' => strtoupper($request->denom_shortname),
            'description' => ucfirst(strtolower($request->denom_description)),
            'created_date' => now()
        ]);

        return redirect()->back()->with('success', 'Denom saved successfully.');
    }

    public function update(Request $request)
    {
        $denom = Denom::findOrFail($request->id);

        $denom->update([
            'denom_name' => strtoupper($request->name),
            'denom_shortname' => strtoupper($request->shortname),
            'description' => ucfirst(strtolower($request->description)),
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Denom::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Denom deleted.');
    }
}
