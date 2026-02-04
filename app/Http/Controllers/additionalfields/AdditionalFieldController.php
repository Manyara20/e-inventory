<?php

namespace App\Http\Controllers\additionalfields;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\AdditionalField;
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


class AdditionalFieldController extends Controller
{
    //
    // Display the additional fields view
    public function index(Request $request)
    {
        // $datafields = AdditionalField::orderBy('additional_field_id', 'DESC')
        //     ->where('delete_status', 'Available')
        //     ->get();
        $datacat = Category::orderBy('category_id', 'DESC')
            ->where('delete_status', 'Available')
            ->get();
    
        return view('settings.additional_fields.index', compact('datacat'));
    }
    
    // Add a new additional field
    public function addfield(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'label' => 'required',
            //'label' => 'required|unique:additional_fields',
            'type' => 'required',
            'name' => 'required',
            'category_id' => 'required|exists:categories,category_id',
            'placeholder' => 'nullable',
        ]);
    
        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        } else {
            $field = new AdditionalField();
            $field->label = strtoupper($request->label);
            $field->type = ucfirst(strtolower($request->type));
            $field->name = ucfirst(strtolower($request->name));
            $field->category_id = $request->category_id;
            $field->placeholder = ucfirst(strtolower($request->placeholder));
            $field->user_id = Auth::user()->id;
            $query = $field->save();
    
            if (!$query) {
                return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
            } else {
                return response()->json(['code' => 1, 'msg' => 'New Field has been successfully saved']);
            }
        }
    }
    
    // Get the list of additional fields
    public function getfieldList(Request $request)
    {
        $fields = AdditionalField::with('category')
            ->orderBy('additional_field_id', 'ASC')
            ->where('delete_status', 'Available')
            ->get();
    
        return DataTables::of($fields)
            ->addIndexColumn()
            ->addColumn('category_name', function ($field) {
                return $field->category->category_name ?? 'N/A'; // Adjust if category_name field is different
            })
            ->addColumn('actions', function($row) {
                return '<div class="btn-group">
                            <button class="btn btn-sm btn-primary" data-id="'.$row->additional_field_id.'" id="editfieldBtn">Update</button>
                            <button class="btn btn-sm btn-danger" data-id="'.$row->additional_field_id.'" id="deletefieldBtn">Delete</button>
                        </div>';
            })
            ->addColumn('checkbox', function($row) {
                return '<input type="checkbox" name="field_checkbox" data-id="'.$row->additional_field_id.'"><label></label>';
            })
            ->rawColumns(['actions', 'checkbox'])
            ->make(true);
    }
    
    // Get details of a specific additional field
    public function getfieldDetails(Request $request)
    {
        $additional_field_id = $request->additional_field_id;
        $fieldDetails = AdditionalField::find($additional_field_id);
        Log::info('Fetching details for additional_field_id: ' . $additional_field_id);
        if ($fieldDetails) {
            return response()->json(['details' => $fieldDetails]);
        } else {
            Log::error('Field not found for additional_field_id: ' . $additional_field_id);
            return response()->json(['code' => 0, 'msg' => 'Field not found']);
        }
    }
    
    // Update details of a specific additional field
    public function updatefieldDetails(Request $request)
    {
        $additional_field_id = $request->cid;
        Log::info('Additional Field ID: ' . $additional_field_id);
    
        // Validate the request
        $validator = Validator::make($request->all(), [
            'label' => 'required',
            //'label' => 'required|unique:additional_fields,label,' . $additional_field_id . ',additional_field_id',
            'type' => 'required',
            'name' => 'required',
            'category_id' => 'required|exists:categories,category_id',
            'placeholder' => 'nullable',
        ]);
    
        // Check if validation fails
        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        } else {
            // Find the field by its ID
            $field = AdditionalField::findOrFail($additional_field_id);
            Log::info('Field Found: ' . json_encode($field));
    
            // Update field attributes
            $field->label = strtoupper($request->label);
            $field->type = ucfirst(strtolower($request->type));
            $field->name = ucfirst(strtolower($request->name));
            $field->category_id = $request->category_id;
            $field->placeholder = ucfirst(strtolower($request->placeholder));
            $field->user_id = Auth::user()->id;
    
            // Save the updated field
            $query = $field->save();
    
            // Check if the save was successful
            if ($query) {
                return response()->json(['code' => 1, 'msg' => 'Field details have been updated']);
            } else {
                return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
            }
        }
    }
    
    // Delete a specific additional field
    public function deletefield(Request $request)
    {
        $additional_field_id = $request->additional_field_id;
    
        $query = AdditionalField::findOrFail($additional_field_id);
        $query->update([
            'delete_status' => 'Not Available',
            'label' => 'Deleted',
            'type' => 'Deleted',
            'name' => 'Deleted',
            'placeholder' => 'Deleted',
        ]);
        $query->save();
        if ($query) {
            return response()->json(['code' => 1, 'msg' => 'Field has been deleted from the database']);
        } else {
            return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
        }
    }
    
    // Delete selected additional fields
    public function deleteSelectedfield(Request $request)
    {
        $additional_field_ids = $request->additional_field_ids;
    
        Log::info('Received additional_field_ids: ', ['additional_field_ids' => $additional_field_ids]);
    
        if (is_null($additional_field_ids) || !is_array($additional_field_ids) || count($additional_field_ids) == 0) {
            return response()->json(['code' => 0, 'msg' => 'No Field selected for deletion']);
        }
    
        $query = AdditionalField::whereIn('additional_field_id', $additional_field_ids);
        $query->update([
            'delete_status' => 'Not Available',
            'label' => 'Deleted',
            'type' => 'Deleted',
            'name' => 'Deleted',
            'placeholder' => 'Deleted',
        ]);
        return response()->json(['code' => 1, 'msg' => 'Fields have been deleted from the database']);
    }
    
}
