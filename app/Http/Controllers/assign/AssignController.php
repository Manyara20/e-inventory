<?php

namespace App\Http\Controllers\assign;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\directorate;
use App\Models\department;
use App\Models\section;
use App\Models\assign;
use App\Models\regions;
use App\Models\Category;
use App\Models\DeviceModel;
use App\Models\Make;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AssignController extends Controller
{
    //
    public function index()
    {
        $data = new products;


        $transferdata = DB::table('products')
            ->leftJoin('Assign', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            //->where('products.user_id', Auth::id())
            ->where('Assign.status', 'Transfer') // Filter by status in the where clause
            ->where('Assign.delete_status','Available')
            ->where('products.availability', '0')
            ->orderBy('products.product_id', 'DESC')
            ->select(
                'Assign.*', 
                'products.*', 
                'Assign.status as assign_status', 
                'categories.category_name', 
                'makes.make_name'
            )
            ->get();
        
        $rejecteddata = DB::table('products')
            ->leftJoin('Assign', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            //->where('products.user_id', Auth::id())
            ->where('Assign.status', 'Rejected') // Filter by status
            ->where('Assign.delete_status','Available')
            ->where('products.availability', '0')
            ->orderBy('products.product_id', 'DESC')
            ->select(
                'Assign.*', 
                'products.*', 
                'Assign.status as assign_status', 
                'categories.category_name', 
                'makes.make_name'
            )
            ->get();

        $assigneddata = DB::table('products')
            ->leftJoin('Assign', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            //->where('products.user_id', Auth::id())
            ->where('Assign.status', 'Assigned')
            ->where('Assign.delete_status','Available')
            ->where('products.availability', '0')
            ->orderBy('products.product_id', 'DESC')
            ->select('products.*', 'categories.category_name', 'makes.make_name', 'Assign.*', 'Assign.status as assign_status', 'Assign.KFS_number')
            ->get();


        $returneddata = DB::table('products')
            ->leftJoin('Assign', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            //->where('products.user_id', Auth::id())
            ->where('Assign.status', 'Returned')
            ->where('Assign.delete_status','Available')
            //->where('products.availability', '1')
            ->orderBy('products.product_id', 'DESC')
            ->select('products.*', 'categories.category_name', 'makes.make_name', 'Assign.*', 'Assign.status as assign_status', 'Assign.KFS_number')
            ->get();

        $approveddata = DB::table('products')
            ->leftJoin('Assign', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            //->where('products.user_id', Auth::id())
            ->where('Assign.status', 'Approved') // Filter by status
            ->where('Assign.delete_status','Available')
            ->where('products.availability', '0')
            ->orderBy('products.product_id', 'DESC')
            ->select(
                'Assign.*', 
                'products.*', 
                'Assign.status as assign_status', 
                'categories.category_name', 
                'makes.make_name'
            )
            ->get();

        $data = DB::table('products')
            ->leftJoin('Assign', function ($join) {
                $join->on('Assign.product_id', '=', 'products.product_id')
                     ->where('Assign.delete_status', 'Available');  // Condition in ON clause
            })
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->where('products.availability', '1')
            ->orderBy('products.product_id', 'DESC')
            ->select(
                'products.*',
                'Assign.id as assign_id',
                'categories.category_name',
                'makes.make_name'
            )
            ->get();
        
        

        // $data = DB::table('products')
        //     ->leftJoin('Assign', 'Assign.product_id', '=', 'products.product_id')
        //     ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
        //     ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
        //     //->where('products.user_id', Auth::id())
        //     ->where('products.availability', '1')
        //     ->where('Assign.delete_status','Available')
        //     //->whereNull('Assign.status')
        //     ->orderBy('products.product_id', 'DESC')
        //     ->select('products.*', 'categories.category_name', 'makes.make_name')
        //     //->select('products.*')
        //     ->get();

        
        return view('inventory.assign.index',compact('data'))
            ->with('rejecteddata', $rejecteddata)
            ->with('transferdata', $transferdata)
            ->with('assigneddata', $assigneddata)
            ->with('approveddata', $approveddata)
            ->with('returneddata', $returneddata)
            ->with('data', $data);
    }
    public function create(Request $request, $product_id)
    {
        $categorydata = DB::table('categories')
            ->groupBy('category_name')
            ->where('delete_status','Available')
            ->get();
        $dataDire = DB::table('Hierarchy')
            ->groupBy('directorate_name')
            ->get();
        $dataregio = DB::table('regions')
            ->groupBy('conservancy')
            ->get();
        $dataDivi = DB::table('Hierarchy')
            ->groupBy('directorate_name')
            ->get();
        $division_assign = assign::orderBy('id','DESC')
            ->where('product_id',$product_id)
            ->where('delete_status','Available')
            ->get();
        
        $data =DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->where('product_id', $product_id)
            ->get();
        $dataproduct_id =DB::table('products')->where('product_id', $product_id)->get();
        $divisiondata =DB::table('Assign')->where('product_id', $product_id)->get();
        //dd($data->serial_No);
        //dd($data);
        return view('inventory/assign/create')
        ->with('dataDire', $dataDire)
        ->with('categorydata', $categorydata)
        ->with('data', $data)
        ->with('dataproduct_id', $dataproduct_id)
        ->with('divisiondata', $divisiondata)
        ->with('dataDivi', $dataDivi)
        ->with('division_assign', $division_assign)
        ->with('dataregio', $dataregio);
    }
    function filterDivision(Request $request)
    {

        $select = $request->get('select');
        $value = $request->get('value');
        $dependent = $request->get('dependent');
        $data = DB::table('Hierarchy')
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
    function regionfilter(Request $request)
    {

        $select = $request->get('select');
        $value = $request->get('value');
        $dependent = $request->get('dependent');
        $data = DB::table('regions')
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
                    //ADD NEW assign
    public function adddiv(Request $request, $product_id)
    {    
        $request['KFS_number'] = Str::upper($request['KFS_number']);
        $request['staff_name'] = Str::upper($request['staff_name']);
        $request['directorate_name'] = Str::upper($request['directorate_name']);
        $request['department_name'] = Str::upper($request['department_name']);
        $request['section_name'] = Str::upper($request['section_name']);
        $request['unit_name'] = Str::upper($request['unit_name']);
        $data =DB::table('products')->where('product_id', $product_id)->first();
        // $request->merge([
        //     'KFS_number' => strtoupper($request->input('KFS_number'))
        // ]);

        //dd($data->product_id);
            $validator = Validator::make($request->all(),[
                'staff_name'=>'required',
                //'KFS_number'=>'required|numeric|unique:Assign',
                //'KFS_number' => 'required|numeric',
                
                //'KFS_number' => ['required', 'regex:/^[A-Z]{2,3}\/\d{1,5}$/'],
                'KFS_number' => ['required', 'regex:/^([A-Z]{2,3}\/\d{1,5}|\d{1,13})$/'],
                'conservancy'=>'required',
                'county'=>'required',
                'directorate_name'=>'required', 
                // 'department_name'=>'required',
                // 'section_name'=>'required',
                // 'unit_name'=>'required',
                'product_id'=>'unique:Assign',

            ], [
                'KFS_number.regex' => 'The KFS number must be in the format "KF/12345", "KFS/999" or a number with up to 11 digits only.',
            ]
        );
           

        if(!$validator->passes()){
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
                $divi = new assign();
                $divi->staff_name = $request->staff_name;
                $divi->KFS_number = strtoupper($request->KFS_number);
                //$divi->KFS_number = $request->KFS_number;
                $divi->conservancy = $request->conservancy;  
                $divi->county = $request->county;
                $divi->directorate_name = $request->directorate_name;  
                $divi->department_name = $request->department_name;
                $divi->section_name = $request->section_name;
                $divi->unit_name = $request->unit_name;
                $divi->product_id= $data->product_id;
                $divi->user_id =  (Auth::user()->id);
                $divi->assign_date = Carbon::now()->format('Y-m-d');
                $divi->delete_status = 'Available';
                $query = $divi->save();

                 // Update the availability column in the products table
                DB::table('products')->where('product_id', $product_id)->update(['availability' => 0]);

                if(!$query){
                    return response()->json(['code'=>0,'msg'=>'Something went wrong']);
                }else{
                    return response()->json(['code'=>1,'msg'=>'New Assign has been successfully saved']);
                }
        }
    }
          //liveSaveData
    public function liveSaveData(Request $request, $product_id)
    {
        // Validate the request

        $validator = Validator::make($request->all(), [
            'staff_name' => 'nullable|string|max:255',
            //'KFS_number' => ['nullable', 'regex:/^[A-Z]{2,3}\/\d{1,5}$/'],
            //'KFS_number' => ['nullable', 'regex:/^[A-Z]{2,3}\/\d{1,5}$/'],
            ///'KFS_number' => 'nullable|integer',
            //'KFS_number' => 'nullable|string|max:255',
            'KFS_number' => ['required', 'regex:/^([A-Z]{2,3}\/\d{1,5}|\d{1,13})$/'],
            'conservancy' => 'nullable|string|max:255',
            'county' => 'nullable|string|max:255',
            'directorate_name' => 'nullable|string|max:255',
        ]);
    
        // If validation fails, return error response
        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        }
    
        // Get the authenticated user's ID
        $user_id = Auth::id();
    
        // Collect the relevant fields from the request
        $assignData = $request->only([
            'staff_name', 'KFS_number', 'conservancy', 'county', 'directorate_name',
            'department_name', 'section_name', 'unit_name'
        ]);
    
        // Convert data to uppercase
        foreach (['KFS_number','staff_name', 'directorate_name', 'department_name', 'section_name', 'unit_name'] as $field) {
            if (isset($request[$field])) {
                $assignData[$field] = strtoupper($request[$field]);
            }
        }
    
        $assignData['user_id'] = $user_id;
    
        // Find the existing assign record by product_id
        $assign = Assign::where('product_id', $product_id)->first();
    
        // If the assign record exists, update its fields
        if ($assign) {
            // Check if the status is 'Transfer' or 'Rejected'
            if (in_array($assign->status, ['Transfer', 'Rejected'])) {
                $message = $assign->status === 'Transfer' ? 'Cannot update the record until the Transfer is approved by Administrator' : 'Cannot update the record until the Rejected is approved by Administrator';
                return response()->json(['status' => 'fail', 'message' => $message]);
            }
    
            // Check if the status is 'Approved' or 'Assigned'
            // if ($assign->status === 'Approved' || $assign->status === 'Assigned') {
            //     // If status is 'Approved', update it to 'Assigned'
            //     if ($assign->status === 'Approved') {
            //         $assign->status = 'Assigned';
            //         $assign->assign_date = Carbon::now()->format('Y-m-d'); // Update the assign_date to the current date
            //     }
            
            // Check if the status is 'Approved', 'Returned', or 'Assigned'
            if (in_array($assign->status, ['Approved', 'Returned', 'Assigned'])) {
                // If status is 'Approved' or 'Returned', update it to 'Assigned'
                if (in_array($assign->status, ['Approved', 'Returned'])) {
                    $assign->status = 'Assigned';
                    $assign->assign_date = Carbon::now()->format('Y-m-d'); // Update the assign_date to the current date
                }
    
                // Update the other fields
                $assign->fill($assignData);
                $assign->delete_status = 'Available';
                $assign->save();

                // Update the availability column in the products table
                DB::table('products')->where('product_id', $product_id)->update(['availability' => 0]);
    
                return response()->json(['status' => 'success', 'message' => 'Data updated successfully']);
            } else {
                return response()->json(['status' => 'fail', 'message' => 'Record must be approved before updating.']);
            }
        } else {
            // If the assign record doesn't exist, return an error message
            return response()->json(['status' => 'fail', 'message' => 'Assign record does not exist for the given product.']);
            // // If the assign record doesn't exist, create a new one
            // $assignData['product_id'] = $product_id;
            // $assignData['status'] = 'Assigned'; // Set status to Assigned
            // $assignData['assign_date'] = Carbon::now()->format('Y-m-d');
            // $assign = Assign::create($assignData);

            // // Update the availability column in the products table
            // DB::table('products')->where('product_id', $product_id)->update(['availability' => 0]);
    
            // return response()->json(['status' => 'success', 'message' => 'Data updated successfully']);
        }
    }
          
    public function oldliveSaveData(Request $request, $product_id)
    {

        $validator = Validator::make($request->all(), [
            'staff_name' => 'nullable|string|max:255',
            'KFS_number' => 'nullable|integer',
            'conservancy' => 'nullable|string|max:255',
            'county' => 'nullable|string|max:255',
            'directorate_name' => 'nullable|string|max:255',
        ]);

         // If validation fails, return error response
        if(!$validator->passes()){
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }
            // Get the authenticated user's ID
        $user_id = Auth::id();


        $assignData = $request->only([
            'staff_name', 'KFS_number', 'conservancy', 'county', 'directorate_name',
            'department_name', 'section_name', 'unit_name'
        ]);


            // Capitalize the first letter of each relevant field
        // $fieldsToCapitalize = [
        //     'staff_name', 'directorate_name',
        //     'department_name', 'section_name', 'unit_name'
        // ];

        // foreach ($fieldsToCapitalize as $field) {
        //     if (isset($request[$field])) {
        //         $assignData[$field] = ucfirst(strtolower($request[$field]));
        //     }
        // }


            // Convert data to uppercase
        if (isset($request['staff_name'])) {
            $assignData['staff_name'] = strtoupper($request['staff_name']);
        }
        if (isset($request['directorate_name'])) {
            $assignData['directorate_name'] = strtoupper($request['directorate_name']);
        }
        if (isset($request['department_name'])) {
            $assignData['department_name'] = strtoupper($request['department_name']);
        }
        if (isset($request['section_name'])) {
            $assignData['section_name'] = strtoupper($request['section_name']);
        }
        if (isset($request['unit_name'])) {
            $assignData['unit_name'] = strtoupper($request['unit_name']);
        }
        //$assignData['assign_date'] = Carbon::now()->format('Y-m-d');
        $assignData['user_id'] = Auth::id();

         // Find the existing assign record by product_id
        $assign = Assign::where('product_id', $product_id)->first();

        // If the assign record exists, update its fields
        if ($assign) {
                // Check if the status is 'Transfer'
                if ($assign->status === 'Transfer') {
                    return response()->json(['status' => 'fail', 'message' => 'Cannot update the record until the Transfer is approved by Administrator']);
                }
                // Check if the status is 'Rejected'
                if ($assign->status === 'Rejected') {
                    return response()->json(['status' => 'fail', 'message' => 'Cannot update the record until the Rejected is approved by Administrator']);
                }

                // Check if the status is 'Approved'
                if ($assign->status === 'Approved') {
                    // Set the status to 'Assigned'
                    $assignData['status'] = 'Assigned';

                    // Check if assign_date is already set
                    if (!$assign->assign_date) {
                        $assignData['assign_date'] = Carbon::now()->format('Y-m-d');
                    } else {
                        // Remove assign_date from $assignData to prevent update
                        unset($assignData['assign_date']);
                    }
            $assign->update($assignData);
        } else {
            return response()->json(['status' => 'fail', 'message' => 'Record must be approved before updating.']);
        }
        
        } else {
            // If the assign record doesn't exist, create a new one
            $assignData['product_id'] = $product_id;
            $assignData['status'] = 'Assigned'; // Set status to Assigned
            if (!isset($assignData['assign_date'])) {
                $assignData['assign_date'] = Carbon::now()->format('Y-m-d');
            }
            // $assignData['product_id'] = $product_id;
            // $assign = Assign::create($assignData);
        }

        return response()->json(['status' => 'success', 'message' => 'Data updated successfully']);
    }


        // GET ALL division
    public function getdivisionList(Request $request, $product_id)
    {
            
            $divi = assign::orderBy('id','ASC')
                ->where('product_id', $product_id)
                ->where('delete_status','Available')
                ->get();
            
            //dd($cat->all());
            return DataTables::of($divi)
                                ->addIndexColumn()
                                ->addColumn('actions', function($row){
                                    return '<div class="btn-group">
                                                <button class="btn btn-sm btn-primary" data-id="'.$row['id'].'" id="edittransferBtn"><i class="fa-solid fa-pen"></i>Transfer</button>
                                                <button class="btn btn-sm btn-info" data-id="'.$row['id'].'" id="editreturnBtn"><i class="fa-solid fa-rotate-left"></i>Return</button>
                                                <button class="btn btn-sm btn-danger" data-id="'.$row['id'].'" id="deletedivisionBtn"><i class="fa-solid fa-trash"></i>Delete</button>
                                            </div>';
                                })
                                ->addColumn('checkbox', function($row){
                                    return '<input type="checkbox" name="assign_checkbox" data-id="'.$row['id'].'"><label></label>';
                                })
                            
                                ->rawColumns(['actions','checkbox'])
                                ->make(true);
    }

        //GET department DETAILS
    public function getdivisionDetails(Request $request)
    {
        $assign_id = $request->assign_id;
        $divisionDetails = assign::find($assign_id);
        return response()->json(['details'=>$divisionDetails]);
    }
    // DELETE department RECORD
    public function deletedivision(Request $request)
    {
        $assign_id = $request->assign_id;

        $query = assign::findOrFail($assign_id);
        $query->update(['delete_status' => 'Removed']);

        // Update the availability column in the products table to 1
        $product = products::find($query->product_id);
        if ($product) {
            $product->availability = 1;
            $product->save();
        }

        if ($query && $product) {
            return response()->json(['code' => 1, 'msg' => 'Division has been deleted and product availability updated']);
        } else {
            return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
        }
    }

    public function olddeletedivision(Request $request)
    {
        $assign_id = $request->assign_id;
        //$query = category::orderBy('category_id','DESC')->first();
        //$query = category::find($category_id)->delete();
            
        $query = assign::findOrFail($assign_id);
        $query->update(['delete_status' => ('Removed')]);
        $query->save();
        if($query){
            return response()->json(['code'=>1, 'msg'=>'Division has been deleted from database']);
        }else{
            return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
        }
    }


    public function deleteSelecteddivision(Request $request)
    {
        $assign_ids = $request->assign_ids;
        //category::whereIn('id', $category_ids)->delete();
        $query = assign::whereIn('id', $assign_ids);
        $query->update(['delete_status' => ('Removed')]);
        //$query->save();
        return response()->json(['code'=>1, 'msg'=>'Division have been deleted from database']); 
    }
    public function getissuenote($id)
    {
        $assign = DB::table('Assign')
            ->leftJoin('users', 'Assign_History.user_id', '=', 'users.id')
            ->leftJoin('products', 'Assign_History.product_id', '=', 'products.product_id')
            ->leftJoin('Assign', 'Assign_History.assign_id', '=', 'Assign.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Assign_History.*',
                'users.name as user_name', 
                'products.model as product_name',
                'categories.category_name as category_name',
                'makes.make_name as make_name'
            )
            ->where('Assign_History.assign_history_id', $id)
            ->first();
    
        if (!$assignHistory) {
            abort(404, 'Assign History not found');
        }
    
        return view('reportpanel.AssignHistoryreports.issue_note', compact('assignHistory'));
    }
}