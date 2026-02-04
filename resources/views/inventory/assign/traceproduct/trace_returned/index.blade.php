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
                            <h5 class="card-category">Inventory Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-clock-rotate-left"></i>Product Return Details
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/ent/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">
                            <div class="col-lg-12">
                                <div class="col-sm-6 text-center">
                                    <h5 class="card-category">Product Current User</h5>
                                </div>
                                <div class="card-body">
                                    @if($productAssigncurrent->isEmpty())
                                        <div class="alert alert-info" role="alert">
                                            No data available.
                                        </div>
                                    @else
                                        @php
                                            $showMessage = false;
                                        @endphp

                                        @foreach($productAssigncurrent as $current)
                                            @if($current->availability == 1)
                                                @php
                                                    $showMessage = true;
                                                    break;
                                                @endphp
                                            @endif
                                        @endforeach

                                        @if($showMessage)
                                            <div class="alert alert-info" role="alert">
                                               The Product is Currently Available in Stock
                                            </div>
                                        @else
                                            <table class="table table-striped" id="">
                                                <thead>
                                                    <tr>
                                                        <th>Product Name</th>
                                                        <th>Assigned To</th>
                                                        <th>Staff Number</th>
                                                        <th>Category</th>
                                                        <th>Make</th>
                                                        <th>Current Status</th>
                                                        <th>Current Location</th>
                                                        <th>Previous Assign Date</th>
                                                        <th>Assign Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($productAssigncurrent as $current)
                                                        <tr>
                                                            <td>{{ $current->product_name }}</td>
                                                            <td>{{ $current->staff_name }}</td>
                                                            <td>{{ $current->KFS_number }}</td>
                                                            <td>{{ $current->category_name }}</td>
                                                            <td>{{ $current->make_name }}</td>
                                                            <td>{{ $current->current_status }}</td>
                                                            <td>{{ $current->current_location }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($current->Product_assign_date)->format('d M Y') }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($current->assign_date)->format('d M Y') }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    @endif

                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="col-sm-6 text-center">
                                    <h5 class="card-category">Product Return History</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped" id="">
                                        <thead>
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Category</th>
                                                <th>Make</th>
                                                <th>Returned By</th>
                                                <th>Staff Number</th>
                                                <th>Return Date</th>
                                                <th>Return Reason</th>
                                                {{-- <th>Previous Assign Date</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($returnHistories as $return)
                                                <tr>
                                                    <td>{{ $return->product_name }}</td>
                                                    <td>{{ $return->category_name }}</td>
                                                    <td>{{ $return->make_name }}</td>
                                                    <td>{{ $return->staff_name }}</td>
                                                    <td>{{ $return->KFS_number }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($return->return_date)->format('F d, Y') }}</td>
                                                    <td>{{ $return->return_reason }}</td>
                                                    {{-- <td>{{ \Carbon\Carbon::parse($return->previous_assign_date)->format('F d, Y') }}</td> --}}
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="col-lg-12">
                                <div class="col-sm-6 text-center">
                                    <h5 class="card-category">Product Assign History</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="History-table">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th>Assigned To</th>
                                                    <th>Category</th>
                                                    <th>Make</th>
                                                    <th>Current Status</th>
                                                    <th>Previous Assign Date</th>
                                                    <th>Assign Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($productAssignHistories as $history)
                                                    <tr>
                                                        <td>{{ $history->product_name }}</td>
                                                        <td>{{ $history->staff_name }}</td>
                                                        <td>{{ $history->category_name }}</td>
                                                        <td>{{ $history->make_name }}</td>
                                                        <td>
                                                            @if($history->status == 'Assigned')
                                                                <span class="badge badge-primary">Assigned</span>
                                                            @else
                                                                {{ $history->status }}
                                                            @endif
                                                        </td>
                                                        <td>{{ \Carbon\Carbon::parse($history->previous_assign_date)->format('d M Y') }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($history->assign_date)->format('d M Y') }}</td>
                                                    </tr>
                                                @endforeach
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
    @include('inventory.ajax.ajax')
    @include('reportpanel.ajax.ajax')
    @include('reportpanel.AssignHistoryreports.assignajax.ajax_api')
    
@endsection

