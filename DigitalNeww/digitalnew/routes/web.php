<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AddCategoryController;
use App\Http\Controllers\AddSubCategoryController;
use App\Http\Controllers\DenomController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\HsnController;
use App\Http\Controllers\GstController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DirectExpenseController;
use App\Http\Controllers\AddBankController;
use App\Http\Controllers\BankFormController;
use App\Http\Controllers\PaymentModeController;
use App\Http\Controllers\CompanyGstController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\SubGstController;
use App\Http\Controllers\AddProjectController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\QuotationShowController;
use App\Http\Controllers\PrintQuotesController;
use App\Http\Controllers\TotalItemConsumptionController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProjectExpenseController;
use App\Http\Controllers\GstrController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\InvoicePrintController;
use App\Http\Controllers\WarrantyCertificateController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ProjectExpensesController;
use App\Http\Controllers\PurchaseExpenseController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\PurchaseTotalController;
use App\Http\Controllers\DeliveryDetailController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\InputGstController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\HREmployeeController;
use App\Http\Controllers\ITEmployeeController;
use App\Http\Controllers\EmployeeOvertimeController;
use App\Http\Controllers\SalaryTypeController;
use App\Http\Controllers\SalaryTypeEmployeeController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\SalaryRunController;
use App\Http\Controllers\OvertimeApprovalController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\EmployeeShiftController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\LeaveAssignmentController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\HolidayCalendarController;
use App\Http\Controllers\EmployeeHolidayController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\CreatePostController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ManagerAssignmentController;
use App\Http\Controllers\PostGroupingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminCreationController;
use App\Http\Controllers\EmployeeFundController;
use App\Http\Controllers\EmployeePortalController;
use App\Http\Controllers\ProfileApprovalController;
use App\Http\Controllers\EmployeeDocumentController;
use Illuminate\Support\Facades\DB;







// Registration disabled - Only HR can create users
// Route::get('/register', [RegisteredUserController::class, 'create'])
//     ->middleware('guest')
//     ->name('register');

// Route::post('/register', [RegisteredUserController::class, 'store'])
//     ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class , 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', function () {
    return view('welcome');
});

// Admin Creation Route (accessible without auth - useful when no admin exists)
Route::get('/create-admin', [AdminCreationController::class , 'create'])->name('admin.create');
Route::post('/create-admin', [AdminCreationController::class , 'store'])->name('admin.create.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');



Route::middleware(['auth'])->group(function () {
    // Controller-based route for index
    Route::get('/add_category', [AddCategoryController::class , 'index'])->name('add_category.index');

    // Form submit to store new category
    Route::post('/add_category', [AddCategoryController::class , 'store'])->name('add_category.store');

    // AJAX or POST request to update category
    Route::post('/add_category/update/{id}', [AddCategoryController::class , 'update'])->name('add_category.update');

    // Deletion route
    Route::get('/add_category/delete/{id}', [AddCategoryController::class , 'destroy'])->name('add_category.delete');

    // Optional alias route if you are using route('dd_menu.add_category') in Blade views
    Route::get('/add_category/view', function () {
            return redirect()->route('add_category.index');
        }
        )->name('dd_menu.add_category'); // This ensures compatibility with old route names
    
        // Core Qualification routes
        Route::get('/core_qualification', [\App\Http\Controllers\CoreQualificationController::class , 'index'])->name('core_qualification.index');
        Route::post('/core_qualification', [\App\Http\Controllers\CoreQualificationController::class , 'store'])->name('core_qualification.store');
        Route::post('/core_qualification/update/{id}', [\App\Http\Controllers\CoreQualificationController::class , 'update'])->name('core_qualification.update');
        Route::get('/core_qualification/delete/{id}', [\App\Http\Controllers\CoreQualificationController::class , 'destroy'])->name('core_qualification.delete');
        Route::patch('/core_qualification/{id}/toggle-status', [\App\Http\Controllers\CoreQualificationController::class , 'toggleStatus'])->name('core_qualification.toggle-status');    });

Route::middleware(['auth'])->group(function () {
    Route::get('/sub_category', [AddSubCategoryController::class , 'index'])->name('sub_category.index');
    Route::post('/sub_category', [AddSubCategoryController::class , 'store'])->name('sub_category.store');
    Route::post('/sub_category/update/{id}', [AddSubCategoryController::class , 'update'])->name('sub_category.update');
    Route::get('/sub_category/delete/{id}', [AddSubCategoryController::class , 'destroy'])->name('sub_category.delete');
});

// Document Category Routes
Route::middleware(['auth'])->prefix('document-categories')->name('document-categories.')->group(function () {
    Route::get('/', [\App\Http\Controllers\DocumentCategoryController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\DocumentCategoryController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\DocumentCategoryController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [\App\Http\Controllers\DocumentCategoryController::class, 'edit'])->name('edit');
    Route::put('/{id}', [\App\Http\Controllers\DocumentCategoryController::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\DocumentCategoryController::class, 'destroy'])->name('destroy');
});

// Sub Document Category Routes
Route::middleware(['auth'])->prefix('sub-document-categories')->name('sub-document-categories.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SubDocumentCategoryController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\SubDocumentCategoryController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\SubDocumentCategoryController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [\App\Http\Controllers\SubDocumentCategoryController::class, 'edit'])->name('edit');
    Route::put('/{id}', [\App\Http\Controllers\SubDocumentCategoryController::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\SubDocumentCategoryController::class, 'destroy'])->name('destroy');
    Route::get('/by-category/{categoryId}', [\App\Http\Controllers\SubDocumentCategoryController::class, 'getSubCategoriesByCategory'])->name('by-category');
});

// Sub-Sub Document Category Routes
Route::middleware(['auth'])->prefix('sub-sub-document-categories')->name('sub-sub-document-categories.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SubSubDocumentCategoryController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\SubSubDocumentCategoryController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\SubSubDocumentCategoryController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [\App\Http\Controllers\SubSubDocumentCategoryController::class, 'edit'])->name('edit');
    Route::put('/{id}', [\App\Http\Controllers\SubSubDocumentCategoryController::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\SubSubDocumentCategoryController::class, 'destroy'])->name('destroy');
    Route::get('/by-sub-category/{subCategoryId}', [\App\Http\Controllers\SubSubDocumentCategoryController::class, 'getSubSubCategoriesBySubCategory'])->name('by-sub-category');
});

Route::get('/denoms', [DenomController::class , 'index'])->name('denoms.index');
Route::post('/denoms', [DenomController::class , 'store'])->name('denoms.store');
Route::post('/denoms/update', [DenomController::class , 'update'])->name('denoms.update');
Route::get('/denoms/delete/{id}', [DenomController::class , 'destroy'])->name('denoms.destroy');

Route::get('/brands', [BrandController::class , 'index'])->name('brand.index');
Route::post('/brands/store', [BrandController::class , 'store'])->name('brand.store');
Route::post('/brands/update/{id}', [BrandController::class , 'update'])->name('brand.update');
Route::get('/brands/delete/{id}', [BrandController::class , 'delete'])->name('brand.delete');

Route::get('/hsn', [HsnController::class , 'index'])->name('hsn.index');
Route::post('/hsn', [HsnController::class , 'store'])->name('hsn.store');
Route::post('/hsn/update/{id}', [HsnController::class , 'update'])->name('hsn.update');
Route::get('/hsn/delete/{id}', [HsnController::class , 'destroy'])->name('hsn.destroy');

Route::get('/gst', [GstController::class , 'index'])->name('gst.index');
Route::post('/gst', [GstController::class , 'store'])->name('gst.store');
Route::post('/gst/update/{id}', [GstController::class , 'update'])->name('gst.update');
Route::get('/gst/delete/{id}', [GstController::class , 'destroy'])->name('gst.destroy');

Route::get('/states', [StateController::class , 'index'])->name('states.index');
Route::post('/states', [StateController::class , 'store'])->name('states.store');
Route::post('/states/{id}', [StateController::class , 'update'])->name('states.update');
Route::get('/states/delete/{id}', [StateController::class , 'destroy'])->name('states.destroy');

