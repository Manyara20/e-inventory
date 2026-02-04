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
                        <div class="container-fluid manage-projects">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    @if($product)
                                        <form id="product-form" action="{{ route('products.update', ['product' => $product->product_id]) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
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
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-group form-float">
                                                            <p><b>Product Category</b></p>
                                                            <div class="input-group input-group-sm">
                                                                <div class="form-line">
                                                                    <select class="bootstrap-select form-control show-tick input-lg dynamic @error('category_id') is-invalid @enderror" name="category_id" data-dependent="make_name" id="category_name">
                                                                        <option value="{{ $product->category_id}}">{{ $product->category_name}}</option>
                                                                        @foreach ($categories as $category)
                                                                            <option value="{{ $category->category_id }}"
                                                                                {{ (old('category_id') == $category->category_id || $product->category_id == $category->category_id) ? 'selected' : '' }}>
                                                                                {{ $category->category_name }}
                                                                            </option>
                                                                        @endforeach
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
                                                                        <option value="{{ $product->make_id }}">{{ $product->make_name }}</option>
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
                                                                        <option value="{{ $product->model }}">{{ $product->model }}</option>
                                                                        <!-- Options dynamically populated -->
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <small class="error">{{ $errors->first('model') }}</small>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-group form-float">
                                                            <p><b>Serial</b></p>
                                                            <div class="input-group input-group-sm">
                                                                <div class="form-line">
                                                                    <input type="text" value="{{ $product->serial_No }}" class="form-control number @error('serial_No') is-invalid @enderror" name="serial_No" min="0" placeholder="Serial: 1" oninput="validity.valid||(value='');">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <small class="error">{{ $errors->first('serial_No') }}</small>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-group form-float">
                                                            <p><b>Product Condition</b></p>
                                                            <div class="input-group input-group-sm">
                                                                <div class="form-line">
                                                                    <select class="bootstrap-select form-control input-lg @error('condition_status') is-invalid @enderror" name="condition_status" id="condition_status">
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
                                                            <p><b>Supplier Name</b></p>
                                                            <div class="input-group input-group-sm">
                                                                <div class="form-line">
                                                                    <input type="text" name="Supplier_name" class="form-control @error('Supplier_name') is-invalid @enderror" placeholder="Name of Supplier" onKeyup="this.value = this.value.toUpperCase()" value="{{ $product->Supplier_name }}">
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
                                                            <p><b>Acquired Date</b></p>
                                                            <div class="input-group input-group-sm">
                                                                <div class="form-line">
                                                                    <input type="date" class="form-control email @error('purchase_date') is-invalid @enderror" placeholder="Date" value="{{ $product->purchase_date }}" name="purchase_date">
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
                                                                    <input type="number" class="form-control price @error('price') is-invalid @enderror" placeholder="Buy Price" value="{{ $product->price }}" name="price">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <small class="error">{{ $errors->first('price') }}</small>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <!-- Additional Fields -->
                                                    <div id="additionalFieldsContainer">
                                                        <div class="row">
                                                            @if (is_array($additionalFieldsData) || is_object($additionalFieldsData))
                                                                @foreach ($additionalFieldsData as $key => $value)
                                                                    @php
                                                                        // Remove 'additional_fields[' and ']' from the key to display a cleaner label
                                                                        $label = str_replace(['additional_fields[', ']'], '', $key);
                                                        
                                                                        // Determine the input type (you can adjust this logic based on your specific requirements)
                                                                        $inputType = 'text'; // Default to text if not otherwise specified
                                                        
                                                                        if (is_numeric($value)) {
                                                                            $inputType = 'number';
                                                                        } elseif (is_bool($value) || in_array($value, ['on', 'off'])) {
                                                                            $inputType = 'checkbox';
                                                                        } elseif (in_array($value, ['yes', 'no'])) {
                                                                            $inputType = 'radio';
                                                                        }
                                                                    @endphp
                                                        
                                                                    <div class="col-md-4 mb-3">
                                                                        <label for="additional_fields[{{ $label }}]" class="col-form-label col-md-5">{{ ucfirst($label) }}</label>
                                                                        <div class="form-group d-flex align-items-center">
                                                                            <div class="col-md-6">
                                                                                @if ($inputType === 'checkbox')
                                                                                    <input type="checkbox" name="additional_fields[{{ $label }}]" id="additional_fields[{{ $label }}]" {{ $value ? 'checked' : '' }} class="form-check-input">
                                                                                @elseif ($inputType === 'radio')
                                                                                    <div class="form-check">
                                                                                        <input type="radio" name="additional_fields[{{ $label }}]" id="additional_fields_{{ $label }}_yes" value="yes" class="form-check-input" {{ $value === 'yes' ? 'checked' : '' }}>
                                                                                        <label class="form-check-label" for="additional_fields_{{ $label }}_yes">Yes</label>
                                                                                    </div>
                                                                                    <div class="form-check">
                                                                                        <input type="radio" name="additional_fields[{{ $label }}]" id="additional_fields_{{ $label }}_no" value="no" class="form-check-input" {{ $value === 'no' ? 'checked' : '' }}>
                                                                                        <label class="form-check-label" for="additional_fields_{{ $label }}_no">No</label>
                                                                                    </div>
                                                                                @else
                                                                                    <input type="{{ $inputType }}" name="additional_fields[{{ $label }}]" id="additional_fields[{{ $label }}]" value="{{ $value }}" class="form-control">
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <p>No additional fields available.</p>
                                                            @endif
                                                        </div>
                                                        
                                                    </div>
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
                                    @else
                                        <div class="alert alert-danger">
                                            <strong>Whoops!</strong> Product not found.
                                        </div>
                                    @endif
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
    @include('inventory.products.multi_select_ajax.multiselect_edit')
@endsection
