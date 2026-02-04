@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                  @include('sweetalert::alert')
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Inventory Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#softwareModal">
                                <i class="fa-solid fa-plus"></i> Create New Software Product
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
                                        <table class="table table-striped" id="softwareTable">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Software Name</th>
                                                <th>Version</th>
                                                <th>License Type</th>
                                                <th>License Key</th>
                                                <th>Remaining Number Licenses</th>
                                                <th>Total Licenses</th>
                                                <th>Expiration Date</th>
                                                <th>Renewal Date</th>
                                                <th>Vendor</th>
                                                <th>Installation Date</th>
                                                <th>Category</th>
                                                <th>Compliance Info</th>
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
    @include('inventory.software_products.ajax.ajax')
    @include('inventory.software_products.create')
    @include('inventory.software_products.edit')
    @include('inventory.software_products.update_total_licenses.index')
@endsection