Route::get('/cities', [CityController::class , 'index'])->name('cities.index');
Route::post('/cities', [CityController::class , 'store'])->name('cities.store');
Route::post('/cities/{city}', [CityController::class , 'update'])->name('cities.update');
Route::get('/cities/delete/{city}', [CityController::class , 'destroy'])->name('cities.destroy');

// Location Module
Route::resource('locations', LocationController::class);

// Expense Module
Route::get('/expenses', [DirectExpenseController::class , 'index'])->name('expenses.index');
Route::post('/expenses', [DirectExpenseController::class , 'store'])->name('expenses.store');
Route::post('/expenses/{id}', [DirectExpenseController::class , 'update'])->name('expenses.update');
Route::get('/expenses/delete/{id}', [DirectExpenseController::class , 'destroy'])->name('expenses.destroy');

Route::get('/add-bank', [AddBankController::class , 'index'])->name('add_bank.index');
Route::post('/add-bank', [AddBankController::class , 'store'])->name('add_bank.store');
Route::post('/add-bank/{id}', [AddBankController::class , 'update'])->name('add_bank.update');
Route::get('/add-bank/delete/{id}', [AddBankController::class , 'destroy'])->name('add_bank.destroy');

Route::get('/bank-form', [BankFormController::class , 'index'])->name('bank-form.index');
Route::post('/bank-form', [BankFormController::class , 'store'])->name('bank-form.store');
Route::delete('/bank-form/{id}', [BankFormController::class , 'destroy'])->name('bank-form.destroy');
Route::get('/bank-form/search-companies', [BankFormController::class , 'searchCompanies'])->name('bank-form.search-companies');

Route::get('/payment-mode', [PaymentModeController::class , 'index'])->name('payment_mode.index');
Route::post('/payment-mode', [PaymentModeController::class , 'store'])->name('payment_mode.store');
Route::post('/payment-mode/update/{id}', [PaymentModeController::class , 'update'])->name('payment_mode.update');
Route::get('/payment-mode/delete/{id}', [PaymentModeController::class , 'destroy'])->name('payment_mode.destroy');

// Route::resource('company-gst', \App\Http\Controllers\CompanyGstController::class);
Route::middleware(['auth'])->group(function () {
    Route::get('/company-gst/cities-by-state', [CompanyGstController::class , 'getCitiesByState'])->name('company-gst.cities-by-state');
    Route::resource('company-gst', CompanyGstController::class)->except(['create']);
});

// Route::resource('departments', DepartmentController::class);



Route::get('/department', [DepartmentController::class , 'index'])->name('department.index');
Route::post('/department', [DepartmentController::class , 'store'])->name('department.store');
Route::post('/department/update', [DepartmentController::class , 'update'])->name('department.update');
Route::delete('/department/{id}', [DepartmentController::class , 'destroy'])->name('department.destroy');




Route::get('/sub-gst', [SubGstController::class , 'index'])->name('sub_gst.index');
Route::post('/sub-gst', [SubGstController::class , 'store'])->name('sub_gst.store');
Route::post('/sub-gst/status', [SubGstController::class , 'toggleStatus'])->name('sub_gst.toggle_status');
Route::delete('/sub-gst/{id}', [SubGstController::class , 'delete'])->name('sub_gst.delete');
Route::get('/sub-gst/fetch-companies', [SubGstController::class , 'fetchCompanies'])->name('sub_gst.fetch_companies');


// add project




Route::get('/add-project', [AddProjectController::class , 'index'])->name('add_project.index')->middleware('permission:view_projects');
Route::post('/add-project', [AddProjectController::class , 'store'])->name('add_project.store')->middleware('permission:create_projects');

Route::get('/autocomplete-company', [AddProjectController::class , 'autocompleteCompany'])->name('autocomplete.company')->middleware('permission:view_projects');
Route::get('/projects-by-company', [AddProjectController::class , 'projectsByCompany'])->name('projects.by_company')->middleware('permission:view_projects');
Route::post('/get-department-officers', [AddProjectController::class , 'getDepartmentOfficers'])->name('get.department_officers')->middleware('permission:view_projects');
Route::post('/get-officers', [AddProjectController::class , 'getDepartmentOfficers'])->name('get.officers')->middleware('permission:view_projects');
Route::delete('/add-project/{id}', [AddProjectController::class , 'destroy'])->name('add_project.destroy')->middleware('permission:delete_projects');
Route::post('/add-project/update-status', [AddProjectController::class , 'updateStatus'])->name('add_project.update-status')->middleware('permission:edit_projects');

// Test routes without authentication first
Route::get('/hierarchy/test-pm', function () {
    return response()->json(['status' => 'success', 'message' => 'Test route working without auth']);
})->name('hierarchy.test_pm');

// PM status check route without auth
Route::get('/hierarchy/pm-status', [\App\Http\Controllers\UserHierarchyController::class , 'checkLocationPMStatus'])
    ->name('hierarchy.pm_status');

// Simple test route for debugging
Route::get('/test-simple', function () {
    return 'Simple test route working';
});

// User Hierarchy Management Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('hierarchy', \App\Http\Controllers\UserHierarchyController::class);
    Route::get('/new-hierarchy', [\App\Http\Controllers\NewHierarchyController::class , 'index'])->name('new_hierarchy.index');
    Route::get('/hierarchy/users-by-location', [\App\Http\Controllers\UserHierarchyController::class , 'getUsersByLocation'])
        ->name('hierarchy.users_by_location');
    Route::get('/hierarchy/project-manager-by-location', [\App\Http\Controllers\UserHierarchyController::class , 'getProjectManagerByLocation'])
        ->name('hierarchy.project_manager_by_location');
    Route::get('/hierarchy/check-multiple-location-pm', [\App\Http\Controllers\UserHierarchyController::class , 'checkMultipleLocationPM'])
        ->name('hierarchy.check_multiple_location_pm');
    Route::get('/hierarchy/check-location-pm-status', [\App\Http\Controllers\UserHierarchyController::class , 'checkLocationPMStatus'])
        ->name('hierarchy.check_location_pm_status');
    Route::get('/hierarchy-dashboard', [\App\Http\Controllers\HierarchyDashboardController::class , 'index'])
        ->name('hierarchy.dashboard');

    // Debug route - Remove in production
    Route::get('/hierarchy-debug', function () {
            return view('hierarchy.debug');
        }
        )->name('hierarchy.debug');

        // Test manager assignment route
        Route::get('/test-manager-assignment/{locationId}/{positionLevel}', function ($locationId, $positionLevel) {
            $debug = [
                'location_id' => $locationId,
                'position_level' => $positionLevel,
                'administrator' => null,
                'project_manager' => null,
                'assigned_manager' => null
            ];

            // Get Administrator
            $admin = \App\Models\UserHierarchy::where('position_level', 'administrator')
                ->where('is_active', true)
                ->with('user')
                ->first();

            if ($admin) {
                $debug['administrator'] = [
                    'id' => $admin->user_id,
                    'name' => $admin->user->name
                ];
            }

            // Get Project Manager for location
            $pm = \App\Models\UserHierarchy::where('location_id', $locationId)
                ->where('position_level', 'project_manager')
                ->where('is_active', true)
                ->with('user')
                ->first();

            if ($pm) {
                $debug['project_manager'] = [
                    'id' => $pm->user_id,
                    'name' => $pm->user->name
                ];
            }

            // Determine assigned manager
            if ($positionLevel === 'administrator') {
                $debug['assigned_manager'] = 'No Manager (Administrator)';
            }
            elseif ($positionLevel === 'project_manager') {
                $debug['assigned_manager'] = $admin ? $admin->user->name . ' (Administrator)' : 'No Administrator Found';
            }
            elseif ($positionLevel === 'hr_manager') {
                $debug['assigned_manager'] = 'Manual Assignment or No Manager';
            }
            else {
                $debug['assigned_manager'] = $pm ? $pm->user->name . ' (Project Manager)' : 'No Project Manager Found';
            }

            return response()->json($debug);
        }
        )->name('test.manager_assignment');

        // Debug all hierarchy records route
        Route::get('/debug-hierarchy-records', function () {
            $hierarchies = \App\Models\UserHierarchy::with(['user', 'location', 'manager'])
                ->orderBy('created_at', 'desc')
                ->get();

            $debug = [];
            foreach ($hierarchies as $hierarchy) {
                $debug[] = [
                    'id' => $hierarchy->id,
                    'user_name' => $hierarchy->user->name,
                    'user_id' => $hierarchy->user_id,
                    'location_name' => $hierarchy->location->name,
                    'location_id' => $hierarchy->location_id,
                    'position_level' => $hierarchy->position_level,
                    'manager_id' => $hierarchy->manager_id,
                    'manager_name' => $hierarchy->manager ? $hierarchy->manager->name : 'No Manager',
                    'is_active' => $hierarchy->is_active,
                    'created_at' => $hierarchy->created_at->format('Y-m-d H:i:s')
                ];
            }

            return response()->json([
            'total_records' => $hierarchies->count(),
            'records' => $debug
            ]);
        }
        )->name('debug.hierarchy_records');

        // Fix wrong manager assignments route
        Route::get('/fix-manager-assignments', function () {
            $fixed = [];
            $errors = [];

            try {
                // Get all employees with wrong manager assignments
                $employees = \App\Models\UserHierarchy::where('position_level', 'employee')
                    ->where('is_active', true)
                    ->with(['user', 'location', 'manager'])
                    ->get();

                foreach ($employees as $employee) {
                    // Get the correct Project Manager for this location
                    $projectManager = \App\Models\UserHierarchy::where('location_id', $employee->location_id)
                        ->where('position_level', 'project_manager')
                        ->where('is_active', true)
                        ->first();

                    if ($projectManager && $employee->manager_id != $projectManager->user_id) {
                        $oldManagerName = $employee->manager ? $employee->manager->name : 'No Manager';
                        $newManagerName = $projectManager->user->name;

                        // Update the manager_id
                        $employee->update(['manager_id' => $projectManager->user_id]);

                        $fixed[] = [
                            'employee_id' => $employee->id,
                            'employee_name' => $employee->user->name,
                            'location' => $employee->location->name,
                            'old_manager' => $oldManagerName,
                            'new_manager' => $newManagerName,
                            'old_manager_id' => $employee->manager_id,
                            'new_manager_id' => $projectManager->user_id
                        ];
                    }
                }

                return response()->json([
                'success' => true,
                'message' => 'Manager assignments fixed successfully',
                'fixed_count' => count($fixed),
                'fixed_records' => $fixed
                ]);

            }
            catch (\Exception $e) {
                return response()->json([
                'success' => false,
                'error' => $e->getMessage()
                ]);
            }
        }
        )->name('fix.manager_assignments');

        // New Department Management Routes
        Route::resource('new-departments', \App\Http\Controllers\NewDepartmentController::class);
        Route::patch('/new-departments/{newDepartment}/toggle-status', [\App\Http\Controllers\NewDepartmentController::class , 'toggleStatus'])
            ->name('new-departments.toggle-status');

        // Wing Management Routes
        Route::resource('wings', \App\Http\Controllers\WingController::class);
        Route::patch('/wings/{wing}/toggle-status', [\App\Http\Controllers\WingController::class , 'toggleStatus'])
            ->name('wings.toggle-status');    });

