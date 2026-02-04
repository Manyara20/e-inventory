<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\permissions;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\companies;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use App\Rules\UpperCase;
use Illuminate\Support\Facades\Validator;
use DataTables;
use Illuminate\Support\Str;
use App\Rules\PhoneNumber;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Permission;

class PermissionsController extends Controller
{
    //
    function __construct()
    {
        // createpermissions permissions
         $this->middleware('permission:permissions-list|permissions-view|permissions-create|permissions-edit|permissions-delete', ['only' => ['index','store']]);
         $this->middleware('permission:permissions-create', ['only' => ['create','store']]);
         $this->middleware('permission:permissions-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:permissions-delete', ['only' => ['destroy']]);
         $this->middleware('permission:permissions-view', ['only' => ['show']]);
    }

    public function index(Request $request): View
    {
        $permissions = new permissions;
        $permissions = permissions::orderBy('id','DESC')
            ->where('delete_status','Available')
            ->get();
            //->paginate(5);
          //$permissions = permissions::orderBy('id','DESC')->get();
        return view('admin.permissions.index',compact('permissions'))
            ->with('i', ($request->input('page', 1) - 1) * 5)
        ->with('permissions', $permissions);
    }
    public function show(Request $request, $id)
    {
        $permissions = new permissions;
        $permission = permissions::where('id', $id)
                    ->where('delete_status', 'Available')
                    ->first();
        if (!$permission) {
            return redirect()->route('permissions.index')->with('error', 'Permissions not found');
        }
        return view('admin.permissions.show',compact('permission'))

        ->with('permission', $permission);
    }
    public function create(Request $request): View
    {
        return view('admin.permissions.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:permissions',
            'guard_name' => 'required',
        ]);
    
        $permission = new permissions();
        $permission->name = $request->get('name');
        $permission->guard_name = $request->get('guard_name');
    
        // Assuming you have a user logged in
        $user = Auth::user();
    
        // store the user_id
        if ($user) {
            $permission->user_id = $user->id;
        }
    
        $permission->save();
    
        Session::flash('success', 'Permission added successfully!');
        return redirect()->route('permissions.index')->with('message', 'Permission created successfully');
    }    

        // for editing entry2
    public function edit(Request $request, $id)
    {
        $permission = permissions::find($id);
        return view('admin.permissions.edit', compact('permission'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:permissions,name,'.$id,
            'guard_name' => 'required',
        ]);

        $permission = permissions::find($id);
        $permission->name = $request->get('name');
        $permission->guard_name = $request->get('guard_name');
        
        // Assuming you have a user logged in
        $user = Auth::user();

        // Update the user_id if a user is logged in
        if ($user) {
            $permission->user_id = $user->id;
        }

        $permission->save();

        Session::flash('success', 'Permission updated successfully!');
        return redirect()->route('permissions.index')->with('message', 'Permission updated successfully');
    }
    public function destroy($id)
    {
        //
        $permission = permissions::find($id);
        
        if ($permission) {
            $permission->delete_status = 'Not Available';
            $permission->save();
            return redirect()->route('permissions.index')->with('message', 'permissions deleted successfully');
        } else {
            return redirect()->route('permissions.index')->with('error', 'Permission not found');
        }
        // DB::delete('DELETE FROM permissions WHERE id = ?',[$id]);
        // return redirect('showpermissions')->with('message','permissions deleted successfully');
    }
    public function selectAll(Request $request)
    {
        $permissions = permissions::pluck('id')->toArray(); 
        return response()->json([
            'permissions' => $permissions
        ]);
        // $permissions = permissions::all(['id', 'name']);
        // return response()->json($permissions);
    }

    public function unselectAll(Request $request)
    {
        return response()->json([]);
    }
}