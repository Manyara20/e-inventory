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
                            <h5 class="card-category">Assign Panel</h5>
                            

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
                                            <button class="tablinks" onclick="openCity(event, 'products')">Available Products stock:({{count($data)}})</button>
                                            <button class="tablinks" onclick="openCity(event, 'Assigned')">Assigned:({{count($assigneddata)}})</button>
                                            <button class="tablinks" onclick="openCity(event, 'Transfer')">Transfer:({{count($transferdata)}})</button>
                                            <button class="tablinks" onclick="openCity(event, 'Approved')">Approved:({{count($approveddata)}})</button>
                                            <button class="tablinks" onclick="openCity(event, 'Rejected')">Rejected:({{count($rejecteddata)}})</button>
                                            <button class="tablinks" onclick="openCity(event, 'Returned')">Returned:({{count($returneddata)}})</button>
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
                                                            </td>
                                                            <td class="text-center" >
                                                                <a class='btn btn-info btn-sm' href="{{ url('/ent/ed/it/'.$data->product_id)}}"><i class="fas fa-edit"></i>Assign To User</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Available products end here -->
                                        <!-- Assigned products start here -->
                                        <div id="Assigned" class="tabcontent">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="Assigned-table">
                                                    <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Category</th>
                                                        <th>Manufacture</th>
                                                        <th>Model</th>
                                                        <th>Serial Number</th>
                                                        <th>KFS Number</th>
                                                        <th>Staff Name</th>
                                                        <th>Acquired Date</th>
                                                        {{-- <th>Supplier Name</th> --}}
                                                        <th>Condition</th>
                                                        <th width="280px">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($assigneddata as $key => $assign)
                                                        <tr>
                                                            <td>{{ $key +1 }}</td>
                                                            <td>{{ $assign->category_name }}</td>
                                                            <td>{{ $assign->make_name }}</td>
                                                            <td>{{ $assign->model }}</td>
                                                            <td>{{ $assign->serial_No }}</td>
                                                            <td>{{ $assign->KFS_number }}</td>
                                                            <td>{{ $assign->staff_name }}</td>
                                                            <td>{{ $assign->purchase_date }}</td>
                                                            {{-- <td>{{ $assign->Supplier_name }}</td> --}}
                                                            <td>
                                                                @php
                                                                    $condition = strtolower(trim($assign->condition_status));
                                                                    $badgeColors = [
                                                                        'good' => 'bg-success',
                                                                        'damaged' => 'bg-primary',
                                                                        'lost' => 'bg-warning',
                                                                        'end of life' => 'bg-warning',
                                                                        'under repair' => 'bg-danger',
                                                                        'end of support' => 'bg-secondary'
                                                                    ];

                                                                    // Dynamically assign bg color based on the first letter of the unknown condition
                                                                    $defaultColors = ['bg-success', 'bg-primary', 'bg-warning', 'bg-danger', 'bg-secondary', 'bg-info', 'bg-light'];
                                                                    $firstChar = substr($condition, 0, 1);
                                                                    $colorIndex = ord($firstChar) % count($defaultColors);
                                                                    $badgeColor = $badgeColors[$condition] ?? $defaultColors[$colorIndex];
                                                                @endphp

                                                                <span class="badge {{ $badgeColor }}">
                                                                    {{ ucfirst($assign->condition_status) }}
                                                                </span>

                                                                {{-- @php
                                                                    $condition = strtolower(trim($assign->condition_status));
                                                                @endphp

                                                                @if($condition == 'good')
                                                                    <span class="badge bg-success">Good Condition</span>
                                                                @elseif($condition == 'damaged')
                                                                    <span class="badge bg-primary">Bad Condition</span>
                                                                @elseif($condition == 'lost')
                                                                    <span class="badge bg-warning">Lost Item</span>
                                                                @elseif($condition == 'end of life')
                                                                    <span class="badge bg-warning">Unusable</span>
                                                                @else
                                                                    <span class="badge bg-info">{{ ucfirst($assign->condition_status) }}</span>
                                                                @endif --}}

                                                            </td>
                                                            <td class="text-center" >
                                                                {{-- <a class='btn btn-info btn-sm' href="{{ url('/ent/ed/it/'.$assign->product_id)}}"><i class="fas fa-edit"></i>Transfer To User</a> --}}
                                                                <a class='btn btn-success btn-sm' href="{{ url('/ent/ed/it/'.$assign->product_id)}}"><i class="fa-solid fa-rotate-left"></i>Manage Products</a>
                                                                <a class='btn btn-primary btn-sm' href="{{ url('/issue/in/dex/'.$assign->product_id)}}"><i class="fa-solid fa-download"></i>Download Issue Note</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Assigned products end here -->
                                        <!-- Transfer products start here -->
                                        <div id="Transfer" class="tabcontent">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="products-table1">
                                                    <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Category</th>
                                                        <th>Manufacture</th>
                                                        <th>Model</th>
                                                        <th>Serial Number</th>
                                                        <th>KFS Number</th>
                                                        <th>Staff Name</th>
                                                        <th>Acquired Date</th>
                                                        <th>Staff Name</th>
                                                        <th>KFS Number</th>
                                                        <th>TRansfer Reason</th>
                                                        <th>Condition</th>
                                                        <th width="280px">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($transferdata as $key => $transfer)
                                                        <tr>
                                                            <td>
                                                                {{ $loop->iteration }}
                                                                @if($transfer->assign_status == 'Transfer')
                                                                    <span class="badge badge-primary">Awaiting Transfer Approval</span>
                                                                @endif
                                                            </td>
                                                            <td> {{ $transfer->category_name }} </td>
                                                            <td>{{ $transfer->make_name }}</td>
                                                            <td>{{ $transfer->model }}</td>
                                                            <td>{{ $transfer->serial_No }}</td>
                                                            <td>{{ $transfer->KFS_number }}</td>
                                                            <td>{{ $transfer->staff_name }}</td>
                                                            <td>{{ $transfer->purchase_date }}</td>
                                                            <td>{{ $transfer->staff_name }}</td>
                                                            <td>{{ $transfer->KFS_number }}</td>
                                                            <td>{{ $transfer->transfer_reason }}</td>
                                                            <td>
                                                                @php
                                                                    $condition = strtolower(trim($transfer->condition_status));
                                                                    $badgeColors = [
                                                                        'good' => 'bg-success',
                                                                        'damaged' => 'bg-primary',
                                                                        'lost' => 'bg-warning',
                                                                        'end of life' => 'bg-warning',
                                                                        'under repair' => 'bg-danger',
                                                                        'end of support' => 'bg-secondary'
                                                                    ];

                                                                    // Dynamically transfer bg color based on the first letter of the unknown condition
                                                                    $defaultColors = ['bg-success', 'bg-primary', 'bg-warning', 'bg-danger', 'bg-secondary', 'bg-info', 'bg-light'];
                                                                    $firstChar = substr($condition, 0, 1);
                                                                    $colorIndex = ord($firstChar) % count($defaultColors);
                                                                    $badgeColor = $badgeColors[$condition] ?? $defaultColors[$colorIndex];
                                                                @endphp

                                                                <span class="badge {{ $badgeColor }}">
                                                                    {{ ucfirst($transfer->condition_status) }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center" >
                                                                @if($transfer->assign_status == 'Transfer')
                                                                    <button class="btn btn-info btn-sm" onclick="approveTransfer('{{ $transfer->product_id }}')"><i class="fas fa-check"></i> Approve Transfer</button>
                                                                @endif <br>
                                                                @if($transfer->assign_status == 'Transfer')
                                                                    <button class="btn btn-danger btn-sm" onclick="showRejectModal({{ $transfer->product_id }})"><i class="fas fa-times"></i>Reject Transfer</button>
                                                                @endif
                                                                {{-- <a class='btn btn-info btn-sm' href="{{ url('/ent/ed/it/'.$transfer->product_id)}}"><i class="fas fa-edit"></i>Approve Transfer</a> --}}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Transfer products end here -->
                                        <!-- Approved products start here -->
                                        <div id="Approved" class="tabcontent">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="Approved-table1">
                                                    <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Category</th>
                                                        <th>Manufacture</th>
                                                        <th>Model</th>
                                                        <th>Serial Number</th>
                                                        <th>KFS Number</th>
                                                        <th>Staff Name</th>
                                                        <th>Acquired Date</th>
                                                        <th>Staff Name</th>
                                                        <th>KFS Number</th>
                                                        <th>TRansfer Reason</th>
                                                        <th>Condition</th>
                                                        <th width="280px">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($approveddata as $key => $approve)
                                                        <tr>
                                                            <td>
                                                                {{ $loop->iteration }}
                                                                @if($approve->assign_status == 'Approved')
                                                                    <span class="badge badge-primary">Approved</span>
                                                                @endif
                                                            </td>
                                                            <td> {{ $approve->category_name }} </td>
                                                            <td>{{ $approve->make_name }}</td>
                                                            <td>{{ $approve->model }}</td>
                                                            <td>{{ $approve->serial_No }}</td>
                                                            <td>{{ $approve->KFS_number }}</td>
                                                            <td>{{ $approve->staff_name }}</td>
                                                            <td>{{ $approve->purchase_date }}</td>
                                                            <td>{{ $approve->staff_name }}</td>
                                                            <td>{{ $approve->KFS_number }}</td>
                                                            <td>{{ $approve->transfer_reason }}</td>
                                                            <td>
                                                                @php
                                                                    $condition = strtolower(trim($approve->condition_status));
                                                                    $badgeColors = [
                                                                        'good' => 'bg-success',
                                                                        'damaged' => 'bg-primary',
                                                                        'lost' => 'bg-warning',
                                                                        'end of life' => 'bg-warning',
                                                                        'under repair' => 'bg-danger',
                                                                        'end of support' => 'bg-secondary'
                                                                    ];

                                                                    // Dynamically approve bg color based on the first letter of the unknown condition
                                                                    $defaultColors = ['bg-success', 'bg-primary', 'bg-warning', 'bg-danger', 'bg-secondary', 'bg-info', 'bg-light'];
                                                                    $firstChar = substr($condition, 0, 1);
                                                                    $colorIndex = ord($firstChar) % count($defaultColors);
                                                                    $badgeColor = $badgeColors[$condition] ?? $defaultColors[$colorIndex];
                                                                @endphp

                                                                <span class="badge {{ $badgeColor }}">
                                                                    {{ ucfirst($approve->condition_status) }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center" >
                                                                
                                                                @if($approve->assign_status == 'Approved')
                                                                    <a class='btn btn-info btn-sm' href="{{ url('/ent/ed/it/'.$approve->product_id)}}"><i class="fas fa-edit"></i>Assign To User</a>
                                                                @endif
                                                                {{-- <a class='btn btn-info btn-sm' href="{{ url('/ent/ed/it/'.$transfer->product_id)}}"><i class="fas fa-edit"></i>Approve Transfer</a> --}}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Approved products end here -->
                                        <!-- Rejected products start here -->
                                        <div id="Rejected" class="tabcontent">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="products-table2">
                                                    <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Category</th>
                                                        <th>Manufacture</th>
                                                        <th>Model</th>
                                                        <th>Serial Number</th>
                                                        <th>KFS Number</th>
                                                        <th>Staff Name</th>
                                                        <th>Acquired Date</th>
                                                        <th>Staff Name</th>
                                                        <th>KFS Number</th>
                                                        <th>TRansfer Reason</th>
                                                        <th>Condition</th>
                                                        <th width="280px">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($rejecteddata as $key => $reject)
                                                        <tr>
                                                            <td>
                                                                {{ $loop->iteration }}
                                                                @if($reject->assign_status == 'Rejected')
                                                                    <span class="badge badge-primary">Transfer Rejected</span>
                                                                @endif
                                                            </td>
                                                            <td> {{ $reject->category_name }} </td>
                                                            <td>{{ $reject->make_name }}</td>
                                                            <td>{{ $reject->model }}</td>
                                                            <td>{{ $reject->serial_No }}</td>
                                                            <td>{{ $reject->KFS_number }}</td>
                                                            <td>{{ $reject->staff_name }}</td>
                                                            <td>{{ $reject->purchase_date }}</td>
                                                            <td>{{ $reject->staff_name }}</td>
                                                            <td>{{ $reject->KFS_number }}</td>
                                                            <td>{{ $reject->transfer_reason }}</td>
                                                            <td>
                                                                @php
                                                                    $condition = strtolower(trim($reject->condition_status));
                                                                    $badgeColors = [
                                                                        'good' => 'bg-success',
                                                                        'damaged' => 'bg-primary',
                                                                        'lost' => 'bg-warning',
                                                                        'end of life' => 'bg-warning',
                                                                        'under repair' => 'bg-danger',
                                                                        'end of support' => 'bg-secondary'
                                                                    ];

                                                                    // Dynamically reject bg color based on the first letter of the unknown condition
                                                                    $defaultColors = ['bg-success', 'bg-primary', 'bg-warning', 'bg-danger', 'bg-secondary', 'bg-info', 'bg-light'];
                                                                    $firstChar = substr($condition, 0, 1);
                                                                    $colorIndex = ord($firstChar) % count($defaultColors);
                                                                    $badgeColor = $badgeColors[$condition] ?? $defaultColors[$colorIndex];
                                                                @endphp

                                                                <span class="badge {{ $badgeColor }}">
                                                                    {{ ucfirst($reject->condition_status) }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center" >
                                                                @if($reject->assign_status == 'Rejected')
                                                                    <button class="btn btn-info btn-sm" onclick="approverejected('{{ $reject->product_id }}')"><i class="fas fa-check"></i> Approve Rejected</button>
                                                                @endif <br>
                                                                @if($reject->assign_status == 'Rejected')
                                                                    <button class="btn btn-danger btn-sm" onclick="showRejectModal({{ $reject->product_id }})"><i class="fas fa-times"></i>Reject Transfer</button>
                                                                @endif
                                                                {{-- <a class='btn btn-info btn-sm' href="{{ url('/ent/ed/it/'.$transfer->product_id)}}"><i class="fas fa-edit"></i>Approve Transfer</a> --}}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Rejected products end here -->
                                         <!-- Returned products start here -->
                                        <div id="Returned" class="tabcontent">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="Returned-table">
                                                    <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Category</th>
                                                        <th>Manufacture</th>
                                                        <th>Model</th>
                                                        <th>Serial Number</th>
                                                        <th>KFS Number</th>
                                                        <th>Staff Name</th>
                                                        <th>Acquired Date</th>
                                                        <th>Supplier Name</th>
                                                        <th>Condition</th>
                                                        <th width="280px">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($returneddata as $key => $return)
                                                        <tr>
                                                            <td>{{ $key +1 }}</td>
                                                            <td>{{ $return->category_name }}</td>
                                                            <td>{{ $return->make_name }}</td>
                                                            <td>{{ $return->model }}</td>
                                                            <td>{{ $return->serial_No }}</td>
                                                            <td>{{ $return->KFS_number }}</td>
                                                            <td>{{ $return->staff_name }}</td>
                                                            <td>{{ $return->purchase_date }}</td>
                                                            <td>{{ $return->Supplier_name }}</td>
                                                            <td>
                                                                @php
                                                                    $condition = strtolower(trim($return->condition_status));
                                                                    $badgeColors = [
                                                                        'good' => 'bg-success',
                                                                        'damaged' => 'bg-primary',
                                                                        'lost' => 'bg-warning',
                                                                        'end of life' => 'bg-warning',
                                                                        'under repair' => 'bg-danger',
                                                                        'end of support' => 'bg-secondary'
                                                                    ];

                                                                    // Dynamically return bg color based on the first letter of the unknown condition
                                                                    $defaultColors = ['bg-success', 'bg-primary', 'bg-warning', 'bg-danger', 'bg-secondary', 'bg-info', 'bg-light'];
                                                                    $firstChar = substr($condition, 0, 1);
                                                                    $colorIndex = ord($firstChar) % count($defaultColors);
                                                                    $badgeColor = $badgeColors[$condition] ?? $defaultColors[$colorIndex];
                                                                @endphp

                                                                <span class="badge {{ $badgeColor }}">
                                                                    {{ ucfirst($return->condition_status) }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center" >
                                                                <a class='btn btn-info btn-sm' href="{{ url('/trace/in/dex/'.$return->product_id)}}"><i class="fa-solid fa-shuffle"></i>Trace Product</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Returned products end here -->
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
    @include('inventory.ajax.animation')
    @include('inventory.assign.transfer.edit_approve')
    @include('inventory.assign.transfer.edit_reject')
    @include('inventory.assign.transfer.edit_approve_reject')

    <!---reject script here ---->
    <script>
        function showRejectModal(product_id) {
            $('#reject_product_id').val(product_id);
            $('#rejectTransferModal').modal('show');
        }
    
        $('#rejectTransferForm').submit(function(e) {
            e.preventDefault();
    
            $.ajax({
                url: '{{ route('reject.transfer') }}',
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 'success') {
                        toastr.success('Transfer rejected successfully');
                        $('#rejectTransferModal').modal('hide');
                        location.reload();
                    } else {
                        toastr.error('Failed to reject transfer');
                    }
                },
                error: function(xhr) {
                    toastr.error('An error occurred while processing your request');
                }
            });
        });
    </script>
     
@endsection

@push('js')
    <script src="{{ asset('black') }}/js/plugins/chartjs.min.js"></script>
    <script>
        $(document).ready(function() {
          demo.initDashboardPageCharts();
        });
    </script>
@endpush

