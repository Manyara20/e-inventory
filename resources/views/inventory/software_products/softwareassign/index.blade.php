@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card card-chart text-bg-primary">
            <div class="card-header">
                @include('sweetalert::alert')
                <div class="row">
                    <div class="col-sm-6 text-left">
                        <h5 class="card-category">Software Assignments</h5>
                        <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#productSoftwareAssignmentModal">
                            <i class="fa-solid fa-plus"></i> Assign Software to Product
                        </a>
                    </div>
                    <div class="col-sm-6 text-right">
                        <i class="ni ni-curved-next"></i>
                        <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="{{ url('/inve/in/dex') }}">
                            <i class="fa-solid fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <hr>
                <div class="container-fluid manage-assignments">
                    <div class="col-lg-12">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="productSoftwareAssignmentTable">
                                    <thead>
                                        <tr>
                                            {{-- <th><input type="checkbox" name="main_checkbox"><label></label></th> --}}
                                            <th>#</th>
                                            <th>Product Name</th>
                                            <th>Serial No</th>
                                            <th>Software Name</th>
                                            <th>License Key</th>
                                            <th>Expiration Date</th>
                                            <th>Assigned By</th>
                                            <th>Assigned Date</th>
                                            <th>Remarks</th>
                                            <th>Actions</th>
                                        </tr>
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
@include('inventory.ajax.ajax')
@include('inventory.software_products.softwareassign.ajax.ajax')
@include('inventory.software_products.softwareassign.create')
@include('inventory.software_products.softwareassign.edit')
@endsection