// Route::group(['middleware' => ['auth']], function() {
// Resourceful routes
Route::get('/quotations', [QuotationController::class , 'index'])->name('quotations.index');
Route::get('/quotations/create', [QuotationController::class , 'create'])->name('quotations.create');
Route::post('/quotations', [QuotationController::class , 'store'])->name('quotations.store');

// Additional custom routes
Route::post('/quotations/get-projects', [QuotationController::class , 'getProjects'])->name('quotations.get-projects');
Route::post('/quotations/get-company', [QuotationController::class , 'getCompany'])->name('quotations.get-company');
Route::post('/quotations/get-subcategories', [QuotationController::class , 'getSubcategories'])->name('quotations.get-subcategories');
// New route to add an item to an existing quotation (allow POST/PUT to avoid Method Not Allowed)
Route::match (['post', 'put'], '/quotations/add-item', [QuotationShowController::class , 'addItem'])->name('quotations.add-item');
Route::post('/quotations/get-brands', [QuotationController::class , 'getBrands'])->name('quotations.get-brands');
Route::post('/quotations/get-templates', [QuotationController::class , 'getTemplates'])->name('quotations.get-templates');
Route::post('/quotations/get-template-data', [QuotationController::class , 'getTemplateData'])->name('quotations.get-template-data');
Route::post('/quotations/generate-quotation-number', [QuotationController::class , 'generateQuotationNumber'])->name('quotations.generate-quotation-number');
// routes/web.php
Route::get('/get-company-gst-type', [QuotationController::class , 'getCompanyGstType']);
// });

// Main quotation show route (list/view all quotations)
Route::get('/quotationShow', [QuotationShowController::class , 'show'])->name('quotations.show');

// Quotation line items route
Route::get('/quotation/{quotation_no}/line-items', [QuotationShowController::class , 'showLineItems'])->name('quotations.line-items');

// Work Manage routes
Route::post('/quotation/work-items/store', [QuotationShowController::class , 'storeWorkItem'])->name('quotations.work-items.store');
Route::get('/quotation/work-items/{quotation_item_id}', [QuotationShowController::class , 'getWorkItems'])->name('quotations.work-items.get');
Route::delete('/quotation/work-items/{work_item_id}', [QuotationShowController::class , 'deleteWorkItem'])->name('quotations.work-items.delete');

// Work Item Assignment routes
Route::get('/quotation/employees/get', [QuotationShowController::class , 'getEmployees'])->name('quotations.employees.get');
Route::get('/quotation/denoms/get', [QuotationShowController::class , 'getDenoms'])->name('quotations.denoms.get');
Route::post('/quotation/assignments/store', [QuotationShowController::class , 'storeAssignment'])->name('quotations.assignments.store');
Route::get('/quotation/assignments/{work_item_id}', [QuotationShowController::class , 'getAssignments'])->name('quotations.assignments.get');

// Print routes
// Route::get('/quotations/print/{quotation_no}', [QuotationShowController::class, 'print'])->name('quotations.print');

Route::get('/quotations/print/{quotation_no}', [PrintQuotesController::class , 'print'])->name('quotations.print');

// Route to authorize quote (used via fetch in print view)
Route::post('/quotations/authorize', [PrintQuotesController::class , 'authorizeQuote'])->name('quotes.authorize');

// Route to save BQ date
Route::post('/quotations/save-bq-date', [PrintQuotesController::class , 'saveBqDate'])->name('quotes.save-bq-date');

Route::get('/quotations/print-with-percentage/{quotation_no}', [QuotationShowController::class , 'printWithPercentage'])->name('quotations.print1');


Route::get('/quotations/edit/{quotation_no}', [QuotationShowController::class , 'edit'])->name('quotations.edit');
Route::put('/quotations/update/{quotation_no}', [QuotationShowController::class , 'update'])->name('quotations.update');
Route::put('/quotations/update-item/{id}', [QuotationShowController::class , 'updateItem'])->name('quotations.update-item');
Route::delete('/quotations/delete-item/{id}', [QuotationShowController::class , 'deleteItem'])->name('quotations.delete-item');
Route::delete('/quotations/destroy/{quotation_no}', [QuotationShowController::class , 'destroy'])->name('quotations.destroy');

Route::post('/quotations/update-work-timeline', [QuotationShowController::class, 'updateWorkTimeline'])->name('quotations.update-work-timeline');
// Search options
Route::post('/quotations/search-options', [QuotationShowController::class , 'searchOptions'])->name('quotations.search-options');



// invoice route
// Total Item Consumption Routes
Route::get('/total-item-consumption', [TotalItemConsumptionController::class , 'index'])
    ->name('total.item.consumption');

// Create Invoice Routes
Route::get('/create-invoice', [InvoiceController::class , 'create'])->name('invoice.create');


Route::get('/invoice/draft', [InvoiceController::class , 'draft'])->name('invoice.draft');
Route::post('/invoice/store-draft', [InvoiceController::class , 'storeDraft'])->name('invoice.storeDraft');

// Keep legacy invoice listing route and provide the named route used in views
// Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoice.index');
Route::get('/invoice-show', [InvoiceController::class , 'index'])->name('invoices.index');

