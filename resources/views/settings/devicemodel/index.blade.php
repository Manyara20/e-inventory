@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Device Model Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Create New Model
                            </a>
                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="{{ url('/set/in/dex') }}">
                                <i class="fa-solid fa-arrow-left"></i> Back
                            </a>
                        </div>
                        <div class="container-fluid manage-projects">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <form action="{{ route('add.model') }}" method="post" id="add-model-form" autocomplete="off">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group row">
                                                <label for="model_name" class="col-md-4 col-form-label text-md-right">{{ __('Model Name') }}</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control @error('model_name') is-invalid @enderror" name="model_name" value="{{ old('model_name') }}" required autofocus>
                                                    @error('model_name')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                    <span class="text-danger error-text model_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="make_id" class="col-md-4 col-form-label text-md-right">{{ __('Make') }}</label>
                                                <div class="col-md-8">
                                                    <select name="make_id" class="form-control @error('make_id') is-invalid @enderror">
                                                        <option value="">-- Select Make --</option> 
                                                        @foreach($datamake as $make)
                                                            @if (old('category_id') == $make->make_id)
                                                                <option value="{{ $make->make_id }}">{{ $make->make_name }}</option>
                                                            @else
                                                                <option value="{{ $make->make_id }}">{{ $make->make_name }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    @error('make_id')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                    <span class="text-danger error-text make_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="category_id" class="col-md-4 col-form-label text-md-right">{{ __('Category') }}</label>
                                                <div class="col-md-8">
                                                    <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                                        <option value="">-- Select Category --</option> 
                                                        @foreach($datacat as $category)
                                                            @if (old('category_id') == $category->category_id)
                                                                <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                                                            @else
                                                                <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    @error('category_id')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                    <span class="text-danger error-text category_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <button type="submit" class="d-none d-sm-inline-block btn btn-primary btn-xs shadow-sm btn-sm">Add New<i class="fas fa-plus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> 
                        <hr>
                        <div class="container-fluid manage-projects">
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-condensed" id="model-table">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Model Name</th>
                                                <th>Make</th>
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
    </div>
    @include('settings.devicemodel.edit')
    @include('inventory.ajax.ajax')
    <script>
        toastr.options.preventDuplicates = true;

        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });

        $(function(){

            // ADD NEW MODEL
            $('#add-model-form').on('submit', function(e){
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
                            $('#model-table').DataTable().ajax.reload(null, false);
                            toastr.success(data.msg);
                        }
                    }
                });
            });

            // GET ALL MODEL-TABLE
            var table = $('#model-table').DataTable({
                processing: true,
                info: true,
                ajax: "{{ route('get.model.List') }}",
                "pageLength": 5,
                "aLengthMenu": [[5,10,25,50,-1],[5,10,25,50,"All"]],
                columns: [
                    {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'model_name', name: 'model_name'},
                    {data: 'make_name', name: 'make_name'},
                    {data: 'category_name', name: 'category_name'}, 
                    {data: 'actions', name: 'actions', orderable: false, searchable: false},
                ]
            }).on('draw', function(){
                $('input[name="model_checkbox"]').each(function(){this.checked = false;});
                $('input[name="main_checkbox"]').prop('checked', false);
                $('button#deleteAllBtn').addClass('d-none');
            });

            // EDIT MODEL
            $(document).on('click', '#editmodelBtn', function(){
                var model_id = $(this).data('id');
                $('.editmodel').find('form')[0].reset();
                $('.editmodel').find('span.error-text').text('');
                $.post("{{ route('get.model.Details') }}", {model_id: model_id}, function(data){
                    $('.editmodel').find('input[name="cid"]').val(data.details.model_id);
                    $('.editmodel').find('input[name="model_name"]').val(data.details.model_name);
                    $('.editmodel').find('select[name="make_id"]').val(data.details.make_id);
                    $('.editmodel').find('select[name="category_id"]').val(data.details.category_id);
                    $('.editmodel').modal('show');
                }, 'json');
            });

            // UPDATE MODEL DETAILS
            $('#update-model-form').on('submit', function(e){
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
                            $('#model-table').DataTable().ajax.reload(null, false);
                            $('.editmodel').modal('hide');
                            $('.editmodel').find('form')[0].reset();
                            toastr.success(data.msg);
                        }
                    }
                });
            });

            // DELETE MODEL RECORD
            $(document).on('click', '#deletemodelBtn', function(){
                var model_id = $(this).data('id');
                var url = "{{ route('delete.model') }}";

                swal.fire({
                    title: 'Are you sure?',
                    html: 'You want to <b>delete</b> this Model',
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
                        $.post(url, {model_id: model_id}, function(data){
                            if (data.code == 1) {
                                $('#model-table').DataTable().ajax.reload(null, false);
                                toastr.success(data.msg);
                            } else {
                                toastr.error(data.msg);
                            }
                        }, 'json');
                    }
                });
            });

            // SELECT ALL CHECKBOXES
            $(document).on('click', 'input[name="main_checkbox"]', function(){
                if (this.checked) {
                    $('input[name="model_checkbox"]').each(function(){
                        this.checked = true;
                    });
                } else {
                    $('input[name="model_checkbox"]').each(function(){
                        this.checked = false;
                    });
                }
                toggledeleteAllBtn();
            });

            // TOGGLE DELETE ALL BUTTON
            $(document).on('change', 'input[name="model_checkbox"]', function(){
                if ($('input[name="model_checkbox"]').length == $('input[name="model_checkbox"]:checked').length) {
                    $('input[name="main_checkbox"]').prop('checked', true);
                } else {
                    $('input[name="main_checkbox"]').prop('checked', false);
                }
                toggledeleteAllBtn();
            });

            function toggledeleteAllBtn(){
                if ($('input[name="model_checkbox"]:checked').length > 0) {
                    $('button#deleteAllBtn').text('Delete (' + $('input[name="model_checkbox"]:checked').length + ')').removeClass('d-none');
                } else {
                    $('button#deleteAllBtn').addClass('d-none');
                }
            }

            // DELETE SELECTED MODELS
            $(document).on('click', 'button#deleteAllBtn', function() {
                var checkedModels = [];
                $('input[name="model_checkbox"]:checked').each(function() {
                    checkedModels.push($(this).data('id'));
                });

                var url = "{{ route('delete.Selected.model') }}";
                if (checkedModels.length > 0) {
                    swal.fire({
                        title: 'Are you sure?',
                        html: 'You want to delete <b>(' + checkedModels.length + ')</b> Models',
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
                            $.post(url, {model_ids: checkedModels}, function(data) {
                                if (data.code == 1) {
                                    $('#model-table').DataTable().ajax.reload(null, true);
                                    toastr.success(data.msg);
                                } else {
                                    toastr.error(data.msg);
                                }
                            }, 'json');
                        }
                    });
                }
            });

        });
    </script>

@endsection
