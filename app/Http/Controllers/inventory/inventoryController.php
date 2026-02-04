<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class inventoryController extends Controller
{
    //
    public function index()
    {
        return view('inventory/index');
    }
}
