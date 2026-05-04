<?php

namespace App\Http\Controllers;

use App\Models\DeliveryDetail;
use App\Models\State;
use App\Models\CompanyGst;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryDetailController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('delivery_details')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $deliveryDetails = DeliveryDetail::latest()->get();
        $states = State::all(); // assuming you have states table
        return view('delivery.delivery_details', compact('deliveryDetails', 'states'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('delivery_details')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'state'            => 'required|string|max:255',
            'mobile_no'        => 'required|regex:/^[6-9]\d{9}$/',
            'email'            => 'required|email',
            'pin_code'         => 'required|string|max:10',
            'location'         => 'required|string',
            'company_address'  => 'required|string',
            'remarks'          => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();

        DeliveryDetail::create($validated);

        return redirect()->route('delivery-details.index')->with('success', 'Delivery detail saved successfully.');
    }

    public function update(Request $request, DeliveryDetail $deliveryDetail)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'state'            => 'required|string|max:255',
            'mobile_no'        => 'required|regex:/^[6-9]\d{9}$/',
            'email'            => 'required|email',
            'pin_code'         => 'required|string|max:10',
            'location'         => 'required|string',
            'company_address'  => 'required|string',
            'remarks'          => 'nullable|string',
        ]);

        $deliveryDetail->update($validated);

        return redirect()->route('delivery-details.index')->with('success', 'Delivery detail updated successfully.');
    }

    public function show(DeliveryDetail $deliveryDetail)
    {
        return view('delivery.delivery_details', compact('deliveryDetail'));
    }

    public function edit(DeliveryDetail $deliveryDetail)
    {
        $states = State::all();
        return view('delivery.delivery_details', compact('deliveryDetail', 'states'));
    }

    public function destroy(DeliveryDetail $deliveryDetail)
    {
        $deliveryDetail->delete();
        return redirect()->route('delivery-details.index')->with('success', 'Delivery detail deleted successfully.');
    }

    public function searchCompanies(Request $request)
    {
        $query = $request->get('query');
        
        if (strlen($query) >= 2) {
            // Direct database query to company_gst table
            $companies = DB::table('company_gst')
                ->where('company_name', 'LIKE', "%{$query}%")
                ->select('id', 'company_name', 'gst_number', 'state_name', 'mobile_no', 'email_id', 'address')
                ->limit(10)
                ->get();
            
            return response()->json($companies);
        }
        
        return response()->json([]);
    }



    // public function searchDeliveryAddresses(Request $request)
    // {
    //     $companyName = $request->get('company_name');
        
    //     if ($companyName) {
    //         $addresses = DB::table('delivery_details')
    //             ->where('company_name', $companyName)
    //             ->select('id', 'company_name', 'company_address', 'location', 'mobile_no', 'email', 'pin_code', 'state')
    //             ->get();
            
    //         return response()->json($addresses);
    //     }

    //     return response()->json([]);
    // }


   

    // public function getAllDeliveryAddresses(Request $request)
    // {
    //     // Return all delivery addresses regardless of company name
    //     $addresses = DB::table('delivery_details')
    //         ->select('id', 'company_name', 'company_address', 'location', 'mobile_no', 'email', 'pin_code', 'state')
    //         ->get();
        
    //     return response()->json($addresses);
    // }
}
