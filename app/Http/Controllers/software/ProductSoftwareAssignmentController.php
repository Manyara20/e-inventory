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
use App\Models\ProductSoftwareAssignment;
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

class ProductSoftwareAssignmentController extends Controller
{
    //
    public function index()
    {
        $softwareProducts = DB::table('software_products')
            ->groupBy('software_name')
            ->where('delete_status','Available')
            ->get();
        $products = DB::table('products')
            ->groupBy('product_id')
            //->where('delete_status','Available')
            ->get();
    
        return view('inventory.software_products.softwareassign.index', compact('softwareProducts','products'));
    }
    public function getSoftwareList(Request $request)
    {
        try {
            $data = DB::table('product_software_assignments as psa')
                ->join('products as p', 'psa.product_id', '=', 'p.product_id')
                ->join('software_products as sp', 'psa.software_products_id', '=', 'sp.software_products_id')
                //->where('psa.status', '!=', 'Deleted')
                ->orderBy('psa.assign_softwareproduct_id', 'DESC')
                ->select(
                    'psa.assign_softwareproduct_id',
                    'psa.software_products_id',
                    'p.model as product_name',
                    'psa.product_serial_no',
                    'sp.software_name',
                    'psa.license_key',
                    'psa.assigned_by',
                    'psa.assigned_date',
                    'psa.remarks',
                    'psa.status',
                    'sp.expiry_date'
                )
                ->get();
                // Sort to bring expired/near-expiry to top
                $sortedData = $data->sortBy(function ($item) {
                    if (is_null($item->expiry_date)) {
                        return 3; // Least priority
                    }
                    $exp = strtotime($item->expiry_date);
                    if ($exp < time()) return 0; // Expired
                    if ($exp <= strtotime("+7 days")) return 1; // Near expiry
                    return 2; // Future
                });
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('assigned_date', function ($row) {
                    return $row->assigned_date ? date('Y-m-d', strtotime($row->assigned_date)) : '—';
                })
                ->addColumn('expiration_status', function ($row) {
                    if (is_null($row->expiry_date)) {
                        return '<span class="badge badge-success">Lifetime</span>';
                    }
    
                    $exp = strtotime($row->expiry_date);
                    $now = time();
    
                    if ($exp < $now) {
                        return '<span class="badge badge-danger">Expired</span>';
                    } elseif ($exp <= strtotime("+7 days", $now)) {
                        return '<span class="badge badge-warning">Expiring Soon</span>';
                    }
    
                    return '<span class="badge badge-secondary">' . date('Y-m-d', $exp) . '</span>';
                })
                // ->addColumn('highlight_expiry', function ($row) {
                //     return ($row->expiry_date && strtotime($row->expiry_date) <= strtotime("+7 days")) ? 'danger' : '';
                // })
                // ->addColumn('actions', function ($row) {
                //     return '<div class="btn-group">
                //                 <button class="btn btn-sm btn-primary" data-id="' . $row->assign_softwareproduct_id . '" id="editAssignedSoftwareBtn"><i class="fa-solid fa-pen"></i>Update</button>
                                
                //                 <button class="btn btn-sm btn-danger" data-id="' . $row->assign_softwareproduct_id . '" data-software-id="' . $row->software_products_id .'" id="unassignSoftwareBtn">
                //                     <i class="fa-solid fa-ban"></i> Re-Assign
                //                 </button>
                //                 <button class="btn btn-success btn-sm" data-id="' . $row->assign_softwareproduct_id . '"  data-software-id="' . $row->software_products_id .'" id="assignSoftwareBtn">
                //                    <i class="fa-solid fa-check"></i> Re-Assign Assign
                //                 </button>

                //             </div>';
                // })
                ->addColumn('actions', function ($row) {
                    $buttons = '<div class="btn-group">';
                
                    // Update button (always shown)
                    $buttons .= '<button class="btn btn-sm btn-primary" data-id="' . $row->assign_softwareproduct_id . '" id="editAssignedSoftwareBtn">
                                    <i class="fa-solid fa-pen"></i> Update
                                 </button>';
                
                    // Show Unassign button only if currently assigned
                    if ($row->status === 'assigned') {
                        $buttons .= '<button class="btn btn-sm btn-danger" data-id="' . $row->assign_softwareproduct_id . '" data-software-id="' . $row->software_products_id .'" id="unassignSoftwareBtn">
                                        <i class="fa-solid fa-ban"></i> Unassign
                                     </button>';
                    }
                
                    // Show Assign button only if currently unassigned
                    if ($row->status === 'unassigned') {
                        $buttons .= '<button class="btn btn-success btn-sm" data-id="' . $row->assign_softwareproduct_id . '" data-software-id="' . $row->software_products_id .'" id="assignSoftwareBtn">
                                        <i class="fa-solid fa-check"></i> Re-Assign
                                     </button>';
                    }
                
                    $buttons .= '</div>';
                
                    return $buttons;
                })
                
                ->rawColumns(['expiration_status', 'actions'])
                ->make(true);

        } catch (\Exception $e) {
            Log::error('Assigned Software List Error: ' . $e->getMessage());
            return response()->json(['error' => 'Something went wrong. Please check logs.'], 500);
        }
    }

