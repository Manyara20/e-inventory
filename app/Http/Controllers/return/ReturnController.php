<?php

namespace App\Http\Controllers\return;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\directorate;
use App\Models\department;
use App\Models\section;
use App\Models\assign;
use App\Models\AssignHistory;
use App\Models\ReturnHistory;
use App\Models\regions;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ReturnController extends Controller
{
    //
    //UPDATE assign DETAILS
    public function updatereturnDetails(Request $request, $product_id)
    {
        $assigndata =DB::table('Assign')->where('product_id', $product_id)->first();
        // 'assign_id','user_id','product_id','staff_name','assign_date','KFS_number','conservancy','county','directorate_name','department_name','section_name',
        // 'unit_name','delete_status','transfer_reason','status','old_created_at','old_updated_at'
            // Insert current data into assign_history table
            // AssignHistory::updateOrCreate(
            // ['product_id' => $assigndata->product_id],
            // [
            //     'product_id' => $assigndata->product_id,
            //     'assign_id' => $assigndata->id,
            //     'user_id' => $assigndata->user_id,
            //     'staff_name' => $assigndata->staff_name,
            //     'assign_date' => $assigndata->assign_date,
            //     'KFS_number' => $assigndata->KFS_number,
            //     'conservancy' => $assigndata->conservancy,
            //     'county' => $assigndata->county,
            //     'directorate_name' => $assigndata->directorate_name,
            //     'department_name' => $assigndata->department_name,
            //     'section_name' => $assigndata->section_name,
            //     'unit_name' => $assigndata->unit_name,
            //     'delete_status' => $assigndata->delete_status,
            //     'transfer_reason' => $assigndata->transfer_reason,
            //     'transfer_reason' => $assigndata->transfer_reason,
            //     'return_reason' => $assigndata->return_reason,
            //     'status' => $assigndata->status,
            //     'old_created_at' => $assigndata->created_at,
            //     'old_updated_at' => $assigndata->updated_at
            // ]
            AssignHistory::create([
                'product_id' => $assigndata->product_id,
                'assign_id' => $assigndata->id,
                'user_id' => $assigndata->user_id,
                'staff_name' => $assigndata->staff_name,
                'assign_date' => $assigndata->assign_date,
                'KFS_number' => $assigndata->KFS_number,
                'conservancy' => $assigndata->conservancy,
                'county' => $assigndata->county,
                'directorate_name' => $assigndata->directorate_name,
                'department_name' => $assigndata->department_name,
                'section_name' => $assigndata->section_name,
                'unit_name' => $assigndata->unit_name,
                'delete_status' => $assigndata->delete_status,
                'transfer_reason' => $assigndata->transfer_reason,
                'return_reason' => $assigndata->return_reason,
                'status' => $assigndata->status,
                'old_created_at' => $assigndata->created_at,
                'old_updated_at' => $assigndata->updated_at
            ]
        );

        //assign_history::updateOrCreate(['product_id'=>$assigndata->product_id]
        
        $assign_id = $request->sid;

        $validator = \Validator::make($request->all(),[
            'staff_name' => 'required|string|max:255',
            'KFS_number' => 'required|integer',
            'return_reason' => 'required|string|max:255',
            //'product_id'=>'unique:Assign,product_id,'.$product_id,
        ]);

        if(!$validator->passes()){
                return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
                
            $retu = assign::find($assign_id);
            $retu->staff_name = $request->staff_name;
            $retu->KFS_number = $request->KFS_number;
            $retu->return_reason = $request->return_reason;
            $retu ->status = 'Returned';
            $retu ->delete_status = 'Available';
            $retu->product_id= $assigndata->product_id;
            $retu->user_id =  (Auth::user()->id);

            // Set section_name to null
            $retu->conservancy = null;
            $retu->county = null;
            $retu->directorate_name = null;
            $retu->department_name = null;
            $retu->section_name = null;
            $retu->unit_name = null;

            $query = $retu->save();

            // Insert into ReturnHistories table
            ReturnHistory::create([
                'product_id' => $retu->product_id,
                'staff_name' => $retu->staff_name,
                'KFS_number' => $retu->KFS_number,
                'return_reason' => $retu->return_reason,
                'return_date' => now(),
            ]);
            // Update the availability column in the products table
            DB::table('products')->where('product_id', $product_id)->update(['availability' => 1]);

            if($query){
                return response()->json(['code'=>1, 'msg'=>'Returnrd Details have Been updated']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    }
}
