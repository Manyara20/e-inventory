@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-chart text-bg-primary">
                        <div class="card-header ">
                            <div class="row">
                                <div class="col-sm-6 text-left">
                                    <h5 class="card-category">Users Panel</h5>
                                    <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ route('users.create') }}">
                                        <i class="fa-solid fa-plus"></i> Create New Management Users
                                    </a>
                                    @include('sweetalert::alert')
                                    @php
                                        use Carbon\Carbon;
                                    @endphp
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif
                                    @if (count($errors) > 0)
                                        <div class="alert alert-danger">
                                        <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        </div>
                                    @endif

                                </div>
                                <div class="col-sm-6 text-right">
                                    <i class="ni ni-air-baloon"></i>
                                    <a class="d-none d-sm-inline-block btn btn-success  shadow-sm btn-sm" href="{{ url('/ad/mi/n') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                                </div>  
                                <hr>
                                <div class="container-fluid manage-projects">

                                    <div class="col-lg-12">
                                    
                                        <div class="card-body">
                                            <!--new panel start here -->
                                            <div class="w3-animate-opacity">
                                                <div class="tab">
                                                    <button class="tablinks" onclick="openCity(event, 'allusers')">All Users:({{count($data)}})</button>
                                                    <button class="tablinks" onclick="openCity(event, 'Admin')">Admin Users:({{count($admin_data)}})</button>
                                                    <button class="tablinks" onclick="openCity(event, 'Support')">Support:({{count($Support_data)}})</button>
                                                </div>
                                                <!-- All users start here -->
                                                <div id="allusers" class="tabcontent">
                                                    <form id="bulk-action-form" action="{{ route('admin.users.bulkAction') }}" method="POST">
                                                        @csrf
                                                        <div class="table-responsive">
                                                            <table id="dev-table" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Name</th>
                                                                        <th>Last Name</th>
                                                                        <th>Email</th>
                                                                        <th>Employee Number</th>
                                                                        <th>Roles</th>
                                                                        <th>Status</th>
                                                                        <th width="280px">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($data as $key => $user)
                                                                    <tr>
                                                                        <td>{{ ++$i }}</td>
                                                                        <td>{{ $user->name }}</td>
                                                                        <td>{{ $user->last_name }}</td>
                                                                        <td>{{ $user->email }}</td>
                                                                        <td>{{ $user->employee_number }}</td>
                                                                        <td>
                                                                            @if(!empty($user->getRoleNames()))
                                                                            @foreach($user->getRoleNames() as $v)
                                                                                <span class="badge badge-success">{{ $v }}</span>
                                                                            @endforeach
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @if($user->status == 'active')
                                                                                <span class="badge bg-success">Active</span>
                                                                            @endif
                                                                            @if($user->status == 'inactive')
                                                                                <span class="badge bg-warning">Review Inactive</span>
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @can('user-view')
                                                                                <a class="btn btn-info" href="{{ route('users.show',$user->id) }}"><i class="fa-regular fa-eye"></i>Show</a>
                                                                            @endcan
                                                                            @can('user-edit')   
                                                                                <a class="btn btn-primary" href="{{ route('users.edit',$user->id) }}"><i class="fa-solid fa-pencil"></i>Edit</a>
                                                                            @endcan
                                                                            @can('user-delete')   
                                                                                <button type="button" class="btn btn-danger btn-sm delete-button" data-id="{{ $user->id }}">
                                                                                    <i class="fa-solid fa-trash"></i> Delete
                                                                                </button>
                                                                                <form id="delete-form-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: none;">
                                                                                    @csrf
                                                                                    @method('DELETE')
                                                                                </form>
                                                                            @endcan
                                                                            {{-- <a class='btn btn-success' href="{{ route('users.index',$user->id) }}"><i class="fas fa-check"></i> Activate</a> --}}
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </form>
                                                </div>
                                                <!-- All start end here -->
                                                <!-- All Admin start here -->
                                                <div id="Admin" class="tabcontent">
                                                    <div class="table-responsive">
                                                        <table id="dev-table1" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Name</th>
                                                                    <th>Last Name</th>
                                                                    <th>Email</th>
                                                                    <th>Employee Number</th>
                                                                    <th>Roles</th>
                                                                    <th>Status</th>
                                                                    <th width="280px">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($admin_data as $key => $admin)
                                                                <tr>
                                                                    <td>{{ ++$i }}</td>
                                                                    <td>{{ $admin->name }}</td>
                                                                    <td>{{ $admin->last_name }}</td>
                                                                    <td>{{ $admin->email }}</td>
                                                                    <td>{{ $admin->employee_number }}</td>
                                                                    <td>
                                                                        @if(!empty($admin->getRoleNames()))
                                                                        @foreach($admin->getRoleNames() as $v)
                                                                            <span class="badge badge-success">{{ $v }}</span>
                                                                        @endforeach
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if($admin->status == 'active')
                                                                            <span class="badge bg-success">Active</span>
                                                                        @endif
                                                                        @if($admin->status == 'inactive')
                                                                            <span class="badge bg-warning">Review Inactive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @can('user-view')
                                                                            <a class="btn btn-info" href="{{ route('users.show',$admin->id) }}"><i class="fa-regular fa-eye"></i>Show</a>
                                                                        @endcan
                                                                        @can('user-edit')   
                                                                            <a class="btn btn-primary" href="{{ route('users.edit',$admin->id) }}"><i class="fa-solid fa-pencil"></i>Edit</a>
                                                                        @endcan
                                                                        @can('user-delete')   
                                                                            <button type="button" class="btn btn-danger btn-sm delete-button" data-id="{{ $admin->id }}">
                                                                                <i class="fa-solid fa-trash"></i> Delete
                                                                            </button>
                                                                            <form id="delete-form-{{ $admin->id }}" action="{{ route('users.destroy', $admin->id) }}" method="POST" style="display: none;">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                            </form>
                                                                        @endcan
                                                                        @can('user-active and deactivate') 
                                                                            <form action="{{ route('admin.users.toggleStatus', $admin->id) }}" method="POST">
                                                                                @csrf
                                                                                <button type="submit" class="btn {{ $admin->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                                                                    {{ $admin->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                                                </button>
                                                                            </form>
                                                                        @endcan
                                                                        {{-- <a class='btn btn-success' href="{{ route('users.index',$user->id) }}"><i class="fas fa-check"></i> Activate</a> --}}
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- All Admin end here -->
                                                <!-- All Support start here -->
                                                <div id="JobSeeker" class="tabcontent">
                                                    <div class="table-responsive">
                                                        <table id="dev-table4" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Name</th>
                                                                    <th>Last Name</th>
                                                                    <th>Email</th>
                                                                    <th>Employee Number</th>
                                                                    <th>Roles</th>
                                                                    <th>Status</th>
                                                                    <th width="280px">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($Support_data as $key => $support)
                                                                <tr>
                                                                    <td>{{ ++$i }}</td>
                                                                    <td>{{ $support->name }}</td>
                                                                    <td>{{ $support->last_name }}</td>
                                                                    <td>{{ $support->email }}</td>
                                                                    <td>{{ $support->employee_number }}</td>
                                                                    <td>
                                                                        @if(!empty($support->getRoleNames()))
                                                                        @foreach($support->getRoleNames() as $v)
                                                                            <span class="badge badge-success">{{ $v }}</span>
                                                                        @endforeach
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if($support->status == 'active')
                                                                            <span class="badge bg-success">Active</span>
                                                                        @endif
                                                                        @if($support->status == 'inactive')
                                                                            <span class="badge bg-warning">Review Inactive</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @can('user-view')
                                                                            <a class="btn btn-info" href="{{ route('users.show',$support->id) }}"><i class="fa-regular fa-eye"></i>Show</a>
                                                                        @endcan
                                                                        @can('user-edit')   
                                                                            <a class="btn btn-primary" href="{{ route('users.edit',$support->id) }}"><i class="fa-solid fa-pencil"></i>Edit</a>
                                                                        @endcan
                                                                        @can('user-delete')   
                                                                            <button type="button" class="btn btn-danger btn-sm delete-button" data-id="{{ $support->id }}">
                                                                                <i class="fa-solid fa-trash"></i> Delete
                                                                            </button>
                                                                            <form id="delete-form-{{ $support->id }}" action="{{ route('users.destroy', $support->id) }}" method="POST" style="display: none;">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                            </form>
                                                                        @endcan
                                                                        @foreach ($role as $role_user)
                                                                            @if($role_user == 'Admin')
                                                                                @can('user-Activate') {{-- Only show activate button if status is inactive --}}
                                                                                    @if ($support->status !== 'active')
                                                                                        <form action="{{ route('admin.users.activate', $support->id) }}" method="POST">
                                                                                            @csrf
                                                                                            <button type="submit" class="btn btn-success">
                                                                                                <i class="fas fa-check"></i> Activate
                                                                                            </button>
                                                                                        </form>
                                                                                    @endif
                                                                                @endcan
                                                                            @endif
                                                                        @endforeach
                                                                        @can('user-active and deactivate') 
                                                                            <form action="{{ route('admin.users.toggleStatus', $support->id) }}" method="POST">
                                                                                @csrf
                                                                                <button type="submit" class="btn {{ $support->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                                                                    {{ $support->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                                                </button>
                                                                            </form>
                                                                        @endcan
                                                                        {{-- <a class='btn btn-success' href="{{ route('users.index',$user->id) }}"><i class="fas fa-check"></i> Activate</a> --}}
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- All Support end here -->
                                            </div>
                                            <!--new panel end here -->
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.ajax_scripts.ajax')
    @include('layouts.ajax_scripts.animation')
    <script>
        document.getElementById('select-all').onclick = function() {
            var checkboxes = document.getElementsByName('user_ids[]');
            for (var checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-button').forEach(function (button) {
                button.addEventListener('click', function () {
                    var id = this.getAttribute('data-id');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'You won\'t be able to revert this!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('delete-form-' + id).submit();
                            toastr.success('Permission deleted successfully.');
                        }
                    });
                });
            });
        });
    </script>
@endsection
