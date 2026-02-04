<?php

namespace App\Http\Controllers\products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\AdditionalField;
use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Make;
use App\Models\AdditionalFieldsData;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\StoreProductRequest;
use App\Models\FinancialYear;



class ProductController extends Controller
{
    //
    public function __construct()
    {
        // Middleware for managing user permissions
        $this->middleware('permission:product-list|product-view|product-create|product-edit|product-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:product-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product-delete', ['only' => ['destroy']]);
        $this->middleware('permission:product-view', ['only' => ['show']]);
        $this->middleware('permission:product-Condition', ['only' => ['updateCondition']]);
        //$this->middleware(['financial.year']);
        // $this->middleware('permission:product-Deactivate', ['only' => ['deactivate']]);
        // $this->middleware('permission:user-active and deactivate', ['only' => ['toggleStatus']]);
    }
    public function index()
    {
        $data = Products::select(
                'products.*',
                'categories.category_name',
                'makes.make_name',
                DB::raw("
                        CASE
                            WHEN products.condition_status IN ('Damaged', 'Under Repair', 'End of Life', 'End of Support') THEN 0
                            ELSE products.availability
                        END as availability
                    ")
                )
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            //->where('products.user_id', Auth::id())
            ->orderBy('products.product_id', 'DESC')
            ->get();
        $statusdata = DB::table('Condition')
            ->groupBy('condition_name')
            ->where('delete_status','Available')
            ->get();

        return view('inventory.products.index', compact('data'))
            ->with('statusdata', $statusdata)
            ->with('data', $data);
    }

    public function oldindex()
    {
        $data = new products;
        $data = Products::select('products.*', 'categories.category_name', 'makes.make_name')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->where('products.user_id', Auth::id())
            ->orderBy('products.product_id', 'DESC')
            ->get();
        
        //dd($data);

        return view('inventory.products.index', compact('data'))
        ->with('data', $data);
    }
    // public function index()
    // {
    //     $data = new products;

    //     $data = products::orderBy('Product_id','DESC')
    //      ->where('user_id', Auth::id())
    //      ->get();
    //     return view('inventory.products.index',compact('data'))
    //     ->with('data', $data);
    // }
    public function create(Request $request)
    {
        // $activeYear = FinancialYear::where('is_active', true)->first();

        // if (!$activeYear) {
        //     return response()->json(['error' => 'No active financial year.'], 403);
        // }
        $categorydata = DB::table('models')
            ->groupBy('category_id')
            ->where('delete_status','Available')
            ->get();
        // $categorydata = DB::table('categories')
        //     ->groupBy('category_name')
        //     ->where('delete_status','Available')
        //     ->get();
        $statusdata = DB::table('Condition')
            ->groupBy('condition_name')
            ->where('delete_status','Available')
            ->get();

        return view('inventory/products/create')
        ->with('statusdata', $statusdata)
        ->with('categorydata', $categorydata);
    }

    public function store(StoreProductRequest $request)
    {
        $activeYear = FinancialYear::where('is_active', true)->first();

        if (!$activeYear) {
            return response()->json(['error' => 'No active financial year.'], 403);
        }
        $validatedData = $request->validated();


        $prod = new products();
        $prod->user_id =  (Auth::user()->id);
        $prod->category_id= $request->category_id;
        $prod->make_id = $request->make_id;
        $prod->model = $request->model;
        $prod->serial_No = $request->serial_No;
        $prod->condition_status = $request->condition_status;
        $prod->purchase_date = $request->purchase_date;
        $prod->Supplier_name= $request->Supplier_name;
        $prod->price = $request->price;
        // $prod->quantity = $request->quantity;
        // $prod->UOM = $request->UOM;
        // $prod->Can_be_Issued = $request->Can_be_Issued;
        // $prod->Can_be_Transferred = $request->Can_be_Transferred;
        // $prod->Can_be_Ordered = $request->Can_be_Ordered;
         // Set availability based on condition_status
        if ($request->condition_status === 'Good') {
            $prod->availability = 1; // Set availability to 1 if condition is 'Good'
        } else {
            $prod->availability = 0; // Otherwise, set availability to 0
        }

        $prod->save();
        // Save additional fields as JSON
        $additionalFields = $request->input('additional_fields', []);
        if (!empty($additionalFields)) {
            $additionalFieldsData = new AdditionalFieldsData();
            $additionalFieldsData->product_id = $prod->product_id;
            $additionalFieldsData->data = $additionalFields;
            $additionalFieldsData->save();
        }

        return redirect('/pro/in/dex')->withSuccess('Product created successfully!');
        // $prod->attributes = [
        //     'title' => 'Demo Title',
        //     'product_name' => 'red',
        //     'size' => 'medium',
        //     'weight' => 0.5,
        // ];
        
    }
    public function oldnewedit(Request $request, $product_id)
    {
        $statusdata = DB::table('Condition')
            ->groupBy('condition_name')
            ->where('delete_status', 'Available')
            ->get();
        $product = Products::select('products.*', 'categories.category_name', 'makes.make_name')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->where('products.product_id', $product_id)
            ->first(); 
        $categories = Category::where('delete_status', 'Available')->get();
        $models = DeviceModel::where('make_id', $product->make_id)->get(); 
        $additionalFieldsData = AdditionalFieldsData::where('product_id', $product_id)->first();
    
        // Decode the additional fields data if it's JSON
        $additionalFieldsData = $additionalFieldsData ? json_decode($additionalFieldsData->data, true) : [];
    
        return view('inventory.products.edit', compact('product', 'categories', 'models', 'statusdata', 'additionalFieldsData'));
    }    


    public function edit(Request $request, $product_id)
    {
    
        $statusdata = DB::table('Condition')
            ->groupBy('condition_name')
            ->where('delete_status','Available')
            ->get();
        $product = Products::select('products.*', 'categories.category_name', 'makes.make_name')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->where('products.product_id', $product_id)
            ->first(); 
        //$product = Products::find($product_id);
        $categories = Category::where('delete_status', 'Available')->get();
        //$makes = Make::where('category_id', $product->category_id)->get(); // For pre-loading makes
        $models = DeviceModel::where('make_id', $product->make_id)->get(); // For pre-loading models
        $additionalFieldsData = AdditionalFieldsData::where('product_id', $product_id)->first();
         // Check raw data
        //dd($additionalFieldsData);
        // Decode the additional fields data if it's JSON
        //$additionalFieldsData = $additionalFieldsData ? json_decode($additionalFieldsData->data, true) : [];
           // Decode the additional fields data if it's JSON
        if ($additionalFieldsData) {
            $additionalFieldsData = json_decode($additionalFieldsData->data, true);

            // If it's still a string, decode it again
            if (is_string($additionalFieldsData)) {
                $additionalFieldsData = json_decode($additionalFieldsData, true);
            }
        } else {
            $additionalFieldsData = [];
        }
               
        //dd($data->serial_No);
        //dd($additionalFieldsData);
        return view('inventory.products.edit', compact('product', 'categories', 'models'))
        ->with('statusdata', $statusdata)
        ->with('product', $product)
        ->with('additionalFieldsData', $additionalFieldsData);
    }


    function fetch(Request $request)
    {

        $select = $request->get('select');
        $value = $request->get('value');
        $dependent = $request->get('dependent');
        $data = DB::table('categories')
            ->where($select, $value)
            ->groupBy($dependent)
            ->get();
            $output = '<option value="">Select '.ucfirst($dependent).'</option>';
            foreach($data as $row)
             {
              $output .= '<option value="'.$row->$dependent.'">'.$row->$dependent.'</option>';
             }
             echo $output;
    }


    public function update(StoreProductRequest $request, $product_id)
    {
        $validatedData = $request->validated();
        
        $prod = products::findOrFail($product_id);
        $prod->user_id =  (Auth::user()->id);
        $prod->category_id= $request->category_id;
        $prod->make_id = $request->make_id;
        $prod->model = $request->model;
        $prod->serial_No = $request->serial_No;
        $prod->condition_status = $request->condition_status;
        $prod->purchase_date = $request->purchase_date;
        $prod->Supplier_name= $request->Supplier_name;
        $prod->price= $request->price;
        //$prod->quantity = $request->quantity;
        //$prod->UOM = $request->UOM; 
        // $prod->Can_be_Issued = $request->Can_be_Issued;
        // $prod->Can_be_Transferred = $request->Can_be_Transferred;
        // $prod->Can_be_Ordered = $request->Can_be_Ordered;

        // Set availability based on condition_status
        if ($request->condition_status === 'Good') {
            $prod->availability = 1; // Set availability to 1 if condition is 'Good'
        } else {
            $prod->availability = 0; // Otherwise, set availability to 0
        }
        $prod->save();

        
        // Process additional fields if they exist
        $additionalFields = $request->input('additional_fields', []);
        if (!empty($additionalFields)) {
            $additionalFieldsData = AdditionalFieldsData::firstOrNew(['product_id' => $prod->product_id]);
            $additionalFieldsData->data = json_encode($additionalFields);
            $additionalFieldsData->save();
        }
            
        return redirect('/pro/in/dex')->withSuccess('Product Updated successfully!');        
        //return redirect('/pro/in/dex/'.$prod->product_id)->withSuccess('Content Updated successfully!');
    }
    //additonal fields
    public function getAdditionalFields(Request $request)
    {
        $categoryId = $request->input('category_id');
        Log::info('Selected category ID: ' . $categoryId);

        try {
            // Fetch the category with its additional fields where delete_status is 'Available'
            $category = Category::with(['additionalFields' => function($query) {
                $query->where('delete_status', 'Available');
            }])->find($categoryId);

            if (!$category) {
                Log::error('Category not found: ' . $categoryId);
                return response()->json(['error' => 'Category not found.'], 404);
            }

            $additionalFields = $category->additionalFields;
            Log::info('Additional fields: ' . $additionalFields->toJson());

            if ($additionalFields->isEmpty()) {
                Log::error('No additional fields found for category ID: ' . $categoryId);
                return response()->json(['error' => 'No additional fields found.'], 404);
            }

            $html = view('inventory.products.additionalfields.additional_fields', ['additionalFields' => $additionalFields])->render();

            return response()->json(['html' => $html]);
        } catch (\Exception $e) {
            Log::error('Error fetching additional fields: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while fetching additional fields.'], 500);
        }
    }

