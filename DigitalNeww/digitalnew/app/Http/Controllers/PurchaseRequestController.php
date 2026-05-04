<?php

namespace App\Http\Controllers;

use App\Models\BankForm;
use App\Models\Employee;
use App\Models\Location;
use App\Models\PaymentMode;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestPayment;
use App\Models\PurchaseRequestEdit;
use App\Models\User;
use App\Models\DirectExpense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class PurchaseRequestController extends Controller
{
    /**
     * Show the Purchase Request form (employee submits).
     */
    public function create()
    {
        $user     = Auth::user();
        $employee = Employee::where('user_id', $user->id)->with('location')->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Employee record not found. Please contact HR.');
        }

        $locations = Location::orderBy('name')->get();

        // My previous requests (for sidebar list)
        $myRequests = PurchaseRequest::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('employee.portal.purchase_request.create', compact(
            'employee',
            'locations',
            'myRequests'
        ));
    }

    /**
     * Store a new Purchase Request.
     */
    public function store(Request $request)
    {
        $user     = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $validated = $request->validate([
            'request_date' => 'required|date',
            'location_id'  => 'required|exists:locations,id',
            'description'  => 'required|string|max:2000',
            'client_name'  => 'required|string|max:255',
            'project_name' => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'gst_type'     => 'required|in:GST,NON GST',
            'attachment'   => 'nullable|file|mimetypes:application/pdf,image/jpeg,image/jpg,image/png,image/gif,image/webp,image/heic,image/heif|max:10240',
            'qr_image'     => 'nullable|file|mimetypes:image/jpeg,image/jpg,image/png,image/gif,image/webp,image/heic,image/heif|max:10240',
        ]);

        $attachmentPath = null;
        $attachmentType = null;
        $qrAttachmentPath = null;
        $qrAttachmentType = null;

        // Handle Invoice upload (attachment)
        if ($request->hasFile('attachment')) {
            $file           = $request->file('attachment');
            $attachmentType = in_array(strtolower($file->getClientOriginalExtension()), ['pdf']) ? 'pdf' : 'image';
            $attachmentPath = $file->store('purchase_requests/invoices', 'public');
        }

        // Handle QR Code upload (qr_image)
        if ($request->hasFile('qr_image')) {
            $file              = $request->file('qr_image');
            $qrAttachmentType  = 'image'; // QR is always an image
            $qrAttachmentPath  = $file->store('purchase_requests/qr_codes', 'public');
        }

        // Determine if this request needs multi-level approval:
        // 1. All NON GST requests
        // 2. GST requests with amount >= 50,000
        $needsMultiLevelApproval = ($validated['gst_type'] === 'NON GST' || ($validated['gst_type'] === 'GST' && $validated['amount'] >= 50000));

        // For GST <= 50,000, it needs single approval (manage page) but not multi-level.
        // It stays pending until someone approves it.

        PurchaseRequest::create([
            'employee_id'         => $employee->id,
            'location_id'         => $validated['location_id'],
            'request_date'        => $validated['request_date'],
            'description'         => $validated['description'],
            'client_name'         => $validated['client_name'],
            'project_name'        => $validated['project_name'],
            'amount'              => $validated['amount'],
            'gst_type'            => $validated['gst_type'],
            'attachment'          => $attachmentPath,
            'attachment_type'     => $attachmentType,
            'qr_attachment'       => $qrAttachmentPath,
            'qr_attachment_type'  => $qrAttachmentType,
            'status'              => 'pending',
            'needs_multilevel_approval' => $needsMultiLevelApproval,
            'location_head_approval_status' => $needsMultiLevelApproval ? 'pending' : null,
            'hr_approval_status'  => $needsMultiLevelApproval ? 'pending' : null,
            'director_approval_status' => $needsMultiLevelApproval ? 'pending' : null,
        ]);

        return redirect()->route('purchase-request.create')
            ->with('success', 'Purchase request submitted successfully! It is now pending approval.');
    }

    /**
     * Show all requests for the logged-in employee (their history).
     */
    public function myRequests()
    {
        $user     = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $requests = PurchaseRequest::where('employee_id', $employee->id)
            ->with(['location', 'reviewer'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('employee.portal.purchase_request.my_requests', compact('requests', 'employee'));
    }

    /**
     * Manage all requests (role-gated – for authorized approvers).
     */
    public function manage(Request $request)
    {
        $user = Auth::user();

        // Check if user has permission
        if (!$user->hasPermission('manage_purchase_requests') && !$user->hasPermission('hr') && !$user->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        // Get location IDs where user is a location head
        $locationHeadLocationIds = $user->getLocationHeadLocationIds();
        $isLocationHead = !empty($locationHeadLocationIds);
        $isHRManager = $user->hasPermission('hr');

        // Build query for single-approval requests (GST under 50k)
        $query = PurchaseRequest::with(['employee', 'employee.location', 'location', 'reviewer', 'locationHeadApprover', 'hrApprover', 'directorApprover'])
            ->where('gst_type', 'GST');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        // Apply access control
        if ($user->isAdmin() || $user->hasPermission('hr')) {
            // Admin and HR Manager can see all
        } elseif ($isLocationHead) {
            $query->whereIn('location_id', $locationHeadLocationIds);
        } else {
            // For users with only manage_purchase_requests permission
            // They can see all requests (adjust as needed)
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);
        $locations = Location::orderBy('name')->get();

        // Stats for regular GST requests
        $stats = [
            'total' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            
            // Sub-stats for GST Multi-level (>= 50k)
            'pending_location_head' => (clone $query)->where('amount', '>=', 50000)->where('location_head_approval_status', 'pending')->count(),
            'pending_hr' => (clone $query)->where('amount', '>=', 50000)->where('location_head_approval_status', 'approved')->where('hr_approval_status', 'pending')->count(),
            'pending_director' => (clone $query)->where('amount', '>=', 50000)->where('location_head_approval_status', 'approved')->where('hr_approval_status', 'approved')->where('director_approval_status', 'pending')->count(),
        ];

        // NON GST Multi-level approval requests
        $nonGstQuery = PurchaseRequest::with(['employee', 'employee.location', 'location', 'reviewer', 'locationHeadApprover', 'hrApprover', 'directorApprover'])
            ->where('gst_type', 'NON GST');

        // Filter by status level for NON GST
        if ($request->filled('status') && $request->tab === 'non-gst') {
            $nonGstQuery->where(function($q) use ($request) {
                if ($request->status === 'pending_location_head') {
                    $q->where('location_head_approval_status', 'pending');
                } elseif ($request->status === 'pending_hr') {
                    $q->where('location_head_approval_status', 'approved')
                      ->where('hr_approval_status', 'pending');
                } elseif ($request->status === 'pending_director') {
                    $q->where('location_head_approval_status', 'approved')
                      ->where('hr_approval_status', 'approved')
                      ->where('director_approval_status', 'pending');
                }
            });
        }

        // Apply access control for Multi-Level
        if ($user->isAdmin() || $user->hasPermission('hr')) {
            // Admin and HR Manager can see ALL Multi-Level requests
        } elseif ($isLocationHead) {
            // Location head (not HR) can only see requests from their location(s)
            $nonGstQuery->whereIn('location_id', $locationHeadLocationIds);
        }

        $nonGstRequests = $nonGstQuery->orderBy('created_at', 'desc')->paginate(20, ['*'], 'nongst_page');

        // Stats for NON GST (with access control)
        $nonGstStatsBase = PurchaseRequest::where('gst_type', 'NON GST');
        
        // Apply access control for stats
        if ($user->isAdmin() || $user->hasPermission('hr')) {
            // Admin and HR Manager can see all
        } elseif ($isLocationHead) {
            // Location head can only see requests from their location(s)
            $nonGstStatsBase->whereIn('location_id', $locationHeadLocationIds);
        }
        
        $nonGstStats = [
            'pending_location_head' => (clone $nonGstStatsBase)
                ->where('location_head_approval_status', 'pending')->count(),
            'pending_hr' => (clone $nonGstStatsBase)
                ->where('location_head_approval_status', 'approved')
                ->where('hr_approval_status', 'pending')->count(),
            'pending_director' => (clone $nonGstStatsBase)
                ->where('location_head_approval_status', 'approved')
                ->where('hr_approval_status', 'approved')
                ->where('director_approval_status', 'pending')->count(),
            'completed' => (clone $nonGstStatsBase)
                ->where('director_approval_status', 'approved')->count(),
        ];

        return view('employee.portal.purchase_request.manage', compact(
            'requests', 
            'locations', 
            'stats',
            'nonGstRequests',
            'nonGstStats',
            'isLocationHead',
            'locationHeadLocationIds',
            'isHRManager'
        ));
    }

    /**
     * Accept (approve) a purchase request.
     */
    public function approve(PurchaseRequest $purchaseRequest)
    {
        if (!Auth::user()->hasPermission('manage_purchase_requests')) {
            abort(403, 'Unauthorized.');
        }

        $purchaseRequest->update([
            'status'       => 'approved',
            'reviewed_by'  => Auth::id(),
            'reviewed_at'  => Carbon::now(),
            'review_notes' => request('review_notes'),
        ]);

        return redirect()->back()->with('success', "Purchase request #{$purchaseRequest->id} has been approved.");
    }

    /**
     * Reject a purchase request.
     */
    public function reject(PurchaseRequest $purchaseRequest)
    {
        if (!Auth::user()->hasPermission('manage_purchase_requests')) {
            abort(403, 'Unauthorized.');
        }

        $purchaseRequest->update([
            'status'       => 'rejected',
            'reviewed_by'  => Auth::id(),
            'reviewed_at'  => Carbon::now(),
            'review_notes' => request('review_notes'),
        ]);

        return redirect()->back()->with('success', "Purchase request #{$purchaseRequest->id} has been rejected.");
    }

    /**
     * Delete a rejected purchase request.
     */
    public function destroy(PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();

        // Check if user has permission
        if (!$user->hasPermission('manage_purchase_requests') && !$user->hasPermission('hr') && !$user->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        // Only allow deletion of rejected requests
        if ($purchaseRequest->status !== 'rejected') {
            return redirect()->back()->with('error', 'Only rejected requests can be deleted.');
        }

        // Delete the request
        $purchaseRequest->delete();

        return redirect()->back()->with('success', "Purchase request #{$purchaseRequest->id} has been permanently deleted.");
    }

    /**
     * Edit invoice for a purchase request.
     * Only employee who created the request can edit.
     */
    public function editInvoice(Request $request)
    {
        $validated = $request->validate([
            'purchase_request_id' => 'required|exists:purchase_requests,id',
            'attachment'          => 'required|file|mimetypes:application/pdf,image/jpeg,image/jpg,image/png,image/gif,image/webp,image/heic,image/heif|max:10240',
            'edit_notes'          => 'nullable|string|max:1000',
            'is_rejected_resubmit' => 'nullable|boolean',
        ]);

        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $purchaseRequest = PurchaseRequest::findOrFail($validated['purchase_request_id']);

        // Authorization: Only the employee who created the request can edit
        if ($purchaseRequest->employee_id !== $employee->id) {
            return redirect()->back()->with('error', 'You are not authorized to edit this request.');
        }

        // Can only edit pending or approved requests, OR rejected NON GST requests
        if (!in_array($purchaseRequest->status, ['pending', 'approved']) && 
            !($purchaseRequest->status === 'rejected' && $purchaseRequest->gst_type === 'NON GST')) {
            return redirect()->back()->with('error', 'Cannot edit this request.');
        }

        // Store old attachment info for history
        $oldAttachment = $purchaseRequest->attachment;
        $oldAttachmentType = $purchaseRequest->attachment_type;

        // Upload new attachment
        $file = $request->file('attachment');
        $attachmentType = in_array(strtolower($file->getClientOriginalExtension()), ['pdf']) ? 'pdf' : 'image';
        $attachmentPath = $file->store('purchase_requests/invoices', 'public');

        // Delete old attachment if exists and different from new one
        if ($oldAttachment && $oldAttachment !== $attachmentPath) {
            Storage::disk('public')->delete($oldAttachment);
        }

        // Prepare update data
        $updateData = [
            'attachment'      => $attachmentPath,
            'attachment_type' => $attachmentType,
            'edit_count'      => $purchaseRequest->edit_count + 1,
        ];

        // If this is a rejected NON GST request resubmission, reset all approvals
        if ($request->filled('is_rejected_resubmit') && $request->is_rejected_resubmit == 1) {
            $updateData['status'] = 'pending';
            $updateData['location_head_approval_status'] = null;
            $updateData['location_head_approved_by'] = null;
            $updateData['location_head_approved_at'] = null;
            $updateData['location_head_notes'] = null;
            $updateData['hr_approval_status'] = null;
            $updateData['hr_approved_by'] = null;
            $updateData['hr_approved_at'] = null;
            $updateData['hr_notes'] = null;
            $updateData['director_approval_status'] = null;
            $updateData['director_approved_by'] = null;
            $updateData['director_approved_at'] = null;
            $updateData['director_notes'] = null;
        }

        // Update the purchase request
        $purchaseRequest->update($updateData);

        // Create edit history record
        PurchaseRequestEdit::create([
            'purchase_request_id' => $purchaseRequest->id,
            'user_id'             => $user->id,
            'edit_type'           => 'invoice',
            'old_attachment'      => $oldAttachment,
            'new_attachment'      => $attachmentPath,
            'old_attachment_type' => $oldAttachmentType,
            'new_attachment_type' => $attachmentType,
            'edit_notes'          => $validated['edit_notes'] ?? null,
            'edited_at'           => Carbon::now(),
        ]);

        $message = 'Invoice updated successfully. Edit #' . ($purchaseRequest->edit_count + 1);
        if ($request->filled('is_rejected_resubmit') && $request->is_rejected_resubmit == 1) {
            $message .= ' Your request has been resubmitted for fresh approval.';
        }

        return redirect()->route('purchase-request.my')
            ->with('success', $message);
    }

    /**
     * View all edited purchase requests (Admin view).
     */
    public function edited(Request $request)
    {
        $user = Auth::user();

        // Only admin can view all edits
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $query = PurchaseRequestEdit::with(['purchaseRequest.employee', 'purchaseRequest.location', 'editor'])
            ->orderBy('edited_at', 'desc');

        // Apply filters
        if ($request->filled('date')) {
            $query->whereDate('edited_at', $request->date);
        }

        if ($request->filled('employee_id')) {
            $query->whereHas('purchaseRequest', function($q) use ($request) {
                $q->where('employee_id', $request->employee_id);
            });
        }

        $edits = $query->paginate(20);

        return view('employee.portal.purchase_request.edited', compact('edits'));
    }

    /**
     * Show edit form for rejected NON GST request.
     */
    public function editRejected(PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        // Authorization: Only the employee who created the request can edit
        if (!$employee || $purchaseRequest->employee_id !== $employee->id) {
            return redirect()->back()->with('error', 'You are not authorized to edit this request.');
        }

        // Can only edit if status is rejected AND is_editable is true
        if ($purchaseRequest->status !== 'rejected' || !$purchaseRequest->is_editable) {
            return redirect()->route('purchase-request.my')->with('error', 'This request cannot be edited.');
        }

        $locations = Location::orderBy('name')->get();
        
        return view('employee.portal.purchase_request.edit_rejected', compact('purchaseRequest', 'locations', 'employee'));
    }

    /**
     * Update rejected NON GST request.
     */
    public function updateRejected(Request $request, PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee || $purchaseRequest->employee_id !== $employee->id) {
            return redirect()->back()->with('error', 'You are not authorized to edit this request.');
        }

        if ($purchaseRequest->status !== 'rejected' || !$purchaseRequest->is_editable) {
            return redirect()->back()->with('error', 'This request cannot be edited.');
        }

        $validated = $request->validate([
            'request_date' => 'required|date|before_or_equal:today',
            'description' => 'required|string|max:1000',
            'project_name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0|max:99999999.99',
            'attachment' => 'required|file|mimetypes:application/pdf,image/jpeg,image/jpg,image/png,image/gif,image/webp,image/heic,image/heif|max:10240',
            'edit_notes' => 'nullable|string|max:1000',
        ]);

        // Upload new attachment
        $file = $request->file('attachment');
        $attachmentType = in_array(strtolower($file->getClientOriginalExtension()), ['pdf']) ? 'pdf' : 'image';
        $attachmentPath = $file->store('purchase_requests/invoices', 'public');

        // Delete old attachment
        if ($purchaseRequest->attachment) {
            Storage::disk('public')->delete($purchaseRequest->attachment);
        }

        // Reset all approvals and set to pending
        $updateData = [
            'request_date' => $validated['request_date'],
            'description' => $validated['description'],
            'project_name' => $validated['project_name'],
            'client_name' => $validated['client_name'],
            'amount' => $validated['amount'],
            'attachment' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'status' => 'pending',
            'location_head_approval_status' => 'pending',
            'location_head_approved_by' => null,
            'location_head_approved_at' => null,
            'location_head_notes' => null,
            'hr_approval_status' => null,
            'hr_approved_by' => null,
            'hr_approved_at' => null,
            'hr_notes' => null,
            'director_approval_status' => null,
            'director_approved_by' => null,
            'director_approved_at' => null,
            'director_notes' => null,
            'is_editable' => false,
            'edit_count' => $purchaseRequest->edit_count + 1,
        ];

        $purchaseRequest->update($updateData);

        // Create edit history record
        PurchaseRequestEdit::create([
            'purchase_request_id' => $purchaseRequest->id,
            'user_id' => $user->id,
            'edit_type' => 'full_resubmission',
            'old_attachment' => $purchaseRequest->attachment,
            'new_attachment' => $attachmentPath,
            'old_attachment_type' => $purchaseRequest->attachment_type,
            'new_attachment_type' => $attachmentType,
            'edit_notes' => $validated['edit_notes'] ?? null,
            'edited_at' => Carbon::now(),
        ]);

        return redirect()->route('purchase-request.my')
            ->with('success', 'Request updated and resubmitted successfully! Edit #' . $purchaseRequest->refresh()->edit_count);
    }

    /**
     * PAY page – shows:
     *   • All approved requests
     * 
     * Access control:
     *   • Employee can only see their own requests
     *   • Location head can see all requests from their assigned location(s)
     */
    public function pay(Request $request)
    {
        $user     = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        // Get location IDs where user is a location head
        $locationHeadLocationIds = $user->getLocationHeadLocationIds();
        $isLocationHead = !empty($locationHeadLocationIds);

        $query = PurchaseRequest::with(['employee', 'location', 'payments', 'reviewer', 'locationHeadApprover', 'hrApprover', 'directorApprover']);

        // Final Visibility Rule: Everyone (including Admin/HR) should ONLY see requests 
        // that are already 'approved', regardless of amount or GST type.
        $query->where('status', 'approved');

        // Apply access control (Location restriction for non-Admin/HR)
        if (!$user->isAdmin() && !$user->hasPermission('hr')) {
            if ($isLocationHead) {
                // Location head sees everything from their location(s)
                $query->whereIn('location_id', $locationHeadLocationIds);
            } elseif ($employee) {
                // Regular employee only sees their own requests
                $query->where('employee_id', $employee->id);
            } else {
                // No employee record, show nothing
                $query->whereRaw('1 = 0');
            }
        }

        // Apply filters (available to everyone who can see the page)
        if ($request->filled('from_date')) {
            $query->whereDate('request_date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('request_date', '<=', $request->to_date);
        }
        
        if ($request->filled('payment_status')) {
            $query->where(function ($statusQuery) use ($request) {
                if ($request->payment_status === 'paid') {
                    // Fully paid: sum of payments >= request amount
                    $statusQuery->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM purchase_request_payments WHERE purchase_request_id = purchase_requests.id) >= purchase_requests.amount');
                } elseif ($request->payment_status === 'unpaid') {
                    // Unpaid: sum of payments < request amount (0 sum also included)
                    $statusQuery->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM purchase_request_payments WHERE purchase_request_id = purchase_requests.id) < purchase_requests.amount');
                } elseif ($request->payment_status === 'partial') {
                    // Partially paid: 0 < sum of payments < request amount
                    $statusQuery->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM purchase_request_payments WHERE purchase_request_id = purchase_requests.id) > 0')
                                ->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM purchase_request_payments WHERE purchase_request_id = purchase_requests.id) < purchase_requests.amount');
                }
            });
        }
        
        if ($request->filled('date')) {
            $query->whereDate('request_date', $request->date);
        }
        
        if ($request->filled('month')) {
            $query->whereYear('request_date', substr($request->month, 0, 4))
                  ->whereMonth('request_date', substr($request->month, 5, 2));
        }
        
        if ($request->filled('financial_year')) {
            $fyParts = explode('-', $request->financial_year);
            $query->whereDate('request_date', '>=', "$fyParts[0]-04-01")
                  ->whereDate('request_date', '<=', ($fyParts[1]) . "-03-31");
        }
        
        if ($request->filled('employee_id')) {
            $employee_ids = is_array($request->employee_id) ? $request->employee_id : [$request->employee_id];
            $query->whereIn('employee_id', $employee_ids);
        }
        
        if ($request->filled('gst_type')) {
            $query->where('gst_type', $request->gst_type);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        
        if ($request->filled('bank_account_id')) {
            $query->whereHas('payments', function($q) use ($request) {
                $q->where('bank_form_id', $request->bank_account_id);
            });
        }
        
        // Calculate total amounts for the ENTIRE filtered result set (not just the paginated page)
        // Exclude returned items from totals as requested (amount zero ho jayega)
        $totalRequestAmount = (clone $query)->where('is_returned', false)->sum('amount');
        
        // Calculate total paid amount across ALL results in the current filter (excluding returned)
        $requestIdsForTotal = (clone $query)->where('is_returned', false)->pluck('id');
        
        // If bank_account_id filter is applied, only sum payments from that specific bank
        if ($request->filled('bank_account_id')) {
            $totalPaidAmountFiltered = \App\Models\PurchaseRequestPayment::whereIn('purchase_request_id', $requestIdsForTotal)
                ->where('bank_form_id', $request->bank_account_id)
                ->sum('amount');
        } else {
            $totalPaidAmountFiltered = \App\Models\PurchaseRequestPayment::whereIn('purchase_request_id', $requestIdsForTotal)
                ->sum('amount');
        }

        $requests = $query->orderBy('created_at', 'desc')->get();
        
        // Calculate bank-specific paid amounts for each request when bank filter is active
        $bankSpecificPaidAmounts = [];
        if ($request->filled('bank_account_id')) {
            foreach ($requests as $req) {
                $bankSpecificPaidAmounts[$req->id] = $req->payments()
                    ->where('bank_form_id', $request->bank_account_id)
                    ->sum('amount');
            }
        }

        // Bank visibility based on user role
        if ($user->isAdmin() || $user->hasPermission('hr')) {
            // Admin and HR can see all banks
            $banks = BankForm::orderBy('bank_name')->get();
        } elseif ($employee) {
            // Regular employee can only see their own bank details
            $banks = BankForm::where('employee_id', $employee->employee_id)
                ->orderBy('bank_name')
                ->get();
        } else {
            // No employee record, show empty
            $banks = collect();
        }
        
        $paymentModes = PaymentMode::orderBy('payment_mode')->get();
        $allExpenses  = DirectExpense::orderBy('expense_type')->get();
        
        // Get employees and locations for filters (based on user access)
        if ($user->isAdmin() || $user->hasPermission('hr')) {
            $employees = Employee::orderBy('name')->get();
            $locations = Location::orderBy('name')->get();
            // Get bank accounts that have been used for payments + all company accounts (category 1)
            $bankAccountIdsWithPayments = \App\Models\PurchaseRequestPayment::distinct()->pluck('bank_form_id');
            $bankAccounts = BankForm::where(function($q) use ($bankAccountIdsWithPayments) {
                    $q->whereIn('id', $bankAccountIdsWithPayments)  // Accounts with payments
                      ->orWhere('category', 1);                     // OR all company accounts
                })
                ->orderBy('category')  // Company accounts first
                ->orderBy('bank_name')
                ->orderBy('account_holder')
                ->get();
        } elseif ($isLocationHead) {
            $employees = Employee::whereIn('location_id', $locationHeadLocationIds)->orderBy('name')->get();
            $locations = Location::whereIn('id', $locationHeadLocationIds)->orderBy('name')->get();
            // Location heads also see accounts with payments + all company accounts
            $bankAccountIdsWithPayments = \App\Models\PurchaseRequestPayment::distinct()->pluck('bank_form_id');
            $bankAccounts = BankForm::where(function($q) use ($bankAccountIdsWithPayments) {
                    $q->whereIn('id', $bankAccountIdsWithPayments)
                      ->orWhere('category', 1);
                })
                ->orderBy('category')
                ->orderBy('bank_name')
                ->orderBy('account_holder')
                ->get();
        } else {
            $employees = $employee ? [$employee] : [];
            $locations = $employee && $employee->location ? [$employee->location] : [];
            // Regular employee sees only their own bank accounts that have payments + company accounts
            $bankAccountIdsWithPayments = \App\Models\PurchaseRequestPayment::distinct()->pluck('bank_form_id');
            $bankAccounts = $employee ? BankForm::where(function($q) use ($bankAccountIdsWithPayments, $employee) {
                    $q->where('employee_id', $employee->employee_id)  // Employee's own accounts
                      ->whereIn('id', $bankAccountIdsWithPayments)    // That have been used for payments
                      ->orWhere('category', 1);                       // OR all company accounts
                })
                ->orderBy('category')
                ->orderBy('bank_name')
                ->orderBy('account_holder')
                ->get() : collect();
        }

        // Keep this for individual request payment tracking on the current page
        $totalPaidPerRequest = [];
        foreach ($requests as $req) {
            $totalPaidPerRequest[$req->id] = $req->payments->sum('amount');
        }

        // Generate dynamic Financial Year list (April-March) based on available data
        $minDate = PurchaseRequest::min('request_date');
        $maxDate = PurchaseRequest::max('request_date') ?: now();
        $financialYears = [];
        
        if ($minDate) {
            $minTs = strtotime($minDate);
            $maxTs = strtotime($maxDate);
            
            $startFY = (date('n', $minTs) < 4) ? (int)date('Y', $minTs) - 1 : (int)date('Y', $minTs);
            $endFY   = (date('n', $maxTs) < 4) ? (int)date('Y', $maxTs) - 1 : (int)date('Y', $maxTs);
            
            for ($i = $endFY; $i >= $startFY; $i--) {
                $financialYears[] = [
                    'label' => "FY " . $i . "-" . substr($i + 1, -2),
                    'value' => "$i-" . ($i + 1)
                ];
            }
        }

        $paidByEmployees = $this->getPaidByEmployees();

        return view('employee.portal.purchase_request.pay', compact(
            'user',
            'requests', 
            'banks', 
            'paymentModes',
            'isLocationHead',
            'locationHeadLocationIds',
            'employees',
            'locations',
            'totalRequestAmount',
            'totalPaidAmountFiltered',
            'totalPaidPerRequest',
            'bankAccounts',
            'financialYears',
            'allExpenses',
            'bankSpecificPaidAmounts'
        ));
    }

    /**
     * Get employees/users who have made payments from non-company bank accounts (category != 1)
     */
    public function getPaidByEmployees()
    {
        return User::whereHas('purchaseRequestPayments', function ($q) {
            $q->whereHas('bank', function ($bq) {
                $bq->where('category', '!=', 1);
            });
        })->select('id', 'name')->orderBy('name')->get();
    }

    /**
     * Store a payment against a purchase request.
     * Low-amount (< 50k) pending requests are auto-approved on first payment.
     * 
     * Authorization:
     *   • Employee can only pay their own requests
     *   • Location head can pay all requests from their assigned location(s)
     */
    public function storePayment(Request $request, PurchaseRequest $purchaseRequest)
    {
        $user     = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        // Get location IDs where user is a location head
        $locationHeadLocationIds = $user->getLocationHeadLocationIds();
        $isLocationHead = !empty($locationHeadLocationIds);

        // Authorization check
        $canPay = false;
        if ($user->isAdmin() || $user->hasPermission('hr')) {
            $canPay = true;
        } elseif ($isLocationHead && in_array($purchaseRequest->location_id, $locationHeadLocationIds)) {
            $canPay = true;
        } elseif ($employee && $purchaseRequest->employee_id === $employee->id) {
            $canPay = true;
        }

        if (!$canPay) {
            return redirect()->route('purchase-request.pay')
                ->with('error', 'You are not authorized to make payment for this request.');
        }

        // Security: Block payment if amount >= 50k and not yet approved
        if ($purchaseRequest->amount >= 50000 && $purchaseRequest->status !== 'approved') {
            return redirect()->route('purchase-request.pay')
                ->with('error', 'This request requires approval before payment can be recorded.');
        }
        
        // For NON GST, check if all approvals are completed
        if ($purchaseRequest->needs_multilevel_approval) {
            if ($purchaseRequest->director_approval_status !== 'approved') {
                return redirect()->route('purchase-request.pay')
                    ->with('error', 'This NON GST request requires Director approval before payment.');
            }
        }

        // Auto-approve low-amount pending requests on first payment
        if ($purchaseRequest->status === 'pending' && $purchaseRequest->amount < 50000) {
            $purchaseRequest->update([
                'status'       => 'approved',
                'reviewed_by'  => Auth::id(),
                'reviewed_at'  => Carbon::now(),
                'review_notes' => 'Auto-approved (amount below ₹50,000 threshold)',
            ]);
        }

        $validated = $request->validate([
            'bank_form_id'    => 'required|exists:bank_form,id',
            'payment_mode_id' => 'required|exists:payment_mode,id',
            'amount'          => 'required|numeric|min:0.01',
            'attachment'      => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif,webp|max:10240',
            'notes'           => 'nullable|string|max:1000',
        ]);

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file           = $request->file('attachment');
            $attachmentType = strtolower($file->getClientOriginalExtension()) === 'pdf' ? 'pdf' : 'image';
            $attachmentPath = $file->store('purchase_request_payments', 'public');
        }

        // Validate that payment amount does not exceed remaining amount
        $remaining = $purchaseRequest->remainingAmount();
        if ($validated['amount'] > $remaining + 0.01) { // Add 0.01 tolerance for precision
            return redirect()->back()
                ->with('error', 'Payment amount (₹' . number_format($validated['amount'], 2) . ') exceeds the remaining balance of ₹' . number_format($remaining, 2) . '.')
                ->withInput();
        }

        PurchaseRequestPayment::create([
            'purchase_request_id' => $purchaseRequest->id,
            'bank_form_id'        => $validated['bank_form_id'],
            'payment_mode_id'     => $validated['payment_mode_id'],
            'amount'              => $validated['amount'],
            'attachment'          => $attachmentPath,
            'attachment_type'     => $attachmentType,
            'paid_by'             => Auth::id(),
            'paid_at'             => Carbon::now(),
            'notes'               => $validated['notes'] ?? null,
        ]);

        return redirect()->route('purchase-request.pay')
            ->with('success', "Payment of ₹" . number_format($validated['amount'], 2) . " recorded successfully.");
    }

    /**
     * Return payment history as JSON (for View modal).
     */
    public function getPayments(PurchaseRequest $purchaseRequest)
    {
        $payments = $purchaseRequest->payments()->with(['bank', 'paymentMode', 'paidBy'])->get()->map(function ($p) {
            return [
                'id'           => $p->id,
                'amount'       => $p->amount,
                'bank_name'    => $p->bank ? $p->bank->bank_name : '—',
                'account_no'   => $p->bank ? $p->bank->account_no : '—',
                'bank_category' => $p->bank ? $p->bank->category : null,
                'payment_mode' => $p->paymentMode ? $p->paymentMode->payment_mode : '—',
                'paid_by'      => $p->paidBy ? $p->paidBy->name : '—',
                'paid_at'      => $p->paid_at ? $p->paid_at->format('d M Y, h:i A') : '—',
                'notes'        => $p->notes,
                'attachment'   => $p->attachment ? asset('storage/' . $p->attachment) : null,
                'attachment_type' => $p->attachment_type,
            ];
        });

        return response()->json([
            'payments'        => $payments,
            'total_paid'      => $purchaseRequest->totalPaid(),
            'total_amount'    => (float) $purchaseRequest->amount,
            'remaining'       => $purchaseRequest->remainingAmount(),
        ]);
    }

    /**
     * Show NON GST approval page for Location Heads, HR, and Directors.
     */
    public function approveNonGst(Request $request)
    {
        $user = Auth::user();
        $isHR = $user->hasPermission('hr');
        
        // Check if user has permission
        if (!$user->hasPermission('manage_purchase_requests') && !$isHR && !$user->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        // Get location IDs where user is a location head
        $locationHeadLocationIds = $user->getLocationHeadLocationIds();
        $isLocationHead = !empty($locationHeadLocationIds);

        $query = PurchaseRequest::with(['employee', 'employee.location', 'location', 'reviewer', 'locationHeadApprover', 'hrApprover', 'directorApprover'])
            ->where('gst_type', 'NON GST');

        // Filter by status
        if ($request->filled('status')) {
            $query->where(function($q) use ($request) {
                if ($request->status === 'pending_location_head') {
                    $q->where('location_head_approval_status', 'pending');
                } elseif ($request->status === 'pending_hr') {
                    $q->where('location_head_approval_status', 'approved')
                      ->where('hr_approval_status', 'pending');
                } elseif ($request->status === 'pending_director') {
                    $q->where('location_head_approval_status', 'approved')
                      ->where('hr_approval_status', 'approved')
                      ->where('director_approval_status', 'pending');
                } elseif ($request->status === 'all') {
                    // Show all
                }
            });
        }

        // Apply access control based on user role
        if ($user->isAdmin()) {
            // Admin can see all
        } elseif ($user->hasPermission('hr')) {
            // HR Manager can see all that are pending HR or beyond
            $query->where(function($q) {
                $q->where('location_head_approval_status', 'approved')
                  ->orWhereNull('location_head_approval_status');
            });
        } elseif ($isLocationHead) {
            // Location head can only see requests from their location(s)
            $query->whereIn('location_id', $locationHeadLocationIds);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);
        $locations = Location::orderBy('name')->get();

        $stats = [
            'pending_location_head' => PurchaseRequest::where('gst_type', 'NON GST')
                ->where('location_head_approval_status', 'pending')->count(),
            'pending_hr' => PurchaseRequest::where('gst_type', 'NON GST')
                ->where('location_head_approval_status', 'approved')
                ->where('hr_approval_status', 'pending')->count(),
            'pending_director' => PurchaseRequest::where('gst_type', 'NON GST')
                ->where('location_head_approval_status', 'approved')
                ->where('hr_approval_status', 'approved')
                ->where('director_approval_status', 'pending')->count(),
            'completed' => PurchaseRequest::where('gst_type', 'NON GST')
                ->where('director_approval_status', 'approved')->count(),
        ];

        return view('employee.portal.purchase_request.approve_non_gst', compact(
            'requests', 
            'locations', 
            'stats',
            'isLocationHead',
            'locationHeadLocationIds',
            'isHRManager'
        ));
    }

    /**
     * Location Head approves NON GST request.
     */
    public function locationHeadApprove(Request $request, PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();
        $locationHeadLocationIds = $user->getLocationHeadLocationIds();

        // Admin can approve as Location Head from any location
        // HR Manager and Regular Location Heads can only approve from their assigned locations
        if (!$user->isAdmin()) {
            if (!in_array($purchaseRequest->location_id, $locationHeadLocationIds)) {
                abort(403, 'Unauthorized. You can only approve requests from your assigned location.');
            }
        }

        $request->validate([
            'location_head_approval_status' => 'required|in:approved,rejected',
            'location_head_notes' => 'nullable|string|max:500',
        ]);

        $updateData = [
            'location_head_approval_status' => $request->location_head_approval_status,
            'location_head_approved_by' => Auth::id(),
            'location_head_approved_at' => Carbon::now(),
            'location_head_notes' => $request->location_head_notes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => Carbon::now(),
        ];

        if ($request->location_head_approval_status === 'approved') {
            // Set HR approval to pending so HR can approve next
            $updateData['hr_approval_status'] = 'pending';
        }

        if ($request->location_head_approval_status === 'rejected') {
            $updateData['status'] = 'rejected';
            // Reset downstream approvals (HR and Director)
            $updateData['hr_approval_status'] = null;
            $updateData['hr_approved_by'] = null;
            $updateData['hr_approved_at'] = null;
            $updateData['hr_notes'] = null;
            $updateData['director_approval_status'] = null;
            $updateData['director_approved_by'] = null;
            $updateData['director_approved_at'] = null;
            $updateData['director_notes'] = null;
            
            // Set is_editable based on rejection type (if provided)
            if ($request->has('is_editable')) {
                $updateData['is_editable'] = $request->is_editable == 'editable';
            } else {
                $updateData['is_editable'] = false; // Default to not editable
            }
        }

        $purchaseRequest->update($updateData);

        return back()->with('success', 'Location Head approval submitted successfully.');
    }

    /**
     * HR approves NON GST request.
     */
    public function hrApprove(Request $request, PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();

        // Only Admin and users with HR permission can approve as HR
        if (!$user->isAdmin() && !$user->hasPermission('hr')) {
            abort(403, 'Unauthorized.');
        }

        // Check if location head has approved (unless user is Admin or has HR permission)
        // Admin and HR Manager can skip location head approval if needed
        if (!$user->isAdmin() && !$user->hasPermission('hr') && $purchaseRequest->location_head_approval_status !== 'approved') {
            return back()->with('error', 'Location Head must approve first before HR can approve.');
        }

        $request->validate([
            'hr_approval_status' => 'required|in:approved,rejected',
            'hr_notes' => 'nullable|string|max:500',
        ]);

        $updateData = [
            'hr_approval_status' => $request->hr_approval_status,
            'hr_approved_by' => Auth::id(),
            'hr_approved_at' => Carbon::now(),
            'hr_notes' => $request->hr_notes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => Carbon::now(),
        ];

        if ($request->hr_approval_status === 'approved') {
            // Set Director approval to pending so Director can approve next
            $updateData['director_approval_status'] = 'pending';
        }

        if ($request->hr_approval_status === 'rejected') {
            $updateData['status'] = 'rejected';
            // Reset downstream approvals (Director)
            $updateData['director_approval_status'] = null;
            $updateData['director_approved_by'] = null;
            $updateData['director_approved_at'] = null;
            $updateData['director_notes'] = null;
            
            // Reset upstream approval (Location Head) - cascade rejection
            $updateData['location_head_approval_status'] = null;
            $updateData['location_head_approved_by'] = null;
            $updateData['location_head_approved_at'] = null;
            $updateData['location_head_notes'] = null;
            
            // Set is_editable based on rejection type (if provided)
            if ($request->has('is_editable')) {
                $updateData['is_editable'] = $request->is_editable == 'editable';
            } else {
                $updateData['is_editable'] = false; // Default to not editable
            }
        }

        $purchaseRequest->update($updateData);

        return back()->with('success', 'HR approval submitted successfully.');
    }

    /**
     * Director approves NON GST request.
     */
    public function directorApprove(Request $request, PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();

        // Check if user is Admin (Director level)
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized. Only Directors/Admin can approve.');
        }

        // Admin can approve at any stage (skip location head and HR if needed)
        // But normally should follow the chain
        $request->validate([
            'director_approval_status' => 'required|in:approved,rejected',
            'director_notes' => 'nullable|string|max:500',
        ]);

        $updateData = [
            'director_approval_status' => $request->director_approval_status,
            'director_approved_by' => Auth::id(),
            'director_approved_at' => Carbon::now(),
            'director_notes' => $request->director_notes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => Carbon::now(),
        ];

        if ($request->director_approval_status === 'approved') {
            $updateData['status'] = 'approved';
        } else {
            // Cascade rejection - reset all previous approvals
            $updateData['status'] = 'rejected';
            $updateData['location_head_approval_status'] = null;
            $updateData['location_head_approved_by'] = null;
            $updateData['location_head_approved_at'] = null;
            $updateData['location_head_notes'] = null;
            $updateData['hr_approval_status'] = null;
            $updateData['hr_approved_by'] = null;
            $updateData['hr_approved_at'] = null;
            $updateData['hr_notes'] = null;
            
            // Set is_editable based on rejection type (if provided)
            if ($request->has('is_editable')) {
                $updateData['is_editable'] = $request->is_editable == 'editable';
            } else {
                $updateData['is_editable'] = false; // Default to not editable
            }
        }

        $purchaseRequest->update($updateData);

        return back()->with('success', 'Director approval submitted successfully.');
    }

    /**
     * Update a payment record (specifically to switch from non-company to company bank)
     */
    public function updateCompanyPayment(Request $request, PurchaseRequestPayment $payment)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->hasPermission('hr')) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'bank_form_id'    => 'required|exists:bank_form,id',
            'payment_mode_id' => 'required|exists:payment_mode,id',
            'paid_at'         => 'required|date',
            'notes'           => 'nullable|string|max:500',
        ]);

        $payment->update([
            'bank_form_id'    => $request->bank_form_id,
            'payment_mode_id' => $request->payment_mode_id,
            'paid_at'         => $request->paid_at,
            'notes'           => $request->notes,
        ]);

        return response()->json(['success' => true, 'message' => 'Payment updated to company bank successfully.']);
    }

    /**
     * Finalize a paid purchase request.
     * Only location head, HR or Admin can finalize.
     */
    public function finalize(Request $request, PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();

        // Check if user is location head for this request's location, or HR/Admin
        $isLocationHead = $user->isLocationHeadFor($purchaseRequest->location_id);
        $isAdminOrHR = $user->isAdmin() || $user->hasPermission('hr');

        if (!$isLocationHead && !$isAdminOrHR) {
            abort(403, 'Unauthorized. Only Location Head can finalize.');
        }

        // Check if fully paid (remaining amount must be 0 or less)
        if ($purchaseRequest->remainingAmount() > 0.01) {
            return redirect()->back()->with('error', 'Request cannot be finalized until it is fully paid.');
        }

        $request->validate([
            'expense_type' => 'required|string|in:Direct Expense,Indirect Expense',
            'expense_name' => 'required|string|max:255',
        ]);

        $purchaseRequest->update([
            'is_finalized' => true,
            'finalized_by' => Auth::id(),
            'finalized_at' => Carbon::now(),
            'expense_type' => $request->expense_type,
            'expense_name' => $request->expense_name,
        ]);

        return redirect()->back()->with('success', 'Request finalized successfully.');
    }

    /**
     * Submit a finalized purchase request (mark as submitted).
     * This is called from the finalized page when clicking READY button.
     */
    public function submitRequest(PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();

        // Check if user has access to this request
        $isLocationHead = $user->isLocationHeadFor($purchaseRequest->location_id);
        $isAdminOrHR = $user->isAdmin() || $user->hasPermission('hr');
        $employee = Employee::where('user_id', $user->id)->first();
        $isOwner = $employee && $purchaseRequest->employee_id == $employee->id;

        if (!$isLocationHead && !$isAdminOrHR && !$isOwner) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access.'
            ], 403);
        }

        // Check if request is finalized
        if (!$purchaseRequest->is_finalized) {
            return response()->json([
                'success' => false,
                'message' => 'Request must be finalized before submission.'
            ], 400);
        }

        // Check if already submitted
        if ($purchaseRequest->is_submitted) {
            return response()->json([
                'success' => false,
                'message' => 'Request is already submitted.'
            ], 400);
        }

        // Mark as submitted
        $purchaseRequest->update([
            'is_submitted' => true,
            'submitted_at' => Carbon::now(),
            'submitted_by' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Request submitted successfully.'
        ]);
    }

    /**
     * Show finalized purchase requests with statistics.
     */
    public function finalized(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        // Get location IDs where user is a location head
        $locationHeadLocationIds = $user->getLocationHeadLocationIds();
        $isLocationHead = !empty($locationHeadLocationIds);

        $query = PurchaseRequest::with(['employee', 'location', 'payments', 'finalizedBy', 'submittedBy'])
            ->where('is_finalized', true);

        // Apply access control (Location restriction for non-Admin/HR)
        if (!$user->isAdmin() && !$user->hasPermission('hr')) {
            if ($isLocationHead) {
                $query->whereIn('location_id', $locationHeadLocationIds);
            } elseif ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Apply filters
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        
        if ($request->filled('month')) {
            $query->whereYear('finalized_at', substr($request->month, 0, 4))
                  ->whereMonth('finalized_at', substr($request->month, 5, 2));
        }

        $requestsData = $query->orderBy('finalized_at', 'desc')->get();

        // Statistics calculation (by location)
        $accessibleLocationIds = ($user->isAdmin() || $user->hasPermission('hr')) ? 
            Location::pluck('id')->toArray() : 
            ($isLocationHead ? $locationHeadLocationIds : 
            ($employee ? [$employee->location_id] : []));

        $stats = [];
        foreach ($accessibleLocationIds as $locId) {
            $location = Location::find($locId);
            if (!$location) continue;

            // Total paid for all requests in this location (even if not finalized)
            $totalPaidForLocation = \App\Models\PurchaseRequestPayment::whereHas('purchaseRequest', function($q) use ($locId) {
                $q->where('location_id', $locId)->where('is_returned', false);
            })->sum('amount');

            // Find all FINALIZED requests for this location
            $finalizedList = PurchaseRequest::where('location_id', $locId)
                ->where('is_finalized', true)
                ->where('is_returned', false)
                ->get();
            
            $totalFinalizedAmount = $finalizedList->sum('amount');
            
            // Find all FULLY PAID but NOT FINALIZED approved requests for this location
            $nonFinalizedFullyPaid = PurchaseRequest::where('location_id', $locId)
                ->where('is_finalized', false)
                ->where('is_returned', false)
                ->where('status', 'approved')
                ->get()
                ->filter(function($pr) {
                    return $pr->remainingAmount() <= 0;
                });
                
            $totalNonFinalizedPaidAmount = $nonFinalizedFullyPaid->sum('amount');

            $stats[] = [
                'location_name' => $location->name,
                'total_paid' => $totalPaidForLocation,
                'finalized_amount' => $totalFinalizedAmount,
                'non_finalized_paid_amount' => $totalNonFinalizedPaidAmount,
                'finalized_count' => $finalizedList->count(),
                'non_finalized_paid_count' => $nonFinalizedFullyPaid->count(),
            ];
        }

        $locations = ($user->isAdmin() || $user->hasPermission('hr')) ? 
            Location::orderBy('name')->get() : 
            Location::whereIn('id', $locationHeadLocationIds)->orderBy('name')->get();

        return view('employee.portal.purchase_request.finalized', compact('requestsData', 'stats', 'locations'));
    }

    /**
     * Return request details as JSON (for Info modal).
     */
    public function getRequestDetails(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load(['employee', 'location', 'finalizedBy', 'submittedBy', 'returnedBy', 'reviewer', 'locationHeadApprover', 'hrApprover', 'directorApprover']);

        return response()->json([
            'id' => $purchaseRequest->id,
            'employee' => $purchaseRequest->employee->name ?? '—',
            'location' => $purchaseRequest->location->name ?? '—',
            'request_date' => $purchaseRequest->request_date->format('d M Y'),
            'description' => $purchaseRequest->description,
            'client_name' => $purchaseRequest->client_name,
            'project_name' => $purchaseRequest->project_name,
            'amount' => (float) $purchaseRequest->amount,
            'gst_type' => $purchaseRequest->gst_type,
            'expense_type' => $purchaseRequest->expense_type,
            'expense_name' => $purchaseRequest->expense_name,
            'attachment' => $purchaseRequest->attachment ? asset('storage/' . $purchaseRequest->attachment) : null,
            'attachment_type' => $purchaseRequest->attachment_type,
            'qr_attachment' => $purchaseRequest->qr_attachment ? asset('storage/' . $purchaseRequest->qr_attachment) : null,
            'status' => $purchaseRequest->status,
            'is_finalized' => $purchaseRequest->is_finalized,
            'finalized_by' => $purchaseRequest->finalizedBy->name ?? '—',
            'finalized_at' => $purchaseRequest->finalized_at ? $purchaseRequest->finalized_at->format('d M Y, h:i A') : '—',
            'is_submitted' => $purchaseRequest->is_submitted,
            'submitted_by' => $purchaseRequest->submittedBy->name ?? '—',
            'submitted_at' => $purchaseRequest->submitted_at ? $purchaseRequest->submitted_at->format('d M Y, h:i A') : '—',
            'review_notes' => $purchaseRequest->review_notes,
            'location_head_notes' => $purchaseRequest->location_head_notes,
            'hr_notes' => $purchaseRequest->hr_notes,
            'director_notes' => $purchaseRequest->director_notes,
            'is_returned' => $purchaseRequest->is_returned,
            'returned_by' => $purchaseRequest->returnedBy->name ?? '—',
            'returned_at' => $purchaseRequest->returned_at ? $purchaseRequest->returned_at->format('d M Y, h:i A') : '—',
            'return_notes' => $purchaseRequest->return_notes,
        ]);
    }

    /**
     * Mark a purchase request as returned.
     */
    public function returnRequest(Request $request, PurchaseRequest $purchaseRequest)
    {
        $user = Auth::user();
        
        // Authorization: ADMIN ONLY as requested
        if (!$user->isAdmin()) {
            return redirect()->back()->with('error', 'Only Admin can mark an item as returned.');
        }

        $request->validate([
            'return_notes' => 'required|string|max:1000',
        ]);

        $purchaseRequest->update([
            'is_returned' => true,
            'returned_by' => $user->id,
            'returned_at' => Carbon::now(),
            'return_notes' => $request->return_notes,
        ]);

        return redirect()->back()->with('success', 'Item has been marked as returned.');
    }
}