    //add assign software to product
    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'software_products_id' => 'required|exists:software_products,software_products_id',
            'product_id' => 'required|exists:products,product_id',
            'assigned_date' => 'required|date',
            'assignment_notes' => 'nullable|string',
            'remarks' => 'required|string',
        ], [
            'software_products_id.required' => 'Please select a software product.',
            'software_products_id.exists' => 'The selected software product does not exist.',
            'product_id.required' => 'Please select a product.',
            'product_id.exists' => 'The selected product does not exist.',
            'remarks.required' => 'Please enter the remarks.',
        ]);

        //dd($request->software_products_id); 


        // Return validation errors
        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        }

        // Retrieve software product details
        $software = SoftwareProduct::find($request->software_products_id);
        // Check if the software exists
        if (!$software) {
            return response()->json([
                'code' => 0,
                'msg' => 'Selected software product does not exist.',
            ]);
        }
        
        // Validate the software expiry date
        try {
            $expiryDate = Carbon::parse($software->expiry_date)->startOfDay();
        } catch (\Exception $e) {
            return response()->json([
                'code' => 0,
                'msg' => 'Invalid expiry date format.',
            ]);
        }

        // Check if the software license is expired or expiring in 7 days or less
        // Check if the software license is perpetual
        $isPerpetual = strtolower($software->license_type) === 'perpetual';

        // Only check expiry date if not perpetual
        if (!$isPerpetual) {
            try {
                $expiryDate = Carbon::parse($software->expiry_date)->startOfDay();
            } catch (\Exception $e) {
                return response()->json([
                    'code' => 0,
                    'msg' => 'Invalid expiry date format for this software.',
                ]);
            }

            $today = Carbon::today()->startOfDay();
            $daysUntilExpiry = $today->diffInDays($expiryDate, false);

            if ($daysUntilExpiry < 0) {
                return response()->json([
                    'code' => 0,
                    'msg' => 'This software license has already expired and cannot be assigned.',
                ]);
            }

            if ($daysUntilExpiry <= 7) {
                return response()->json([
                    'code' => 0,
                    'msg' => "This software license is about to expire in {$daysUntilExpiry} day(s) and cannot be assigned.",
                ]);
            }
        }


        // Prevent assigning the same software to the same product multiple times
        $alreadyAssigned = ProductSoftwareAssignment::where('software_products_id', $request->software_products_id)
            ->where('product_id', $request->product_id)
            ->where('status', 'LIKE', 'assigned%')
            ->first();

        if ($alreadyAssigned) {
            return response()->json([
                'code' => 0,
                'msg' => 'This software is already assigned to this product.',
            ]);
        }

        // Check if there are available licenses
        $assignedCount = ProductSoftwareAssignment::where('software_products_id', $software->software_products_id)
            ->where('status', 'LIKE', 'assigned%')
            ->count();

        if ($software->num_licenses <= 0) {
            return response()->json([
                'code' => 0,
                'msg' => 'Not enough licenses. All have been assigned.'
            ]);
        }
            

        // Retrieve product details
        $product = products::findOrFail($request->product_id);

        // Handle reactivation of previously unassigned software
        $existingAssignment = ProductSoftwareAssignment::where('software_products_id', $request->software_products_id)
            ->where('product_id', $request->product_id)
            ->where('status', 'LIKE', 'unassigned%')
            ->first();

        if ($existingAssignment) {
            $existingAssignment->product_serial_no = $product->product_serial_no;
            $existingAssignment->assigned_by = Auth::user()->name . ' ' . Auth::user()->last_name;
            $existingAssignment->license_key = $software->license_key;
            $existingAssignment->assigned_date = $request->assigned_date;
            $existingAssignment->remarks = $request->remarks;
            $existingAssignment->status = 'assigned';
            $existingAssignment->user_id = Auth::id();

            // $query = $existingAssignment->save();

            // if ($query) {
            //     $software->decrement('num_licenses');
            // }

            // return $query
            //     ? response()->json(['code' => 1, 'msg' => 'Software assignment has been reactivated successfully.'])
            //     : response()->json(['code' => 0, 'msg' => 'Something went wrong while reactivating the assignment.']);
            try {
                $query = $existingAssignment->save();
            
                if ($query) {
                    $software->decrement('num_licenses');
                }
            
                return response()->json([
                    'code' => 1,
                    'msg' => 'Software assignment has been reactivated successfully.'
                ]);
            } catch (\Illuminate\Database\QueryException $e) {
                return response()->json([
                    'code' => 0,
                    'msg' => 'Database error during reactivation: ' . $e->getMessage()
                ]);
            }
            
        }

        // Handle new software assignment
        $assign = new ProductSoftwareAssignment();
        $assign->software_products_id = $request->software_products_id;
        $assign->product_id = $request->product_id;
        $assign->product_serial_no = $product->serial_No;
        $assign->license_key = $software->license_key;
        $assign->assigned_by = Auth::user()->name . ' ' . Auth::user()->last_name;
        $assign->assigned_date = $request->assigned_date;
        $assign->remarks = $request->remarks;
        $assign->status = 'assigned';
        $assign->user_id = Auth::id();

        // $query = $assign->save();

        // if ($query) {
        //     $software->decrement('num_licenses');
        // }

        // return $query
        //     ? response()->json(['code' => 1, 'msg' => 'Software has been successfully assigned.'])
        //     : response()->json(['code' => 0, 'msg' => 'Something went wrong while assigning software.']);
        try {
            $query = $assign->save();
        
            if ($query) {
                $software->decrement('num_licenses');
            }
        
            return response()->json([
                'code' => 1,
                'msg' => 'Software has been successfully assigned.'
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'code' => 0,
                'msg' => 'Database error: ' . $e->getMessage()
            ]);
        }
        
    }
    //update 
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'assign_softwareproduct_id' => 'required|exists:product_software_assignments,assign_softwareproduct_id',
            'software_products_id' => 'required|exists:software_products,software_products_id',
            'product_id' => 'required|exists:products,product_id',
            'assigned_date' => 'required|date',
            'remarks' => 'required|string',
        ], [
            'software_products_id.required' => 'Please select a software product.',
            'software_products_id.exists' => 'The selected software product does not exist.',
            'product_id.required' => 'Please select a product.',
            'product_id.exists' => 'The selected product does not exist.',
            'remarks.required' => 'Please enter the remarks.',
        ]);

        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        }

        $assignment = ProductSoftwareAssignment::find($request->assign_softwareproduct_id);
        if (!$assignment) {
            return response()->json(['code' => 0, 'msg' => 'Assignment not found.']);
        }

        $oldSoftwareId = $assignment->software_products_id;
        $newSoftwareId = $request->software_products_id;

        $oldSoftware = SoftwareProduct::find($oldSoftwareId);
        $newSoftware = SoftwareProduct::find($newSoftwareId);
        if (!$newSoftware) {
            return response()->json(['code' => 0, 'msg' => 'New software product not found.']);
        }

        $isChanged = $oldSoftwareId != $newSoftwareId;

        // If software product has changed, return license to old and check availability on new
        if ($isChanged) {
            // Return the license to old software
            $oldSoftware->increment('num_licenses');

            // Check new software license availability
            if ($newSoftware->num_licenses <= 0) {
                return response()->json([
                    'code' => 0,
                    'msg' => 'Not enough licenses for the selected software. All have been assigned.'
                ]);
            }

            // Check expiry for new software if not perpetual
            $isPerpetual = strtolower($newSoftware->license_type) === 'perpetual';
            if (!$isPerpetual) {
                try {
                    $expiryDate = Carbon::parse($newSoftware->expiry_date)->startOfDay();
                } catch (\Exception $e) {
                    return response()->json([
                        'code' => 0,
                        'msg' => 'Invalid expiry date format for new software.'
                    ]);
                }

                $today = Carbon::today()->startOfDay();
                $daysUntilExpiry = $today->diffInDays($expiryDate, false);

                if ($daysUntilExpiry < 0) {
                    return response()->json([
                        'code' => 0,
                        'msg' => 'The new software license has already expired.'
                    ]);
                }

                if ($daysUntilExpiry <= 7) {
                    return response()->json([
                        'code' => 0,
                        'msg' => "The new software license will expire in {$daysUntilExpiry} day(s)."
                    ]);
                }
            }

            // Prevent assigning the same software to the same product again
            $alreadyAssigned = ProductSoftwareAssignment::where('software_products_id', $newSoftwareId)
                ->where('product_id', $request->product_id)
                ->where('status', 'LIKE', 'assigned%')
                ->where('assign_softwareproduct_id', '!=', $request->id)
                ->first();

            if ($alreadyAssigned) {
                return response()->json([
                    'code' => 0,
                    'msg' => 'This software is already assigned to this product.'
                ]);
            }

            $newSoftware->decrement('num_licenses');
        }

        // Update the assignment
        $product = products::findOrFail($request->product_id);

        $assignment->software_products_id = $newSoftwareId;
        $assignment->product_id = $request->product_id;
        $assignment->product_serial_no = $product->serial_No;
        $assignment->license_key = $newSoftware->license_key;
        $assignment->assigned_by = Auth::user()->name . ' ' . Auth::user()->last_name;
        $assignment->assigned_date = $request->assigned_date;
        $assignment->remarks = $request->remarks;
        $assignment->status = 'assigned';
        $assignment->user_id = Auth::id();

        try {
            $assignment->save();
            return response()->json(['code' => 1, 'msg' => 'Assignment updated successfully.']);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['code' => 0, 'msg' => 'Error updating: ' . $e->getMessage()]);
        }
    }


    // GET Assignment Software Product Details

    public function getAssignmentDetails(Request $request)
    {
        $assign_softwareproduct_id = $request->assign_softwareproduct_id;

        $assignment = ProductSoftwareAssignment::find($assign_softwareproduct_id);

        if (!$assignment) {
            return response()->json([
                'success' => false,
                'message' => 'Assignment not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'details' => $assignment
        ]);
    }

    //reassign only 
    public function assign(Request $request)
    {
        $request->validate([
            'assign_softwareproduct_id' => 'required|exists:product_software_assignments,assign_softwareproduct_id',
            'software_products_id' => 'required|exists:software_products,software_products_id',
        ]);


        //$software = ProductSoftwareAssignment::findOrFail($request->assign_softwareproduct_id);
    
        $software = SoftwareProduct::findOrFail($request->software_products_id);
    
        if ($software->num_licenses <= 0) {
            return response()->json([
                'code' => 0,
                'msg' => 'No available licenses to assign.'
            ]);
        }
    
        // Check for an existing unassigned record
        $assignment = ProductSoftwareAssignment::where('software_products_id', $request->software_products_id)
            ->where('assign_softwareproduct_id', $request->assign_softwareproduct_id)
            ->where('status', 'unassigned')
            ->first();
    
        if (!$assignment) {
            return response()->json([
                'code' => 0,
                'msg' => 'No unassigned record found for this product and software.'
            ]);
        }
    
        // Update the assignment to assigned
        $assignment->update([
            'status' => 'assigned',
            'assigned_date' => now(),
            'assigned_by' => Auth::user()->name . ' ' . Auth::user()->last_name,
            'remarks' => 'Reassigned by system on ' . now()->format('Y-m-d H:i:s'),
        ]);
    
        // Decrement available licenses
        $software->decrement('num_licenses');
    
        return response()->json([
            'code' => 1,
            'msg' => 'Software reassigned successfully.'
        ]);
    }
    
   //unassign only 
    public function unassign(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'assign_softwareproduct_id' => 'required|exists:product_software_assignments,assign_softwareproduct_id',
            'software_products_id' => 'required|exists:software_products,software_products_id',
        ]);
        
    
        // Fetch assignment
        $assignment = ProductSoftwareAssignment::find($request->assign_softwareproduct_id);
    
        // Check if assignment exists and is not already unassigned
        if (!$assignment || $assignment->status === 'unassigned') {
            return response()->json([
                'code' => 0,
                'msg' => 'Invalid request: assignment not found or already unassigned.'
            ]);
        }
    
        // Fetch software product
        $software = SoftwareProduct::find($request->software_products_id);
    
        // Safety check
        if (!$software) {
            return response()->json([
                'code' => 0,
                'msg' => 'Software product not found.'
            ]);
        }
    
        // Increment available licenses
        $software->increment('num_licenses');
    
        // Mark assignment as unassigned
        $assignment->update([
            'status' => 'unassigned',
            'remarks' => 'Unassigned by system on ' . now()->format('Y-m-d H:i:s'),
            'assigned_by' => Auth::user()->name . ' ' . Auth::user()->last_name, // Optional: track who unassigned it
            'assigned_date' => now(), // Optional: track when it was unassigned
        ]);
    
        return response()->json([
            'code' => 1,
            'msg' => 'Software unassigned successfully.'
        ]);
    }


            // $today = Carbon::today()->startOfDay();

        // try {
        //     $expiryDate = Carbon::parse($software->expiry_date)->startOfDay();
        // } catch (\Exception $e) {
        //     return response()->json([
        //         'code' => 0,
        //         'msg' => 'Invalid expiry date format for this software.',
        //     ]);
        // }

        // $daysUntilExpiry = $today->diffInDays($expiryDate, false);

        // if ($daysUntilExpiry < 0) {
        //     return response()->json([
        //         'code' => 0,
        //         'msg' => 'This software license has already expired and cannot be assigned.',
        //     ]);
        // }

        // if ($daysUntilExpiry <= 7) {
        //     return response()->json([
        //         'code' => 0,
        //         'msg' => "This software license is about to expire in {$daysUntilExpiry} day(s) and cannot be assigned.",
        //     ]);
        // }
    

    
}
