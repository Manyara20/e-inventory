@extends('layouts.app')

@section('content')
{{-- <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/toastr/toastr.min.css') }}"> --}}
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Hierarchy Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Create Hierarchy
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/inve/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">                              
                                <div class="card-body">
                                    <form action="{{ route('/add/hie') }}" method="post" id="add-hierarchy-form" autocomplete="off">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('directorate_name') }}" name="directorate_name" id="directorate_name" >
                                                        <option value="">-- Select Directorate --</option>
                                                        @foreach($directoratedata as $data)
                                                            @if (old('directorate_name') == $data->directorate_name)
                                                                    <option value="{{ $data->directorate_name }}" selected>{{$data->directorate_name }}</option>
                                                            @else
                                                                    <option value="{{ $data->directorate_name }}">{{$data->directorate_name }}</option>
                                                            @endif
                                                        @endforeach
                                                        
                                                    </select>
                                                    {{-- <input type="text" class="form-control" name="directorate_name" placeholder="Enter Directorate"> --}}
                                                    <span class="text-danger error-text directorate_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('department_name') }}" name="department_name" id="department_name" >
                                                        <option value="">-- Select Department --</option>
                                                        @foreach($departmentdata as $dep)
                                                            @if (old('department_name') == $dep->department_name)
                                                                    <option value="{{ $dep->department_name }}" selected>{{$dep->department_name }}</option>
                                                            @else
                                                                    <option value="{{ $dep->department_name }}">{{$dep->department_name }}</option>
                                                            @endif
                                                        @endforeach
                                                        
                                                    </select>
                                                    {{-- <input type="text" class="form-control" name="department_name" placeholder="Enter Departments"> --}}
                                                    <span class="text-danger error-text department_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('section_name') }}" name="section_name" id="section_name" >
                                                        <option value="">-- Select Section --</option>
                                                        @foreach($sectiondata as $sect)
                                                            @if (old('section_name') == $sect->section_name)
                                                                    <option value="{{ $sect->section_name }}" selected>{{$sect->section_name }}</option>
                                                            @else
                                                                    <option value="{{ $sect->section_name }}">{{$sect->section_name }}</option>
                                                            @endif
                                                        @endforeach
                                                        
                                                    </select>
                                                    {{-- <input type="text" class="form-control" name="section_name" placeholder="Enter Section"> --}}
                                                    <span class="text-danger error-text section_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('unit_name') }}" name="unit_name" id="unit_name" >
                                                        <option value="">-- Select Unit --</option>
                                                        @foreach($unitdata as $uni)
                                                            @if (old('unit_name') == $uni->unit_name)
                                                                    <option value="{{ $uni->unit_name }}" selected>{{$uni->unit_name }}</option>
                                                            @else
                                                                    <option value="{{ $uni->unit_name }}">{{$uni->unit_name }}</option>
                                                            @endif
                                                        @endforeach
                                                        
                                                    </select>
                                                    {{-- <input type="text" class="form-control" name="unit_name" placeholder="Enter Units"> --}}
                                                    <span class="text-danger error-text unit_name_error"></span>
                                                </div>
                                            </div><br>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <button type="submit" class="d-none d-sm-inline-block btn btn-primary btn-xs  shadow-sm btn-sm">Add New<i class="fas fa-plus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> 
                        <hr>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">
                               
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-condensed" id="hierarchy-table">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Directorate</th>
                                                <th>Departments</th>
                                                <th>Section</th>
                                                <th>Units</th>
                                                <th>Actions <button class="btn btn-sm btn-danger d-none" id="deleteAllBtn">Delete All</button></th>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('inventory.ajax.ajax')
    @include('inventory.hierarchy.ajax.ajax_hierarchy')
    @include('inventory.hierarchy.edit')

@endsection



