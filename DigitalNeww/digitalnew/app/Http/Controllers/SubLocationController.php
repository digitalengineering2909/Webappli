<?php

namespace App\Http\Controllers;

use App\Models\SubLocation;
use App\Models\Location;
use App\Models\Device;
use Illuminate\Http\Request;

class SubLocationController extends Controller
{
    /**
     * Display the sub location management page.
     */
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $locations = Location::orderBy('name')->get();
        $subLocations = SubLocation::with('location')->orderBy('created_at', 'desc')->get();
        
        return view('dd_menu.sub_location', compact('locations', 'subLocations'));
    }

    /**
     * Store a newly created sub location.
     */
    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        SubLocation::create([
            'location_id' => $request->location_id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Sub location added successfully.');
    }

    /**
     * Update an existing sub location.
     */
    public function update(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'id' => 'required|exists:sub_locations,id',
            'location_id' => 'required|exists:locations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $subLocation = SubLocation::findOrFail($request->id);
        $subLocation->update([
            'location_id' => $request->location_id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('sub-location.index')->with('success', 'Sub location updated successfully.');
    }

    /**
     * Remove the specified sub location.
     */
    public function destroy($id)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        SubLocation::destroy($id);
        return redirect()->back()->with('success', 'Sub location deleted successfully.');
    }

    /**
     * Update geofence settings for a sub location.
     */
    public function updateGeofence(Request $request, $id)
    {
        // Check if user has permission (HR or Admin)
        if (!auth()->user()->hasPermission('hr') && !auth()->user()->hasRole('admin')) {
            if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to update geofence settings.',
                ], 403);
            }
            return redirect()->back()->with('error', 'You do not have permission to update geofence settings.');
        }

        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'geofence_range' => 'required|integer|in:200,300,400',
        ]);

        $subLocation = SubLocation::findOrFail($id);
        $subLocation->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'geofence_range' => $request->geofence_range,
        ]);

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Geofence settings updated successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Geofence settings updated successfully.');
    }

    /**
     * Get sub locations by location ID.
     */
    public function getByLocation(Request $request, $locationId)
    {
        $subLocations = SubLocation::where('location_id', $locationId)
            ->orderBy('name')
            ->get();

        return response()->json($subLocations);
    }

    /**
     * Store a device for a sub location.
     */
    public function storeDevice(Request $request)
    {
        // Check if user has permission (HR or Admin)
        if (!auth()->user()->hasPermission('hr') && !auth()->user()->hasRole('admin')) {
            if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to add devices.',
                ], 403);
            }
            return redirect()->back()->with('error', 'You do not have permission to add devices.');
        }

        $request->validate([
            'sub_location_id' => 'required|exists:sub_locations,id',
            'device_name' => 'required|string|max:255',
            'device_id' => 'required|string|max:255|unique:devices,device_id',
            'device_holder_name' => 'required|string|max:255',
        ]);

        $device = Device::create([
            'sub_location_id' => $request->sub_location_id,
            'device_name' => $request->device_name,
            'device_id' => $request->device_id,
            'device_holder_name' => $request->device_holder_name,
        ]);

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Device added successfully.',
                'device' => $device,
            ]);
        }

        return redirect()->back()->with('success', 'Device added successfully.');
    }

    /**
     * Get devices by sub location ID.
     */
    public function getDevicesBySubLocation(Request $request, $subLocationId)
    {
        $devices = Device::where('sub_location_id', $subLocationId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($devices);
    }

    /**
     * Delete a device.
     */
    public function deleteDevice(Request $request, $id)
    {
        // Check if user has permission (HR or Admin)
        if (!auth()->user()->hasPermission('hr') && !auth()->user()->hasRole('admin')) {
            if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to delete devices.',
                ], 403);
            }
            return redirect()->back()->with('error', 'You do not have permission to delete devices.');
        }

        Device::destroy($id);

        if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Device deleted successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Device deleted successfully.');
    }
}

