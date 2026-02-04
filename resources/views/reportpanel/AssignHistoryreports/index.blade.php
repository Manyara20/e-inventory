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
                            <h5 class="card-category">Report Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-clock-rotate-left"></i>Assign History Report
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/rep/or/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">
                               
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="assign-history-table">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Product ID</th>
                                                    <th>Staff Name</th>
                                                    <th>Assign Date</th>
                                                    <th>KFS Number</th>
                                                    <th>Serial Number</th>
                                                    <th>Conservancy</th>
                                                    <th>County</th>
                                                    <th>Directorate Name</th>
                                                    <th>Department Name</th>
                                                    <th>Section Name</th>
                                                    <th>Unit Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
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
    @include('reportpanel.ajax.ajax')
    @include('reportpanel.AssignHistoryreports.assignajax.ajax_api')
    
@endsection

