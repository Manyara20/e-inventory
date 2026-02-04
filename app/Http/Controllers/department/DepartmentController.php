<?php

namespace App\Http\Controllers\department;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\department;
use Carbon\Carbon;
use DB;
use Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;

class DepartmentController extends Controller
{
    //
        //
        public function index()
        {
            $datadep = new department;
    
            $datadep = department::orderBy('id','DESC')->get();
    
            return view('inventory.department.index',compact('datadep'))
            ->with('datadep', $datadep);
        }
                //ADD NEW department
        public function adddep(Request $request){        
           
             $validator = Validator::make($request->all(),[
                 'department_name'=>'required|unique:Department',
             ]);
    
            if(!$validator->passes()){
                return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
           }else{
                 $dep = new department();
                 $dep->department_name = $request->department_name;
                 $dep->user_id =  (Auth::user()->id);
                 $query = $dep->save();
    
                 if(!$query){
                     return response()->json(['code'=>0,'msg'=>'Something went wrong']);
                 }else{
                     return response()->json(['code'=>1,'msg'=>'New Category has been successfully saved']);
                 }
            }
        }
    
    
            // GET ALL department
        public function getdepartmentList(Request $request)
        {
              
               $dep = department::orderBy('id','ASC')
                    ->where('delete_status','Available')
                    ->get();
              
              //dd($cat->all());
              return DataTables::of($dep)
                                  ->addIndexColumn()
                                  ->addColumn('actions', function($row){
                                      return '<div class="btn-group">
                                                    <button class="btn btn-sm btn-primary" data-id="'.$row['id'].'" id="editdepartmentBtn">Update</button>
                                                    <button class="btn btn-sm btn-danger" data-id="'.$row['id'].'" id="deletedepartmentBtn">Delete</button>
                                              </div>';
                                  })
                                  ->addColumn('checkbox', function($row){
                                      return '<input type="checkbox" name="department_checkbox" data-id="'.$row['id'].'"><label></label>';
                                  })
                             
                                  ->rawColumns(['actions','checkbox'])
                                  ->make(true);
        }
    
            //GET department DETAILS
        public function getdepartmentDetails(Request $request)
        {
            $department_id = $request->department_id;
            $departmentDetails = department::find($department_id);
            return response()->json(['details'=>$departmentDetails]);
        }
    
    
            //UPDATE department DETAILS
        public function updatedepartmentDetails(Request $request)
        {
            $department_id = $request->sid;
    
            $validator = \Validator::make($request->all(),[
                'department_name'=>'required|unique:Department,department_name,'.$department_id,
            ]);
    
            if(!$validator->passes()){
                   return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
            }else{
                 
                $dep = department::find($department_id);
                //$dep = department::all();
                $dep->department_name = $request->department_name;
                $dep->user_id =  (Auth::user()->id);
                $query = $dep->save();
    
                if($query){
                    return response()->json(['code'=>1, 'msg'=>'Department Details have Been updated']);
                }else{
                    return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
                }
            }
        }
    
        // DELETE department RECORD
        public function deletedepartment(Request $request)
        {
            $department_id = $request->department_id;
            //$query = category::orderBy('category_id','DESC')->first();
            //$query = category::find($category_id)->delete();
              
            $query = department::findOrFail($department_id);
            $query->update(['delete_status' => ('Removed')]);
            $query->save();
            if($query){
                return response()->json(['code'=>1, 'msg'=>'Department has been deleted from database']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    
    
        public function deleteSelecteddepartment(Request $request)
        {
           $department_ids = $request->department_ids;
           //category::whereIn('id', $category_ids)->delete();
           $query = department::whereIn('id', $department_ids);
           $query->update(['delete_status' => ('Removed')]);
           //$query->save();
           return response()->json(['code'=>1, 'msg'=>'Department have been deleted from database']); 
        }
}
