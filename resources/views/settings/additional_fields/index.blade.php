@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Additional Fields Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Create New Additional Field
                            </a>
                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="{{ url('/set/in/dex') }}">
                                <i class="fa-solid fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                    <div class="container-fluid manage-projects">
                        <div class="col-lg-12">
                            <div class="card-body">
                                <form action="{{ route('add.field') }}" method="post" id="add-additional-field-form" autocomplete="off">
                                    @csrf
                                    <div class="row align-items-end">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="Label">Label</label>
                                                <input type="text" class="form-control" name="label" placeholder="Enter Label">
                                                <span class="text-danger error-text label_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="Type">Type</label>
                                                {{-- <input type="text" class="form-control" name="type" placeholder="Enter Type"> --}}
                                                <select id="type" type="type" name="type" class="form-control">
                                                    <option value="">Select Type</option>
                                                    <option value="text">Text</option>
                                                    <option value="checkbox">Checkbox</option>
                                                    <option value="radio">Radio</option>
                                                    <option value="number">Number</option>
                                                    <option value="date">Date</option>
                                                    <option value="time">Time</option>
                                                    <option value="month">Month</option>
                                                    <option value="year">Year</option>
                                                    <option value="select">Select</option>
                                                </select>
                                                <span class="text-danger error-text type_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="Name">Name</label>
                                                <input type="text" class="form-control" name="name" placeholder="Enter Name">
                                                <span class="text-danger error-text name_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="Placeholder">Placeholder</label>
                                                <input type="text" class="form-control" name="placeholder" placeholder="Enter Placeholder (optional)">
                                                <span class="text-danger error-text placeholder_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="Category">Category</label>
                                                <select class="form-control" name="category_id">
                                                    <option value="">Select Category</option>
                                                    @foreach($datacat as $category)
                                                        <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger error-text category_id_error"></span>
                                            </div>
                                        </div><br>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <button type="submit" class="d-none d-sm-inline-block btn btn-primary btn-xs shadow-sm btn-sm">Add New<i class="fas fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <hr>
                        <div class="col-lg-12">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-condensed" id="additional-fields-table">
                                        <thead>
                                            <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                            <th>#</th>
                                            <th>Label</th>
                                            <th>Type</th>
                                            <th>Name</th>
                                            <th>Placeholder</th>
                                            <th>Category</th>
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
    @include('settings.additional_fields.edit')
    @include('inventory.ajax.ajax')
    <script>
        $(function(){
            toastr.options.preventDuplicates = true;
    
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
    
            // ADD NEW ADDITIONAL FIELD
            $('#add-additional-field-form').on('submit', function(e){
                e.preventDefault();
                var form = this;
                $.ajax({
                    url: $(form).attr('action'),
                    method: $(form).attr('method'),
                    data: new FormData(form),
                    processData: false,
                    dataType: 'json',
                    contentType: false,
                    beforeSend: function(){
                        $(form).find('span.error-text').text('');
                    },
                    success: function(data){
                        if (data.code == 0) {
                            $.each(data.error, function(prefix, val){
                                $(form).find('span.'+prefix+'_error').text(val[0]);
                            });
                        } else {
                            $(form)[0].reset();
                            $('#additional-fields-table').DataTable().ajax.reload(null, false);
                            toastr.success(data.msg);
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        toastr.error('An error occurred while processing your request.');
                    }
                });
            });
    
            // GET ALL ADDITIONAL FIELDS
            var table = $('#additional-fields-table').DataTable({
                processing: true,
                info: true,
                ajax: "{{ route('get.field.List') }}",
                "pageLength": 5,
                "aLengthMenu": [[5,10,25,50,-1],[5,10,25,50,"All"]],
                columns: [
                    {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'label', name: 'label'},
                    {data: 'type', name: 'type'},
                    {data: 'name', name: 'name'},
                    {data: 'placeholder', name: 'placeholder'},
                    {data: 'category_name', name: 'category_name'},
                    {data: 'actions', name: 'actions', orderable: false, searchable: false},
                ]
            }).on('draw', function(){
                $('input[name="additional_field_checkbox"]').each(function(){this.checked = false;});
                $('input[name="main_checkbox"]').prop('checked', false);
                $('button#deleteAllBtn').addClass('d-none');
            });
    
            // EDIT ADDITIONAL FIELD
            $(document).on('click', '#editfieldBtn', function(){
                var additional_field_id = $(this).data('id');
                $('.editadditionalField').find('form')[0].reset();
                $('.editadditionalField').find('span.error-text').text('');
                $.post("{{ route('get.field.Details') }}", {additional_field_id: additional_field_id}, function(data){
                    if (data.details) {
                        $('.editadditionalField').find('input[name="cid"]').val(data.details.additional_field_id);
                        $('.editadditionalField').find('input[name="label"]').val(data.details.label);
                        $('.editadditionalField').find('select[name="type"]').val(data.details.type);
                        $('.editadditionalField').find('input[name="name"]').val(data.details.name);
                        $('.editadditionalField').find('input[name="placeholder"]').val(data.details.placeholder);
                        $('.editadditionalField').find('select[name="category_id"]').val(data.details.category_id);
                        $('.editadditionalField').modal('show');
                    } else {
                        toastr.error('Unable to fetch details.');
                    }
                }, 'json')
                .fail(function(xhr) {
                    console.log(xhr.responseText);
                    toastr.error('An error occurred while fetching the details.');
                });
            });
    
            // UPDATE ADDITIONAL FIELD DETAILS
            $('#update-additional-field-form').on('submit', function(e){
                e.preventDefault();
                var form = this;
                $.ajax({
                    url: $(form).attr('action'),
                    method: $(form).attr('method'),
                    data: new FormData(form),
                    processData: false,
                    dataType: 'json',
                    contentType: false,
                    beforeSend: function(){
                        $(form).find('span.error-text').text('');
                    },
                    success: function(data){
                        if (data.code == 0) {
                            $.each(data.error, function(prefix, val){
                                $(form).find('span.'+prefix+'_error').text(val[0]);
                            });
                        } else {
                            $('#additional-fields-table').DataTable().ajax.reload(null, false);
                            $('.editadditionalField').modal('hide');
                            $('.editadditionalField').find('form')[0].reset();
                            toastr.success(data.msg);
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        toastr.error('An error occurred while updating the field.');
                    }
                });
            });
    
            // DELETE ADDITIONAL FIELD RECORD
            $(document).on('click', '#deletefieldBtn', function(){
                var additional_field_id = $(this).data('id');
                var url = "{{ route('delete.field') }}";
    
                swal.fire({
                    title: 'Are you sure?',
                    html: 'You want to <b>delete</b> this additional field',
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: 'Cancel',
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonColor: '#d33',
                    confirmButtonColor: '#556ee6',
                    width: 300,
                    allowOutsideClick: false
                }).then(function(result){
                    if (result.value) {
                        $.post(url, {additional_field_id: additional_field_id}, function(data){
                            if (data.code == 1) {
                                $('#additional-fields-table').DataTable().ajax.reload(null, false);
                                toastr.success(data.msg);
                            } else {
                                toastr.error(data.msg);
                            }
                        }, 'json')
                        .fail(function(xhr) {
                            console.log(xhr.responseText);
                            toastr.error('An error occurred while deleting the field.');
                        });
                    }
                });
            });
    
            // SELECT ALL CHECKBOXES
            $(document).on('click', 'input[name="main_checkbox"]', function(){
                var isChecked = this.checked;
                $('input[name="additional_field_checkbox"]').prop('checked', isChecked);
                toggledeleteAllBtn();
            });
    
            // TOGGLE DELETE ALL BUTTON
            $(document).on('change', 'input[name="additional_field_checkbox"]', function(){
                var allCheckboxes = $('input[name="additional_field_checkbox"]');
                var checkedCheckboxes = allCheckboxes.filter(':checked');
                $('input[name="main_checkbox"]').prop('checked', allCheckboxes.length === checkedCheckboxes.length);
                toggledeleteAllBtn();
            });
    
            function toggledeleteAllBtn(){
                var checkedCount = $('input[name="additional_field_checkbox"]:checked').length;
                if (checkedCount > 0) {
                    $('button#deleteAllBtn').text('Delete (' + checkedCount + ')').removeClass('d-none');
                } else {
                    $('button#deleteAllBtn').addClass('d-none');
                }
            }
    
            // DELETE SELECTED ADDITIONAL FIELDS
            $(document).on('click', 'button#deleteAllBtn', function() {
                var checkedAdditionalFields = [];
                $('input[name="additional_field_checkbox"]:checked').each(function() {
                    checkedAdditionalFields.push($(this).data('id'));
                });
    
                var url = "{{ route('delete.Selected.field') }}";
                if (checkedAdditionalFields.length > 0) {
                    swal.fire({
                        title: 'Are you sure?',
                        html: 'You want to delete <b>(' + checkedAdditionalFields.length + ')</b> additional fields',
                        showCancelButton: true,
                        showCloseButton: true,
                        confirmButtonText: 'Yes, Delete',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#556ee6',
                        cancelButtonColor: '#d33',
                        width: 300,
                        allowOutsideClick: false
                    }).then(function(result) {
                        if (result.value) {
                            $.post(url, {additional_field_ids: checkedAdditionalFields}, function(data) {
                                if (data.code == 1) {
                                    $('#additional-fields-table').DataTable().ajax.reload(null, true);
                                    toastr.success(data.msg);
                                } else {
                                    toastr.error(data.msg);
                                }
                            }, 'json')
                            .fail(function(xhr) {
                                console.log(xhr.responseText);
                                toastr.error('An error occurred while deleting selected fields.');
                            });
                        }
                    });
                } else {
                    toastr.warning('No fields selected for deletion.');
                }
            });
        });
    </script>
    
    
@endsection
