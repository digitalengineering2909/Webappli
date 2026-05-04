<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $brands = Brand::orderBy('created_date', 'desc')->get();
        return view('dd_menu.brand', compact('brands'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'brand_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fileName = $request->file('photo')->store('brands', 'public');

        Brand::create([
            'brand_name' => strtoupper($request->brand_name),
            'description' => $request->description,
            'file_name' => $fileName,
        ]);

        return redirect()->back()->with('success', 'Brand added successfully.');
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $brand->brand_name = strtoupper($request->brand_name);
        $brand->description = $request->description;

        if ($request->hasFile('photo')) {
            $fileName = $request->file('photo')->store('brands', 'public');
            $brand->file_name = $fileName;
        }

        $brand->save();

        return response()->json(true);
    }

    public function delete($id)
    {
        $brand = Brand::findOrFail($id);
        if ($brand->file_name) {
            Storage::disk('public')->delete($brand->file_name);
        }
        $brand->delete();
        return redirect()->back()->with('success', 'Brand deleted successfully.');
    }
}

