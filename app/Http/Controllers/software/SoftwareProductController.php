<?php

namespace App\Http\Controllers\software;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SoftwareProduct;
use App\Models\products;
use App\Models\AdditionalField;
use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Make;
use App\Models\AdditionalFieldsData;
use App\Models\Vendor;
use App\Models\SoftwareCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\StoreProductRequest;
use App\Models\FinancialYear;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SoftwareProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendorsdata = DB::table('vendors')
        ->groupBy('vendor_name')
        ->where('delete_status','Available')
        ->get();
        $softwarecategoriesdata = DB::table('software_categories')
        ->groupBy('category_name')
        ->where('delete_status','Available')
        ->get();
    
        return view('inventory.software_products.index', compact('vendorsdata','softwarecategoriesdata'));
    }
    // GET ALL Software Products
    public function getSoftwareList(Request $request)
    {
        $softwareData = SoftwareProduct::orderByRaw('
            CASE 
                WHEN expiry_date IS NOT NULL AND expiry_date <= CURDATE() + INTERVAL 7 DAY THEN 0 
                ELSE 1 
            END, software_products_id DESC
        ')
        ->where('delete_status', 'Available')
        ->get();
    
        return DataTables::of($softwareData)
            ->addIndexColumn()
            ->addColumn('actions', function ($row) {
                $buttons = '<div class="btn-group">
                                <button class="btn btn-sm btn-primary" data-id="' . $row['software_products_id'] . '" id="editSoftwareBtn">
                                    <i class="fas fa-edit"></i> Update
                                </button>
                                <button class="btn btn-sm btn-danger" data-id="' . $row['software_products_id'] . '" id="deleteSoftwareBtn">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>';
            
                // Check if the logged-in user is admin or has permission
                if (Auth::check() && (Auth::user()->hasRole('admin') || Auth::user()->can('update_licenses'))) {
                    $buttons .= '<button class="btn btn-sm btn-warning updateTotalLicensesBtn" data-id="' . $row['software_products_id'] . '">
                                    <i class="fas fa-cogs"></i> Update Total Licenses
                                </button>';
                }
            
                $buttons .= '</div>';
            
                return $buttons;
            })
            // ->addColumn('actions', function ($row) {
            //     return '<div class="btn-group">
            //                 <button class="btn btn-sm btn-primary" data-id="' . $row['software_products_id'] . '" id="editSoftwareBtn"><i class="fas fa-edit"></i>Update</button>
            //                 <button class="btn btn-sm btn-danger" data-id="' . $row['software_products_id'] . '" id="deleteSoftwareBtn"><i class="fas fa-trash-alt"></i>Delete</button>
            //             </div>';
            // })
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="software_checkbox" data-id="' . $row['software_products_id'] . '"><label></label>';
            })
            ->addColumn('highlight_expiry', function ($row) {
                $highlight = '';
                // Check if expiration is nearing (within 7 days)
                if ($row->expiry_date && strtotime($row->expiry_date) <= strtotime("+7 days")) {
                    $highlight = 'danger';  // Class name for danger (red)
                }
                return $highlight;
            })
            ->rawColumns(['actions', 'checkbox', 'highlight_expiry'])
            ->make(true);
    }


    /**
     * Store a newly created resource in storage.
     */
    // ADD NEW Software Product
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'software_name' => 'required|string',
            'version' => 'required|string',
            'license_type' => 'required|string',
            //'license_key'=>'nullable|unique:software_products',
            'license_key' => [
                'nullable',
                'string',
                Rule::unique('software_products')->where('delete_status', '!=', 'Removed') // Exclude deleted records
            ],
            //'license_key' => 'nullable|string',
            'num_licenses' => 'required|integer',
            'vendor' => 'required|string',
            'installation_date' => 'required|date',
            'category' => 'required|string',
            'compliance_info' => 'required|string',
            'expiry_date' => 'nullable|date',
            'renewal_date' => 'nullable|date',
        ], 
        [
            'num_licenses.required' => 'The number of licenses is required and must be an integer.',
            'num_licenses.integer' => 'The number of licenses must be a valid integer.',
        ]);

        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        }

        // Additional validation: if not perpetual, dates are required
        if (strtolower($request->license_type) !== 'perpetual') {
            $dateValidator = Validator::make($request->all(), [
                'expiry_date' => 'required|date',
                'renewal_date' => 'required|date',
            ]);

            if (!$dateValidator->passes()) {
                return response()->json(['code' => 0, 'error' => $dateValidator->errors()->toArray()]);
            }
        }

        // Ensure expiry_date is not equal to renewal_date
        if (
            $request->filled('expiry_date') &&
            $request->filled('renewal_date') &&
            $request->expiry_date === $request->renewal_date
        ) {
            return response()->json([
                'code' => 0,
                'error' => [
                    'expiry_date' => ['Expiration date and renewal date cannot be the same.'],
                    'renewal_date' => ['Expiration date and renewal date cannot be the same.'],
                ]
            ]);
        }
        if ($request->filled('expiry_date') && $request->filled('renewal_date')) {
            $expirationDate = new \Carbon\Carbon($request->expiry_date);
            $renewalDate = new \Carbon\Carbon($request->renewal_date);
        
            if ($renewalDate <= $expirationDate) {
                return response()->json([
                    'code' => 0,
                    'error' => [
                        'renewal_date' => ['Renewal date must be greater than expiration date.'],
                        'expiry_date' => ['Expiration date must be less than renewal date.'],
                    ]
                ]);
            }
        }


        // Check if a deleted record exists with the same license key
        $existingSoftware = SoftwareProduct::where('license_key', $request->license_key)
        ->where('delete_status', 'Removed')
        ->first();

        if ($existingSoftware) {
            // Reactivate the deleted software record
            $existingSoftware->delete_status = 'Available';
            $existingSoftware->software_name = $request->software_name;
            $existingSoftware->version = $request->version;
            $existingSoftware->license_type = $request->license_type;
            $existingSoftware->num_licenses = $request->num_licenses;
            $existingSoftware->total_licenses = $request->num_licenses; // 👈 Automatically captured
            $existingSoftware->vendor = $request->vendor;
            $existingSoftware->installation_date = $request->installation_date;
            $existingSoftware->category = $request->category;
            $existingSoftware->compliance_info = $request->compliance_info;
            $existingSoftware->expiry_date = $request->expiry_date;
            $existingSoftware->renewal_date = $request->renewal_date;
            $existingSoftware->user_id = Auth::user()->id;
            
            $query = $existingSoftware->save();

            return $query
                ? response()->json(['code' => 1, 'msg' => 'Software has been reactivated successfully'])
                : response()->json(['code' => 0, 'msg' => 'Something went wrong while reactivating the software']);
        }
        // If no deleted record, proceed to create a new one
        $software = new SoftwareProduct();
        $software->software_name = $request->software_name;
        $software->version = $request->version;
        $software->license_type = $request->license_type;
        $software->license_key = $request->license_key;
        $software->num_licenses = $request->num_licenses;
        $software->total_licenses = $request->num_licenses; // 👈 Automatically captured
        $software->vendor = $request->vendor;
        $software->installation_date = $request->installation_date;
        $software->category = $request->category;
        $software->compliance_info = $request->compliance_info;
        $software->expiry_date = $request->expiry_date;
        $software->renewal_date = $request->renewal_date;
        $software->user_id = Auth::user()->id;

        $query = $software->save();

        return $query
            ? response()->json(['code' => 1, 'msg' => 'New Software Product has been successfully saved'])
            : response()->json(['code' => 0, 'msg' => 'Something went wrong']);
    }



    /**
     * Display the specified resource.
     */
    public function show(string $software_products_id)
    {
        //
        return view('software_products.show', compact('softwareProduct'));
    }

    /**
     * Update the specified resource in storage.
     */

    // UPDATE Software Product Details
    public function update(Request $request)
    {
        $software_products_id = $request->sid;

        $validator = Validator::make($request->all(), [
            'software_name' => 'required|string',
            'version' => 'required|string',
            'license_type' => 'required|string',
            //'license_key' => 'nullable|string|unique:software_products,license_key,' . ($request->software_products_id ?? 'NULL'),
            'license_key' => 'nullable|string|unique:software_products,license_key,' . $software_products_id . ',software_products_id',
            //'license_key' => 'nullable|string',
            'num_licenses' => 'required|integer',
            'vendor' => 'required|string',
            'installation_date' => 'required|date',
            'category' => 'required|string',
            'compliance_info' => 'required|string',
            'expiry_date' => 'nullable|date',
            'renewal_date' => 'nullable|date',
        ], 
        [
            'num_licenses.required' => 'The number of licenses is required and must be an integer.',
            'num_licenses.integer' => 'The number of licenses must be a valid integer.',
        ]);

        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        }

        // Additional validation: if not perpetual, dates are required
        if (strtolower($request->license_type) !== 'perpetual') {
            $dateValidator = Validator::make($request->all(), [
                'expiry_date' => 'required|date',
                'renewal_date' => 'required|date',
            ]);

            if (!$dateValidator->passes()) {
                return response()->json(['code' => 0, 'error' => $dateValidator->errors()->toArray()]);
            }
        }
        if (
            $request->filled('expiry_date') &&
            $request->filled('renewal_date') &&
            $request->expiry_date === $request->renewal_date
        ) {
            return response()->json([
                'code' => 0,
                'error' => [
                    'expiry_date' => ['Expiration date and renewal date cannot be the same.'],
                    'renewal_date' => ['Expiration date and renewal date cannot be the same.'],
                ]
            ]);
        }
        
        if ($request->filled('expiry_date') && $request->filled('renewal_date')) {
            $expirationDate = new \Carbon\Carbon($request->expiry_date);
            $renewalDate = new \Carbon\Carbon($request->renewal_date);
        
            if ($renewalDate <= $expirationDate) {
                return response()->json([
                    'code' => 0,
                    'error' => [
                        'renewal_date' => ['Renewal date must be greater than expiration date.'],
                        'expiry_date' => ['Expiration date must be less than renewal date.'],
                    ]
                ]);
            }
        }

        // Ensure expiry_date is not equal to renewal_date
        if (
            $request->filled('expiry_date') &&
            $request->filled('renewal_date') &&
            $request->expiry_date === $request->renewal_date
        ) {
            return response()->json([
                'code' => 0,
                'error' => [
                    'expiry_date' => ['Expiration date and renewal date cannot be the same.'],
                    'renewal_date' => ['Expiration date and renewal date cannot be the same.'],
                ]
            ]);
        }

        $software = SoftwareProduct::find($software_products_id);

        if (!$software) {
            return response()->json(['code' => 0, 'msg' => 'Software product not found']);
        }


        // Ensure the new num_licenses does not exceed total_licenses
        if ($request->num_licenses > $software->total_licenses) {
            return response()->json([
                'code' => 0,
                'msg' => 'The number of available licenses cannot exceed the total number of licenses (' . $software->total_licenses . ').',
            ]);
        }

        $software->software_name = $request->software_name;
        $software->version = $request->version;
        $software->license_type = $request->license_type;
        $software->license_key = $request->license_key;
        $software->num_licenses = $request->num_licenses;
        //$software->total_licenses = $request->num_licenses; // ← Backend calculated
        $software->vendor = $request->vendor;
        $software->installation_date = $request->installation_date;
        $software->category = $request->category;
        $software->compliance_info = $request->compliance_info;
        $software->expiry_date = $request->expiry_date;
        $software->renewal_date = $request->renewal_date;
        $software->user_id = Auth::user()->id;

        $query = $software->save();

        return $query
            ? response()->json(['code' => 1, 'msg' => 'Software Product details have been successfully updated'])
            : response()->json(['code' => 0, 'msg' => 'Something went wrong']);
    }
    public function updateTotalLicenses(Request $request)
    {
        $validated = $request->validate([
            'software_products_id' => 'required|exists:software_products,software_products_id',
            'total_licenses' => 'required|integer|min:1', // this is the new desired total
        ]);

        $software = SoftwareProduct::findOrFail($validated['software_products_id']);

        $currentTotal = $software->total_licenses;
        $currentAvailable = $software->num_licenses;
        $assignedLicenses = $currentTotal - $currentAvailable;

        $newTotal = $validated['total_licenses'];

        // Prevent reducing total below assigned
        if ($newTotal < $assignedLicenses) {
            return response()->json([
                'code' => 0,
                'msg' => "You can't reduce total licenses below the assigned number ({$assignedLicenses}).",
            ], 422);
        }

        // Recalculate new available
        $newAvailable = $newTotal - $assignedLicenses;

        $software->total_licenses = $newTotal;
        $software->num_licenses = $newAvailable;
        $software->save();

        return response()->json([
            'code' => 1,
            'msg' => 'Licenses updated successfully.',
            'data' => [
                'total_licenses' => $software->total_licenses,
                'assigned_licenses' => $assignedLicenses,
                'available_licenses' => $software->num_licenses,
            ]
        ]);
    }

    public function oldtotalupdateTotalLicenses(Request $request)
    {
        $validated = $request->validate([
            'software_products_id' => 'required|exists:software_products,software_products_id',
            'total_licenses' => 'required|integer|min:1', // This is the number to add, not full total
        ]);
    
        $software = SoftwareProduct::findOrFail($validated['software_products_id']);
    
        // Current values
        $currentTotal = $software->total_licenses;
        $currentAvailable = $software->num_licenses;
        $assignedLicenses = $currentTotal - $currentAvailable;
    
        // New totals
        $newTotal = $currentTotal + $validated['total_licenses'];
        $newAvailable = $currentAvailable + $validated['total_licenses'];
    
        $software->total_licenses = $newTotal;
        $software->num_licenses = $newAvailable;
        $software->save();
    
        return response()->json([
            'code' => 1,
            'msg' => 'Licenses added successfully.',
            'data' => [
                'total_licenses' => $software->total_licenses,
                'assigned_licenses' => $assignedLicenses,
                'available_licenses' => $software->num_licenses,
            ]
        ]);
    }
    
    
    

    public function oldupdateTotalLicenses(Request $request)
    {
        $request->validate([
            'software_products_id' => 'required|exists:software_products,software_products_id',
            'total_licenses' => 'required|integer|min:1',
        ]);
    
        $software = SoftwareProduct::find($request->software_products_id);
    
        // Calculate assigned licenses
        $assignedLicenses = $software->total_licenses - $software->num_licenses;
    
        if ($request->total_licenses < $assignedLicenses) {
            return response()->json([
                'code' => 0,
                'msg' => 'Total licenses cannot be less than already assigned licenses (' . $assignedLicenses . ').'
            ]);
        }
    
        $software->total_licenses = $request->total_licenses;
        $software->num_licenses = $request->total_licenses - $assignedLicenses;
        $software->save();
    
        return response()->json(['code' => 1, 'msg' => 'Total licenses updated successfully.']);
    }


    /**
     * Get the details of a specific software product.
     */
        // GET Software Product Details
    public function getSoftwareDetails(Request $request)
    {
        $software_products_id = $request->software_products_id;
        $softwareDetails = SoftwareProduct::find($software_products_id);
        if (!$softwareDetails) {
            return response()->json([
                'success' => false,
                'message' => 'Software not found'
            ], 404);
        }
    
        return response()->json([
            'success' => true,
            'details' => $softwareDetails
        ]);
        //return response()->json(['details' => $softwareDetails]);
    }
    /**
    * Delete selected software products.
    */
    // DELETE Software Product
    public function deleteSoftware(Request $request)
    {
        $software_products_id = $request->software_products_id;
        $query = SoftwareProduct::findOrFail($software_products_id);
        $query->update(['delete_status' => 'Removed']);
        $query->save();

        if ($query) {
            return response()->json(['code' => 1, 'msg' => 'Software has been deleted from database']);
        } else {
            return response()->json(['code' => 0, 'msg' => 'Software not found.']);
        }
    }

    // DELETE Selected Software Products
    public function deleteSelectedSoftware(Request $request)
    {
        $software_products_ids = $request->software_products_ids;

        // Check if any records exist
        $count = SoftwareProduct::whereIn('software_products_id', $software_products_ids)->count();
    
        if ($count === 0) {
            return response()->json(['code' => 0, 'msg' => 'No matching software products found.']);
        }
    
        // Proceed to update
        SoftwareProduct::whereIn('software_products_id', $software_products_ids)
            ->update(['delete_status' => 'Removed']);
    
        return response()->json(['code' => 1, 'msg' => 'Selected Software Products have been deleted']);
    }


}
