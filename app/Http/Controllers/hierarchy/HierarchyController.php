<?php

namespace App\Http\Controllers\hierarchy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\hierarchy;
use App\Models\directorate;
use App\Models\department;
use App\Models\section;
use App\Models\unit;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use App\Rules\UpperCase;
use Illuminate\Support\Facades\Validator;

class HierarchyController extends Controller
{
    //
    public function index()
    {
        
        $directoratedata = DB::table('Directorate')
            ->groupBy('directorate_name')
            ->where('delete_status','Available')
            ->get();
        $departmentdata = DB::table('Department')
            ->groupBy('department_name')
            ->where('delete_status','Available')
            ->get();
        $sectiondata = DB::table('Section')
            ->groupBy('section_name')
            ->where('delete_section','Available')
            ->get();
        $unitdata = DB::table('Unit')
            ->groupBy('unit_name')
            ->where('delete_status','Available')
            ->get();
        $datahie = new hierarchy;

        $datahie = hierarchy::orderBy('id','DESC')->get();

        return view('inventory.hierarchy.index',compact('datahie'))
        ->with('directoratedata',$directoratedata)
        ->with('departmentdata',$departmentdata)
        ->with('sectiondata',$sectiondata)
        ->with('unitdata',$unitdata)
        ->with('datahie', $datahie);
    }
            //ADD NEW directorate
    public function addhie(Request $request)
    {        
       
         $validator = Validator::make($request->all(),[
            'directorate_name'=>'required',
            'department_name'=>'required',
            'section_name'=>'required',
            'unit_name' => 'nullable|unique:Hierarchy,unit_name', // Allow null and enforce unique only if not null
            //'unit_name'=>'unique:Hierarchy',
            //'unit_name'=>'required|unique:Hierarchy',
            //'unit_name'=>'required',

            //  'directorate_name'=>'required|unique:Hierarchy',
            //  'department_name'=>'required|unique:Hierarchy',
            //  'section_name'=>'required|unique:Hierarchy',
            //  'unit_name'=>'required|unique:Hierarchy',
         ]);



        if(!$validator->passes()){
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
       }else{
             $hie = new hierarchy();
             $hie->directorate_name = $request->directorate_name;
             $hie->department_name = $request->department_name;
             $hie->section_name = $request->section_name;
             $hie->unit_name = $request->unit_name;
             $hie->user_id =  (Auth::user()->id);
             $query = $hie->save();

             if(!$query){
                 return response()->json(['code'=>0,'msg'=>'Something went wrong']);
             }else{
                 return response()->json(['code'=>1,'msg'=>'New Hierarchy has been successfully saved']);
             }
        }
    }


        // GET ALL directorate
    public function gethierarchyList(Request $request)
    {
          
           $hie = hierarchy::orderBy('id','ASC')
                ->where('delete_status','Available')
                ->get();
          
          //dd($cat->all());
          return DataTables::of($hie)
                              ->addIndexColumn()
                              ->addColumn('actions', function($row){
                                  return '<div class="btn-group">
                                                <button class="btn btn-sm btn-primary" data-id="'.$row['id'].'" id="edithierarchyBtn">Update</button>
                                                <button class="btn btn-sm btn-danger" data-id="'.$row['id'].'" id="deletehierarchyBtn">Delete</button>
                                          </div>';
                              })
                              ->addColumn('checkbox', function($row){
                                  return '<input type="checkbox" name="hierarchy_checkbox" data-id="'.$row['id'].'"><label></label>';
                              })
                         
                              ->rawColumns(['actions','checkbox'])
                              ->make(true);
    }

        //GET hierarchy DETAILS
    public function gethierarchyDetails(Request $request)
    {
        $hierarchy_id = $request->hierarchy_id;
        $hierarchyDetails = hierarchy::find($hierarchy_id);
        return response()->json(['details'=>$hierarchyDetails]);
    }


        //UPDATE directorate DETAILS
    public function updatehierarchyDetails(Request $request)
    {
        $hierarchy_id = $request->sid;

        $validator = \Validator::make($request->all(),[
            'directorate_name'=>'required',
            'department_name'=>'required',
            'section_name'=>'required',
            // 'directorate_name'=>'required|unique:Hierarchy,directorate_name,'.$hierarchy_id,
            // 'department_name'=>'required|unique:Hierarchy,department_name,'.$hierarchy_id,
            // 'section_name'=>'required|unique:Hierarchy,section_name,'.$hierarchy_id,
            'unit_name' => 'nullable|unique:Hierarchy,unit_name,' . $hierarchy_id, // Allow null and check uniqueness for non-null values
            //'unit_name'=>'unique:Hierarchy,unit_name,'.$hierarchy_id,
            //'unit_name'=>'required|unique:Hierarchy,unit_name,'.$hierarchy_id,
        ]);

        if(!$validator->passes()){
               return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
             
            $hie = hierarchy::find($hierarchy_id);
            //$dep = department::all();
            $hie->directorate_name = $request->directorate_name;
            $hie->department_name = $request->department_name;
            $hie->section_name = $request->section_name;
            $hie->unit_name = $request->unit_name;
            $hie->user_id =  (Auth::user()->id);
            $query = $hie->save();

            if($query){
                return response()->json(['code'=>1, 'msg'=>'Directorate Details have Been updated']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    }

    // DELETE directorate RECORD
    public function deletehierarchy(Request $request)
    {
        $hierarchy_id = $request->hierarchy_id;
        //$query = category::orderBy('category_id','DESC')->first();
        //$query = category::find($category_id)->delete();
          
        $query = hierarchy::findOrFail($hierarchy_id);
        $query->update(['delete_status' => ('Removed')]);
        $query->save();
        if($query){
            return response()->json(['code'=>1, 'msg'=>'Hierarchy has been deleted from database']);
        }else{
            return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
        }
    }


    public function deleteSelectedhierarchy(Request $request)
    {
       $hierarchy_ids = $request->hierarchy_ids;
       //category::whereIn('id', $category_ids)->delete();
       $query = hierarchy::whereIn('id', $hierarchy_ids);
       $query->update(['delete_status' => ('Removed')]);
       //$query->save();
       return response()->json(['code'=>1, 'msg'=>'Hierarchy have been deleted from database']); 
    }
}
