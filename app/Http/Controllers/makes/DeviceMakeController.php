<?php

namespace App\Http\Controllers\makes;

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

class DeviceMakeController extends Controller
{
    //
        // public function index(Request $request)
    // {
    //     $datamak = new Make;

    //     $datamak = Make::orderBy('make_id','DESC')
    //         ->where('delete_status','Available')
    //         ->get();

    //     return view('settings.makes.index',compact('datacat'))
    //     ->with('datamak', $datamak);
    // }
    public function index(Request $request)
    {
        $datamak = new Make;

        $datamak = Make::orderBy('make_id','DESC')
            ->where('delete_status','Available')
            ->get();
        // $datacat = Category::groupBy('category_name')
        //     ->where('delete_status','Available')
        //     ->get();
        //$datacat = Category::all();

        return view('settings.devicemake.index', compact('datamak'))
        ->with('datamak', $datamak);
    }


        //ADD NEW category
    public function addmake(Request $request)
    {
         $validator = Validator::make($request->all(),[
            'make_name'=>'required|unique:makes',
             
         ]);

        if(!$validator->passes()){
              return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
             $mak = new Make();
             $mak->make_name = strtoupper($request->make_name);
             $mak->user_id =  (Auth::user()->id);
             $query = $mak->save();

             if(!$query){
                 return response()->json(['code'=>0,'msg'=>'Something went wrong']);
             }else{
                 return response()->json(['code'=>1,'msg'=>'New Ma4ke has been successfully saved']);
             }
        }
    }

    // GET ALL make
    public function getmakeList(Request $request)
    {
            
            $mak = Make::orderBy('make_id','ASC')
                ->where('delete_status','Available')
                ->get();
            
            //dd($mak->all());
            return DataTables::of($mak)
                                ->addIndexColumn()
                                ->addColumn('actions', function($row){
                                    return '<div class="btn-group">
                                                <button class="btn btn-sm btn-primary" data-id="'.$row['make_id'].'" id="editmakeBtn">Update</button>
                                                <button class="btn btn-sm btn-danger" data-id="'.$row['make_id'].'" id="deletemakeBtn">Delete</button>
                                            </div>';
                                })
                                ->addColumn('checkbox', function($row){
                                    return '<input type="checkbox" name="make_checkbox" data-id="'.$row['make_id'].'"><label></label>';
                                })
                            
                                ->rawColumns(['actions','checkbox'])
                                ->make(true);
    }

        //GET make DETAILS
    public function getmakeDetails(Request $request)
    {
        $make_id = $request->make_id;
        $makeDetails = Make::find($make_id);
        Log::info('Fetching details for make_id: ' . $make_id); // Log the make_id
        if ($makeDetails) {
            return response()->json(['details' => $makeDetails]);
        } else {
            Log::error('Make not found for make_id: ' . $make_id); // Log the error
            return response()->json(['code' => 0, 'msg' => 'Category not found']);
        }
    }


        //UPDATE make DETAILS
    public function updatemakeDetails(Request $request)
    {
        $make_id = $request->cid;
        Log::info('Makw ID: ' . $make_id);

        $validator = \Validator::make($request->all(),[
            'make_name'=>'required|unique:makes,make_name,'.$make_id.',make_id',

        ]);

        if(!$validator->passes()){
                return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
            $mak = Make::find($make_id);
            Log::info('Make Found: ' . json_encode($mak));

            if ($mak === null) {
                return response()->json(['code'=>0, 'msg'=>'Make not found']);
            }
                
            $mak = Make::find($make_id);
            $mak->make_name = strtoupper($request->make_name);
            $mak->user_id =  (Auth::user()->id);
            $query = $mak->save();

            if($query){
                return response()->json(['code'=>1, 'msg'=>'Make Details have Been updated']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    }

    // DELETE make RECORD
    public function deletemake(Request $request)
    {
        $make_id = $request->make_id;
            
        $query = Make::findOrFail($make_id);
        $query->update([
            'delete_status' => 'Not Available',
            'make_name' => 'Deleted'
        ]);
        $query->save();
        if($query){
            return response()->json(['code'=>1, 'msg'=>'Make has been deleted from database']);
        }else{
            return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
        }
    }


    public function deleteSelectedmake(Request $request)
    {
        $make_ids = $request->make_ids;

        // Log the make_ids to debug
        Log::info('Received make_ids: ', ['make_ids' => $make_ids]);
    
        if (is_null($make_ids) || !is_array($make_ids) || count($make_ids) == 0) {
            return response()->json(['code' => 0, 'msg' => 'No Make selected for deletion']);
        }
    
        $query = Make::whereIn('make_id', $make_ids);
        $query->update([
            'delete_status' => 'Not Available',
            'make_name' => 'Deleted'
        ]);
        return response()->json(['code'=>1, 'msg'=>'Make have been deleted from database']); 
    }
}
