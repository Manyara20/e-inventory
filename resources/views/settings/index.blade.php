@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Settings Panel</h5>
                        </div>

                        <div class="container-fluid manage-projects">

                            <div class="col-md-6">
                                
                                <div class="card-body">
                                    <label class="btn btn-sm btn-primary btn-simple" id="0">
                                        <input type="radio" name="options"  class="d-none d-sm-none" name="options">
                                        <a href="{{ url('/cat/in/dex') }}">
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Category</span>
                                            <i class="fa-solid fa-table"></i>
                                        </a>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="0">
                                        <input type="radio" name="options"  class="d-none d-sm-none" name="options">
                                        <a href="{{ url('/device/make') }}">
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Make</span>
                                            <i class="fa-solid fa-shop-lock"></i>
                                        </a>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="1">
                                        <input type="radio" class="d-none d-sm-none" name="options">
                                        <a href="{{ url('/cond/in/dex') }}">
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Condition</span>
                                            <i class="tim-icons icon-gift-2"></i>
                                        </a>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/device/model') }}">
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Device Model</span>
                                            <i class="fa-brands fa-buromobelexperte"></i>
                                        </a>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/additional/fields') }}">
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Configure Additional Fields</span>
                                            <i class="fa-solid fa-screwdriver-wrench"></i>
                                        </a>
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

