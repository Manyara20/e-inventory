<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;
use Auth;
use App\Models\User;
use App\Models\CustomRole;
use App\Models\companies;
use Illuminate\Support\Facades\Hash;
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
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    //
    function __construct()
    {
       // createpermissions permissions
         $this->middleware('permission:role-list|role-view|role-create|role-edit|role-delete', ['only' => ['index','show']]);
         $this->middleware('permission:role-create', ['only' => ['create','store']]);
         $this->middleware('permission:role-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:role-delete', ['only' => ['destroy']]);
         $this->middleware('permission:role-view', ['only' => ['show']]);
    }
    public function index(Request $request): View
    {
        $roles = Role::orderBy('id','DESC')
            ->where('delete_status','Available')
            ->get();
            //->paginate(5);
        return view('admin.roles.index',compact('roles'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }
    public function create(): View
    {
        $permission = Permission::get();
        return view('admin.roles.create',compact('permission'));
    }
    public function store(Request $request): RedirectResponse
    {
        $this->validate($request, [
            'name' => 'required|unique:roles,name',
            'permission' => 'required',
        ]);
        // $roleData = [
        //     'name' => $request->input('name'),
        // ];
        // //logged in user call
        // $user = Auth::user();
        // if ($user) {
        //     $roleData['user_id'] = $user->id;
        // }

        // //$role = Role::create(['name' => $request->input('name')]);
        // $role = CustomRole::create($roleData);
        // // Retrieve permissions by ID
        // $permissions = Permission::whereIn('id', $request->input('permission'))->get();

        // $role->syncPermissions($request->input('permission'));

        // Get the authenticated user
        $user = Auth::user();

        // Create the role with user_id if user is logged in
        $role = CustomRole::create([
            'name' => $request->input('name'),
            'user_id' => $user ? $user->id : null,
        ]);

        // Retrieve permissions by ID
        $permissions = Permission::whereIn('id', $request->input('permission'))->get();

        // Sync permissions with the role
        $role->syncPermissions($permissions);
    
        return redirect()->route('roles.index')
                        ->with('success','Role created successfully');
    }
    public function show($id): View
    {
        $role = Role::find($id);
        if (!$role) {
            return redirect()->route('roles.index')->with('error', 'Role not found');
        }
        $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
            ->where("role_has_permissions.role_id",$id)
            ->get();
    
        return view('admin.roles.show',compact('role','rolePermissions'));
    }
    public function edit($id): View
    {
        $role = Role::find($id);
        $permission = Permission::get();
           // Check if the role exists
        if (!$role) {
            return redirect()->route('roles.index')->with('error', 'Role not found.');
        }
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
            ->all();
    
        return view('admin.roles.edit',compact('role','permission','rolePermissions'));
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
        ]);
    
        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();
    
        //$role->syncPermissions($request->input('permission'));
        // Retrieve permissions by ID
        $permissions = Permission::whereIn('id', $request->input('permission'))->get();
        // Sync permissions with the role
        $role->syncPermissions($permissions);
    
        return redirect()->route('roles.index')
                        ->with('success','Role updated successfully');
    }
    public function destroy($id): RedirectResponse
    {
        $role = Role::find($id);
    
        // Check if the role exists
        if (!$role) {
            return redirect()->route('roles.index')->with('error', 'roles not found.');
        }                
        if ($role) {
            $role->delete_status = 'Not Available';
            $role->save();
            return redirect()->route('roles.index')->with('message', 'Roles deleted successfully');
        } else {
            return redirect()->route('roles.index')->with('error', 'Roles not found');
        }
    }
}
