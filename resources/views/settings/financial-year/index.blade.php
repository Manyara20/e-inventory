@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">FInancial Year Panel</h5>
                            {{-- <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Financial Year Panel
                            </a> --}}
                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="{{ url('/set/in/dex') }}">
                                <i class="fa-solid fa-arrow-left"></i> Back
                            </a>
                        </div>
                        <div class="container-fluid manage-projects">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <form action="{{ route('financial-years.create') }}" method="post" id="createFinancialYearForm" autocomplete="off">
                                        @csrf
                                        <div class="row">
                                            <!-- Year Name Field -->
                                            <div class="form-group row align-items-center">    
                                                <div class="col-md-8">
                                                    <label for="year_name" class="col-form-label text-md-right">{{ __('Year Name') }}</label>
                                                    <input type="text" class="form-control @error('year_name') is-invalid @enderror" 
                                                           name="year_name" id="year_name" 
                                                           placeholder="e.g., 2024" value="{{ old('year_name') }}">
                                                    @error('year_name')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                    <span class="text-danger error-text year_name_error"></span>
                                                </div>
                                            </div>
                                    
                                            <!-- Start Date Field -->
                                            <div class="form-group row align-items-center">  
                                                <div class="col-md-10">
                                                    <label for="start_date" class="col-form-label text-md-right">{{ __('Start Date') }}</label>
                                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                                           name="start_date" id="start_date" 
                                                           value="{{ old('start_date') }}">
                                                    @error('start_date')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                    <span class="text-danger error-text start_date_error"></span>
                                                </div>
                                            </div>
                                    
                                            <!-- End Date Field -->
                                            {{-- <div class="form-group row align-items-center">  
                                                <div class="col-md-10">
                                                     <label for="end_date" class="col-form-label text-md-right">{{ __('End Date') }}</label>
                                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                                           name="end_date" id="end_date" 
                                                           value="{{ old('end_date') }}">
                                                    @error('end_date')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                    <span class="text-danger error-text end_date_error"></span>
                                                </div>
                                            </div> --}}
                                    
                                            <!-- Submit Button -->
                                            <div class="form-group row align-items-center">  
                                                <div class="col-md-2">
                                                    <button type="submit" class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm">
                                                        Create Financial Year <i class="fas fa-plus"></i>
                                                    </button>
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
                                        <table class="table table-hover table-condensed" id="financialYearsTable">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox" id="main_checkbox"><label></label></th>
                                                <th>Year Name</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Status</th>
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
    @include('settings.financial-year.financialajax')
    @include('settings.financial-year.edit')
    @include('settings.financial-year.openprevious.active')
    @include('settings.financial-year.openprevious.reclose')

@endsection
