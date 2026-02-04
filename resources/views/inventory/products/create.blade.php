@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Inventory Panel</h5>
                            <h5 class="card-category">Create New Product</h5>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('pro/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">
                            
                            <div class="col-lg-12">
                               
                                <div class="card-body">
                                    <form id="product-form" action="{{url('/pro/cre/ate')}}" method="POST" enctype="multipart/form-data">
                                        {{ csrf_field() }}
                                        <div class="card-body">
                                            @if ($errors->any())
                                                <div class="alert alert-danger">
                                                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            {{-- @if (count($errors) > 0)
                                                <div class="alert alert-danger">
                                                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                                    <ul>
                                                    </ul>
                                                </div>
                                            @endif --}}
                                            {{--<hr>
                                             <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="Can_be_Issued" name="Can_be_Issued" id="flexCheckDefault">
                                                        <label class="form-check-label" for="flexCheckDefault">
                                                            Can be Issued
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="Can_be_Transferred" name="Can_be_Transferred" id="flexCheckChecked">
                                                        <label class="form-check-label" for="flexCheckChecked">
                                                            Can be Transferred
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-check form-group form-float">
                                                        <input class="form-check-input" type="checkbox" value="Can_be_Ordered" name="Can_be_Ordered" id="flexCheckDefault">
                                                        <label class="form-check-label" for="flexCheckDefault">
                                                            Can be Ordered
                                                        </label>
                                                    </div>
                                                </div>
                                            </div> --}}
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                        <p><b>Product Category</b></p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <select class="bootstrap-select form-control show-tick input-lg dynamic @error('category_id') is-invalid @enderror" name="category_id" data-dependent="make_name" id="category_name">
                                                                    <!-- Options dynamically populated -->
                                                                    
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('category_id') }}</small>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                        <p><b>Manufacture</b></p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <select class="bootstrap-select form-control show-tick input-lg dynamic @error('make_id') is-invalid @enderror" name="make_id" data-dependent="model_name" id="make_name">
                                                                    <!-- Options dynamically populated -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('make_id') }}</small>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                        <p><b>Model</b></p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <select class="bootstrap-select form-control show-tick input-lg @error('model') is-invalid @enderror" name="model" id="model_name">
                                                                    <!-- Options dynamically populated -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('model') }}</small>
                                                </div>
                                                
                                                <!-- Include the script from above -->
                                                
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Serial</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <input type="text" value="{{ old('serial_No') }}"  class="form-control number @error('serial_No') is-invalid @enderror"  name="serial_No" min="0" placeholder="Serial: 1" oninput="validity.valid||(value='');">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('serial_No') }}</small>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Product Condition</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <select class="bootstrap-select form-control  input-lg @error('condition_status') is-invalid @enderror" name="condition_status" id="condition_status" value="{{ old('status') }}">
                                                                    <option value="">-- Select Condition --</option>
                                                                    @foreach($statusdata as $stat)
                                                                        @if (old('condition_name') == $stat->condition_name)
                                                                                <option value="{{ $stat->condition_name }}" selected>{{$stat->condition_name }}</option>
                                                                        @else
                                                                                <option value="{{ $stat->condition_name }}">{{$stat->condition_name }}</option>
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('condition_status') }}</small>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Supplier Name</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <input type="text" name="Supplier_name" class="form-control  @error('Supplier_name') is-invalid @enderror" placeholder="Name of Supplier" onKeyup="this.value = this.value.toUpperCase()" value="{{ old('Supplier_name') }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('Supplier_name') }}</small>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Acquired  Date</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <input type="date" class="form-control email @error('purchase_date') is-invalid @enderror" placeholder="Date" value="{{ old('purchase_date') }}" name="purchase_date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                        <small class="error">{{ $errors->first('purchase_date') }}</small>
                                                    
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Buying Price</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <input type="number" class="form-control price @error('price') is-invalid @enderror" placeholder="Buy Price" value="{{ old('price') }}" name="price">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('price') }}</small>
                                                </div>
                                               
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <!---additional Fields category---->
                                                <div id="additionalFieldsContainer"></div>
                                            </div>
                                            <hr>
                                        </div>
                                        <div class="card-footer">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="input-field col s6">
                                                    <button class="btn btn-primary mt-auto" type="submit" name="action">
                                                        <i class="fa fa-arrow-right" aria-hidden="true">Submit</i>
                                                    </button>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    
                                </div>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('inventory.products.additionalfields.ajax_addtionalfield')
    @include('inventory.ajax.ajax')
    @include('inventory.products.multi_select_ajax.multiselect_ajax')
@endsection

