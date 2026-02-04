<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportPanelController extends Controller
{
    //
    public function __construct()
    {
        // Auth Check verification
        //$this->middleware(['auth', 'verified', 'check.status']);
        // Middleware for managing user permissions
        $this->middleware('permission:Report-list|Report-panel|', ['only' => ['index', 'show']]);
        $this->middleware('permission:Report-panel', ['only' => ['index']]);
    }
    public function index()
    {
        return view('reportpanel/index');
    }
}
