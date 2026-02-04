<?php

namespace App\Http\Controllers\transfer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\directorate;
use App\Models\department;
use App\Models\section;
use App\Models\assign;
use App\Models\AssignHistory;
use App\Models\regions;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SweetAlert;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TransferController extends Controller
{
    //
    //UPDATE assign DETAILS
    public function updatetransferDetails(Request $request, $product_id)
    {
        $assigndata =DB::table('Assign')->where('product_id', $product_id)->first();
        // 'assign_id','user_id','product_id','staff_name','assign_date','KFS_number','conservancy','county','directorate_name','department_name','section_name',
        // 'unit_name','delete_status','transfer_reason','status','old_created_at','old_updated_at'
           // Insert current data into assign_history table
        //    AssignHistory::updateOrCreate(
        //     ['product_id' => $assigndata->product_id],
        AssignHistory::create(
            [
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
                'reject_reason' => $assigndata->reject_reason,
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
            'transfer_reason' => 'required|string|max:255',
            //'product_id'=>'unique:Assign,product_id,'.$product_id,
        ]);

        if(!$validator->passes()){
                return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
        }else{
                
            $tran = assign::find($assign_id);
            $tran->staff_name = $request->staff_name;
            $tran->KFS_number = $request->KFS_number;
            $tran->transfer_reason = $request->transfer_reason;
            $tran ->status = 'Transfer';
            $tran ->delete_status = 'Available';
            $tran->product_id= $assigndata->product_id;
            $tran->user_id =  (Auth::user()->id);

            // Set section_name to null
            $tran->conservancy = null;
            $tran->county = null;
            $tran->directorate_name = null;
            $tran->department_name = null;
            $tran->section_name = null;
            $tran->unit_name = null;

            $query = $tran->save();

            if($query){
                return response()->json(['code'=>1, 'msg'=>'Transfer Details have Been updated']);
            }else{
                return response()->json(['code'=>0, 'msg'=>'Something went wrong']);
            }
        }
    }
    public function approveTransfer(Request $request)
    {
        $product_id = $request->input('product_id');

        $assign = assign::where('product_id', $product_id)->first();

        if ($assign) {
            if ($assign->status == 'Transfer') {
                $assign->status = 'Approved';
                $assign->save();

                return response()->json(['status' => 'success', 'message' => 'Transfer approved successfully.']);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Transfer not in pending status.']);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Assign record not found.']);
        }
    }
    public function approveRejected(Request $request)
    {
        $product_id = $request->input('product_id');

        $assign = assign::where('product_id', $product_id)->first();

        if ($assign) {
            if ($assign->status == 'Rejected') {
                $assign->status = 'Approved';
                $assign->save();

                return response()->json(['status' => 'success', 'message' => 'Transfer approved successfully.']);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Transfer not in pending status.']);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Assign record not found.']);
        }
    }
    public function rejectTransfer(Request $request)
    {
        // Validate the request
        $request->validate([
            'product_id' => 'required|integer|exists:Assign,product_id',
            'reject_reason' => 'required|string|max:255',
        ]);

        // Find the assign record by product_id
        $assign = Assign::where('product_id', $request->product_id)->first();

        // Update the status and reason
        if ($assign) {
            $assign->status = 'Rejected';
            $assign->reject_reason = $request->reject_reason;
            $assign->save();

            return response()->json(['status' => 'success', 'message' => 'Transfer rejected successfully']);
        }

        return response()->json(['status' => 'error', 'message' => 'Failed to reject transfer'], 400);
    }
}
