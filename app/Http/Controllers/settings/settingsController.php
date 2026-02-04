<?php

namespace App\Http\Controllers\settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;
use Auth;
use App\Models\Make;

class settingsController extends Controller
{
    //
    public function index()
    {
        return view('settings/index');
    }
    

    // public function makeindex(Request $request)
    // {
    //     $datamak = new Make;

    //     $datamak = Make::orderBy('make_id','DESC')
    //         ->where('delete_status','Available')
    //         ->get();

    //     return view('settings/devicemake/index', compact('datamak'));
    // }
}
