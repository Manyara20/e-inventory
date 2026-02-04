<?php

namespace App\Http\Controllers\directorate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\directorate;
use Carbon\Carbon;
use DB;
use Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;

class DirectorateController extends Controller
{
    //
    public function index()
    {
        $datadire = new directorate;

        $datadire = directorate::orderBy('id','DESC')->get();

        return view('inventory.directorate.index',compact('datadire'))
        ->with('datadire', $datadire);
    }
            //ADD NEW directorate
    public function adddire(Request $request){        
       
         $validator = Validator::make($request->all(),[
             'directorate_name'=>'required|unique:Directorate',
         ]);

        if(!$validator->passes()){
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
       }else{
             $dire = new directorate();
             $dire->directorate_name = $request->directorate_name;
             $dire->user_id =  (Auth::user()->id);
             $query = $dire->save();

             if(!$query){
                 return response()->json(['code'=>0,'msg'=>'Something went wrong']);
             }else{
                 return response()->json(['code'=>1,'msg'=>'New Category has been successfully saved']);
             }
        }
    }


        // GET ALL directorate
    public function getdirectorateList(Request $request)
    {
          
           $dire = directorate::orderBy('id','ASC')
                ->where('delete_status','Available')
                ->get();
          
          //dd($cat->all());
          return DataTables::of($dire)
                              ->addIndexColumn()
                              ->addColumn('actions', function($row){
                                  return '<div class="btn-group">
                                                <button class="btn btn-sm btn-primary" data-id="'.$row['id'].'" id="editdirectorateBtn">Update</button>
                                                <button class="btn btn-sm btn-danger" data-id="'.$row['id'].'" id="deletedirectorateBtn">Delete</button>
                                          </div>';
                              })
                              ->addColumn('checkbox', function($row){
                                  return '<input type="checkbox" name="directorate_checkbox" data-id="'.$row['id'].'"><label></label>';
                              })
                         
                              ->rawColumns(['actions','checkbox'])
                              ->make(true);
    }

        //GET directorate DETAILS
    public function getdirectorateDetails(Request $request)
    {
        $directorate_id = $request->directorate_id;
        $directorateDetails = directorate::find($directorate_id);
        return response()->json(['details'=>$directorateDetails]);
    }


        //UPDATE directorate DETAILS
    public function updatedirectorateDetails(Request $request)
    {
        $directorate_id = $request->sid;

        $validator = \Validator::make($request->all(),[
            'directorate_name'=>'required|unique:Directorate,directorate_name,'.$directorate_id,
        ]);

        if(!$validator->passes()){
               return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
             
            $dire = directorate::find($directorate_id);
            //$dep = department::all();
            $dire->directorate_name = $request->directorate_name;
            $dire->user_id =  (Auth::user()->id);
            $query = $dire->save();

            if($query){
                return response()->json(['code'=>1, 'msg'=>'Directorate Details have Been updated']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    }

    // DELETE directorate RECORD
    public function deletedirectorate(Request $request)
    {
        $directorate_id = $request->directorate_id;
        //$query = category::orderBy('category_id','DESC')->first();
        //$query = category::find($category_id)->delete();
          
        $query = directorate::findOrFail($directorate_id);
        $query->update(['delete_status' => ('Removed')]);
        $query->save();
        if($query){
            return response()->json(['code'=>1, 'msg'=>'Directorate has been deleted from database']);
        }else{
            return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
        }
    }


    public function deleteSelecteddirectorate(Request $request)
    {
       $directorate_ids = $request->directorate_ids;
       //category::whereIn('id', $category_ids)->delete();
       $query = directorate::whereIn('id', $directorate_ids);
       $query->update(['delete_status' => ('Removed')]);
       //$query->save();
       return response()->json(['code'=>1, 'msg'=>'Directorate have been deleted from database']); 
    }
}