    public function oldgetAdditionalFields(Request $request)
    {
        $categoryId = $request->input('category_id');
        Log::info('Selected category ID: ' . $categoryId);

        try {
            $category = Category::find($categoryId);

            if (!$category) {
                Log::error('Category not found: ' . $categoryId);
                return response()->json(['error' => 'Category not found.'], 404);
            }

            $additionalFields = $category->additionalFields;
            Log::info('Additional fields: ' . $additionalFields->toJson());

            if ($additionalFields->isEmpty()) {
                Log::error('No additional fields found for category ID: ' . $categoryId);
                return response()->json(['error' => 'No additional fields found.'], 404);
            }

            $html = view('inventory.products.additionalfields.additional_fields', ['additionalFields' => $additionalFields])->render();

            return response()->json(['html' => $html]);
        } catch (\Exception $e) {
            Log::error('Error fetching additional fields: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while fetching additional fields.'], 500);
        }
    }

    // public function getAdditionalFields(Request $request)
    // {
    //     $categoryName = $request->input('category');
    //     Log::info('Selected category: ' . $categoryName);
    
    //     try {
    //         $category = Category::where('category_name', $categoryName)->first();
    
    //         if (!$category) {
    //             Log::error('Category not found: ' . $categoryName);
    //             return response()->json(['error' => 'Category not found.'], 404);
    //         }
    
    //         $additionalFields = $category->additionalFields;
    //         Log::info('Additional fields: ' . $additionalFields->toJson());
    
    //         if ($additionalFields->isEmpty()) {
    //             Log::error('No additional fields found for category: ' . $categoryName);
    //             return response()->json(['error' => 'No additional fields found.'], 404);
    //         }
    
    //         $html = view('inventory.products.additionalfields.additional_fields', ['additionalFields' => $additionalFields])->render();
    
    //         return response()->json(['html' => $html]);
    //     } catch (\Exception $e) {
    //         Log::error('Error fetching additional fields: ' . $e->getMessage());
    //         return response()->json(['error' => 'An error occurred while fetching additional fields.'], 500);
    //     }
    // }
    // Fetch categories
    public function getCategories()
    {
        //$categories = Category::all();
        $categories = Category::where('delete_status', 'Available')->get();
        return response()->json($categories);
    }

    // Fetch makes by category directly from DeviceModel
    public function getMakesByCategory(Request $request)
    {
        //$categoryId = $request->query('category_id');
        $categoryId = $request->query('category_id');
    
        $makes = DeviceModel::join('makes', 'models.make_id', '=', 'makes.make_id')
                        ->where('models.category_id', $categoryId)
                        ->select('makes.make_id', 'makes.make_name')
                        ->distinct()
                        ->get();
        // $makes = DeviceModel::where('category_id', $categoryId)
        //                     ->distinct()
        //                     ->pluck('make_id');
        return response()->json($makes);
    }

    // Fetch models by make directly from DeviceModel
    public function getModelsByMake(Request $request)
    {
        $makeId = $request->query('make_id');
        $models = DeviceModel::where('make_id', $makeId)
                                ->get(['model_id', 'model_name']);
        return response()->json($models);
    }
    // In your Product model or controller logic when updating condition_status
    public function updateProductCondition(Request $request, $product_id)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'condition_status' => 'required|string',
        ]);
    
        // Find the product by ID
        $product = products::findOrFail($product_id);
        
        // List of conditions that should mark a product as unavailable
        $unavailableConditions = ['Damaged', 'Lost Item', 'End of Life', 'Under Repair', 'End of Support', 'Condition Unknown'];
    
        // Check if the new condition falls under unavailable
        if (in_array($validatedData['condition_status'], $unavailableConditions)) {
            $product->availability = 0; // Mark as unavailable
        } else {
            $product->availability = 1; // Mark as available if condition is acceptable
        }
        
        // Update the condition
        $product->condition_status = $validatedData['condition_status'];
        $product->save();
        
        return response()->json(['success' => true, 'product' => $product]);
    }
    
    public function updateCondition(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,product_id',
            'condition_status' => 'required|string',
        ]);

        // Find the product using product_id
        $product = products::findOrFail($validated['product_id']);
        //$product = products::find($validated['product_id']);

        // Update the condition_status
        $product->condition_status = $validated['condition_status'];

        // If the condition is set to 'Good', set availability to 1
        if ($validated['condition_status'] === 'Good') {
            $product->availability = '1'; // Set to available
        } else {
            // Otherwise, set the availability to 0 (unavailable)
            $product->availability = '0';
        }

        // Save the changes
        $product->save();

        return response()->json(['success' => true]);
    }

    public function oldupdateCondition(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,product_id',
            'condition_status' => 'required|string',
        ]);

        $product = products::find($validated['product_id']);
        $product->condition_status = $validated['condition_status'];
        $product->availability = '0';
        $product->save();

        return response()->json(['success' => true]);
    }

    

    // public function getAdditionalFields(Request $request)
    // {
    //     $type = $request->input('category');
    //     Log::info('Selected category: ' . $type); // Log the selected category

    //     try {
    //         $additionalFields = $this->getAdditionalFieldsByType($type);
    //         Log::info('Additional fields: ' . json_encode($additionalFields)); // Log the additional fields

    //         if (empty($additionalFields)) {
    //             return response()->json(['error' => 'No additional fields found.'], 404);
    //         }

    //         // Create HTML for additional fields
    //         $html = view('inventory.products.additionalfields.additional_fields', ['additionalFields' => $additionalFields])->render();

    //         return response()->json(['html' => $html]);
    //     } catch (\Exception $e) {
    //         Log::error('Error fetching additional fields: ' . $e->getMessage());
    //         return response()->json(['error' => 'An error occurred while fetching additional fields.'], 500);
    //     }
    // }

    // private function getAdditionalFieldsByType($type)
    // {
    //     Log::info('Getting additional fields for type: ' . $type); // Log the type for debugging
    //     $additionalFields = [];

    //     if ($type === 'Desktop') {
    //         $additionalFields[] = ['label' => 'Operating System', 'type' => 'text', 'name' => 'operating_system', 'placeholder' => 'Enter operating system'];
    //         $additionalFields[] = ['label' => 'UPS', 'type' => 'text', 'name' => 'ups', 'placeholder' => 'Enter UPS'];
    //         $additionalFields[] = ['label' => 'Display', 'type' => 'text', 'name' => 'display', 'placeholder' => 'Enter display'];
    //     } elseif ($type === 'Server') {
    //         $additionalFields[] = ['label' => 'Operating System', 'type' => 'text', 'name' => 'operating_system', 'placeholder' => 'Enter operating system'];
    //         $additionalFields[] = ['label' => 'UPS', 'type' => 'text', 'name' => 'ups', 'placeholder' => 'Enter UPS'];
    //         $additionalFields[] = ['label' => 'Operating System Version', 'type' => 'text', 'name' => 'os_version', 'placeholder' => 'Enter OS version'];
    //     } elseif ($type === 'Printer') {
    //         $additionalFields[] = ['label' => 'Printer Type', 'type' => 'text', 'name' => 'printer_type', 'placeholder' => 'Enter printer type'];
    //         $additionalFields[] = ['label' => 'Ink Type', 'type' => 'text', 'name' => 'ink_type', 'placeholder' => 'Enter ink type'];
    //         $additionalFields[] = ['label' => 'Paper Size', 'type' => 'text', 'name' => 'paper_size', 'placeholder' => 'Enter paper size'];
    //     }

    //     Log::info('Generated additional fields: ' . json_encode($additionalFields)); // Log the generated fields

    //     return $additionalFields;
    // }

    ////edit product multiselect
    public function fetchMakes(Request $request)
    {
        $category_id = $request->input('category_id');
    
        // Adjust the query to match your relationship structure
        $makes = Make::join('models', 'models.make_id', '=', 'makes.make_id')
                     ->where('models.category_id', $category_id)
                     ->select('makes.make_id', 'makes.make_name')
                     ->distinct()
                     ->get();
        
        return response()->json($makes);
    }
    public function fetchModels(Request $request)
    {
        $make_id = $request->input('make_id');
        $models = DeviceModel::where('make_id', $make_id)
                ->get(['model_id', 'model_name']);
        return response()->json($models);
    }




}
