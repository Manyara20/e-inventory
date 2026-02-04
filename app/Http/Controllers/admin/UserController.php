<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\country;
use App\Models\city;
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
use Illuminate\Support\Arr;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Exceptions\UnauthorizedException;

class UserController extends Controller
{
    //
    public function __construct()
    {
        // Middleware for managing user permissions
        $this->middleware('permission:user-list|user-view|user-create|user-edit|user-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
        $this->middleware('permission:user-view', ['only' => ['show']]);
        $this->middleware('permission:user-Activate', ['only' => ['activate']]);
        $this->middleware('permission:user-Deactivate', ['only' => ['deactivate']]);
        // $this->middleware('permission:user-active and deactivate', ['only' => ['toggleStatus']]);
    }
    public function index(Request $request): View
    {
        $user = Auth::user();
        $role = Auth::user()->roles->pluck('name');

        $Support_data = User::orderBy('id', 'DESC')
            ->role('Support')
            ->where('delete_status','Available')
            ->where('status', 'active')
            ->get();
            
        $admin_data = User::orderBy('id', 'DESC')
            ->role('Admin')
            ->where('delete_status','Available')
            ->whereIn('status', ['active', 'inactive'])
            ->get();
        $data = User::latest()->where('delete_status','Available')->get();
        //$data = User::latest()->paginate(5);
        //return view('admin.users.index',compact('data'))
        return view('admin.users.index',compact('data','Support_data','admin_data'))
            ->with('i', ($request->input('page', 1) - 1) * 5)
            ->with('role',$role);
    }
    public function profile(Request $request)
    {
        $user = Auth::user(); // Get the authenticated user
        $roles = $user->roles->pluck('name'); // Get the user's roles as a collection

        return view('admin.profile.index', compact('user', 'roles')); // Pass user and roles to the view
    }
    // Display the settings page
    public function settings(Request $request)
    {
        $user = Auth::user(); // Get the authenticated user
        return view('admin.setting.index', compact('user'));
    }

    // Update the user's settings
    public function updateSettings(Request $request)
    {
        $user = Auth::user(); // Get the authenticated user

        // Validate the request input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Update user details
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // Check if the new password is different from the old one
        if ($request->filled('password')) {
            if (Hash::check($request->input('password'), $user->password)) {
                return redirect()->back()->withErrors(['password' => 'The new password cannot be the same as the old password.']);
            } else {
                // Update the password if it's not the same as the old one
                $user->password = Hash::make($request->input('password'));
            }
        }

        // Handle avatar upload if provided
        if ($request->hasFile('avatar')) {
            // Create a unique filename using the username
            $filename = strtolower(str_replace(' ', '_', $user->name)) . '.' . $request->file('avatar')->getClientOriginalExtension();
            
            // Store the avatar in the 'public/avatars' directory in the storage folder
            $avatarPath = $request->file('avatar')->storeAs('avatars', $filename, 'public');
            $user->avatar_url = $avatarPath;
        }

        // Save the updated user details
        $user->save();

        return redirect('/profile')->withSuccess('Settings updated successfully!');
    }

    public function oldupdateSettings(Request $request)
    {
        $user = Auth::user(); // Get the authenticated user
    
        // Validate the request input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
    
        // Update user details
        $user->name = $request->input('name');
        $user->email = $request->input('email');
    
        // Check if the new password is different from the old one
        if ($request->filled('password')) {
            if (Hash::check($request->input('password'), $user->password)) {
                return redirect()->back()->withErrors(['password' => 'The new password cannot be the same as the old password.']);
            } else {
                // Update the password if it's not the same as the old one
                $user->password = Hash::make($request->input('password'));
            }
        }
    
        // Handle avatar upload if provided
        if ($request->hasFile('avatar')) {
            // Create a unique filename using the username
            $filename = strtolower(str_replace(' ', '_', $user->name)) . '.' . $request->file('avatar')->getClientOriginalExtension();
            
            // Store the avatar in the 'avatars' directory in the storage folder
            $avatarPath = $request->file('avatar')->storeAs('avatars', $filename);
            $user->avatar_url = $avatarPath;
        }
    
        // Save the updated user details
        $user->save();
    
        return redirect('/profile')->withSuccess('Settings updated successfully!');
    }      
    public function previewUserPhoto($user_id)
    {
        // Retrieve the user by ID
        $user = DB::table('users')->select('avatar_url')->where('id', $user_id)->first();
    
        // Check if the user has an avatar
        if ($user && $user->avatar_url) {
            $filePath = storage_path("app/public/{$user->avatar_url}");
            
            // Check if the file exists
            if (file_exists($filePath)) {
                return response()->file($filePath);
            }
        }
    
        // Return a default image if the user doesn't have an avatar
        return response()->file(public_path('storage/avatars/default.png'));
    }
    
    public function getAvatarUrl($userId)
    {
        $user = User::find($userId);
        
        // Check if user exists and has an avatar
        if ($user && $user->avatar_url) {
            return asset('storage/' . $user->avatar_url);
        }
        
        // Return a default image if no avatar is found
        return asset('storage/avatars/default.png');
    }

    
    
    public function create(): View
    {
        $roles = Role::pluck('name','name')->all();
        return view('admin.users.create',compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);
    
        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
    
        $user = User::create($input);
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('users.index')
                        ->with('success','User created successfully');
    }
    public function show($id): View
    {
        $user = User::find($id);
        return view('admin.users.show',compact('user'));
    }
    public function edit($id): View
    {
        $user = User::find($id);
        $roles = Role::pluck('name','name')->all();
        $userRole = $user->roles->pluck('name','name')->all();
    
        return view('admin.users.edit',compact('user','roles','userRole'));
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'password' => 'same:confirm-password',
            'roles' => 'required'
        ]);
    