Route::post('/project-expense', [ProjectExpenseController::class , 'store'])->name('project.expense.store');
Route::post('/project-expense/edit', [ProjectExpenseController::class , 'edit'])->name('project.expense.edit');

Route::get('/create_invoice_print/{invoice_no}', [InvoicePrintController::class , 'show'])
    ->name('invoice.print');

Route::get('/warranty_certificate/{invoice_no}', [WarrantyCertificateController::class , 'show'])
    ->name('warranty.certificate');

// Route to save Invoice Date (used by both invoice print and warranty certificate)
Route::post('/invoice/save-invoice-date', [InvoicePrintController::class , 'saveInvoiceDate'])->name('invoice.save-invoice-date');

// Invoice Payment Routes
Route::post('/invoice/payment/store', [InvoiceController::class , 'storePayment'])->name('invoice.payment.store');
Route::get('/invoice/{invoiceId}/payments', [InvoiceController::class , 'getPaymentDetails'])->name('invoice.payments');
Route::get('/invoice/payment/download/{filename}', [InvoiceController::class , 'downloadPaymentFile'])->name('invoice.payment.download');

// Invoice Delete Route
Route::delete('/invoices/{id}', [InvoiceController::class , 'destroy'])->name('invoices.destroy');

// Input GST Routes
Route::get('/input-gst', [InputGstController::class , 'index'])->name('input-gst.index');
Route::post('/input-gst/payment/store', [InputGstController::class , 'storePayment'])->name('input-gst.payment.store');
Route::get('/input-gst/{invoiceId}/payments', [InputGstController::class , 'getPaymentDetails'])->name('input-gst.payments');
Route::get('/input-gst/{invoiceId}/invoice-payments', [InputGstController::class , 'getInvoicePaymentDetails'])->name('input-gst.invoice-payments');
Route::get('/input-gst/payment/download/{filename}', [InputGstController::class , 'downloadPaymentFile'])->name('input-gst.payment.download');

// Amount Type Routes
Route::get('/dd-menu/amount-type', [App\Http\Controllers\AmountTypeController::class , 'index'])->name('amount-types.index');
Route::post('/dd-menu/amount-type', [App\Http\Controllers\AmountTypeController::class , 'store'])->name('amount-types.store');
Route::put('/dd-menu/amount-type/{id}', [App\Http\Controllers\AmountTypeController::class , 'update'])->name('amount-types.update');
Route::delete('/dd-menu/amount-type/{id}', [App\Http\Controllers\AmountTypeController::class , 'destroy'])->name('amount-types.destroy');


// Purchase Invoice - Accessible by view_purchases for viewing
Route::middleware(['auth', 'permission:view_purchases'])->group(function () {
    Route::get('/purchase', [PurchaseController::class , 'index'])->name('purchase.index');
    Route::post('/purchase/subcategories', [PurchaseController::class , 'getSubcategories'])->name('purchase.subcategories');
    Route::post('/purchase/locations', [PurchaseController::class , 'getLocations'])->name('purchase.locations');
    Route::post('/purchase/addresses', [PurchaseController::class , 'getAddresses'])->name('purchase.addresses');
    Route::post('/purchase/expenses', [PurchaseController::class , 'getExpenses'])->name('purchase.expenses.ajax');
});

// Purchase operations requiring manage_purchases
Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
    Route::post('/purchase/store', [PurchaseController::class , 'store'])->name('purchase.store');
    Route::get('/purchase/expenses', [PurchaseInvoiceController::class , 'index'])->name('purchase.expenses');
});

Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
    Route::post('/project-expenses', [ProjectExpensesController::class , 'store'])->name('project-expenses.store');
    Route::get('/purchase-expenses/{id}/consumption', [ProjectExpensesController::class , 'getConsumptionHistory'])
        ->name('purchase-expenses.consumption');
    Route::get('/company-gst-data', [ProjectExpensesController::class , 'getCompanyGst'])
        ->name('company.gst.data');
});


// Project Expenses Routes with middleware protection
Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
    Route::post('/project-expenses', [ProjectExpensesController::class , 'store'])
        ->name('project-expenses.store');
    Route::put('/project-expenses', [ProjectExpensesController::class , 'update'])
        ->name('project-expenses.update');
    Route::delete('/project-expenses/{id}', [ProjectExpensesController::class , 'destroy'])
        ->name('project-expenses.destroy');
});



// Purchase Total routes with middleware protection
Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
    Route::get('/purchase_total', [PurchaseTotalController::class , 'index'])->name('purchase_total.index');
    Route::post('/purchase_total/filter', [PurchaseTotalController::class , 'filter'])->name('purchase_total.filter');
    Route::get('/purchase_total/edit/{id}', [PurchaseTotalController::class , 'edit'])->name('purchase_total.edit');
    Route::get('/purchase-total/{id}/details', [PurchaseTotalController::class , 'getPurchaseDetails'])->name('purchase_total.details');

    // Payment routes
    Route::post('/purchase/payment/store', [PurchaseTotalController::class , 'storePayment'])->name('purchase.payment.store');
    Route::get('/purchase-total/{id}/payments', [PurchaseTotalController::class , 'getPaymentDetails'])->name('purchase_total.payments');
    Route::get('/api/account-holders', [PurchaseTotalController::class , 'getAccountHolders'])->name('api.account-holders');
    Route::get('/api/employee-balance', [PurchaseTotalController::class , 'getEmployeeBalance'])->name('api.employee-balance');
});

// Purchase DC Routes
Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
    Route::get('/purchase-dc', [App\Http\Controllers\PurchaseDcController::class , 'index'])->name('purchase.dc.index');
    Route::get('/purchase-dc/filter', [App\Http\Controllers\PurchaseDcController::class , 'filter'])->name('purchase.dc.filter');
    Route::post('/purchase-dc/view-draft', [App\Http\Controllers\PurchaseDcController::class , 'viewInDraft'])->name('purchase.dc.view-draft');
    Route::get('/purchase-dc/draft', [App\Http\Controllers\PurchaseDcController::class , 'draft'])->name('purchase.dc.draft');
    Route::post('/purchase-dc/store', [App\Http\Controllers\PurchaseDcController::class , 'store'])->name('purchase.dc.store');
    Route::get('/purchase-dc/created/{id}', [App\Http\Controllers\PurchaseDcController::class , 'created'])->name('purchase.dc.created');
    Route::get('/purchase-dc/print/{id}', [App\Http\Controllers\PurchaseDcController::class , 'print'])->name('purchase.dc.print');
    Route::post('/purchase-dc/upload-file/{id}', [App\Http\Controllers\PurchaseDcController::class , 'uploadFile'])->name('purchase.dc.upload-file');
    Route::get('/purchase-dc/total-created', [App\Http\Controllers\PurchaseDcController::class , 'totalCreated'])->name('purchase.dc.total-created');
});

// GSTR Routes
Route::middleware('auth')->group(function () {
    Route::get('/gstr/prepare', [GstrController::class , 'prepareGstr'])->name('gstr.prepare');
    Route::post('/gstr/draft', [GstrController::class , 'createDraft'])->name('gstr.draft');
    Route::get('/gstr/draft', [GstrController::class , 'showDraft'])->name('gstr.draft.show');
    Route::post('/gstr/prepare-final', [GstrController::class , 'prepareGstrFinal'])->name('gstr.prepare.final');
    Route::post('/gstr/validate-quarter', [GstrController::class , 'validateQuarter'])->name('gstr.validate.quarter');
    Route::get('/gstr/all-prepared', [GstrController::class , 'allPreparedGstr'])->name('gstr.all.prepared');
    Route::get('/gstr/export', [GstrController::class , 'exportPreparedGstr'])->name('gstr.export');
});

