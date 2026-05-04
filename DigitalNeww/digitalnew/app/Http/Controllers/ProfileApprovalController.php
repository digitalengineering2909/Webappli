<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\ProfileUpdateRequest;
use App\Models\BankForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProfileApprovalController extends Controller
{
    /**
     * Display a listing of pending profile update requests.
     */
    public function index()
    {
        $this->ensureHrAccess();

        $requests = ProfileUpdateRequest::with('employee')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('hr.profile_updates.index', compact('requests'));
    }

    /**
     * Show the detailed comparison of changes.
     */
    public function show(ProfileUpdateRequest $request)
    {
        $this->ensureHrAccess();
        $request->load('employee');

        return view('hr.profile_updates.show', compact('request'));
    }

    /**
     * Approve the profile update request.
     */
    public function approve(ProfileUpdateRequest $request)
    {
        $this->ensureHrAccess();

        if ($request->status !== 'pending') {
            return redirect()->route('hr.profile-updates.index')->with('error', 'Only pending requests can be approved.');
        }

        DB::beginTransaction();

        try {
            $employee = $request->employee;
            
            // Apply requested changes to the employee model
            foreach ($request->requested_data as $key => $value) {
                if (array_key_exists($key, $employee->getAttributes()) || $employee->isFillable($key)) {
                    $employee->$key = $value;
                }
            }

            $employee->save();

            // Automatically sync bank details to bank_form table (Category 4)
            // We check if bank details were part of the requested data or already exist on employee
            $bankData = $request->requested_data;
            $hasBankUpdate = isset($bankData['bank_account_number']) || isset($bankData['bank_name']) || isset($bankData['ifsc_code']);
            
            if ($hasBankUpdate || ($employee->bank_account_number && $employee->bank_name)) {
                BankForm::updateOrCreate(
                    [
                        'account_no' => $employee->bank_account_number,
                        'category' => '4'
                    ],
                    [
                        'employee_id' => $employee->employee_id,
                        'company_name' => $employee->name,
                        'bank_name' => $employee->bank_name,
                        'ifsc_code' => $employee->ifsc_code,
                        'account_holder' => $employee->name,
                        'category' => '4'
                    ]
                );
            }

            // Update request status
            $request->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
            ]);

            DB::commit();

            return redirect()->route('hr.profile-updates.index')->with('success', "Profile update for {$employee->name} has been approved and applied.");
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Profile Approval Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to approve update: ' . $e->getMessage());
        }
    }

    /**
     * Reject the profile update request.
     */
    public function reject(Request $request, ProfileUpdateRequest $profileUpdateRequest)
    {
        $this->ensureHrAccess();

        if ($profileUpdateRequest->status !== 'pending') {
            return redirect()->route('hr.profile-updates.index')->with('error', 'Only pending requests can be rejected.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $profileUpdateRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('hr.profile-updates.index')->with('success', "Profile update for {$profileUpdateRequest->employee->name} has been rejected.");
    }

    /**
     * Ensure the user has HR access.
     */
    private function ensureHrAccess()
    {
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('hr') && !$user->isAdmin())) {
            abort(403, 'You do not have permission to manage profile updates.');
        }
    }
}
