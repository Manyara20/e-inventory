@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/toastr/toastr.min.css') }}">
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Assign Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Assign To Staff
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/ent/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">                              
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Manufacture</th>
                                                <th>Model</th>
                                                <th>Serial Number</th>
                                                <th>Acquired Date</th>
                                                <th>Condition</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $key => $data)
                                            <tr>
                                                <td>{{ $data->make_name }}</td>
                                                <td>{{ $data->model }}</td>
                                                <td>{{ $data->serial_No }}</td>
                                                <td>{{ $data->purchase_date }}</td>
                                                <td>
                                                    @if($data->condition_status == 'Good')
                                                        <span class="badge bg-success">Good Condition</span>
                                                    @endif
                                                    @if($data->condition_status == 'Damaged')
                                                        <span class="badge bg-primary">Bad Condition</span>
                                                    @endif
                                                    @if($data->condition_status == 'Lost')
                                                        <span class="badge bg-warning">Lost Item</span>
                                                    @endif
                                                    @if($data->condition_status == 'End Of Life')
                                                        <span class="badge bg-warning">Un Use able</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> 
                        <hr>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                       
                                    </div>
                                    @forelse ($dataproduct_id as $dataproduct_id)
                                        @empty       
                                    @endforelse
                               
                                    <div class="card-body">
                                    @if($division_assign->count()>0)
                                        @foreach ($division_assign as $division_assign)
                
                                        @endforeach
                                        <form action="{{ route('/add/div', ['product_id'=>$dataproduct_id->product_id,'product_id'=>$dataproduct_id->product_id]) }}" method="post" id="add-division-form" autocomplete="off">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="">Staff Name</label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="staff_name" value="{{ $division_assign->staff_name }}" placeholder="Enter Staff Name">
                                                        <span class="text-danger error-text staff_name_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">KFS Number (eg KFS/213 TE/123)</label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="KFS_number" value="{{ $division_assign->KFS_number }}" placeholder="Enter KFS Number eg kfs/213 TE/123">
                                                        <span class="text-danger error-text KFS_number_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Conservancy</label>
                                                    <div class="form-group">
                                                        <select name="conservancy" value="{{ old('conservancy	') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg dynamic_list"
                                                                 data-dependent="county	" id="conservancy	">
                                                                <option value="{{ $division_assign->conservancy}}">{{ $division_assign->conservancy}}</option>
                                                            
                                                            @foreach($dataregio as $Regio)
                                                                @if (old('conservancy') == $Regio->conservancy)
                                                                        <option value="{{ $Regio->conservancy }}" selected>{{$Regio->conservancy }}</option>
                                                                @else
                                                                        <option value="{{ $Regio->conservancy }}">{{$Regio->conservancy }}</option>
                                                                @endif
                                                            @endforeach
                                                            
                                                        </select>
                                                        <span class="text-danger error-text conservancy_error"></span>
                                                    </div>   
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">County</label>
                                                        <select name="county" value="{{ old('county') }}"
                                                                class="bootstrap-select form-control  input-lg" id="county">
                                                                <option value="{{ $division_assign->county}}">{{ $division_assign->county}}</option>
                                                            @if(old("county")!='')
                                                                <option value=" {{ (old("county"))}}" selected>{{ (old("county")) }}</option>
                                                            @endif
                                                            
                                                        </select>
                                                        <span class="text-danger error-text county_error"></span>
                                                    </div>  
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="">Directorate</label>
                                                    <div class="form-group">
                                                        <select name="directorate_name" value="{{ old('directorate_name') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg dynamic"
                                                                 data-dependent="department_name" id="directorate_name">
                                                            <option value="{{ $division_assign->directorate_name}}">{{ $division_assign->directorate_name}}</option>
                                                            
                                                            @foreach($dataDire as $Dire)
                                                                @if (old('directorate_name') == $Dire->directorate_name)
                                                                        <option value="{{ $Dire->directorate_name }}" selected>{{$Dire->directorate_name }}</option>
                                                                @else
                                                                        <option value="{{ $Dire->directorate_name }}">{{$Dire->directorate_name }}</option>
                                                                @endif
                                                            @endforeach
                                                            
                                                        </select>
                                                        <span class="text-danger error-text directorate_name_error"></span>
                                                    </div>   
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Department</label>
                                                    <div class="form-group">
                                                        <select name="department_name" value="{{ old('department_name') }}"
                                                                class="bootstrap-select form-control  input-lg dynamic"
                                                                 data-dependent="section_name" id="department_name">
                                                                <option value="{{ $division_assign->department_name}}">{{ $division_assign->department_name}}</option>
                                                            @if(old("department_name")!='')
                                                                <option value=" {{ (old("department_name"))}}" selected>{{ (old("department_name")) }}</option>
                                                            @endif
                                                            
                                                        </select>
                                                        <span class="text-danger error-text department_name_error"></span>
                                                    </div>  
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Section Name</label>
                                                        <select name="section_name" value="{{ old('status') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg dynamic"
                                                                data-dependent="unit_name" id="section_name">
                                                                <option value="{{ $division_assign->section_name}}">{{ $division_assign->section_name}}</option>
                                                            @if(old("section_name")!='')
                                                                <option value=" {{ (old("section_name"))}}" selected>{{ (old("section_name")) }}</option>
                                                            @endif
                                                            
                                                        </select>
                                                        <span class="text-danger error-text section_name_error"></span>
                                                    </div>    
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Unit Name</label>
                                                        <select name="unit_name" value="{{ old('status') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg"
                                                                id="unit_name">
                                                                <option value="{{ $division_assign->unit_name}}">{{ $division_assign->unit_name}}</option>
                                                            @if(old("unit_name")!='')
                                                                <option value=" {{ (old("unit_name"))}}" selected>{{ (old("unit_name")) }}</option>
                                                            @endif   
                                                        </select>
                                                        <span class="text-danger error-text unit_name_error"></span>
                                                    </div>   
                                                </div><br>
                                                {{-- <div class="col-md-2">
                                                    <div class="form-group">
                                                        <button type="submit" class="d-none d-sm-inline-block btn btn-primary btn-xs  shadow-sm btn-sm">Add New<i class="fas fa-plus"></i></button>
                                                    </div>
                                                </div> --}}
                                            </div>
                                        </form>
                                    @endif
                                    @if($division_assign->count()<1)
                                        <form action="{{ route('/add/div', ['product_id'=>$dataproduct_id->product_id,'product_id'=>$dataproduct_id->product_id]) }}" method="post" id="add-division-form" autocomplete="off">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="">Staff Name</label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="staff_name" placeholder="Enter Staff Name">
                                                        <span class="text-danger error-text staff_name_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">KFS Number (eg KFS/213 TE/123)</label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="KFS_number" placeholder="Enter KFS Number eg kfs/213 TE/123">
                                                        <span class="text-danger error-text KFS_number_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Conservancy</label>
                                                    <div class="form-group">
                                                        <select name="conservancy" value="{{ old('conservancy	') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg dynamic_list"
                                                                data-dependent="county	" id="conservancy	">
                                                            <option value="">-- choose Conservancy	 --</option>
                                                            
                                                            @foreach($dataregio as $Regio)
                                                                @if (old('conservancy') == $Regio->conservancy)
                                                                        <option value="{{ $Regio->conservancy }}" selected>{{$Regio->conservancy }}</option>
                                                                @else
                                                                        <option value="{{ $Regio->conservancy }}">{{$Regio->conservancy }}</option>
                                                                @endif
                                                            @endforeach
                                                            
                                                        </select>
                                                        <span class="text-danger error-text conservancy_error"></span>
                                                    </div>   
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">County</label>
                                                    <div class="form-group">
                                                        <select name="county" value="{{ old('county') }}"
                                                                class="bootstrap-select form-control  input-lg" id="county">
                                                            @if(old("county")!='')
                                                                <option value=" {{ (old("county"))}}" selected>{{ (old("county")) }}</option>
                                                            @endif
                                                            
                                                        </select>
                                                        <span class="text-danger error-text county_error"></span>
                                                    </div>  
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="">Directorate</label>
                                                    <div class="form-group">
                                                        <select name="directorate_name" value="{{ old('directorate_name') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg dynamic"
                                                                data-dependent="department_name" id="directorate_name">
                                                            <option value="">-- choose Directorate --</option>
                                                            
                                                            @foreach($dataDire as $Dire)
                                                                @if (old('directorate_name') == $Dire->directorate_name)
                                                                        <option value="{{ $Dire->directorate_name }}" selected>{{$Dire->directorate_name }}</option>
                                                                @else
                                                                        <option value="{{ $Dire->directorate_name }}">{{$Dire->directorate_name }}</option>
                                                                @endif
                                                            @endforeach
                                                            
                                                        </select>
                                                        <span class="text-danger error-text directorate_name_error"></span>
                                                    </div>   
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Department</label>
                                                    <div class="form-group">
                                                        <select name="department_name" value="{{ old('department_name') }}"
                                                                class="bootstrap-select form-control  input-lg dynamic"
                                                                data-dependent="section_name" id="department_name">
                                                            @if(old("department_name")!='')
                                                                <option value=" {{ (old("department_name"))}}" selected>{{ (old("department_name")) }}</option>
                                                            @endif
                                                            
                                                        </select>
                                                        <span class="text-danger error-text department_name_error"></span>
                                                    </div>  
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Section Name</label>
                                                    <div class="form-group">
                                                        <select name="section_name" value="{{ old('status') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg dynamic"
                                                                data-dependent="unit_name" id="section_name">
                                                            @if(old("section_name")!='')
                                                                <option value=" {{ (old("section_name"))}}" selected>{{ (old("section_name")) }}</option>
                                                            @endif
                                                            
                                                        </select>
                                                        <span class="text-danger error-text section_name_error"></span>
                                                    </div>    
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Unit Name</label>
                                                    <div class="form-group">
                                                        <select name="unit_name" value="{{ old('status') }}"
                                                                wire:model=""
                                                                class="bootstrap-select form-control  input-lg"
                                                                id="unit_name">
                                                            @if(old("unit_name")!='')
                                                                <option value=" {{ (old("unit_name"))}}" selected>{{ (old("unit_name")) }}</option>
                                                            @endif   
                                                        </select>
                                                        <span class="text-danger error-text unit_name_error"></span>
                                                    </div>   
                                                </div><br>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <button type="submit" class="d-none d-sm-inline-block btn btn-primary btn-xs  shadow-sm btn-sm">Add New<i class="fas fa-plus"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    @endif
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-condensed" id="assign-table">
                                                    <thead>
                                                        <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                        <th>#</th>
                                                        <th>Staff Name</th>
                                                        <th>Kfs Number</th>
                                                        <th>Conservancy</th>
                                                        <th>County</th>
                                                        <th>Directorate</th>
                                                        <th>Department</th>
                                                        <th>Section</th>
                                                        <th>Unit</th>
                                                        <th>Date Assigned</th>
                                                        <th>Actions <button class="btn btn-sm btn-danger d-none" id="deleteAllBtn">Delete All</button></th>
                                                    </thead>
                                                    <tbody></tbody>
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
        </div>
    </div>
    @include('inventory.assign.transfer.edit')
    @include('inventory.assign.return.edit_return')



                <!--  ajax crude script    -->
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script> --}}
    <script src="{{ URL::asset('vendor/js/jquery/jquery-3.6.0.min.js') }}"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script> --}}
    <script src="{{ URL::asset('vendor/js/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('vendor/js/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('vendor/js/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('vendor/js/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('vendor/js/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('vendor/js/toastr/toastr.min.js') }}"></script> 

    <script>

        toastr.options.preventDuplicates = true;

        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });


        $(function(){
            // Function to update data live
            function saveData() {
                var formData = $('#add-division-form').serialize();
                $.ajax({
                    url: '{{ route('live.save',[$dataproduct_id->product_id]) }}',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                    if (response.status == 'success') {
                        console.log('Data saved successfully');
                        toastr.success('Data saved successfully');
                    } else if (response.status === 'fail') {
                        toastr.error(response.message);
                    } else {
                        toastr.error('Failed to save data');
                    }
                },
                error: function(xhr, status, error) {
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    } else {
                        // $(form)[0].reset();
                        // //  alert(data.msg);
                        // $('#assign-table').DataTable().ajax.reload(null, false);
                        // toastr.success(data.msg);
                        toastr.error('An error occurred while processing your request');
                    }
                }
                });
            }

            // Bind change event to all input fields
            $('#add-division-form').find('input, select').on('change', function() {
                saveData();
            });

               //ADD NEW category
               $('#add-division-form').on('submit', function(e){
                   e.preventDefault();
                   var form = this;
                   $.ajax({
                       url:$(form).attr('action'),
                       method:$(form).attr('method'),
                       data:new FormData(form),
                       processData:false,
                       dataType:'json',
                       contentType:false,
                       beforeSend:function(){
                            $(form).find('span.error-text').text('');
                       },
                       success:function(data){
                            if(data.code == 0){
                                  $.each(data.error, function(prefix, val){
                                      $(form).find('span.'+prefix+'_error').text(val[0]);
                                  });
                            }else{
                                $(form)[0].reset();
                               //  alert(data.msg);
                               $('#assign-table').DataTable().ajax.reload(null, false);
                               toastr.success(data.msg);
                            }
                       },
                       error: function(xhr, status, error) {
                            var errors = xhr.responseJSON.errors;
                            if (errors) {
                                $.each(errors, function(key, value) {
                                    $('.' + key + '_error').text(value[0]);
                                });
                            } else {
                                toastr.error('An error occurred while processing your request');
                            }
                        }
                   });
               });

               //GET ALL COUNTRIES
              var table =  $('#assign-table').DataTable({
                    processing:true,
                    info:true,
                     ajax:"{{ route('get.division.List',[$dataproduct_id->product_id]) }}",
                    "pageLength":5,
                    "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
                    columns:[
                       //  {data:'id', name:'id'},'directorate_name','department_name','section_name','unit_name'
                        {data:'checkbox', name:'checkbox', orderable:false, searchable:false},
                        {data:'DT_RowIndex', name:'DT_RowIndex'},
                        {
                            data: 'staff_name',
                            name: 'staff_name',
                            render: function(data, type, row) {
                                // Check the status and display "Awaiting Approval" if status is "Transfer"
                                if (row.status === 'Transfer') {
                                    return data + ' <span class="badge bg-warning">(Awaiting Approval)</span>';
                                } else if (row.status === 'Rejected') {
                                    return data + ' <span class="badge bg-danger">(Rejected)</span>';
                                } else if (row.status === 'Returned') {
                                    return data + ' <span class="badge bg-info">(Returned)</span>';
                                }
                                return data;
                            }
                        },
                        //{data:'staff_name', name:'staff_name'},
                        {data:'KFS_number', name:'KFS_number'},
                        {data:'conservancy', name:'conservancy'},
                        {data:'county', name:'county'},
                        {data:'directorate_name', name:'directorate_name'},
                        {data:'department_name', name:'department_name'},
                        {data:'section_name', name:'section_name'},
                        {data:'unit_name', name:'unit_name'},
                        { data: 'assign_date', name: 'assign_date', render: function(data, type, row) {
                            // Ensure the date is formatted correctly
                            return new Date(data).toLocaleDateString(); // Format date in JavaScript
                        }},
                        //{ data: 'created_at', name: 'created_at', render: function(data, type, row) {
                         //  return new Date(data).toLocaleString(); }},
                        //{data:'created_at', name:'created_at'},
                        {data:'actions', name:'actions', orderable:false, searchable:false},
                    ]
               }).on('draw', function(){
                   $('input[name="assign_checkbox"]').each(function(){this.checked = false;});
                   $('input[name="main_checkbox"]').prop('checked', false);
                   $('button#deleteAllBtn').addClass('d-none');
               });

               //Transfer zone 
               $(document).on('click','#edittransferBtn', function(){
                   var assign_id = $(this).data('id');
                   $('.edittransfer').find('form')[0].reset();
                   $('.edittransfer').find('span.error-text').text('');
                   $.post('<?= route("get.division.Details") ?>',{assign_id:assign_id}, function(data){
                       //  alert(data.details.category_name);
                       $('.edittransfer').find('input[name="sid"]').val(data.details.id);
                       $('.edittransfer').find('select[name="directorate_name"]').val(data.details.directorate_name);
                       $('.edittransfer').find('select[name="department_name"]').val(data.details.department_name);
                       $('.edittransfer').find('select[name="section_name"]').val(data.details.section_name);
                       $('.edittransfer').find('select[name="unit_name"]').val(data.details.unit_name);
                       $('.edittransfer').modal('show');
                   },'json');
               });


               //UPDATE Transfer DETAILS
               $('#update-transfer-form').on('submit', function(e){
                   e.preventDefault();
                   var form = this;
                   $.ajax({
                       url:$(form).attr('action'),
                       method:$(form).attr('method'),
                       data:new FormData(form),
                       processData:false,
                       dataType:'json',
                       contentType:false,
                       beforeSend: function(){
                            $(form).find('span.error-text').text('');
                       },
                       success: function(data){
                             if(data.code == 0){
                                 $.each(data.error, function(prefix, val){
                                     $(form).find('span.'+prefix+'_error').text(val[0]);
                                 });
                             }else{
                                 $('#assign-table').DataTable().ajax.reload(null, false);
                                 $('.edittransfer').modal('hide');
                                 $('.edittransfer').find('form')[0].reset();
                                 toastr.success(data.msg);
                             }
                       }
                   });
               });

                $(document).ready(function() {
                    // Return zone 
                    $(document).on('click', '#editreturnBtn', function() {
                        var assign_id = $(this).data('id');
                        var modal = $('.editreturn');
                        var form = modal.find('form');

                        // Check if modal and form exist before attempting to reset
                        if (form.length) {
                            // Reset the form fields and clear error messages
                            form[0].reset();
                            modal.find('span.error-text').text('');

                            // Perform the AJAX request to get the division details
                            $.ajax({
                                url: '<?= route("get.division.Details") ?>',
                                type: 'POST',
                                data: {
                                    assign_id: assign_id
                                },
                                dataType: 'json',
                                success: function(data) {
                                    // Populate the form fields with the returned data
                                    form.find('input[name="sid"]').val(data.details.id);
                                    form.find('input[name="staff_name"]').val(data.details.staff_name);
                                    form.find('input[name="KFS_number"]').val(data.details.KFS_number);
                                    // form.find('select[name="section_name"]').val(data.details.section_name);
                                    // form.find('select[name="unit_name"]').val(data.details.unit_name);

                                    // Show the modal
                                    modal.modal('show');
                                },
                                error: function(xhr, status, error) {
                                    console.error('An error occurred:', status, error);
                                }
                            });
                        } else {
                            console.error('Form not found.');
                        }
                    });

                    // UPDATE Return DETAILS
                    $('#update-return-form').on('submit', function(e) {
                        e.preventDefault();
                        var form = this;
                        $.ajax({
                            url: $(form).attr('action'),
                            method: $(form).attr('method'),
                            data: new FormData(form),
                            processData: false,
                            dataType: 'json',
                            contentType: false,
                            beforeSend: function() {
                                $(form).find('span.error-text').text('');
                            },
                            success: function(data) {
                                if (data.code == 0) {
                                    $.each(data.error, function(prefix, val) {
                                        $(form).find('span.' + prefix + '_error').text(val[0]);
                                    });
                                } else {
                                    $('#assign-table').DataTable().ajax.reload(null, false);
                                    $('.editreturn').modal('hide');
                                    $('.editreturn').find('form')[0].reset();
                                    toastr.success(data.msg);
                                }
                            }
                        });
                    });
                });


               //DELETE department RECORD
               $(document).on('click','#deletedivisionBtn', function(){
                   var assign_id = $(this).data('id');
                   var url = '<?= route("delete.division") ?>';

                   swal.fire({
                        title:'Are you sure?',
                        html:'You want to <b>delete</b> this division',
                        showCancelButton:true,
                        showCloseButton:true,
                        cancelButtonText:'Cancel',
                        confirmButtonText:'Yes, Delete',
                        cancelButtonColor:'#d33',
                        confirmButtonColor:'#556ee6',
                        width:300,
                        allowOutsideClick:false
                   }).then(function(result){
                         if(result.value){
                             $.post(url,{assign_id:assign_id}, function(data){
                                  if(data.code == 1){
                                      $('#assign-table').DataTable().ajax.reload(null, false);
                                      toastr.success(data.msg);
                                  }else{
                                      toastr.error(data.msg);
                                  }
                             },'json');
                         }
                   });

               });




          $(document).on('click','input[name="main_checkbox"]', function(){
                 if(this.checked){
                   $('input[name="assign_checkbox"]').each(function(){
                       this.checked = true;
                   });
                 }else{
                    $('input[name="assign_checkbox"]').each(function(){
                        this.checked = false;
                    });
                 }
                 toggledeleteAllBtn();
          });

          $(document).on('change','input[name="assign_checkbox"]', function(){

              if( $('input[name="assign_checkbox"]').length == $('input[name="assign_checkbox"]:checked').length ){
                  $('input[name="main_checkbox"]').prop('checked', true);
              }else{
                  $('input[name="main_checkbox"]').prop('checked', false);
              }
              toggledeleteAllBtn();
          });


          function toggledeleteAllBtn(){
              if( $('input[name="assign_checkbox"]:checked').length > 0 ){
                  $('button#deleteAllBtn').text('Delete ('+$('input[name="assign_checkbox"]:checked').length+')').removeClass('d-none');
              }else{
                  $('button#deleteAllBtn').addClass('d-none');
              }
          }


          $(document).on('click','button#deleteAllBtn', function(){
              var checkeddivision = [];
              $('input[name="assign_checkbox"]:checked').each(function(){
                  checkeddivision.push($(this).data('id'));
              });

              var url = '{{ route("delete.Selected.division") }}';
              if(checkeddivision.length > 0){
                  swal.fire({
                      title:'Are you sure?',
                      html:'You want to delete <b>('+checkeddivision.length+')</b> category',
                      showCancelButton:true,
                      showCloseButton:true,
                      confirmButtonText:'Yes, Delete',
                      cancelButtonText:'Cancel',
                      confirmButtonColor:'#556ee6',
                      cancelButtonColor:'#d33',
                      width:300,
                      allowOutsideClick:false
                  }).then(function(result){
                      if(result.value){
                          $.post(url,{assign_ids:checkeddivision},function(data){
                             if(data.code == 1){
                                 $('#assign-table').DataTable().ajax.reload(null, true);
                                 toastr.success(data.msg);
                             }
                          },'json');
                      }
                  })
              }
          });
       



        });

    </script> 

        <script>
            $(document).ready(function(){
             $('.dynamic').change(function(){
              if($(this).val() != '')
              {
               var select = $(this).attr("id");
               var value = $(this).val();
               var dependent = $(this).data('dependent');
               var _token = $('input[name="_token"]').val();
               $.ajax({
                url:"{{ route('filter.division') }}",
                method:"get",
                data:{select:select, value:value, _token:_token, dependent:dependent},
                success:function(result)
                {
                 $('#'+dependent).html(result);
                }
               })
              }  
             });
                $('#directorate_name').change(function(){
                    $('#department_name').val('');
                    $('#section_name').val('');
                });
                $('#department_name').change(function(){
                    $('#section_name').val('');
                    $('#unit_name').val('');
                });
                $('#section_name').change(function(){
                    $('#unit_name').val('');
                });
            });
        </script>
        <script>
            $(document).ready(function(){
                $('.dynamic_list').change(function(){
                if($(this).val() != '')
                {
                var select = $(this).attr("id");
                var value = $(this).val();
                var dependent = $(this).data('dependent');
                var _token = $('input[name="_token"]').val();
                $.ajax({
                url:"{{ route('region.fetch') }}",
                method:"get",
                data:{select:select, value:value, _token:_token, dependent:dependent},
                success:function(result)
                {
                    $('#'+dependent).html(result);
                }
                })
                }
                });
                $('#conservancy').change(function(){
                $('#county').val('');
                });
            });
        </script>

@endsection



