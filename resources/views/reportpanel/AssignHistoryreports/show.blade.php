@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
<style>
    .invoice-box {
        max-width: 800px;
        margin: auto;
        padding: 30px;
        border: 1px solid #eee;
        border-radius: 10px;
        background: #fff;
    }
    .invoice-box h1 {
        margin: 0;
        font-size: 24px;
        color: #333;
    }
    .invoice-box table {
        width: 100%;
        line-height: 1.4em;
        text-align: left;
        border-collapse: collapse;
    }
    .invoice-box table td {
        padding: 5px;
        vertical-align: top;
    }
    .invoice-box table tr.top table td {
        padding-bottom: 20px;
    }
    .invoice-box table tr.top table td.title {
        font-size: 45px;
        line-height: 45px;
        color: #333;
    }
    .invoice-box table tr.information table td {
        padding-bottom: 40px;
    }
    .invoice-box table tr.heading td {
        background: #eee;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
    }
    .invoice-box table tr.details td {
        padding-bottom: 20px;
    }
    .invoice-box table tr.item td {
        border-bottom: 1px solid #eee;
    }
    .invoice-box table tr.item.last td {
        border-bottom: none;
    }
    .invoice-box table tr.total td:nth-child(2) {
        border-top: 2px solid #eee;
        font-weight: bold;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card card-chart text-bg-primary">
            <div class="card-header">
                @include('sweetalert::alert')
                <div class="row">
                    <div class="col-sm-6 text-left">
                        <h5 class="card-category">Inventory Panel</h5>
                        <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="">
                            <i class="fa-solid fa-clock-rotate-left"></i> Assign History Report
                        </a>
                    </div>
                    <div class="col-sm-6 text-right">
                        <i class="ni ni-air-baloon"></i>
                        <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="{{ url('/assign/in/dex') }}">
                            <i class="fa-solid fa-arrow-left"></i> Back
                        </a>
                    </div>
                    <hr>
                    <div class="container-fluid manage-projects">
                        <div class="col-lg-12">
                            <hr>
                            <!-- Invoice Section -->
                            <div class="card-body">
                                <div class="invoice-box">
                                    <h1>Product Details</h1>
                                @if($products)
                                    <table>
                                        <tr class="top">
                                            <td colspan="2">
                                                <table>
                                                    <tr class="information">
                                                        <td>
                                                            <strong>Product Name #:</strong> {{ $products->product_name }}<br>
                                                            <strong>Accuquired Date:</strong> {{ \Carbon\Carbon::parse($products->Accuquired)->format('F d, Y') }}<br>
                                                        </td>
                                                        <td colspan="2">
                                                            <strong>Captured by:</strong> {{ $products->user_name }}<br>
                                                            <strong>Product Make:</strong> {{ $products->make_name }}<br>
                                                            <strong>Category Details:</strong> {{ $products->category_name }}<br>
                                                            <strong>Condition:</strong> {{ $products->condition ?? 'Not Available' }}<br>
                                                        </td>   
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr class="heading">
                                            <td>Details</td>
                                            <td>Value</td>
                                        </tr>
                                        <tr class="details">
                                            <td>Serial Number</td>
                                            <td>{{ $products->Serial }}</td>
                                        </tr>
                                        <tr class="details">
                                            <td>Price</td>
                                            <td>KES {{ number_format($products->Buying_price, 2) }}</td>
                                        </tr>
                                        {{-- Display additional fields data --}}
                                        @php
                                            $additionalData = [];
                                        
                                            // Check if 'data' exists in the product object
                                            if (!empty($products->data)) {
                                                // Decode the data once to handle the first layer of escape characters
                                                $firstDecode = json_decode($products->data, true);
                                        
                                                // Check if the first decoding was successful
                                                if (json_last_error() === JSON_ERROR_NONE) {
                                                    // Decode again to handle the second layer of escape characters
                                                    $additionalData = json_decode($firstDecode, true);
                                        
                                                    // Handle potential issues with the second decoding
                                                    if (json_last_error() !== JSON_ERROR_NONE) {
                                                        \Log::error('Second JSON Decode Error: ' . json_last_error_msg());
                                                        $additionalData = []; // Reset to empty if there's an error
                                                    }
                                                } else {
                                                    \Log::error('First JSON Decode Error: ' . json_last_error_msg());
                                                }
                                            }
                                        @endphp
                                        
                                        @if(!empty($additionalData) && is_array($additionalData))
                                            @foreach($additionalData as $key => $value)
                                                <tr class="details">
                                                    <td>{{ ucfirst(str_replace('_', ' ', $key)) }}</td>
                                                    <td>{{ $value }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="details">
                                                <td colspan="2">No additional data available</td>
                                            </tr>
                                        @endif
                                    </table>
                                @else
                                    <div class="alert alert-danger">
                                        <strong>Whoops!</strong> Product not found.
                                    </div>
                                @endif
                                </div>
                            </div>
                            <!-- End of Invoice Section -->
                            <hr>
                        </div>
                        <!-- Track start here product details -->

                        <!-- Current state start here Details -->
                        <div class="col-lg-12">
                            
                            <div class="card-body">
                                <div class="col-sm-6 text-center">
                                    <h5 class="card-category">Assign History Detail</h5>
                                </div>
                                <!-- Assign History Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered"id="data-table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Category</th>
                                                <th>Make</th>
                                                <th>KFS Number</th>
                                                <th>Issued To</th>
                                                <th>Conservancy</th>
                                                <th>County</th>
                                                <th>Directorate</th>
                                                <th>Department</th>
                                                <th>Section</th>
                                                <th>Unit</th>
                                                <th>Assign Date</th>
                                                <th>Issued by User</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($assignHistory as $history)
                                                <tr>
                                                    <td>{{ $history->product_name }}</td>
                                                    <td>{{ $history->category_name }}</td>
                                                    <td>{{ $history->make_name ?? 'Not Available' }}</td>
                                                    <td>{{ $history->KFS_number }}</td>
                                                    <td>{{ $history->staff_name }}</td>
                                                    <td>{{ $history->conservancy }}</td>
                                                    <td>{{ $history->county }}</td>
                                                    <td>
                                                        @if(!empty($history->directorate_name))
                                                            {{ $history->directorate_name }}
                                                        @else
                                                            <span class="badge bg-success">Doesn't have Directorate</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($history->department_name))
                                                            {{ $history->department_name }}
                                                        @else
                                                            <span class="badge bg-success">Doesn't have department</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($history->section_name))
                                                            {{ $history->section_name }}
                                                        @else
                                                            <span class="badge bg-success">Doesn't have Section</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($history->unit_name))
                                                            {{ $history->unit_name }}
                                                        @else
                                                            <span class="badge bg-success">Doesn't have Unit</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($history->assign_date)->format('F d, Y') }}</td>
                                                    <td>{{ $history->user_name }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="13">No Assign History found for this product.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>                        
                                <hr>
                            <div class="card-body">
                                <div class="col-sm-6 text-center">
                                    <h5 class="card-category">Product Current User</h5>
                                </div>
                                <!-- Current Users Table -->
                                {{-- <h1>Current Users</h1> --}}
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Category</th>
                                                <th>Make</th>
                                                <th>KFS Number</th>
                                                <th>Current User</th>
                                                <th>Current Location</th>
                                                <th>Status</th>
                                                <th>Assign Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($productAssigncurrent as $assign)
                                                <tr>
                                                    <td>{{ $assign->product_name }}</td>
                                                    <td>{{ $assign->category_name }}</td>
                                                    <td>{{ $assign->make_name }}</td>
                                                    <td>{{ $assign->KFS_number }}</td>
                                                    <td>{{ $assign->current_user }}</td>
                                                    <td>
                                                        @if(!empty($assign->current_location))
                                                            {{ $assign->current_location }}
                                                        @else
                                                            <span class="badge bg-success">Location Not Available</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($assign->current_status == 'Assigned')
                                                            <span class="badge bg-success">Issued</span>
                                                        @endif
                                                        @if($assign->current_status == 'Transfer')
                                                            <span class="badge bg-primary">Transfered</span>
                                                        @endif
                                                        @if($assign->current_status == 'Returned')
                                                            <span class="badge bg-warning">Returned</span>
                                                        @endif
                                                        @if($assign->current_status == 'Rejected')
                                                            <span class="badge bg-warning">Transfer Canceled</span>
                                                        @endif
                                                        @if($assign->current_status == 'Approved')
                                                            <span class="badge bg-light">Transfer Approved</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($assign->Product_assign_date)->format('F d, Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- Current state end here Details -->
                        <!-- Track End here product details -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('inventory.ajax.ajax')
@include('reportpanel.ajax.ajax')
@include('reportpanel.AssignHistoryreports.assignajax.ajax_api')

@endsection