        $input = $request->all();
        if(!empty($input['password'])){ 
            $input['password'] = Hash::make($input['password']);
        }else{
            $input = Arr::except($input,array('password'));    
        }
    
        $user = User::find($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id',$id)->delete();
    
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('users.index')
                        ->with('success','User updated successfully');
    }
    
    public function destroy($id): RedirectResponse
    {
        $user = User::find($id);
    
            // Check if the role exists
            if (!$user) {
                return redirect()->route('users.index')->with('error', 'Users not found.');
            }                
            if ($user) {
                $user->delete_status = 'Not Available';
                $user->save();
                return redirect()->route('users.index')->with('message', 'User deleted successfully');
            } else {
                return redirect()->route('users.index')->with('error', 'User not found');
            }
    }

    public function activate($id): RedirectResponse
    {
        $user = User::find($id);
    
        // Check if the user exists
        if (!$user) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }
            // Check if the user is inactive and has the 'Employer' role
        if ($user->status === 'inactive' && $user->hasRole('Employer')) {
            // Activate the user
            $user->status = 'active';
            $user->save();

            return redirect()->route('users.index')->with('success', 'User activated successfully.');
        }
    
         // If the user cannot be activated, redirect with an error message
        return redirect()->route('users.index')->with('error', 'User cannot be activated.');
    }
    
    public function deactivate($id): RedirectResponse
    {
        $user = User::find($id);

        // Check if the user exists
        if (!$user) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }

        try {
            // Deactivate the user
            $user->status = 'inactive';
            $user->save();

            return redirect()->route('users.index')->with('success', 'User Deactivated successfully.');
        } catch (\Exception $e) {
            // If an error occurs during deactivation, return with an error message
            return redirect()->route('.users.index')->with('error', 'Failed to Deactivate user.');
        }
    }
    public function bulkAction(Request $request)
    {
        $userIds = $request->input('user_ids', []);
        $action = $request->input('action');
    
        if (empty($userIds)) {
            return redirect()->route('users.index')->with('error', 'No users selected.');
        }
    
        try {
            $users = User::whereIn('id', $userIds)->get();
    
            foreach ($users as $user) {
                if ($action == 'deactivate' && !$user->hasRole('Employer')) {
                    return redirect()->route('users.index')->with('error', 'Only Employer users can be deactivated.');
                }
    
                $user->status = $action == 'activate' ? 'active' : 'inactive';
                $user->save();
            }
    
            $message = $action == 'activate' ? 'Users activated successfully.' : 'Users deactivated successfully.';
            return redirect()->route('users.index')->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Failed to update user status.');
        }
    }
    public function toggleStatus($id): RedirectResponse
    {
        $user = User::find($id);

        // Check if the user exists
        if (!$user) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }

        // Toggle user status
        if ($user->status === 'active') {
            $user->status = 'inactive';
            $message = 'User deactivated successfully.';
        } else {
            $user->status = 'active';
            $message = 'User activated successfully.';
        }

        $user->save();

        return redirect()->route('users.index')->with('success', $message);
    }

    
}