Route::middleware('auth')->group(function () {
    Route::resource('delivery-details', DeliveryDetailController::class);
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');

    // Role Management Routes (View and Edit Only)
    Route::middleware('permission:manage_roles')->group(function () {
            Route::get('/roles', [\App\Http\Controllers\RoleController::class , 'index'])->name('roles.index');
            Route::get('/roles/{role}', [\App\Http\Controllers\RoleController::class , 'show'])->name('roles.show');
            Route::get('/roles/{role}/edit', [\App\Http\Controllers\RoleController::class , 'edit'])->name('roles.edit');
            Route::put('/roles/{role}', [\App\Http\Controllers\RoleController::class , 'update'])->name('roles.update');
        }
        );

        // Admin Dashboard Reports
        Route::get('/admin/reports/purchase', [AdminDashboardController::class , 'purchaseReports'])->name('admin.reports.purchase');
        Route::get('/admin/reports/purchase/{id}/details', [AdminDashboardController::class , 'getPurchaseInvoiceDetailedData'])->name('admin.reports.purchase.details');
        Route::get('/admin/dashboard/consumed-projects', [AdminDashboardController::class , 'getConsumedProjectsDetailedData'])->name('admin.dashboard.consumed-projects');
        Route::get('/admin/dashboard/project-consumption/{project_no}', [AdminDashboardController::class , 'getProjectConsumptionDetails'])->name('admin.dashboard.project-consumption');

        // User Management Routes (View and Role Assignment Only)
        Route::middleware('permission:manage_users')->group(function () {
            Route::get('/users', [\App\Http\Controllers\UserManagementController::class , 'index'])->name('users.index');
            Route::get('/users/{user}', [\App\Http\Controllers\UserManagementController::class , 'show'])->name('users.show');
            Route::get('/users/{user}/edit', [\App\Http\Controllers\UserManagementController::class , 'edit'])->name('users.edit');
            Route::put('/users/{user}', [\App\Http\Controllers\UserManagementController::class , 'update'])->name('users.update');
            Route::post('/users/{user}/change-role', [\App\Http\Controllers\UserManagementController::class , 'changeRole'])->name('users.change-role');
        }
        );
        // Employee Portal Routes
        Route::prefix('portal')->name('employee.portal.')->group(function () {
            Route::get('/', [EmployeePortalController::class , 'index'])->name('index');
            Route::get('/view-profile', [EmployeePortalController::class , 'show'])->name('show');
            Route::get('/profile', [EmployeePortalController::class , 'profile'])->name('profile');
            Route::post('/profile', [EmployeePortalController::class , 'updateProfile'])->name('update-profile');
            Route::get('/work-assigned', [EmployeePortalController::class , 'workAssigned'])->name('work-assigned');
            Route::post('/work-assigned/{assignmentId}/submit-remarks', [EmployeePortalController::class , 'submitCompletionRemarks'])->name('submit-remarks');
            Route::post('/work-assigned/{assignmentId}/approve', [EmployeePortalController::class , 'approveWork'])->name('approve-work');
            Route::post('/daily-report', [EmployeePortalController::class, 'submitDailyReport'])->name('daily-report.store');
        }
        );

        // Employee Document Upload Routes
        Route::prefix('employee/documents')->name('employee.documents.')->middleware('auth')->group(function () {
            Route::get('/upload', [EmployeeDocumentController::class, 'create'])->name('upload');
            Route::post('/upload', [EmployeeDocumentController::class, 'store'])->name('store');
            Route::get('/list', [EmployeeDocumentController::class, 'index'])->name('index');
            Route::get('/{id}/view', [EmployeeDocumentController::class, 'view'])->name('view');
            Route::get('/{id}/download', [EmployeeDocumentController::class, 'download'])->name('download');
            Route::delete('/{id}', [EmployeeDocumentController::class, 'destroy'])->name('destroy');
            
            // AJAX routes for cascading dropdowns
            Route::get('/sub-categories/{categoryId}', [EmployeeDocumentController::class, 'getSubCategories'])->name('sub-categories');
            Route::get('/sub-sub-categories/{subCategoryId}', [EmployeeDocumentController::class, 'getSubSubCategories'])->name('sub-sub-categories');
        });

        // Purchase Request Routes
        Route::prefix('portal/purchase-requests')->name('purchase-request.')->group(function () {
            // Employee: submit new request
            Route::get('/create', [\App\Http\Controllers\PurchaseRequestController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\PurchaseRequestController::class, 'store'])->name('store');
            // Employee: see their own requests
            Route::get('/my', [\App\Http\Controllers\PurchaseRequestController::class, 'myRequests'])->name('my');
            // Manager/Approver: manage all requests
            Route::get('/manage', [\App\Http\Controllers\PurchaseRequestController::class, 'manage'])->name('manage');
            // Approve / Reject actions (PATCH)
            Route::patch('/{purchaseRequest}/approve', [\App\Http\Controllers\PurchaseRequestController::class, 'approve'])->name('approve');
            Route::patch('/{purchaseRequest}/reject', [\App\Http\Controllers\PurchaseRequestController::class, 'reject'])->name('reject');
            // Delete rejected request
            Route::delete('/{purchaseRequest}', [\App\Http\Controllers\PurchaseRequestController::class, 'destroy'])->name('destroy');
            // PAY page & payment store
            Route::get('/pay', [\App\Http\Controllers\PurchaseRequestController::class, 'pay'])->name('pay');
            Route::post('/{purchaseRequest}/pay', [\App\Http\Controllers\PurchaseRequestController::class, 'storePayment'])->name('pay.store');
            // AJAX: get payment history for a request
            Route::get('/{purchaseRequest}/payments', [\App\Http\Controllers\PurchaseRequestController::class, 'getPayments'])->name('payments.get');
            
            // NON GST Multi-Level Approval Routes
            Route::get('/approve-non-gst', [\App\Http\Controllers\PurchaseRequestController::class, 'approveNonGst'])->name('approve-non-gst');
            Route::post('/{purchaseRequest}/location-head-approve', [\App\Http\Controllers\PurchaseRequestController::class, 'locationHeadApprove'])->name('location-head-approve');
            Route::post('/{purchaseRequest}/hr-approve', [\App\Http\Controllers\PurchaseRequestController::class, 'hrApprove'])->name('hr-approve');
            Route::post('/{purchaseRequest}/director-approve', [\App\Http\Controllers\PurchaseRequestController::class, 'directorApprove'])->name('director-approve');
            
            // Edit Invoice Route
            Route::put('/edit-invoice', [\App\Http\Controllers\PurchaseRequestController::class, 'editInvoice'])->name('edit-invoice');
            
            // Edit Rejected Request (Full Edit)
            Route::get('/{purchaseRequest}/edit-rejected', [\App\Http\Controllers\PurchaseRequestController::class, 'editRejected'])->name('edit-rejected');
            Route::put('/{purchaseRequest}/update-rejected', [\App\Http\Controllers\PurchaseRequestController::class, 'updateRejected'])->name('update-rejected');
            
            // View All Edited Purchases (Admin)
            Route::get('/edited', [\App\Http\Controllers\PurchaseRequestController::class, 'edited'])->name('edited');
            
            // Reconcile/Update Non-Company Payment to Company Bank
            Route::put('/payments/{payment}/update-company', [\App\Http\Controllers\PurchaseRequestController::class, 'updateCompanyPayment'])->name('payments.update-company');
            
            // Finalize Routes
            Route::post('/{purchaseRequest}/finalize', [\App\Http\Controllers\PurchaseRequestController::class, 'finalize'])->name('finalize');
            Route::get('/finalized', [\App\Http\Controllers\PurchaseRequestController::class, 'finalized'])->name('finalized');
            Route::get('/{purchaseRequest}/details', [\App\Http\Controllers\PurchaseRequestController::class, 'getRequestDetails'])->name('details.get');
            Route::post('/{purchaseRequest}/return', [\App\Http\Controllers\PurchaseRequestController::class, 'returnRequest'])->name('return');
            Route::post('/{purchaseRequest}/submit', [\App\Http\Controllers\PurchaseRequestController::class, 'submitRequest'])->name('submit');
        });

        // Profile Approval Routes (HR)
        Route::middleware('permission:hr')->prefix('hr/profile-updates')->name('hr.profile-updates.')->group(function () {
            Route::get('/', [ProfileApprovalController::class , 'index'])->name('index');
            Route::get('/{request}', [ProfileApprovalController::class , 'show'])->name('show');
            Route::post('/{request}/approve', [ProfileApprovalController::class , 'approve'])->name('approve');
            Route::post('/{profileUpdateRequest}/reject', [ProfileApprovalController::class , 'reject'])->name('reject');
        }
        );    });

