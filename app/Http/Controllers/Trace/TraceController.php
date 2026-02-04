<?php

namespace App\Http\Controllers\Trace;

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

class TraceController extends Controller
{
    //
    public function index($product_id)
    {
        // Fetch the return history along with related data
        $returnHistories = DB::table('Return_Histories')
            ->leftJoin('products', 'Return_Histories.product_id', '=', 'products.product_id')
            //->leftJoin('Assign_History', 'Return_Histories.product_id', '=', 'Assign_History.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Return_Histories.*',
                'products.model as product_name',
                'categories.category_name as category_name',
                'makes.make_name as make_name',
                //'Assign_History.assign_date as previous_assign_date'
            )
            ->where('Return_Histories.product_id', $product_id)
            //->distinct()
            ->get();

        $productAssignHistories = DB::table('Assign_History')
            //->leftJoin('Assign', 'Assign_History.assign_id', '=', 'Assign.id')
            ->leftJoin('products', 'Assign_History.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Assign_History.*',
                'products.model as product_name',
                'categories.category_name as category_name',
                'makes.make_name as make_name',
                //'Assign.status as current_status', // Add current status from the Assign table
                'Assign_History.assign_date as previous_assign_date'
                //'Assign_History.assign_reason as assign_reason'
            )
            ->where('Assign_History.product_id', $product_id)
            ->get();
        

        $productAssigncurrent = DB::table('Assign')
            ->leftJoin('products', 'Assign.product_id', '=', 'products.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->select(
                'Assign.*',
                'products.model as product_name',
                'categories.category_name as category_name',
                'makes.make_name as make_name',
                'products.availability',
                'Assign.status as current_status',
                DB::raw("CONCAT_WS(', ', Assign.conservancy, Assign.county, Assign.directorate_name, Assign.department_name, Assign.section_name, Assign.unit_name) as current_location"),
                'Assign.assign_date as Product_assign_date',
            )
            ->where('Assign.product_id', $product_id)
            ->get();
            //dd($productAssigncurrent);

        if ($productAssignHistories->isEmpty()) {
            abort(404, 'Product History not found');
        }

        return view('inventory.assign.traceproduct.trace_returned.index', compact('returnHistories','productAssignHistories','productAssigncurrent'));
    }

}
