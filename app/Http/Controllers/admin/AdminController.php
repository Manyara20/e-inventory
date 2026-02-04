<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;
use Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        // Auth Check verification
        //$this->middleware(['auth', 'verified', 'check.status']);
        // Middleware for managing user permissions
        $this->middleware('permission:Admin-panel|Admin-view|Admin-create|Admin-edit|Admin-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:Admin-panel', ['only' => ['index']]);
    }

    //
    public function index()
    {
        return view('admin/index');
    }
}