// AJAX routes (outside auth middleware for easier access)
Route::get('/search-companies', [DeliveryDetailController::class , 'searchCompanies'])->name('search-companies');
Route::get('/get-addresses', [AddressController::class , 'getAddresses']);
Route::get('/delivery-details/all-addresses', [DeliveryDetailController::class , 'getAllDeliveryAddresses'])->name('delivery-details.all-addresses');
// Route::get('/test-companies', function() {
//     $companies = DB::table('company_gst')->select('id', 'company_name')->limit(5)->get();
//     $total = DB::table('company_gst')->count();
//     return response()->json([
//         'total_companies' => $total,
//         'sample_companies' => $companies
//     ]);
// });






// Test route to verify HR routes
Route::get('/test-hr', function () {
    return 'HR routes are working!';
})->name('test.hr');

// HR Employee Management Routes
Route::middleware(['auth'])->group(function () {
    Route::prefix('hr')->name('hr.')->group(function () {
            Route::get('/dashboard', [HREmployeeController::class , 'dashboard'])->name('dashboard');
            Route::get('/salaries', [EmployeeSalaryController::class , 'index'])->name('employees.salary.index');
            Route::get('/employees/{employee}/salary', [EmployeeSalaryController::class , 'edit'])->name('employees.salary.edit');
            Route::post('/employees/{employee}/salary', [EmployeeSalaryController::class , 'store'])->name('employees.salary.store');
            Route::get('/overtime', [EmployeeOvertimeController::class , 'index'])->name('overtime.index');
            Route::post('/overtime', [EmployeeOvertimeController::class , 'store'])->name('overtime.store');
            Route::get('/employees/{employee}/salary-info', [EmployeeOvertimeController::class , 'getEmployeeSalary'])->name('overtime.employee-salary');
            Route::get('/overtime/settings', [EmployeeOvertimeController::class , 'getSettings'])->name('overtime.settings');
            Route::post('/overtime/settings', [EmployeeOvertimeController::class , 'updateSettings'])->name('overtime.settings.update');
            Route::get('/shifts', [EmployeeShiftController::class , 'index'])->name('shifts.index');
            Route::get('/shifts/create', [EmployeeShiftController::class , 'create'])->name('shifts.create');
            Route::post('/shifts', [EmployeeShiftController::class , 'store'])->name('shifts.store');
            Route::get('/shifts/{shift}/edit', [EmployeeShiftController::class , 'edit'])->name('shifts.edit');
            Route::put('/shifts/{shift}', [EmployeeShiftController::class , 'update'])->name('shifts.update');
            Route::get('/shifts/search-employees', [EmployeeShiftController::class , 'searchEmployees'])->name('shifts.search-employees');
            Route::resource('leave-types', LeaveTypeController::class)->except(['show']);
            Route::patch('/leave-types/{leaveType}/toggle-payable', [LeaveTypeController::class , 'togglePayable'])->name('leave-types.toggle-payable');
            Route::resource('leave-assignments', LeaveAssignmentController::class)->except(['show']);
            Route::resource('holidays', HolidayController::class)->except(['show']);
            Route::prefix('holidays')->name('holidays.')->group(function () {
                    Route::get('/calendar', [HolidayCalendarController::class , 'index'])->name('calendar.index');
                    Route::get('/calendar/create', [HolidayCalendarController::class , 'create'])->name('calendar.create');
                    Route::post('/calendar', [HolidayCalendarController::class , 'store'])->name('calendar.store');
                    Route::delete('/calendar/{holidayCalendar}', [HolidayCalendarController::class , 'destroy'])->name('calendar.destroy');
                    Route::get('/employee', [EmployeeHolidayController::class , 'index'])->name('employee.index');
                    Route::get('/employee/create', [EmployeeHolidayController::class , 'create'])->name('employee.create');
                    Route::post('/employee', [EmployeeHolidayController::class , 'store'])->name('employee.store');
                    Route::delete('/employee/{employeeHoliday}', [EmployeeHolidayController::class , 'destroy'])->name('employee.destroy');
                }
                );
                Route::get('/salary-types', [SalaryTypeController::class , 'index'])->name('salary-types.index');
                Route::post('/salary-types', [SalaryTypeController::class , 'store'])->name('salary-types.store');
                Route::patch('/salary-types/{salaryType}/toggle', [SalaryTypeController::class , 'toggle'])->name('salary-types.toggle');
                Route::get('/salary-types/{salaryType}/employees', [SalaryTypeEmployeeController::class , 'edit'])->name('salary-types.employees.edit');
                Route::put('/salary-types/{salaryType}/employees', [SalaryTypeEmployeeController::class , 'update'])->name('salary-types.employees.update');

                Route::prefix('salary-runs')->name('salary-runs.')->group(function () {
                    Route::get('/', [SalaryRunController::class , 'index'])->name('index');
                    Route::get('/create', [SalaryRunController::class , 'create'])->name('create');
                    Route::match (['get', 'post'], '/preview', [SalaryRunController::class , 'preview'])->name('preview');
                    Route::post('/', [SalaryRunController::class , 'store'])->name('store');
                    Route::get('/{salaryRun}', [SalaryRunController::class , 'show'])->name('show');
                    Route::patch('/{salaryRun}/items/{item}/toggle', [SalaryRunController::class , 'toggleItem'])->name('items.toggle');
                    Route::patch('/{salaryRun}/approve', [SalaryRunController::class , 'approve'])->name('approve');
                    Route::patch('/{salaryRun}/lock', [SalaryRunController::class , 'lock'])->name('lock');
                    Route::get('/{salaryRun}/export/csv', [SalaryRunController::class , 'exportCsv'])->name('export.csv');
                    Route::get('/{salaryRun}/export/pdf', [SalaryRunController::class , 'exportPdf'])->name('export.pdf');
                    Route::get('/{salaryRun}/items/{item}/salary-slip', [SalaryRunController::class , 'salarySlip'])->name('items.salary-slip');
                    Route::get('/{salaryRun}/print-all-salary-slips', [SalaryRunController::class , 'printAllSalarySlips'])->name('print-all-salary-slips');
                }
                );

                Route::get('/overtime/approvals', [OvertimeApprovalController::class , 'index'])->name('overtime.approvals.index');
                Route::post('/overtime/approvals/manager', [OvertimeApprovalController::class , 'approveManager'])->name('overtime.approvals.manager');
                Route::post('/overtime/approvals', [OvertimeApprovalController::class , 'approve'])->name('overtime.approvals.approve');
                Route::patch('/overtime/approvals/{entry}/hours', [OvertimeApprovalController::class , 'updateHours'])->name('overtime.approvals.update-hours');
                Route::patch('/overtime/approvals/{entry}/revoke', [OvertimeApprovalController::class , 'revoke'])->name('overtime.approvals.revoke');
                Route::get('/attendance', [EmployeeAttendanceController::class , 'index'])->name('attendance.index');
                Route::post('/attendance', [EmployeeAttendanceController::class , 'store'])->name('attendance.store');
                Route::get('/attendance/view', [EmployeeAttendanceController::class , 'viewAttendance'])->name('attendance.view');
                Route::get('/attendance/monthly', [EmployeeAttendanceController::class , 'monthlyAttendance'])->name('attendance.monthly');
                Route::get('/attendance/yearly', [EmployeeAttendanceController::class , 'yearlyAttendance'])->name('attendance.yearly');
                Route::get('/attendance/daily', [EmployeeAttendanceController::class , 'dailyIndex'])->name('attendance.daily');
                Route::get('/attendance/bulk', [EmployeeAttendanceController::class , 'bulkIndex'])->name('attendance.bulk');
                Route::post('/attendance/start', [EmployeeAttendanceController::class , 'startAttendance'])->name('attendance.start');
                Route::post('/attendance/stop', [EmployeeAttendanceController::class , 'stopAttendance'])->name('attendance.stop');
                Route::get('/attendance/employees-by-location', [EmployeeAttendanceController::class , 'getEmployeesByLocation'])->name('attendance.employees-by-location');
                Route::get('/attendance/today-status', [EmployeeAttendanceController::class , 'getTodayAttendanceStatus'])->name('attendance.today-status');
                Route::post('/attendance/bulk-start', [EmployeeAttendanceController::class , 'bulkStartAttendance'])->name('attendance.bulk-start');
                Route::post('/attendance/bulk-stop', [EmployeeAttendanceController::class , 'bulkStopAttendance'])->name('attendance.bulk-stop');
                Route::post('/attendance/leave', [EmployeeAttendanceController::class , 'submitLeave'])->name('attendance.submitLeave');
                Route::get('/attendance/check-leave', [EmployeeAttendanceController::class , 'checkLeave'])->name('attendance.checkLeave');
                Route::get('/attendance/approval', [EmployeeAttendanceController::class , 'approvalIndex'])->name('attendance.approval');
                Route::post('/attendance/{attendance}/approve', [EmployeeAttendanceController::class , 'approveAttendance'])->name('attendance.approve');
                Route::post('/attendance/{attendance}/reject', [EmployeeAttendanceController::class , 'rejectAttendance'])->name('attendance.reject');
                Route::post('/attendance/emergency-leave/{emergencyLeave}/approve', [EmployeeAttendanceController::class , 'approveEmergencyLeave'])->name('attendance.approveEmergencyLeave');
                Route::post('/attendance/emergency-leave/{emergencyLeave}/reject', [EmployeeAttendanceController::class , 'rejectEmergencyLeave'])->name('attendance.rejectEmergencyLeave');
                Route::get('/attendance/manual', [EmployeeAttendanceController::class , 'manualAttendance'])->name('attendance.manual');
                Route::post('/attendance/manual', [EmployeeAttendanceController::class , 'storeManualAttendance'])->name('attendance.manual.store');
                Route::get('/attendance/manual/leave-types', [EmployeeAttendanceController::class , 'getEmployeeLeaveTypes'])->name('attendance.manual.leave-types');
                Route::get('/attendance/monthly-records', [EmployeeAttendanceController::class , 'getMonthlyAttendance'])->name('attendance.monthly-records');
                Route::post('/attendance/update-time', [EmployeeAttendanceController::class , 'updateAttendanceTime'])->name('attendance.update-time');
                Route::get('/leave/apply', [LeaveController::class , 'apply'])->name('leave.apply');
                Route::get('/leave/temporary', [LeaveController::class , 'applyTemporary'])->name('leave.temporary');
                Route::post('/leave/temporary', [LeaveController::class , 'storeTemporaryLeave'])->name('leave.temporary.store');
                Route::get('/leave/{leaveApplication}/edit', [LeaveController::class , 'edit'])->name('leave.edit');
                Route::get('/leave/{leaveApplication}/details', [LeaveController::class , 'getLeaveDetails'])->name('leave.details');
                Route::post('/leave/apply', [LeaveController::class , 'store'])->name('leave.store');
                Route::get('/leave/chain', [LeaveController::class , 'leaveChain'])->name('leave.chain');
                Route::get('/leave/approval', [App\Http\Controllers\LeaveApprovalController::class , 'index'])->name('leave.approval');
                Route::post('/leave/{leaveApplication}/recommend', [LeaveController::class , 'recommendLeave'])->name('leave.recommend');
                Route::post('/leave/{leaveApplication}/forward', [LeaveController::class , 'forwardLeave'])->name('leave.forward');
                Route::post('/leave/{leaveApplication}/hr-approve', [LeaveController::class , 'hrApproveLeave'])->name('leave.hr-approve');
                Route::post('/leave/{leaveApplication}/approve', [LeaveController::class , 'approveLeave'])->name('leave.approve');
                Route::post('/leave/{leaveApplication}/reject', [LeaveController::class , 'rejectLeave'])->name('leave.reject');
                Route::resource('employees', HREmployeeController::class);

                // Employee Fund Tracking
                Route::resource('employee-funds', EmployeeFundController::class)
                    ->except(['create', 'show', 'edit']);
            // ->middleware('role:admin,hr');
            }
            );        });

