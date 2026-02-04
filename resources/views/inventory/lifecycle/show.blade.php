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
                            <h5 class="card-category">Product Lifecycle Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/pro/cre/ate') }}">
                                <i class="fa-solid fa-plus"></i> Create New Product
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/prod/life/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">
                               
                                <h1>Product Details</h1>
                                <div class="card">
                                    <div class="card-header">
                                        <h3>{{ $product->model }}</h3>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th>Category</th>
                                                <td>{{ $product->category_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Manufacture</th>
                                                <td>{{ $product->make_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Serial Number</th>
                                                <td>{{ $product->serial }}</td>
                                            </tr>
                                            <tr>
                                                <th>Condition Status</th>
                                                <td>
                                                    @php
                                                        $condition = strtolower(trim($product->condition_status));
                                                        $badgeColors = [
                                                            'good' => 'bg-success',
                                                            'damaged' => 'bg-primary',
                                                            'lost' => 'bg-warning',
                                                            'end of life' => 'bg-warning',
                                                            'under repair' => 'bg-danger',
                                                            'end of support' => 'bg-secondary'
                                                        ];

                                                        // Dynamically data bg color based on the first letter of the unknown condition
                                                        $defaultColors = ['bg-success', 'bg-primary', 'bg-warning', 'bg-danger', 'bg-secondary', 'bg-info', 'bg-light'];
                                                        $firstChar = substr($condition, 0, 1);
                                                        $colorIndex = ord($firstChar) % count($defaultColors);
                                                        $badgeColor = $badgeColors[$condition] ?? $defaultColors[$colorIndex];
                                                    @endphp
                                                    <span class="badge {{ $badgeColor }}">
                                                        {{ ucfirst($product->condition_status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Reason Not In Use</th>
                                                <td>
                                                    @if($product->condition_status == 'Good')
                                                        The product is currently in use and Active.
                                                    @elseif($reasonNotInUse === 'Damaged')
                                                        The product is currently damaged and not usable.
                                                    @elseif($reasonNotInUse === 'Under Repair')
                                                        The product is under repair and will be available once fixed.
                                                    @elseif($reasonNotInUse === 'End of Life')
                                                        The product has reached the end of its lifecycle and is no longer in use.
                                                    @elseif($reasonNotInUse === 'End of Support')
                                                        The product is no longer supported and is not in use.
                                                    @else
                                                        No specific reason provided.
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                        <hr>
                                        <div class="mt-4" id="document-section">
                                            <h5 class="card-category">ICT Equipment Movement & Documentation Form</h5>
                                            @if ($canGenerateNew)
                                                {{-- Show the form action="{{ route('document.generate', ['product_id' => $product->product_id]) }}"--}}
                                                <form  id="generate-document-form" method="POST">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <div class="form-group form-float">
                                                                <p><b>Document Title</b></p>
                                                                <div class="input-group input-group-sm">
                                                                    <div class="form-line">
                                                                        <input type="text" name="document_title" id="document_title" value="{{ old('document_title') }}" class="form-control @error('document_title') is-invalid @enderror" placeholder="e.g. ICT Equipment Repair Gate Pass">
                                                                    </div>
                                                                </div>
                                                                <small class="error text-danger">{{ $errors->first('document_title') }}</small>
                                                            </div>
                                                        </div>
                                                
                                                        <div class="col-md-6 mb-3">
                                                            <div class="form-group form-float">
                                                                <p><b>Document Type</b></p>
                                                                <div class="input-group input-group-sm">
                                                                    <div class="form-line">
                                                                        <input list="document_type_options" name="document_type" id="document_type" value="{{ old('document_type') }}" class="form-control @error('document_type') is-invalid @enderror" placeholder="e.g. Delivery">
                                                                        <datalist id="document_type_options">
                                                                            <option value="delivery">Delivering ICT hardware to another station</option>
                                                                            <option value="repair">Sending equipment for repair/service</option>
                                                                            <option value="transfer">Transferring equipment to another user</option>
                                                                            <option value="inventory update">Inventory Update</option>
                                                                        </datalist>
                                                                    </div>
                                                                </div>
                                                                <small class="error text-danger">{{ $errors->first('document_type') }}</small>
                                                            </div>
                                                        </div>
                                                
                                                        <div class="col-md-6 mb-3">
                                                            <div class="form-group form-float">
                                                                <p><b>Reason for Movement</b></p>
                                                                <div class="input-group input-group-sm">
                                                                    <div class="form-line">
                                                                        <input list="reason-options" name="reason" id="reason" value="{{ old('reason') }}" class="form-control @error('reason') is-invalid @enderror" placeholder="e.g. Urgent repair required">
                                                                        <datalist id="reason-options">
                                                                            <option value="Routine maintenance">
                                                                            <option value="Urgent repair required">
                                                                            <option value="Device relocation to another department outside HQ">
                                                                            <option value="Upgrade or replacement">
                                                                            <option value="Deliver to another station">
                                                                        </datalist>
                                                                    </div>
                                                                </div>
                                                                <small class="error text-danger">{{ $errors->first('reason') }}</small>
                                                            </div>
                                                        </div>
                                                
                                                        <div class="col-md-6 mb-3">
                                                            <div class="form-group form-float">
                                                                <p><b>Destination / Repair Center</b></p>
                                                                <div class="input-group input-group-sm">
                                                                    <div class="form-line">
                                                                        <input type="text" name="destination" id="destination" value="{{ old('destination') }}" class="form-control @error('destination') is-invalid @enderror">
                                                                    </div>
                                                                </div>
                                                                <small class="error text-danger">{{ $errors->first('destination') }}</small>
                                                            </div>
                                                        </div>
                                                
                                                        <div class="col-md-6 mb-3">
                                                            <div class="form-group form-float">
                                                                <p><b>Estimated Return Date</b></p>
                                                                <div class="input-group input-group-sm">
                                                                    <div class="form-line">
                                                                        <input type="date" name="return_date" id="return_date" value="{{ old('return_date') }}" class="form-control @error('return_date') is-invalid @enderror">
                                                                    </div>
                                                                </div>
                                                                <small class="error text-danger">{{ $errors->first('return_date') }}</small>
                                                            </div>
                                                        </div>
                                                
                                                        <div class="col-md-6 mb-3">
                                                            <div class="form-group form-float">
                                                                <p><b>Remarks</b></p>
                                                                <div class="input-group input-group-sm">
                                                                    <div class="form-line">
                                                                        <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="2" placeholder="Additional notes or observations...">{{ old('remarks') }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <small class="error text-danger">{{ $errors->first('remarks') }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                
                                                    <button type="button" id="submit-document" class="btn btn-warning mt-3">
                                                        <i class="fa-solid fa-file-pdf"></i> Save & Generate PDF
                                                    </button>
                                                </form>                                           
                                            @else
                                                {{-- Document already exists and not yet expired --}}
                                                @if (!$canGenerateNew && $documentLog)
                                                    <p class="text-center text-muted">
                                                        You can generate a new document after: 
                                                        <strong>{{ \Carbon\Carbon::parse($documentLog->created_at)->addDays()->diffForHumans() }}</strong>
                                                    </p>
                                                @endif
                                                <div class="alert alert-info text-center mt-4">
                                                    A document has already been generated for this product. Please wait until it expires to generate a new one.
                                                </div>
                                                <div class="text-center">
                                                    <a href="{{ route('document.download', ['product_id' => $product->product_id]) }}" class="btn btn-success">
                                                        <i class="fa-solid fa-download"></i> Download Existing Document
                                                    </a>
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
        </div>
    </div>
    @include('inventory.ajax.ajax')
    @include('inventory.file.partials.ajax')
@endsection

