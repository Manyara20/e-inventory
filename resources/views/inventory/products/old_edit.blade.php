@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Inventory Panel</h5>
                            <h5 class="card-category">Edit Product</h5>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('pro/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        @forelse ($product as $product)
                            @empty       
                        @endforelse
                        <div class="container-fluid manage-projects">
                            
                            <div class="col-lg-12">
                               
                                <div class="card-body">    
                                    <form id="product-form" action="{{ route('products.update', ['product' => $product->product_id]) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="card-body">
                                            @if (count($errors) > 0)
                                                <div class="alert alert-danger">
                                                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                                    <ul>
                                                    </ul>
                                                </div>
                                            @endif
                                            <hr>
                                            <div class="row">
                                                
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Product Category</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <select class="bootstrap-select form-control show-tick input-lg dynamic @error('category_id') is-invalid @enderror" name="category_id" data-dependent="make_name" id="category_name">
                                                                    <option value="{{ $product->category_id}}">{{ $product->category_name}}</option>
                                                                    @if(old("category_id")!='')
                                                                        <option value=" {{ (old("category_id"))}}" selected>{{ (old("category_id")) }}</option>
                                                                    @endif
                                                                                                                                       
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('category_id') }}</small>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Manufacture</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <select class="bootstrap-select form-control show-tick input-lg dynamic @error('make_id') is-invalid @enderror" name="make_id" data-dependent="model_name" id="make_name">
                                                                    <option value="{{ $product->make_id}}">{{ $product->make_name}}</option>
                                                                    @if(old("make_name")!='')
                                                                        <option value=" {{ (old("make_id"))}}" selected>{{ (old("make_id")) }}</option>
                                                                    @endif
                                                                    <!-- Options dynamically populated -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('manufacture') }}</small>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Model</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <select class="bootstrap-select form-control show-tick input-lg @error('model') is-invalid @enderror" name="model" id="model_name">
                                                                    <option value="{{ $product->model}}">{{ $product->model}}</option>
                                                                    @if(old("model")!='')
                                                                        <option value=" {{ (old("model"))}}" selected>{{ (old("model")) }}</option>
                                                                    @endif
                                                                    <!-- Options dynamically populated -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('model') }}</small>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <div class="form-group form-float">
                                                            <p>
                                                                <b>Serial</b>
                                                            </p>
                                                        <div class="input-group input-group-sm">
                                                            <div class="form-line">
                                                                <input type="number" value="{{ $product->serial_No}}"  class="form-control number @error('serial_No') is-invalid @enderror"  name="serial_No" min="0" placeholder="Serial: 1" oninput="validity.valid||(value='');">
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
                                                                    <option value="{{ $product->condition_status}}">{{ $product->condition_status}}</option>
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
                                                                <input type="text" name="Supplier_name" class="form-control  @error('Supplier_name') is-invalid @enderror" placeholder="Name of Supplier" onKeyup="this.value = this.value.toUpperCase()" value="{{ $product->Supplier_name}}">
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
                                                                <input type="date" class="form-control email @error('purchase_date') is-invalid @enderror" placeholder="Date" value="{{ $product->purchase_date}}" name="purchase_date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="error">{{ $errors->first('purchase_date') }}</small>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <!---additional Fields category---->
                                                <div id="additionalFieldsContainer"></div>        
                                                @if (!empty($additionalFieldsData))
                                                    @foreach ($additionalFieldsData as $key => $value)
                                                        <div class="form-group">
                                                            <label for="additional_fields[{{ $key }}]">{{ ucfirst($key) }}</label>
                                                            <input type="text" name="additional_fields[{{ $key }}]" id="additional_fields[{{ $key }}]}" value="{{ $value }}" class="form-control">
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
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
    {{-- <script src="https://code.jquery.com/jquery-3.3.1.js"></script> --}}
    @include('inventory.products.additionalfields.ajax_addtionalfield')
    @include('inventory.ajax.ajax')
    @include('inventory.products.multi_select_ajax.multiselect_ajax')
@endsection


// $product = Products::select('products.*', 'categories.category_name', 'makes.make_name')
//     ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
//     ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
//     ->where('products.product_id', $product_id)
//     ->firstOrFail();
// $product = Products::select('products.*', 'categories.category_name', 'makes.make_name')
//     ->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
//     ->leftJoin('makes', 'products.make_id', '=', 'makes.make_id')
//     ->where('products.user_id', Auth::id())
//     ->orderBy('products.product_id', 'DESC')
//     ->firstOrFail();
    //->get();