// IT Employee Management Routes
Route::middleware(['auth'])->group(function () {
    Route::prefix('it')->name('it.')->group(function () {
            Route::get('/dashboard', [ITEmployeeController::class , 'dashboard'])->name('dashboard');
            Route::get('/employees', [ITEmployeeController::class , 'index'])->name('employees.index');
            Route::get('/employees/{employee}', [ITEmployeeController::class , 'show'])->name('employees.show');
            Route::post('/employees/{employee}/approve', [ITEmployeeController::class , 'approve'])->name('employees.approve');
            Route::post('/employees/{employee}/reject', [ITEmployeeController::class , 'reject'])->name('employees.reject');
        }
        );    });

// Group Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/groups', [GroupController::class , 'index'])->name('groups.index');
    Route::post('/groups', [GroupController::class , 'store'])->name('groups.store');
    Route::post('/groups/update/{id}', [GroupController::class , 'update'])->name('groups.update');
    Route::get('/groups/delete/{id}', [GroupController::class , 'destroy'])->name('groups.destroy');
});

// Create Post Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/create_post', [CreatePostController::class , 'index'])->name('create_post.index');
    Route::post('/create_post', [CreatePostController::class , 'store'])->name('create_post.store');
    Route::post('/create_post/update/{id}', [CreatePostController::class , 'update'])->name('create_post.update');
    Route::get('/create_post/delete/{id}', [CreatePostController::class , 'destroy'])->name('create_post.destroy');
});

// Location Head Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/location-head', [\App\Http\Controllers\LocationHeadController::class , 'index'])->name('location-head.index');
    Route::post('/location-head', [\App\Http\Controllers\LocationHeadController::class , 'store'])->name('location-head.store');
    Route::get('/location-head/get-employees', [\App\Http\Controllers\LocationHeadController::class , 'getEmployeesByLocation'])->name('location-head.get-employees');
});

// Sub Location Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/sub-location', [\App\Http\Controllers\SubLocationController::class , 'index'])->name('sub-location.index');
    Route::post('/sub-location', [\App\Http\Controllers\SubLocationController::class , 'store'])->name('sub-location.store');
    Route::post('/sub-location/update', [\App\Http\Controllers\SubLocationController::class , 'update'])->name('sub-location.update');
    Route::delete('/sub-location/{id}', [\App\Http\Controllers\SubLocationController::class , 'destroy'])->name('sub-location.destroy');
    Route::get('/sub-location/by-location/{locationId}', [\App\Http\Controllers\SubLocationController::class , 'getByLocation'])->name('sub-location.by-location');
    Route::post('/sub-location/{id}/geofence', [\App\Http\Controllers\SubLocationController::class , 'updateGeofence'])->name('sub-location.update-geofence');
    Route::post('/sub-location/device', [\App\Http\Controllers\SubLocationController::class , 'storeDevice'])->name('sub-location.store-device');
    Route::get('/sub-location/{subLocationId}/devices', [\App\Http\Controllers\SubLocationController::class , 'getDevicesBySubLocation'])->name('sub-location.devices');
    Route::delete('/sub-location/device/{id}', [\App\Http\Controllers\SubLocationController::class , 'deleteDevice'])->name('sub-location.delete-device');
});

