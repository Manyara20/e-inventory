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
                                              @foreach ($data as $key => $data)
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
                                                        <a class='btn btn-info btn-sm' href="{{ url('/ent/ed/it/'.$data->product_id)}}"><i class="fas fa-edit"></i>Assign To User</a>
                                                    </td>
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
    @include('inventory.products.update_condition.edit')
@endsection

