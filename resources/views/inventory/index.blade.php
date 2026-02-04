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

                            <div class="col-md-10">
                                
                                <div class="card-body">
                                    <label class="btn btn-sm btn-primary btn-simple" id="0">
                                        <input type="radio" name="options"  class="d-none d-sm-none" name="options">
                                        <a href="{{ url('/pro/in/dex') }}">
                                            <i class="fa-brands fa-product-hunt"></i>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Hardware Products</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-single-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="0">
                                        <input type="radio" name="options"  class="d-none d-sm-none" name="options">
                                        <a href="{{ url('/soft/in/dex') }}">
                                            <i class="fa-solid fa-mobile"></i>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Software Products</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-single-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="0">
                                        <input type="radio" name="options"  class="d-none d-sm-none" name="options">
                                        <a href="{{ url('/assign/soft/in/dex') }}">
                                            <i class="fa-solid fa-mobile"></i>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Software Asset Assign</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-single-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/ent/in/dex') }}">
                                            <i class="fa-solid fa-people-group"></i> 
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Hardware Asset Assign</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-tap-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/hie/in/dex') }}"> 
                                            <i class="fa-solid fa-users-rays"></i>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Create Division Hierarchy</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-tap-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/dire/in/dex') }}"> 
                                            <i class="fa-solid fa-list-check"></i>   
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Directorate</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-tap-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/dep/in/dex') }}"> 
                                            <i class="fa-solid fa-folder-tree"></i>   
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Department</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-tap-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/sect/in/dex') }}">
                                            <i class="fa-solid fa-helmet-un"></i>   
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Section</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-tap-02"></i>
                                        </span>
                                    </label>
                                    <label class="btn btn-sm btn-primary btn-simple" id="2">
                                        <input type="radio" class="d-none" name="options">
                                        <a href="{{ url('/uni/in/dex') }}">  
                                            <i class="fa-solid fa-flag-usa"></i>  
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block text-uppercase">Unit</span>
                                        </a>
                                        <span class="d-block d-sm-none">
                                            <i class="tim-icons icon-tap-02"></i>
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
    @include('inventory.ajax.ajax')
@endsection

