@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Inventory Panel</h5>
                        </div>

                        <div class="container-fluid manage-projects">

                            <div class="col-md-8">
                                
                                <div class="card-body">
                                    <label class="btn btn-sm btn-primary btn-simple" id="0">
                                        <input type="radio" name="options"  class="d-none d-sm-none" name="options">
                                        <a href="{{ route('users.index') }}">
                                            <i class="fa-solid fa-user-tie"></i>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">User Management</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-single-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="1">
                                        <input type="radio" class="d-none d-sm-none" name="options">
                                        <a href="{{ route('roles.index') }}">
                                            <i class="fa-solid fa-address-card"></i>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Role Management</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-gift-2"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="1">
                                        <input type="radio" class="d-none d-sm-none" name="options">
                                        <a href="{{ route('permissions.index') }}">
                                            <i class="fa-solid fa-drum-steelpan"></i>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Permission Management</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-gift-2"></i>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>                     
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="chartBig1"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
