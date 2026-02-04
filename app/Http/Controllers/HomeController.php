<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\products;
use App\Models\AdditionalField;
use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Make;
use App\Models\AdditionalFieldsData;
use App\Models\assign;
use App\Models\AssignHistory;
use App\Models\ReturnHistory;
use App\Models\regions;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categories = Category::select('categories.*') // Select categories fields
            ->join('models', 'categories.category_id', '=', 'models.category_id') // Join with device models
            ->join('makes', 'models.make_id', '=', 'makes.make_id') // Join with makes
            ->join('products', 'models.model_name', '=', 'products.model') // Join with products
            ->where('categories.delete_status', 'Available') // Adjust this as necessary
            ->get();


        // Prepare data for chart
        // $data = [];
        // foreach ($categories as $category) {
        //     $makes = $category->makes ?? []; // Fallback to empty array
        //     foreach ($makes as $make) {
        //         $models = $make->models ?? []; // Fallback to empty array
        //         foreach ($models as $model) {
        //             $productCount = $model->products()->count(); // Use a query to count products
        //             $data[] = [
        //                 'category' => $category->category_name,
        //                 'make' => $make->make_name,
        //                 'model' => $model->model_name,
        //                 'count' => $productCount,
        //             ];
        //         }
        //     }
        // }
        $categories = Category::with(['DeviceModel.make' => function ($query) {
            $query->withCount('products');
        }])->get();
        
        $data = [];
        foreach ($categories as $category) {
            foreach ($category->DeviceModel as $model) { // Updated to DeviceModel
                $make = $model->make; // Accessing related make
                $data[] = [
                    'category' => $category->category_name,
                    'make'     => $make->make_name ?? 'N/A',
                    'model'    => $model->model_name,
                    'count'    => $model->products_count ?? 0, // Using withCount
                ];
            }
        }
        
        
        // Fetch total products
        $totalProducts = products::count();

        // Fetch total users (example)
        $totalUsers = User::count();

        // Fetch products in stock
        $inStock = products::where('availability', 1)->count();

        // Fetch assigned products
        $assignedProducts = Assign::count();

        // Fetch recent assignments
        $recentAssignments = Assign::with('products')->orderBy('assign_date', 'desc')->take(5)->get();

        // Fetch product categories data for chart
        $categoryData = products::selectRaw('count(*) as count, category_id')
            ->groupBy('category_id')
            ->pluck('count');
        $categoryLabels = products::select('category_id')
            ->distinct()
            ->pluck('category_id');
        // Fetch table data
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.category_id') // Join the category table
            //->join('models', 'categories.category_id', '=', 'models.category_id')
            ->join('makes', 'products.make_id', '=', 'makes.make_id') // Join the make table
            ->leftJoin('Assign', 'products.product_id', '=', 'Assign.product_id') // Optionally join the assigns table if necessary
            ->select(
                'products.*',
                'categories.category_name',
                'makes.make_name',
                //'models.model_name',
                'Assign.status as assign_status' // Select any additional fields from the assigns table if needed
            )
            ->get();
        //$products = Products::with(['category', 'make', 'assigns'])->get();
        //$products = Products::with(['category', 'make'])->get();

        // Example sales data
        $salesMonths = ['January', 'February', 'March', 'April', 'May', 'June'];
        $salesData = [1200, 1500, 1100, 1400, 1600, 1300];

        return view('home', compact(
            'totalProducts',
            'totalUsers',
            'inStock',
            'assignedProducts',
            'recentAssignments',
            'categoryData',
            'categoryLabels',
            'salesMonths',
            'products',
            'data',
            'salesData'
        ));
    }
    public function oldindex()
    {
        // Fetch analysis data for charts
        $productsByCategory = Products::selectRaw('category_id, COUNT(*) as count')
            ->groupBy('category_id')
            ->get();
        $availabilityData = Products::selectRaw('availability, COUNT(*) as count')
            ->groupBy('availability')
            ->get();

        // Fetch table data
        $products = Products::with(['category', 'make'])->get();
        
        return view('home', compact('productsByCategory', 'availabilityData', 'products'));
    }
}
