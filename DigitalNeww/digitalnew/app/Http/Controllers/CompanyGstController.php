<?php

namespace App\Http\Controllers;

use App\Models\CompanyGst;
use App\Models\CompanyMain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\State;
use App\Models\City;
use Illuminate\Support\Facades\DB;

class CompanyGstController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('view_companies')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $companyGsts = CompanyGst::with('companyMain')->orderBy('id', 'desc')->get();
        $states = State::all();
        return view('company.company_gst', compact('companyGsts', 'states'));
    }

    public function create()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('view_companies')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $states = State::all();
        return view('company.company_gst', compact('states'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('view_companies')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        try {
            $validated = $request->validate([
                'gst_state_code' => 'required|numeric',
                'gst_number' => 'required|unique:company_gst,gst_number',
                'company_name' => 'required',
                'pan_no' => 'nullable|regex:/^[A-Z]{5}\d{4}[A-Z]{1}$/',
                'mobile_no' => 'required|digits:10',
                'state_name' => 'required',
                'email_id' => 'required|email',
                'pin_code' => 'required',
                'company_address' => 'required',
                'company_established' => 'required|date',
                'designation' => 'required',
                'city' => 'required|exists:cities,id',
                'company_gst_type' => 'required|in:GST,NON GST',
                'logo'   => 'nullable|image|max:15360',
                'header' => 'nullable|image|max:15360',
                'footer' => 'nullable|image|max:15360',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();
        try {
            // Get city name from city_id
            $city = City::find($request->city);
            if (!$city) {
                return back()->with('error', 'Selected city not found.')->withInput();
            }
            $cityName = $city->city_name;

            $companyGst = CompanyGst::create([
                'gst_state_code' => $request->gst_state_code,
                'gst_number' => $request->gst_number,
                'company_name' => $request->company_name,
                'pan_no' => $request->pan_no,
                'tan_no' => $request->tan_no,
                'mobile_no' => $request->mobile_no,
                'state_name' => $request->state_name,
                'email_id' => $request->email_id,
                'deals_in' => $request->deals_in,
                'pin_code' => $request->pin_code,
                'address' => $request->company_address,
                'remarks' => $request->remarks,
                'company_established' => $request->company_established,
                'designation' => $request->designation,
                'time_attension' => $request->time_attension,
                'city' => $cityName,
                'company_gst_type' => $request->company_gst_type,
            ]);

            $additionalData = [
                'mobile_no2' => $request->modal_mobile_no,
                'color' => $request->modal_color,
            ];

            // ✅ Save files
            if ($request->hasFile('logo')) {
                $additionalData['logo'] = $request->file('logo')->store('logos', 'public');
            }
            if ($request->hasFile('header')) {
                $additionalData['header'] = $request->file('header')->store('headers', 'public');
            }
            if ($request->hasFile('footer')) {
                $additionalData['footer'] = $request->file('footer')->store('footers', 'public');
            }

            // Create companyMain if data exists
            if (!empty($additionalData['mobile_no2']) || !empty($additionalData['color']) || 
                $request->hasFile('logo') || $request->hasFile('header') || $request->hasFile('footer')) {
                $companyGst->companyMain()->create($additionalData);
            }

            DB::commit();
            return redirect()->route('company-gst.index')->with('success', 'Company GST created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Company GST creation error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Error creating company: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        try {
            $company = CompanyGst::with('companyMain')->findOrFail($id);

            return response()->json([
                'success' => true,
                'company' => $company
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Company not found'
            ], 404);
        }
    }

    public function edit($id)
    {
        $companyGst = CompanyGst::with('companyMain')->findOrFail($id);
        $states = State::all();
        $companyGsts = CompanyGst::with('companyMain')->orderBy('id', 'desc')->get();
        return view('company.company_gst', compact('companyGst', 'states', 'companyGsts'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'gst_state_code' => 'required|numeric',
                'gst_number' => 'required|unique:company_gst,gst_number,' . $id,
                'company_name' => 'required',
                'pan_no' => 'nullable|regex:/^[A-Z]{5}\d{4}[A-Z]{1}$/',
                'mobile_no' => 'required|digits:10',
                'state_name' => 'required',
                'email_id' => 'required|email',
                'pin_code' => 'required',
                'company_address' => 'required',
                'company_established' => 'required|date',
                'designation' => 'required',
                'city' => 'required|exists:cities,id',
                'company_gst_type' => 'required|in:GST,NON GST',
                'logo'   => 'nullable|image|max:15360',
                'header' => 'nullable|image|max:15360',
                'footer' => 'nullable|image|max:15360',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();
        try {
            $companyGst = CompanyGst::findOrFail($id);

            // Get city name from city_id
            $city = City::find($request->city);
            if (!$city) {
                return back()->with('error', 'Selected city not found.')->withInput();
            }
            $cityName = $city->city_name;

            $companyGst->update([
                'gst_state_code' => $request->gst_state_code,
                'gst_number' => $request->gst_number,
                'company_name' => $request->company_name,
                'pan_no' => $request->pan_no,
                'tan_no' => $request->tan_no,
                'mobile_no' => $request->mobile_no,
                'state_name' => $request->state_name,
                'email_id' => $request->email_id,
                'deals_in' => $request->deals_in,
                'pin_code' => $request->pin_code,
                'address' => $request->company_address,
                'remarks' => $request->remarks,
                'company_established' => $request->company_established,
                'designation' => $request->designation,
                'time_attension' => $request->time_attension,
                'city' => $cityName,
                'company_gst_type' => $request->company_gst_type,
            ]);

            $additionalData = [
                'mobile_no2' => $request->modal_mobile_no,
                'color' => $request->modal_color,
            ];

            // ✅ File replace logic
            if ($request->hasFile('logo')) {
                if ($companyGst->companyMain && $companyGst->companyMain->logo) {
                    Storage::disk('public')->delete($companyGst->companyMain->logo);
                }
                $additionalData['logo'] = $request->file('logo')->store('logos', 'public');
            }

            if ($request->hasFile('header')) {
                if ($companyGst->companyMain && $companyGst->companyMain->header) {
                    Storage::disk('public')->delete($companyGst->companyMain->header);
                }
                $additionalData['header'] = $request->file('header')->store('headers', 'public');
            }

            if ($request->hasFile('footer')) {
                if ($companyGst->companyMain && $companyGst->companyMain->footer) {
                    Storage::disk('public')->delete($companyGst->companyMain->footer);
                }
                $additionalData['footer'] = $request->file('footer')->store('footers', 'public');
            }

            if ($companyGst->companyMain) {
                $companyGst->companyMain->update($additionalData);
            } else {
                // Only create if there's data to save
                if (!empty($additionalData['mobile_no2']) || !empty($additionalData['color']) || 
                    $request->hasFile('logo') || $request->hasFile('header') || $request->hasFile('footer')) {
                    $companyGst->companyMain()->create($additionalData);
                }
            }

            DB::commit();
            return redirect()->route('company-gst.index')->with('success', 'Company GST updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Company GST update error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Error updating company: ' . $e->getMessage())->withInput();
        }
    }


    public function getCitiesByState(Request $request)
    {
        $gstStateCode = $request->get('gst_state_code');

        \Log::info('getCitiesByState called with gst_state_code:', ['code' => $gstStateCode]);

        if (!$gstStateCode) {
            \Log::warning('No gst_state_code provided');
            return response()->json([]);
        }

        // Find state by gst_state_code
        $state = State::where('state_gst', $gstStateCode)->first();

        if (!$state) {
            \Log::warning('State not found for gst_state_code:', ['code' => $gstStateCode]);
            // Log all available states for debugging
            $allStates = State::select('state_gst', 'state_name')->get();
            \Log::info('Available states:', $allStates->toArray());
            return response()->json([]);
        }

        \Log::info('Found state:', ['id' => $state->id, 'name' => $state->state_name]);

        // Get cities for this state
        $cities = City::where('state_id', $state->id)
            ->orderBy('city_name')
            ->get(['id', 'city_name']);

        \Log::info('Found cities:', ['count' => $cities->count(), 'cities' => $cities->toArray()]);

        return response()->json($cities);
    }

    public function destroy($id)
    {
        // Check if user has admin access
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'Only users with admin access can delete company GST records.');
        }

        try {
            $companyGst = CompanyGst::findOrFail($id);
            
            // Delete associated companyMain record and files
            if ($companyGst->companyMain) {
                // Delete logo file
                if ($companyGst->companyMain->logo) {
                    Storage::disk('public')->delete($companyGst->companyMain->logo);
                }
                // Delete header file
                if ($companyGst->companyMain->header) {
                    Storage::disk('public')->delete($companyGst->companyMain->header);
                }
                // Delete footer file
                if ($companyGst->companyMain->footer) {
                    Storage::disk('public')->delete($companyGst->companyMain->footer);
                }
                
                // Delete companyMain record
                $companyGst->companyMain->delete();
            }
            
            // Delete companyGst record
            $companyGst->delete();

            return redirect()->route('company-gst.index')->with('success', 'Company GST deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Company GST deletion error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->route('company-gst.index')->with('error', 'Error deleting company GST: ' . $e->getMessage());
        }
    }

    private function uploadFile($file, $folder)
    {
        if (!$file) {
            return null;
        }

        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('public/' . $folder, $filename);
        
        return str_replace('public/', '', $path);
    }
}