<?php

namespace App\Http\Controllers\unit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\unit;
use Carbon\Carbon;
use DB;
use Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;

class UnitController extends Controller
{
    //
        //
        public function index()
        {
            $datauni = new unit;
    
            $datauni = unit::orderBy('id','DESC')->get();
    
            return view('inventory.unit.index',compact('datauni'))
            ->with('datauni', $datauni);
        }
                //ADD NEW directorate
        public function adduni(Request $request){        
           
             $validator = Validator::make($request->all(),[
                 'unit_name'=>'required|unique:Unit',
             ]);
    
            if(!$validator->passes()){
                return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
           }else{
                 $uni = new unit();
                 $uni->unit_name = $request->unit_name;
                 $uni->user_id =  (Auth::user()->id);
                 $query = $uni->save();
    
                 if(!$query){
                     return response()->json(['code'=>0,'msg'=>'Something went wrong']);
                 }else{
                     return response()->json(['code'=>1,'msg'=>'New Category has been successfully saved']);
                 }
            }
        }
    
    
            // GET ALL directorate
        public function getunitList(Request $request)
        {
              
               $uni = unit::orderBy('id','ASC')
                    ->where('delete_status','Available')
                    ->get();
              
              //dd($cat->all());
              return DataTables::of($uni)
                                  ->addIndexColumn()
                                  ->addColumn('actions', function($row){
                                      return '<div class="btn-group">
                                                    <button class="btn btn-sm btn-primary" data-id="'.$row['id'].'" id="editunitBtn">Update</button>
                                                    <button class="btn btn-sm btn-danger" data-id="'.$row['id'].'" id="deleteunitBtn">Delete</button>
                                              </div>';
                                  })
                                  ->addColumn('checkbox', function($row){
                                      return '<input type="checkbox" name="unit_checkbox" data-id="'.$row['id'].'"><label></label>';
                                  })
                             
                                  ->rawColumns(['actions','checkbox'])
                                  ->make(true);
        }
    
            //GET directorate DETAILS
        public function getunitDetails(Request $request)
        {
            $unit_id = $request->unit_id;
            $unitDetails = unit::find($unit_id);
            return response()->json(['details'=>$unitDetails]);
        }
    
    
            //UPDATE directorate DETAILS
        public function updateunitDetails(Request $request)
        {
            $unit_id = $request->sid;
    
            $validator = \Validator::make($request->all(),[
                'unit_name'=>'required|unique:Unit,unit_name,'.$unit_id,
            ]);
    
            if(!$validator->passes()){
                   return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
            }else{
                 
                $uni = unit::find($unit_id);
                //$uni = unit::all();
                $uni->unit_name = $request->unit_name;
                $uni->user_id =  (Auth::user()->id);
                $query = $uni->save();
    
                if($query){
                    return response()->json(['code'=>1, 'msg'=>'Unit Details have Been updated']);
                }else{
                    return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
                }
            }
        }
    
        // DELETE directorate RECORD
        public function deleteunit(Request $request)
        {
            $unit_id = $request->unit_id;
            //$query = category::orderBy('category_id','DESC')->first();
            //$query = category::find($category_id)->delete();
              
            $query = unit::findOrFail($unit_id);
            $query->update(['delete_status' => ('Removed')]);
            $query->save();
            if($query){
                return response()->json(['code'=>1, 'msg'=>'Unit has been deleted from database']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    
    
        public function deleteSelectedunit(Request $request)
        {
           $unit_ids = $request->unit_ids;
           //category::whereIn('id', $category_ids)->delete();
           $query = unit::whereIn('id', $unit_ids);
           $query->update(['delete_status' => ('Removed')]);
           //$query->save();
           return response()->json(['code'=>1, 'msg'=>'Unit have been deleted from database']); 
        }
}
