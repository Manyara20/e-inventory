@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
<link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ URL::asset('vendor/js/sweetalert2/sweetalert2.min.css') }}">
<link rel="stylesheet" href="{{ URL::asset('vendor/js/toastr/toastr.min.css') }}">
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                  @include('sweetalert::alert')
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Section Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#sectionpostmodal">
                                <i class="fa-solid fa-plus"></i> Create New Section
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/inve/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">
                               
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-condensed" id="section-table">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Section</th>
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
    @include('inventory.Section.ajax.section_ajax')
    @include('inventory.Section.create')
    @include('inventory.Section.edit')

 
@endsection

