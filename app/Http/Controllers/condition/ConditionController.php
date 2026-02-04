<?php

namespace App\Http\Controllers\condition;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\condition;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use App\Rules\UpperCase;
use Illuminate\Support\Facades\Validator;
use DataTables;

class ConditionController extends Controller
{
    //
    public function index()
    {
        $datastat = new condition;

        $datastat = condition::orderBy('id','DESC')->get();

        return view('settings.condition.index',compact('datastat'))
        ->with('datastat', $datastat);
    }
            //ADD NEW status
    public function addstatus(Request $request){        
       
         $validator = Validator::make($request->all(),[
             'condition_name'=>'required|unique:Condition',
         ]);

        if(!$validator->passes()){
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
       }else{
             $stat = new condition();
             $stat->condition_name = $request->condition_name;
             $stat->user_id =  (Auth::user()->id);
             $query = $stat->save();

             if(!$query){
                 return response()->json(['code'=>0,'msg'=>'Something went wrong']);
             }else{
                 return response()->json(['code'=>1,'msg'=>'New Condition has been successfully saved']);
             }
        }
    }


        // GET ALL status
    public function getstatusList(Request $request)
    {
          //$cat = category::all();
           $stat = condition::orderBy('id','ASC')
                ->where('delete_status','Available')
                ->get();
          
          //dd($cat->all());
          return DataTables::of($stat)
                              ->addIndexColumn()
                              ->addColumn('actions', function($row){
                                  return '<div class="btn-group">
                                                <button class="btn btn-sm btn-primary" data-id="'.$row['id'].'" id="editstatusBtn">Update</button>
                                                <button class="btn btn-sm btn-danger" data-id="'.$row['id'].'" id="deletestatusBtn">Delete</button>
                                          </div>';
                              })
                              ->addColumn('checkbox', function($row){
                                  return '<input type="checkbox" name="status_checkbox" data-id="'.$row['id'].'"><label></label>';
                              })
                         
                              ->rawColumns(['actions','checkbox'])
                              ->make(true);
    }

        //GET status DETAILS
    public function getstatusDetails(Request $request)
    {
        $status_id = $request->status_id;
        $statusDetails = condition::find($status_id);
        return response()->json(['details'=>$statusDetails]);
    }


        //UPDATE status DETAILS
    public function updatestatusDetails(Request $request)
    {
        $status_id = $request->sid;

        $validator = \Validator::make($request->all(),[
            'condition_name'=>'required|unique:Condition,condition_name,'.$status_id,
        ]);

        if(!$validator->passes()){
               return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
             
            $stat = condition::find($status_id);
            $stat->condition_name = $request->condition_name;
            $stat->user_id =  (Auth::user()->id);
            $query = $stat->save();

            if($query){
                return response()->json(['code'=>1, 'msg'=>'Condition Details have Been updated']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    }

    // DELETE status RECORD
    public function deletestatus(Request $request)
    {
        $status_id = $request->status_id;
        //$query = category::orderBy('category_id','DESC')->first();
        //$query = category::find($category_id)->delete();
          
        $query = condition::findOrFail($status_id);
        $query->update([
            'delete_status' => 'Not Available',
            'condition_name' => 'Deleted'
        ]);
        $query->save();
        if($query){
            return response()->json(['code'=>1, 'msg'=>'Status has been deleted from database']);
        }else{
            return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
        }
    }


    public function deleteSelectedstatus(Request $request)
    {
       $status_ids = $request->status_ids;
       //category::whereIn('id', $category_ids)->delete();
       $query = condition::whereIn('id', $status_ids);
       $query->update([
            'delete_status' => 'Not Available',
            'condition_name' => 'Deleted'
        ]);
       //$query->update(['delete_status' => ('Removed')]);
       //$query->save();
       return response()->json(['code'=>1, 'msg'=>'Status have been deleted from database']); 
    }
}
