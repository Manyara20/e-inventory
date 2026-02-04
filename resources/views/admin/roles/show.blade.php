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
                                    <h5 class="card-category">Role Panel</h5>
                                    <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                        <i class="fa-solid fa-plus"></i> View Role
                                    </a>
                                    @include('sweetalert::alert')
                                    @php
                                        use Carbon\Carbon;
                                    @endphp
                                </div>
                                <div class="col-sm-6 text-right">
                                    <i class="ni ni-air-baloon"></i>
                                    <a class="d-none d-sm-inline-block btn btn-success  shadow-sm btn-sm" href="{{ route('roles.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                                </div>  
                                <hr>
                                <div class="container-fluid manage-projects">

                                    <div class="col-lg-12">
                                    
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-12 col-md-12">
                                                    <div class="form-group">
                                                        <strong>Name:</strong>
                                                        {{ $role->name }}
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-12">
                                                    <div class="form-group">
                                                        <strong>Permissions:</strong>
                                                        @if(!empty($rolePermissions))
                                                            @foreach($rolePermissions as $v)
                                                                <label class="label label-success">{{ $v->name }},</label>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                                @if ($role)
                                                    <a class="btn btn-primary" href="{{ route('roles.edit', $role->id) }}">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </a>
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
@endsection
