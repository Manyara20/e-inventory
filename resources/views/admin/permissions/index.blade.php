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
                                    <h5 class="card-category">Permissions Panel</h5>
                                    <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ route('permissions.create') }}">
                                        <i class="fa-solid fa-plus"></i> Create New Permissions
                                    </a>
                                    @include('sweetalert::alert')
                                    @php
                                        use Carbon\Carbon;
                                    @endphp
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
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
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
                                            <div class="table-responsive">
                                                @if($permissions->isEmpty())
                                                    <p>No permissions found.</p>
                                                @else
                                                    <table id="dev-table" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Name</th>
                                                                <th width="280px">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach ($permissions as $key => $permission)
                                                            <tr>
                                                                <td>{{ $key +1 }}</td>
                                                                <td>{{ $permission->name }}</td>
                                                                <td class="text-center">
                                                                    @can('permissions-view')
                                                                        <a class="btn btn-info" href="{{ route('permissions.show',$permission->id) }}"><i class="fa-solid fa-eye"></i>Show</a>
                                                                    @endcan
                                                                    @can('permissions-edit')
                                                                        <a class="btn btn-primary" href="{{ route('permissions.edit',$permission->id) }}"><i class="fa-solid fa-pencil"></i> Edit</a>
                                                                    @endcan
                                                                    @can('permissions-delete')
                                                                        <button type="button" class="btn btn-danger btn-sm delete-button" data-id="{{ $permission->id }}">
                                                                            <i class="fa-solid fa-trash"></i> Delete
                                                                        </button>
                                                                        <form id="delete-form-{{ $permission->id }}" action="{{ route('permissions.destroy', $permission->id) }}" method="POST" style="display: none;">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                        </form>
                                                                    @endcan
                                                                
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                @endif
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
    </div>


    @include('layouts.ajax_scripts.ajax')
    @include('layouts.ajax_scripts.animation')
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
