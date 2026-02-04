<?php

namespace App\Http\Controllers\model;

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

class DeviceModelController extends Controller
{
    //
      // Display the device models
    public function index(Request $request)
    {
        // $datamodel = DeviceModel::orderBy('model_id', 'DESC')
        //     ->where('delete_status', 'Available')
        //     ->get();
        $datamake = Make::orderBy('make_id', 'DESC')
            ->where('delete_status', 'Available')
            ->get();
        $datacat = Category::orderBy('category_id', 'DESC')
            ->where('delete_status', 'Available')
            ->get();
        // $datamake = Make::all();
        // $datacat = Category::all();

        return view('settings.devicemodel.index', compact('datamake', 'datacat'));
    }

    // Add a new device model
    public function addmodel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'model_name' => 'required|unique:models',
            'make_id' => 'required|exists:makes,make_id',
            'category_id' => 'required|exists:categories,category_id',
        ]);

        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        } else {
            $model = new DeviceModel();
            $model->model_name = strtoupper($request->model_name);
            $model->make_id = $request->make_id;
            $model->category_id = $request->category_id;
            $model->user_id = Auth::user()->id;
            $query = $model->save();

            if (!$query) {
                return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
            } else {
                return response()->json(['code' => 1, 'msg' => 'New Model has been successfully saved']);
            }
        }
    }

    // Get the list of device models
    public function getmodelList(Request $request)
    {
        $models = DeviceModel::with(['make', 'category'])
            ->orderBy('model_id', 'ASC')
            ->where('delete_status', 'Available')
            ->get();

        return DataTables::of($models)
            ->addIndexColumn()
            ->addColumn('make_name', function ($model) {
                return $model->make->make_name ?? 'N/A'; // Adjust if make_name field is different
            })
            ->addColumn('category_name', function ($model) {
                return $model->category->category_name ?? 'N/A'; // Adjust if category_name field is different
            })
            ->addColumn('actions', function($row) {
                return '<div class="btn-group">
                            <button class="btn btn-sm btn-primary" data-id="'.$row->model_id.'" id="editmodelBtn">Update</button>
                            <button class="btn btn-sm btn-danger" data-id="'.$row->model_id.'" id="deletemodelBtn">Delete</button>
                        </div>';
            })
            ->addColumn('checkbox', function($row) {
                return '<input type="checkbox" name="model_checkbox" data-id="'.$row->model_id.'"><label></label>';
            })
            ->rawColumns(['actions', 'checkbox'])
            ->make(true);
    }

    // public function getmodelList(Request $request)
    // {
    //     $models = DeviceModel::orderBy('model_id', 'ASC')
    //         ->where('delete_status', 'Available')
    //         ->get();

    //     return DataTables::of($models)
    //         ->addIndexColumn()
    //         ->addColumn('actions', function($row){
    //             return '<div class="btn-group">
    //                         <button class="btn btn-sm btn-primary" data-id="'.$row['model_id'].'" id="editmodelBtn">Update</button>
    //                         <button class="btn btn-sm btn-danger" data-id="'.$row['model_id'].'" id="deletemodelBtn">Delete</button>
    //                     </div>';
    //         })
    //         ->addColumn('checkbox', function($row){
    //             return '<input type="checkbox" name="model_checkbox" data-id="'.$row['model_id'].'"><label></label>';
    //         })
    //         ->rawColumns(['actions', 'checkbox'])
    //         ->make(true);
    // }

    // Get details of a specific device model
    public function getmodelDetails(Request $request)
    {
        $model_id = $request->model_id;
        $modelDetails = DeviceModel::find($model_id);
        Log::info('Fetching details for model_id: ' . $model_id); // Log the model_id
        if ($modelDetails) {
            return response()->json(['details' => $modelDetails]);
        } else {
            Log::error('Model not found for model_id: ' . $model_id); // Log the error
            return response()->json(['code' => 0, 'msg' => 'Model not found']);
        }
    }

    // Update details of a specific device model
    public function updatemodelDetails(Request $request)
    {
        $model_id = $request->cid;
        Log::info('Model ID: ' . $model_id);

        // Validate the request
        $validator = Validator::make($request->all(), [
            'model_name' => 'required|unique:models,model_name,' . $model_id . ',model_id',
            'make_id' => 'required|exists:makes,make_id',
            'category_id' => 'required|exists:categories,category_id',
        ]);

        // Check if validation fails
        if (!$validator->passes()) {
            return response()->json(['code' => 0, 'error' => $validator->errors()->toArray()]);
        } else {
            // Find the model by its ID
            $model = DeviceModel::findOrFail($model_id);
            Log::info('Model Found: ' . json_encode($model));

            // Update model attributes
            $model->model_name = strtoupper($request->model_name);
            $model->make_id = $request->make_id;
            $model->category_id = $request->category_id;
            $model->user_id = Auth::user()->id;

            // Save the updated model
            $query = $model->save();

            // Check if the save was successful
            if ($query) {
                return response()->json(['code' => 1, 'msg' => 'Model details have been updated']);
            } else {
                return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
            }
        }
    }


    // Delete a specific device model
    public function deletemodel(Request $request)
    {
        $model_id = $request->model_id;

        $query = DeviceModel::findOrFail($model_id);
        $query->update([
            'delete_status' => 'Not Available',
            'model_name' => 'Deleted'
        ]);
        $query->save();
        if ($query) {
            return response()->json(['code' => 1, 'msg' => 'Model has been deleted from the database']);
        } else {
            return response()->json(['code' => 0, 'msg' => 'Something went wrong']);
        }
    }

    // Delete selected device models
    public function deleteSelectedmodel(Request $request)
    {
        $model_ids = $request->model_ids;

        Log::info('Received model_ids: ', ['model_ids' => $model_ids]);

        if (is_null($model_ids) || !is_array($model_ids) || count($model_ids) == 0) {
            return response()->json(['code' => 0, 'msg' => 'No Model selected for deletion']);
        }

        $query = DeviceModel::whereIn('model_id', $model_ids);
        $query->update([
            'delete_status' => 'Not Available',
            'model_name' => 'Deleted'
        ]);
        return response()->json(['code' => 1, 'msg' => 'Models have been deleted from the database']);
    }
}