// Assignment Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/assignment', [AssignmentController::class , 'index'])->name('assignment.index');
    Route::get('/assignment/history', [AssignmentController::class , 'history'])->name('assignment.history');
    Route::get('/assignment/edit-history', [AssignmentController::class , 'editHistory'])->name('assignment.edit-history');
    Route::get('/assignment/{id}/edit-history', [AssignmentController::class , 'assignmentEditHistory'])->name('assignment.specific-edit-history');
    Route::post('/assignment', [AssignmentController::class , 'store'])->name('assignment.store');
    Route::post('/assignment/update/{id}', [AssignmentController::class , 'update'])->name('assignment.update');
    Route::post('/assignment/unassign/{id}', [AssignmentController::class , 'unassign'])->name('assignment.unassign');
    Route::post('/assignment/unassign-multiple', [AssignmentController::class , 'unassignMultiple'])->name('assignment.unassign-multiple');
    Route::get('/assignment/get-employee-assignments', [AssignmentController::class , 'getEmployeeAssignments'])->name('assignment.get-employee-assignments');
    Route::get('/assignment/delete/{id}', [AssignmentController::class , 'destroy'])->name('assignment.destroy');
    Route::post('/assignment/get-posts-by-group', [AssignmentController::class , 'getPostsByGroup'])->name('assignment.get-posts-by-group');
    Route::post('/assignment/get-available-employees', [AssignmentController::class , 'getAvailableEmployees'])->name('assignment.get-available-employees');
    Route::get('/assignment/get-assignment-data/{id}', [AssignmentController::class , 'getAssignmentData'])->name('assignment.get-assignment-data');

    // Debug route for testing unassignment
    Route::get('/test-unassign/{id}', function ($id) {
            $assignment = \App\Models\Assignment::find($id);
            if (!$assignment) {
                return response()->json(['error' => 'Assignment not found']);
            }

            // Check all manager assignments for this employee
            $allManagerAssignments = \App\Models\ManagerAssignment::where('employee_id', $assignment->employee_id)->get();
            $activeManagerAssignments = \App\Models\ManagerAssignment::where('employee_id', $assignment->employee_id)
                ->whereNull('unassigned_at')
                ->get();

            // Check all manager assignments in the database
            $allManagerAssignmentsInDB = \App\Models\ManagerAssignment::all();

            return response()->json([
            'assignment' => $assignment,
            'assignment_employee_id' => $assignment->employee_id,
            'assignment_employee_user' => $assignment->employee,
            'all_manager_assignments_for_employee' => $allManagerAssignments->count(),
            'active_manager_assignments_for_employee' => $activeManagerAssignments->count(),
            'all_manager_assignments_in_db' => $allManagerAssignmentsInDB->count(),
            'manager_assignments_details' => $allManagerAssignments,
            'user_permissions' => auth()->user()->getAllPermissions()->pluck('name'),
            'has_dd_menu' => auth()->user()->hasPermission('dd_menu')
            ]);
        }
        )->name('test.unassign');    });

// Manager Assignment Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/manager_assignment', [ManagerAssignmentController::class , 'index'])->name('manager_assignment.index');
    Route::get('/manager_assignment/history', [ManagerAssignmentController::class , 'history'])->name('manager_assignment.history');
    Route::post('/manager_assignment', [ManagerAssignmentController::class , 'store'])->name('manager_assignment.store');
    Route::post('/manager_assignment/update/{id}', [ManagerAssignmentController::class , 'update'])->name('manager_assignment.update');
    Route::post('/manager_assignment/unassign/{id}', [ManagerAssignmentController::class , 'unassign'])->name('manager_assignment.unassign');
    Route::get('/manager_assignment/delete/{id}', [ManagerAssignmentController::class , 'destroy'])->name('manager_assignment.destroy');
    Route::post('/manager_assignment/get-employees-by-group', [ManagerAssignmentController::class , 'getEmployeesByGroup'])->name('manager_assignment.get-employees-by-group');
    Route::post('/manager_assignment/get-managers-by-group', [ManagerAssignmentController::class , 'getManagersByGroup'])->name('manager_assignment.get-managers-by-group');
    Route::post('/manager_assignment/get-parent-group', [ManagerAssignmentController::class , 'getParentGroup'])->name('manager_assignment.get-parent-group');
});

// Post Grouping Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/post-grouping', [PostGroupingController::class , 'index'])->name('post-grouping.index');
    Route::post('/post-grouping', [PostGroupingController::class , 'store'])->name('post-grouping.store');
    Route::put('/post-grouping/{id}', [PostGroupingController::class , 'update'])->name('post-grouping.update');
    Route::delete('/post-grouping/{id}', [PostGroupingController::class , 'destroy'])->name('post-grouping.destroy');
    Route::get('/post-grouping/{id}', [PostGroupingController::class , 'show'])->name('post-grouping.show');
    Route::post('/post-grouping/{id}/add-posts', [PostGroupingController::class , 'addPosts'])->name('post-grouping.add-posts');
    Route::delete('/post-grouping/{groupingId}/remove-post/{postId}', [PostGroupingController::class , 'removePost'])->name('post-grouping.remove-post');
    Route::get('/post-grouping/history/all', [PostGroupingController::class , 'history'])->name('post-grouping.history');
    Route::get('/post-grouping/{id}/history', [PostGroupingController::class , 'history'])->name('post-grouping.history.specific');
});

// Admin Dashboard Routes
Route::middleware(['auth'])->group(function () {
    // Main admin dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class , 'index'])->name('admin.dashboard');

    // Profit & Loss Report
    Route::get('/admin/profit-loss', [AdminDashboardController::class , 'profitAndLossReport'])->name('admin.profit-loss');

    // Debug routes
    Route::get('/admin/debug/financial-year', [AdminDashboardController::class , 'debugFinancialYearData'])->name('admin.debug.financial-year');

    // AJAX routes for detailed data
    Route::get('/admin/reports/client-wise/projects', [AdminDashboardController::class , 'getDetailedProjectsData'])->name('admin.reports.client-wise.projects');
    Route::get('/admin/reports/client-wise/quotations', [AdminDashboardController::class , 'getDetailedQuotationsData'])->name('admin.reports.client-wise.quotations');
    Route::get('/admin/reports/client-wise/invoices', [AdminDashboardController::class , 'getDetailedInvoicesData'])->name('admin.reports.client-wise.invoices');

    // Report routes
    Route::get('/admin/reports/client-wise', [AdminDashboardController::class , 'clientWiseReports'])->name('admin.reports.client-wise');
    Route::get('/admin/reports/wing-wise', [AdminDashboardController::class , 'wingWiseReports'])->name('admin.reports.wing-wise');
    Route::get('/admin/reports/department-wise', [AdminDashboardController::class , 'departmentWiseReports'])->name('admin.reports.department-wise');
    Route::get('/admin/reports/project-wise', [AdminDashboardController::class , 'projectWiseReports'])->name('admin.reports.project-wise');
    Route::get('/admin/reports/post-wise', [AdminDashboardController::class , 'postWiseReports'])->name('admin.reports.post-wise');

    // Export routes
    Route::get('/admin/export/pdf/{type}', [AdminDashboardController::class , 'exportPdf'])->name('admin.export.pdf');
    Route::get('/admin/export/excel/{type}', [AdminDashboardController::class , 'exportExcel'])->name('admin.export.excel');

    // AJAX routes for charts
    Route::get('/admin/chart-data', [AdminDashboardController::class , 'getChartData'])->name('admin.chart-data');

    // AJAX routes for project data
    Route::get('/admin/project-status-data', [AdminDashboardController::class , 'getProjectStatusData'])->name('admin.project-status-data');
    Route::get('/admin/get-location-filters', [AdminDashboardController::class , 'getLocationFilters'])->name('admin.get-location-filters');
    Route::get('/admin/get-cities-by-state', [AdminDashboardController::class , 'getCitiesByState'])->name('admin.get-cities-by-state');
    Route::get('/admin/project-details/{projectNo}', [AdminDashboardController::class , 'getProjectDetails'])->name('admin.project-details');
    Route::get('/admin/project-quotations-invoices/{projectNo}', [AdminDashboardController::class , 'getProjectQuotationsAndInvoices'])->name('admin.project-quotations-invoices');
    Route::get('/admin/project-dc-details/{projectNo}', [AdminDashboardController::class , 'getProjectDcDetails'])->name('admin.project-dc-details');
    Route::get('/admin/summary-details', [AdminDashboardController::class , 'getSummaryDetails'])->name('admin.summary-details');
    Route::get('/admin/purchase-invoice-details', [AdminDashboardController::class , 'getPurchaseInvoiceDetails'])->name('admin.purchase-invoice-details');
    Route::get('/admin/post-wise-purchase-consumption', [AdminDashboardController::class , 'getPostWisePurchaseAndConsumption'])->name('admin.post-wise-purchase-consumption');
    Route::get('/admin/post-holder-details', [AdminDashboardController::class , 'getPostHolderDetails'])->name('admin.post-holder-details');
    Route::get('/admin/debug-project-data', [AdminDashboardController::class , 'debugProjectData'])->name('admin.debug-project-data');
});

require __DIR__ . '/auth.php';
