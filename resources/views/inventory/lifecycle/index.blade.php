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
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/inve/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">
                               
                                <div class="card-body">
                                    <!--new panel start here -->
                                    <div class="w3-animate-opacity">
                                        <div class="tab">
                                            <button class="tablinks" onclick="openCity(event, 'products')">Available Products stock:({{count($AvailableProducts)}})</button>
                                            <button class="tablinks" onclick="openCity(event, 'condition')">Condition of Products:({{count($products)}})</button>
                                        </div>
                                        <!-- Available products start here -->
                                        <div id="products" class="tabcontent">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="products-table">
                                                    <thead>
                                                      <tr>
                                                          <th>No</th>
                                                          <th>Category</th>
                                                          <th>Manufacture</th>
                                                          <th>Model</th>
                                                          <th>Serial Number</th>
                                                          <th>Acquired Date</th>
                                                          <th>Supplier Name</th>
                                                          <th>Condition</th>
                                                          <th width="280px">Action</th>
                                                      </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($AvailableProducts as $key => $Availabledata)
                                                            <tr>
                                                                <td>{{ $key +1 }}</td>
                                                                <td>{{ $Availabledata->category_name }}</td>
                                                                <td>{{ $Availabledata->make_name }}</td>
                                                                <td>{{ $Availabledata->model }}</td>
                                                                <td>{{ $Availabledata->serial_No }}</td>
                                                                <td>{{ $Availabledata->purchase_date }}</td>
                                                                <td>{{ $Availabledata->Supplier_name }}</td>
                                                                <td>
                                                                    @php
                                                                        $condition = strtolower(trim($Availabledata->condition_status));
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
                                                                        {{ ucfirst($Availabledata->condition_status) }}
                                                                    </span>
                                                                    <!-- Button to open modal -->
                                                                    <button class="btn btn-warning btn-sm update-condition" 
                                                                            data-id="{{ $Availabledata->product_id }}" 
                                                                            data-condition="{{ $Availabledata->condition_status }}">
                                                                        <i class="fas fa-edit"></i> Update Condition
                                                                    </button>
                                                                </td>
                                                                <td class="text-center" >
                                                                    <a class='btn btn-info btn-sm' href="{{ route('products.edit', $Availabledata->product_id) }}"><i class="fas fa-edit"></i> Edit</a>
                                                                    <a class='btn btn-info btn-sm' href="{{ route('products.show', $Availabledata->product_id) }}" ><i class="fas fa-eye"></i>View</a>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="5" class="text-center">No products found with the specified conditions.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Available products end here -->
                                        <!-- condition of products start here -->
                                        <div id="condition" class="tabcontent">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="data-table">
                                                    <thead>
                                                      <tr>
                                                          <th>No</th>
                                                          <th>Category</th>
                                                          <th>Manufacture</th>
                                                          <th>Model</th>
                                                          <th>Serial Number</th>
                                                          <th>Acquired Date</th>
                                                          <th>Supplier Name</th>
                                                          <th>Condition</th>
                                                          <th width="280px">Action</th>
                                                      </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($products as $key => $data)
                                                            <tr>
                                                                <td>{{ $key +1 }}</td>
                                                                <td>{{ $data->category_name }}</td>
                                                                <td>{{ $data->make_name }}</td>
                                                                <td>{{ $data->model }}</td>
                                                                <td>{{ $data->serial_No }}</td>
                                                                <td>{{ $data->purchase_date }}</td>
                                                                <td>{{ $data->Supplier_name }}</td>
                                                                <td>
                                                                    @php
                                                                        $condition = strtolower(trim($data->condition_status));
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
                                                                        {{ ucfirst($data->condition_status) }}
                                                                    </span>
                                                                    <!-- Button to open modal -->
                                                                    <button class="btn btn-warning btn-sm update-condition" 
                                                                            data-id="{{ $data->product_id }}" 
                                                                            data-condition="{{ $data->condition_status }}">
                                                                        <i class="fas fa-edit"></i> Update Condition
                                                                    </button>
                                                                </td>
                                                                <td class="text-center" >
                                                                    <a class='btn btn-info btn-sm' href="{{ route('products.edit', $data->product_id) }}"><i class="fas fa-edit"></i> Edit</a>
                                                                    <a class='btn btn-info btn-sm' href="{{ route('products.show', $data->product_id) }}" ><i class="fas fa-eye"></i>View</a>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="5" class="text-center">No products found with the specified conditions.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- condition of products end here -->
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
    @include('inventory.products.update_condition.edit')
    @include('inventory.ajax.animation')
@endsection

