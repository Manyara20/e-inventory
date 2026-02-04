<?php

namespace App\Http\Controllers\category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Make;
use App\Models\DeviceModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use App\Rules\UpperCase;
use Illuminate\Support\Facades\Validator;
use DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class CategoryController extends Controller
{
    //
    public function index()
    {
        $datacat = new category;

        $datacat = category::orderBy('category_id','DESC')
            ->where('delete_status','Available')
            ->get();

        return view('settings.categories.index',compact('datacat'))
        ->with('datacat', $datacat);
    }

        //ADD NEW category
    public function addcategory(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'category_name'=>'required|unique:categories',
            //'make_name'=>'required|unique:categories',
            // 'category_name'=>'required',
            // 'make_name'=>'required',
            // 'model_name'=>'required|unique:categories',
             
         ]);

        if(!$validator->passes()){
              return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
             $cat = new category();
             
             $cat->category_name = strtoupper($request->category_name);
             $cat->user_id =  (Auth::user()->id);
             $query = $cat->save();

             if(!$query){
                 return response()->json(['code'=>0,'msg'=>'Something went wrong']);
             }else{
                 return response()->json(['code'=>1,'msg'=>'New Category has been successfully saved']);
             }
        }
    }

    // GET ALL category
    public function getcategoryList(Request $request)
    {
            //$cat = category::all();
            $cat = category::orderBy('category_id','ASC')
                ->where('delete_status','Available')
                ->get();
            
            //dd($cat->all());
            return DataTables::of($cat)
                                ->addIndexColumn()
                                ->addColumn('actions', function($row){
                                    return '<div class="btn-group">
                                                <button class="btn btn-sm btn-primary" data-id="'.$row['category_id'].'" id="editcategoryBtn">Update</button>
                                                <button class="btn btn-sm btn-danger" data-id="'.$row['category_id'].'" id="deletecategoryBtn">Delete</button>
                                            </div>';
                                })
                                ->addColumn('checkbox', function($row){
                                    return '<input type="checkbox" name="category_checkbox" data-id="'.$row['category_id'].'"><label></label>';
                                })
                            
                                ->rawColumns(['actions','checkbox'])
                                ->make(true);
    }

        //GET category DETAILS
    public function getcategoryDetails(Request $request)
    {
        $category_id = $request->category_id;
        $categoryDetails = Category::find($category_id);
        Log::info('Fetching details for category_id: ' . $category_id); // Log the category_id
        if ($categoryDetails) {
            return response()->json(['details' => $categoryDetails]);
        } else {
            Log::error('Category not found for category_id: ' . $category_id); // Log the error
            return response()->json(['code' => 0, 'msg' => 'Category not found']);
        }
        // $category_id = $request->category_id;
        // $categoryDetails = category::find($category_id);
        // return response()->json(['details'=>$categoryDetails]);
    }


        //UPDATE category DETAILS
    public function updatecategoryDetails(Request $request)
    {
        $category_id = $request->cid;
        Log::info('Category ID: ' . $category_id);

        $validator = \Validator::make($request->all(),[
            //'category_name'=>'required|unique:categories,category_name,'.$category_id,
            'category_name'=>'required|unique:categories,category_name,'.$category_id.',category_id',

        ]);

        if(!$validator->passes()){
                return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
            $cat = Category::find($category_id);
            Log::info('Category Found: ' . json_encode($cat));

            if ($cat === null) {
                return response()->json(['code'=>0, 'msg'=>'Category not found']);
            }
                
            $cat = Category::find($category_id);
            $cat->category_name = strtoupper($request->category_name);
            $cat->user_id =  (Auth::user()->id);
            $query = $cat->save();

            if($query){
                return response()->json(['code'=>1, 'msg'=>'Category Details have Been updated']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    }

    // DELETE category RECORD
    public function deletecategory(Request $request)
    {
        $category_id = $request->category_id;
        //$query = category::orderBy('category_id','DESC')->first();
        //$query = category::find($category_id)->delete();
            
        $query = category::findOrFail($category_id);
        $query->update([
            'delete_status' => 'Not Available',
            'category_name' => 'Deleted'
        ]);
        //$query->update(['delete_status' => ('Not Available')]);
        $query->save();
        if($query){
            return response()->json(['code'=>1, 'msg'=>'category has been deleted from database']);
        }else{
            return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
        }
    }


    public function deleteSelectedcategory(Request $request)
    {
        $category_ids = $request->category_ids;

        // Log the category_ids to debug
        Log::info('Received category_ids: ', ['category_ids' => $category_ids]);
    
        if (is_null($category_ids) || !is_array($category_ids) || count($category_ids) == 0) {
            return response()->json(['code' => 0, 'msg' => 'No categories selected for deletion']);
        }
    
        $query = Category::whereIn('category_id', $category_ids);
        $query->update([
            'delete_status' => 'Not Available',
            'category_name' => 'Deleted'
        ]);
        return response()->json(['code'=>1, 'msg'=>'category have been deleted from database']); 
    }
}
