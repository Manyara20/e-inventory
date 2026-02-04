<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\AdditionalField;
use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Make;
use App\Models\assign;
use App\Models\AssignHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Log;

class ReportsController extends Controller
{
    //
    public function __construct()
    {
        // Middleware for managing user permissions
        $this->middleware('permission:product-report-filter', ['only' => ['filterProducts', 'productavailable']]);
        $this->middleware('permission:product-History', ['only' => ['getAssignHistory', 'show']]);
    }
    public function index()
    {
        return view('reportpanel/AssignHistoryreports/index');
    }
    public function getAssignHistory(Request $request)
    {
        if ($request->ajax()) {
            $data = AssignHistory::with(['user', 'product', 'assign'])
                ->join('products', 'Assign_History.product_id', '=', 'products.product_id')
                ->select('Assign_History.*', 'products.model as product_name','products.serial_No as Serial')
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('product_name', function ($row) {
                    return $row->product_name;
                })
                ->addColumn('department_name', function ($row) {
                    return $row->department_name ? $row->department_name : '<span class="badge bg-success">Doesn\'t have department</span>';
                })
                ->addColumn('section_name', function ($row) {
                    return $row->section_name ? $row->section_name : '<span class="badge bg-warning">Doesn\'t have section</span>';
                })
                ->addColumn('unit_name', function ($row) {
                    return $row->unit_name ? $row->unit_name : '<span class="badge bg-danger">Doesn\'t have unit</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="'.route('assign-history.show', $row->product_id).'" class="edit btn btn-primary btn-sm">View</a>';
                    return $btn;
                })
                ->rawColumns(['department_name', 'section_name', 'unit_name', 'action'])
                ->make(true);
        }
    }
    public function show(Request $request, $product_id)
    {
        //product details here
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->leftJoin('users', 'products.user_id', '=', 'users.id')
            //->leftJoin('additional_fields_data', 'products.product_id', '=', 'additional_fields_data.product_id')
            ->leftJoin('additional_fields_data', 'products.product_id', '=', 'additional_fields_data.product_id') // Join the additional_fields_data table
            ->select(
                'products.product_id',
                'products.model as product_name',
                'products.condition_status as condition',
                'products.purchase_date as Accuquired',
                'products.serial_No	 as Serial',
                'products.price as Buying_price',
                'categories.category_name',
                'users.name as user_name',
                'makes.make_name',
                'additional_fields_data.data' // Select the JSON data
            )
            ->where('products.product_id', $product_id) 
            ->first();
            //dd($products);

        // Fetch Assign History from assignhistory table for the specific product
        $assignHistory = DB::table('Assign_History')
            ->leftJoin('products', 'Assign_History.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->leftJoin('users', 'Assign_History.user_id', '=', 'users.id')
            ->select(
                'Assign_History.*',
                'users.name as user_name',
                'products.model as product_name',
                'categories.category_name as category_name',
                'makes.make_name as make_name',
                'Assign_History.KFS_number',
                'Assign_History.conservancy',
                'Assign_History.county',
                'Assign_History.directorate_name',
                'Assign_History.department_name',
                'Assign_History.section_name',
                'Assign_History.unit_name'
            )
            ->where('Assign_History.product_id', $product_id)  // Filter by product_id
            ->orderBy('Assign_History.assign_date', 'desc')  // Order by assign date in descending order
            ->get();
        // Fetch Current Users from assign table
        $productAssigncurrent = DB::table('Assign')
            ->join('products', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->leftJoin('users', 'Assign.user_id', '=', 'users.id') // Join users table for current user information
            ->select(
                'Assign.*',
                'products.model as product_name',
                'categories.category_name as category_name',
                'makes.make_name as make_name',
                'users.name as current_user', // Select the name of the current user
                DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location"),
                'Assign.status as current_status',
                'Assign.assign_date as Product_assign_date'
            )
            ->where('Assign.product_id', $product_id)
            ->get();
    
        return view('reportpanel.AssignHistoryreports.show', compact('assignHistory', 'productAssigncurrent','products'))
        ->with('products', $products);
    }


    public function productavailable()
    {
        $statusdata = DB::table('Condition')
            ->groupBy('condition_name')
            ->where('delete_status','Available')
            ->get();
        return view('reportpanel/productsstock/index', compact('statusdata'));
    }
    
    public function filterProducts(Request $request)
    {
        $query = Products::select(
            'products.*',
            'categories.category_name as category_name',
            'makes.make_name as make_name',
            'models.model_name as model_name',
            DB::raw('COUNT(Assign.product_id) as assigned_count')
        )
        ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
        ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
        ->leftJoin('models', 'products.model', '=', 'models.model_name')
        ->leftJoin('Assign', 'products.product_id', '=', 'Assign.product_id')
        ->groupBy(
            'products.product_id',
            'categories.category_name',
            'makes.make_name',
            'models.model_name',
            'products.availability',
            'products.condition_status');
    
        if ($request->category_id) {
            $query->where('products.category_id', $request->category_id);
        }
        if ($request->make_id) {
            $query->where('products.make_id', $request->make_id);
        }
        if ($request->model_id) {
            $query->where('products.model', $request->model_id);
        }
        if ($request->start_date) {
            $query->whereDate('products.purchase_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('products.purchase_date', '<=', $request->end_date);
        }
        if ($request->condition_status) {
            $query->where('products.condition_status', $request->condition_status);
        }
        // Handle availability filter
        if ($request->availability) {
            switch ($request->availability) {
                case 'assigned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Assigned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'returned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Returned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'transferred':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Transfer" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'available':
                    $query->where('products.availability', '1');
                    break;
            }
        }
    
        // Handle date posted filter
        if ($request->date_posted) {
            switch ($request->date_posted) {
                case 'last_24_hours':
                    $query->where('products.created_at', '>=', now()->subDay());
                    break;
                case 'last_3_days':
                    $query->where('products.created_at', '>=', now()->subDays(3));
                    break;
                case 'last_7_days':
                    $query->where('products.created_at', '>=', now()->subDays(7));
                    break;
                case 'last_14_days':
                    $query->where('products.created_at', '>=', now()->subDays(14));
                    break;
                case 'since_last_visit':
                    if (auth()->check()) {
                        $lastVisit = auth()->user()->last_visit_at;
                        $query->where('products.created_at', '>=', $lastVisit);
                    }
                    break;
            }
        }
        $products = $query->get();
        
    
        // Use DataTables to generate the correct response format
        return DataTables::of($query)
            ->addIndexColumn()
            ->orderColumn('model', 'products.model $1') // Replace 'name' with the correct column
            ->orderColumn('serial_No', 'products.serial_No $1')
            ->orderColumn('price', 'products.price $1')
            ->orderColumn('Supplier_name', 'products.Supplier_name $1')
            ->make(true);
    }
    public function userproductavailable()
    {
        $statusdata = DB::table('Condition')
            ->groupBy('condition_name')
            ->where('delete_status','Available')
            ->get();
        return view('reportpanel/userassignproduct/index', compact('statusdata'));
    }
    public function userfilterProducts(Request $request)
    {
        $query = DB::table('products')
        ->leftJoin('Assign', 'products.product_id', '=', 'Assign.product_id') // Ensure correct foreign key
        ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
        ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
        ->leftJoin('models', 'products.model', '=', 'models.model_name')
        ->whereNotNull('Assign.product_id') // Ensures only assigned products
        ->where('Assign.delete_status','Available')
        ->groupBy(
            'products.product_id',
            'categories.category_name',
            'makes.make_name',
            'models.model_name',
            'products.availability',
            'Assign.KFS_number',
            'Assign.assign_date',
            'Assign.staff_name',
            'products.condition_status'
        )
        ->select(
            'products.*',
            'categories.category_name as category_name',
            'makes.make_name as make_name',
            'models.model_name as model_name',
            'Assign.KFS_number as KFS_number',
            'Assign.assign_date as assign_date',
            'Assign.staff_name as staff_name',
            DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location"),
            DB::raw('COUNT(Assign.product_id) as assigned_count')
        );



        // Apply search filter
        if ($request->search_query) {
            $search = $request->search_query;
            $query->where(function ($q) use ($search) {
                $q->where('models.model_name', 'like', "%{$search}%")
                    ->orWhere('products.serial_No', 'like', "%{$search}%")
                    ->orWhere('Assign.KFS_number', 'like', "%{$search}%")
                    ->orWhere('Assign.staff_name', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->category_id) {
            $query->where('products.category_id', $request->category_id);
        }
        if ($request->make_id) {
            $query->where('products.make_id', $request->make_id);
        }
        if ($request->model_id) {
            $query->where('products.model_id', $request->model_id);
        }
        if ($request->start_date) {
            $query->whereDate('Assign.assign_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('Assign.assign_date', '<=', $request->end_date);
        }
        if ($request->condition_status) {
            $query->where('products.condition_status', $request->condition_status);
        }

        // Handle availability filter
        if ($request->availability) {
            switch ($request->availability) {
                case 'assigned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Assigned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'returned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Returned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'transferred':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Transfer" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'available':
                    $query->where('products.availability', '1');
                    break;
            }
        }

        // Handle date posted filter
        if ($request->date_posted) {
            switch ($request->date_posted) {
                case 'last_24_hours':
                    $query->where('products.created_at', '>=', now()->subDay());
                    break;
                case 'last_3_days':
                    $query->where('products.created_at', '>=', now()->subDays(3));
                    break;
                case 'last_7_days':
                    $query->where('products.created_at', '>=', now()->subDays(7));
                    break;
                case 'last_14_days':
                    $query->where('products.created_at', '>=', now()->subDays(14));
                    break;
                case 'since_last_visit':
                    if (auth()->check()) {
                        $lastVisit = auth()->user()->last_visit_at;
                        $query->where('products.created_at', '>=', $lastVisit);
                    }
                    break;
            }
        }

        $products = $query->get();

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('assign_date', function ($row) {
                return Carbon::parse($row->assign_date)->format('d-M-Y'); // Format e.g., 28-Feb-2025
            })
            ->orderColumn('model', 'products.model $1')
            ->orderColumn('serial_No', 'products.serial_No $1')
            ->orderColumn('price', 'products.price $1')
            ->orderColumn('KFS_number', 'Assign.KFS_number $1')
            ->make(true);
    }

    public function old2userfilterProducts(Request $request)
    {
        $query = Products::select(
            'products.*',
            'categories.category_name as category_name',
            'makes.make_name as make_name',
            'models.model_name as model_name',
            'Assign.KFS_number as KFS_number',
            'Assign.assign_date as assign_date',
            'Assign.staff_name as staff_name',
            DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location"),
            DB::raw('COUNT(Assign.product_id) as assigned_count')
        )
        ->leftJoin('Assign', 'products.product_id', '=', 'Assign.product_id') // INNER JOIN ensures only assigned products
        ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
        ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
        ->leftJoin('models', 'products.model', '=', 'models.model_name')
        ->whereNotNull('Assign.product_id') // Ensures only assigned products
        ->groupBy(
            'products.product_id',
            'categories.category_name',
            'makes.make_name',
            'models.model_name',
            'products.availability',
            'Assign.KFS_number',
            'products.condition_status'
        );

        if ($request->category_id) {
            $query->where('products.category_id', $request->category_id);
        }
        if ($request->make_id) {
            $query->where('products.make_id', $request->make_id);
        }
        if ($request->model_id) {
            $query->where('products.model', $request->model_id);
        }
        if ($request->start_date) {
            $query->whereDate('Assign.assign_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('Assign.assign_date', '<=', $request->end_date);
        }
        if ($request->condition_status) {
            $query->where('products.condition_status', $request->condition_status);
        }

        // Handle availability filter
        if ($request->availability) {
            switch ($request->availability) {
                case 'assigned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Assigned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'returned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Returned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'transferred':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Transfer" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'available':
                    $query->where('products.availability', '1');
                    break;
            }
        }

        // Handle date posted filter
        if ($request->date_posted) {
            switch ($request->date_posted) {
                case 'last_24_hours':
                    $query->where('products.created_at', '>=', now()->subDay());
                    break;
                case 'last_3_days':
                    $query->where('products.created_at', '>=', now()->subDays(3));
                    break;
                case 'last_7_days':
                    $query->where('products.created_at', '>=', now()->subDays(7));
                    break;
                case 'last_14_days':
                    $query->where('products.created_at', '>=', now()->subDays(14));
                    break;
                case 'since_last_visit':
                    if (auth()->check()) {
                        $lastVisit = auth()->user()->last_visit_at;
                        $query->where('products.created_at', '>=', $lastVisit);
                    }
                    break;
            }
        }

        $products = $query->get();

        return DataTables::of($query)
            ->addIndexColumn()
            ->orderColumn('model', 'products.model $1')
            ->orderColumn('serial_No', 'products.serial_No $1')
            ->orderColumn('price', 'products.price $1')
            ->orderColumn('Supplier_name', 'products.Supplier_name $1')
            ->make(true);
    }

    public function olduserfilterProducts(Request $request)
    {
        $query = Products::select(
            'products.*',
            'categories.category_name as category_name',
            'makes.make_name as make_name',
            'models.model_name as model_name',
            'Assign.KFS_number as KFS_number',
            'Assign.assign_date as assign_date',
            'Assign.staff_name as staff_name',
            DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location"),
            DB::raw('COUNT(Assign.product_id) as assigned_count')
        )
        ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
        ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
        ->leftJoin('models', 'products.model', '=', 'models.model_name')
        ->leftJoin('Assign', 'products.product_id', '=', 'Assign.product_id')
        ->groupBy(
            'products.product_id',
            'categories.category_name',
            'makes.make_name',
            'models.model_name',
            'products.availability',
            'Assign.KFS_number',
            'products.condition_status');
    
        if ($request->category_id) {
            $query->where('products.category_id', $request->category_id);
        }
        if ($request->make_id) {
            $query->where('products.make_id', $request->make_id);
        }
        if ($request->model_id) {
            $query->where('products.model', $request->model_id);
        }
        if ($request->start_date) {
            $query->whereDate('Assign.assign_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('Assign.assign_date', '<=', $request->end_date);
        }
        if ($request->condition_status) {
            $query->where('products.condition_status', $request->condition_status);
        }
        // Handle availability filter
        if ($request->availability) {
            switch ($request->availability) {
                case 'assigned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Assigned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'returned':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Returned" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'transferred':
                    $query->where('products.availability', '0');
                    $query->havingRaw('COUNT(Assign.product_id) > 0 AND SUM(CASE WHEN Assign.status = "Transfer" THEN 1 ELSE 0 END) > 0');
                    break;
                case 'available':
                    $query->where('products.availability', '1');
                    break;
            }
        }
    
        // Handle date posted filter
        if ($request->date_posted) {
            switch ($request->date_posted) {
                case 'last_24_hours':
                    $query->where('products.created_at', '>=', now()->subDay());
                    break;
                case 'last_3_days':
                    $query->where('products.created_at', '>=', now()->subDays(3));
                    break;
                case 'last_7_days':
                    $query->where('products.created_at', '>=', now()->subDays(7));
                    break;
                case 'last_14_days':
                    $query->where('products.created_at', '>=', now()->subDays(14));
                    break;
                case 'since_last_visit':
                    if (auth()->check()) {
                        $lastVisit = auth()->user()->last_visit_at;
                        $query->where('products.created_at', '>=', $lastVisit);
                    }
                    break;
            }
        }
        $products = $query->get();
        
    
        // Use DataTables to generate the correct response format
        return DataTables::of($query)
            ->addIndexColumn()
            ->orderColumn('model', 'products.model $1') // Replace 'name' with the correct column
            ->orderColumn('serial_No', 'products.serial_No $1')
            ->orderColumn('price', 'products.price $1')
            ->orderColumn('Supplier_name', 'products.Supplier_name $1')
            ->make(true);
    }


}
