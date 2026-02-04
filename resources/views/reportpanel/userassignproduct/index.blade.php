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
                                <i class="fa-solid fa-clock-rotate-left"></i>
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
                                    <form id="filterForm">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label for="category_id">Category</label>
                                                <select class="bootstrap-select form-control show-tick input-lg dynamic @error('category_id') is-invalid @enderror" name="category_id" data-dependent="make_name" id="category_name">
                                                    <!-- Options dynamically populated -->
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="make_id">Make</label>
                                                <select class="bootstrap-select form-control show-tick input-lg dynamic @error('make_id') is-invalid @enderror" name="make_id" data-dependent="model_name" id="make_name">
                                                    <!-- Options dynamically populated -->
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="model_id">Model</label>
                                                <select class="bootstrap-select form-control show-tick input-lg @error('model') is-invalid @enderror" name="model" id="model_name">
                                                    <!-- Options dynamically populated -->
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="start_date">Start Date</label>
                                                <input type="date" id="start_date" name="start_date" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="end_date">End Date</label>
                                                <input type="date" id="end_date" name="end_date" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="date_posted">Date Posted</label>
                                                <select name="date_posted" id="date_posted" class="form-control">
                                                    <option value="">Select Date Range</option>
                                                    <option value="last_24_hours">Last 24 Hours</option>
                                                    <option value="last_3_days">Last 3 Days</option>
                                                    <option value="last_7_days">Last 7 Days</option>
                                                    <option value="last_14_days">Last 14 Days</option>
                                                    @auth
                                                        <option value="since_last_visit">Since Last Visit</option>
                                                    @endauth
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="condition_status">Condition Status</label>
                                                <select class="form-control" id="condition_status" name="condition_status">
                                                    <option value="">-- Select Condition --</option>
                                                    @foreach($statusdata as $stat)
                                                        <option value="{{ $stat->condition_name }}">{{ $stat->condition_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="availability">Availability</label>
                                                <select name="availability" id="availability" class="form-control">
                                                    <option value="">Select Availability</option>
                                                    <option value="assigned">Assigned</option>
                                                    <option value="returned">Returned</option>
                                                    <option value="transferred">Transferred</option>
                                                </select>
                                            </div>                                           
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <input type="text" id="search_input" class="form-control" placeholder="Search by Model, Serial No, KFS Number, or Staff Name">
                                            </div>
                                        </div> 
                                        <div class="row">
                                            <div class="col-md-3 mt-4">
                                                <button type="button" id="filterButton" class="btn btn-primary">Filter</button>
                                            </div>
                                            <div class="col-md-3 mt-4">
                                                <button type="button" id="resetButton" class="btn btn-secondary">Reset</button>
                                            </div>
                                        </div>
                                    </form>
                                    
                                </div>
                            </div>
                            <div class="col-lg-12">
                               
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="productsTable">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Category</th>
                                                    <th>Manufacture</th>
                                                    <th>Model Name</th> 
                                                    <th>Serial Number</th>
                                                    <th>KFS Number</th>
                                                    <th>Date Assigned</th>
                                                    <th>Staff Name</th>
                                                    <th>Current Location</th>
                                                    <th>Condition</th>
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
    @include('reportpanel.userassignproduct.ajax_user_api')
    @include('inventory.products.multi_select_ajax.multiselect_ajax')
@endsection

