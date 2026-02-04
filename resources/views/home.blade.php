@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Card: Total Products -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5 col-md-4">
                            <div class="icon-big text-center icon-warning">
                                <i class="fa fa-cube text-primary"></i>
                            </div>
                        </div>
                        <div class="col-7 col-md-8">
                            <div class="numbers">
                                <p class="card-category text-dark text-unmuted">Total Products</p>
                                <h4 class="card-title text-dark text-unmuted">{{ $totalProducts }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Total Users -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5 col-md-4">
                            <div class="icon-big text-center icon-warning">
                                <i class="fa fa-users text-success"></i>
                            </div>
                        </div>
                        <div class="col-7 col-md-8">
                            <div class="numbers">
                                <p class="card-category text-dark text-unmuted">Total Users</p>
                                <h4 class="card-title text-dark text-unmuted">{{ $totalUsers }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Products in Stock -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5 col-md-4">
                            <div class="icon-big text-center icon-warning">
                                <i class="fa fa-boxes text-warning"></i>
                            </div>
                        </div>
                        <div class="col-7 col-md-8">
                            <div class="numbers">
                                <p class="card-category text-dark text-unmuted">In Stock</p>
                                <h4 class="card-title text-dark text-unmuted">{{ $inStock }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Products Assigned -->
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5 col-md-4">
                            <div class="icon-big text-center icon-warning">
                                <i class="fa fa-check-circle text-danger"></i>
                            </div>
                        </div>
                        <div class="col-7 col-md-8">
                            <div class="numbers">
                                <p class="card-category text-dark text-unmuted">Assigned Products</p>
                                <h4 class="card-title text-dark text-unmuted">{{ $assignedProducts }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row: Charts -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title text-dark text-unmuted">Product Distribution by Category</h5>
                </div>
                <div class="card-body">
                    <h1>Product Distribution by Category, Make, and Model</h1>
                    <canvas id="productChart" class="d-none d-lg-block"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title text-dark text-unmuted">Monthly Issue</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlySalesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Table: Recent Assignments -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title text-dark text-center text-unmuted">Recent Product Assignments</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="data-table">
                            <thead class="text-primary">
                                <tr>
                                    <th>Product ID</th>
                                    <th>Model</th>
                                    <th>Serial</th>
                                    <th>Staff No</th>
                                    <th>Assigned To</th>
                                    <th>Assign Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAssignments as $assignment)
                                    <tr>
                                        <td>{{ $assignment->products->product_id }}</td>
                                        <td>{{ $assignment->products->model }}</td>
                                        <td>{{ $assignment->products->serial_No }}</td>
                                        <td>{{ $assignment->KFS_number }}</td>
                                        <td>{{ $assignment->staff_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($assignment->assign_date)->format('d M, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header">
                    <h4 class="card-title text-dark text-center text-unmuted">Products Details</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="products-table1">
                            <thead>
                                <tr>
                                    <th>Product ID</th>
                                    <th>Model</th>
                                    <th>Category</th>
                                    <th>Make</th>
                                    <th>Serial</th>
                                    <th>Condition</th>
                                    <th>Availability</th>
                                    <th>Purchase Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    @php
                                        $unavailableConditions = ['Damaged', 'Lost Item', 'End of Life', 'Under Repair', 'End of Support', 'Condition Unknown'];
                                        $isUnavailable = in_array($product->condition_status, $unavailableConditions);
                                        $isAvailable = $product->availability == 1; // 1 means available
                                    @endphp
                                    <tr class="{{ $isUnavailable ? 'bg-danger text-white' : ($isAvailable ? 'bg-success text-white' : 'bg-warning text-dark') }}">
                                        <td data-bs-toggle="tooltip" data-bs-placement="top" title="Product ID: {{ $product->product_id }}">{{ $product->product_id }}</td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="top" title="Model: {{ $product->model }}">{{ $product->model }}</td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="top" title="Category: {{ $product->category_name ?? 'N/A' }}">{{ $product->category_name ?? 'N/A' }}</td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="top" title="Make: {{ $product->make_name ?? 'N/A' }}">{{ $product->make_name ?? 'N/A' }}</td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="top" title="Serial: {{ $product->serial_No ?? 'N/A' }}">{{ $product->serial_No ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge {{ $isUnavailable ? 'bg-danger' : 'bg-success' }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $isUnavailable ? 'Product in ' . $product->condition_status . ' condition' : 'Good Condition' }}">
                                                {{ $product->condition_status }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($isUnavailable)
                                                <span class="badge bg-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="This product cannot be issued">
                                                    Unavailable - Should not be issued
                                                </span>
                                            @elseif ($isAvailable)
                                                <span class="badge bg-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Product is available in stock">Available</span>
                                            @else
                                                <span class="badge bg-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="This product has been issued">Issued</span>
                                            @endif
                                        </td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="top" title="Purchase Date: {{ \Carbon\Carbon::parse($product->purchase_date)->format('d M, Y') }}">{{ \Carbon\Carbon::parse($product->purchase_date)->format('d M, Y') }}</td>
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
@include('inventory.ajax.ajax')
@include('inventory.ajax.chart')
@include('inventory.ajax.automaticallycondition')
@endsection

@push('js')
<script src="{{ asset('js/chart.min.js') }}"></script>
<!-- Bootstrap Tooltip Initialization -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
<script>
    // Product Category Chart
    var ctx = document.getElementById('productCategoryChart').getContext('2d');
    var productCategoryChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: @json($categoryLabels),
            datasets: [{
                data: @json($categoryData),
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4CAF50', '#FF5722'],
                hoverBackgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4CAF50', '#FF5722']
            }]
        }
    });

    // Monthly Sales Chart
    var ctx2 = document.getElementById('monthlySalesChart').getContext('2d');
    var monthlySalesChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: @json($salesMonths),
            datasets: [{
                label: 'Sales',
                data: @json($salesData),
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                fill: true
            }]
        }
    });
</script>
@endpush
