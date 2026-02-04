<?php

namespace App\Http\Controllers\lifecycle;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\directorate;
use App\Models\department;
use App\Models\DocumentLog;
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

class ProductLifecycleController extends Controller
{
    //
    public function index()
    {
        $conditions = ['Damaged', 'Under Repair', 'End of Life', 'End of Support'];
        $products = products::whereIn('condition_status', $conditions)
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            ->get();
        $AvailableProducts = Products::select(
                'products.*',
                'categories.category_name',
                'makes.make_name',
                DB::raw("
                        CASE
                            WHEN products.condition_status IN ('Damaged', 'Under Repair', 'End of Life', 'End of Support') THEN 0
                            ELSE products.availability
                        END as availability
                    ")
                )
            ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
            ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
            //->where('products.user_id', Auth::id())
            ->orderBy('products.product_id', 'DESC')
            ->get();

        $statusdata = DB::table('Condition')
            ->groupBy('condition_name')
            ->where('delete_status','Available')
            ->get();

        return view('inventory.lifecycle.index', compact('products','statusdata','AvailableProducts'));
    }
    public function show($product_id)
    {
        $product = Products::select(
            'products.*',
            'categories.category_name',
            'makes.make_name',
            'products.serial_No As serial'
        )

        ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
        ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
        ->where('products.product_id', $product_id)
        ->firstOrFail();
        //$documentLog = DocumentLog::where('product_id', $product->product_id)->first();
        $documentLog = DocumentLog::where('product_id', $product_id)->latest()->first();
        $canGenerateNew = true;
        
        if ($documentLog) {
            $expirationTime = Carbon::parse($documentLog->created_at)->addDay(); // expire after 24 hours
            $now = Carbon::now();
        
            if ($now->lessThan($expirationTime)) {
                $canGenerateNew = false;
            }
        }

        // if ($documentLog) {
        //     $expirationTime = Carbon::parse($documentLog->created_at)->addDays(3); // e.g. expire after 3 days
        //     $now = Carbon::now();
    
        //     if ($now->lessThan($expirationTime)) {
        //         $canGenerateNew = false;
        //     }
        // }
        //$product = products::findOrFail($product_id);
        $reasonNotInUse = $product->condition_status; // Assuming the condition_status is the reason

        return view('inventory.lifecycle.show', compact('product', 'reasonNotInUse', 'documentLog', 'canGenerateNew'));
    }


}
