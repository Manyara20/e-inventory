@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Make Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Create New Make
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/set/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">                              
                                <div class="card-body">
                                    <form action="{{ route('add.mak') }}" method="post" id="add-make-form" autocomplete="off">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group row">
                                                <label for="make_name" class="col-md-4 col-form-label text-md-right">{{ __('Make Name') }}</label>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control @error('make_name') is-invalid @enderror" name="make_name" value="{{ old('make_name') }}" required autofocus>
                                                    @error('make_name')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                    <span class="text-danger error-text make_name_error"></span>
                                                </div>
                                            </div>
                                           
                                            {{-- <div class="form-group row">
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
                                            </div><br> --}}
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <button type="submit" class="d-none d-sm-inline-block btn btn-primary btn-xs  shadow-sm btn-sm">Add New<i class="fas fa-plus"></i></button>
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
                                        <table class="table table-hover table-condensed" id="make-table">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Make Name</th>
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
    @include('settings.devicemake.edit')
    @include('inventory.ajax.ajax')
    <script>
        toastr.options.preventDuplicates = true;
    
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });
    
        $(function(){
    
            // ADD NEW MAKE
            $('#add-make-form').on('submit', function(e){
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
                            $('#make-table').DataTable().ajax.reload(null, false);
                            toastr.success(data.msg);
                        }
                    }
                });
            });
    
            // GET ALL MAKE-TABLE
            var table = $('#make-table').DataTable({
                processing: true,
                info: true,
                ajax: "{{ route('get.make.List') }}",
                "pageLength": 5,
                "aLengthMenu": [[5,10,25,50,-1],[5,10,25,50,"All"]],
                columns: [
                    {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'make_name', name: 'make_name'},
                    {data: 'actions', name: 'actions', orderable: false, searchable: false},
                ]
            }).on('draw', function(){
                $('input[name="make_checkbox"]').each(function(){this.checked = false;});
                $('input[name="main_checkbox"]').prop('checked', false);
                $('button#deleteAllBtn').addClass('d-none');
            });
    
            // EDIT MAKE
            $(document).on('click', '#editmakeBtn', function(){
                var make_id = $(this).data('id');
                $('.editmake').find('form')[0].reset();
                $('.editmake').find('span.error-text').text('');
                $.post("{{ route('get.make.Details') }}", {make_id: make_id}, function(data){
                    $('.editmake').find('input[name="cid"]').val(data.details.make_id);
                    $('.editmake').find('input[name="make_name"]').val(data.details.make_name);
                    $('.editmake').modal('show');
                }, 'json');
            });
    
            // UPDATE MAKE DETAILS
            $('#update-make-form').on('submit', function(e){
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
                            $('#make-table').DataTable().ajax.reload(null, false);
                            $('.editmake').modal('hide');
                            $('.editmake').find('form')[0].reset();
                            toastr.success(data.msg);
                        }
                    }
                });
            });
    
            // DELETE MAKE RECORD
            $(document).on('click', '#deletemakeBtn', function(){
                var make_id = $(this).data('id');
                var url = "{{ route('delete.make') }}";
    
                swal.fire({
                    title: 'Are you sure?',
                    html: 'You want to <b>delete</b> this Make',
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
                        $.post(url, {make_id: make_id}, function(data){
                            if (data.code == 1) {
                                $('#make-table').DataTable().ajax.reload(null, false);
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
                    $('input[name="make_checkbox"]').each(function(){
                        this.checked = true;
                    });
                } else {
                    $('input[name="make_checkbox"]').each(function(){
                        this.checked = false;
                    });
                }
                toggledeleteAllBtn();
            });
    
            // TOGGLE DELETE ALL BUTTON
            $(document).on('change', 'input[name="make_checkbox"]', function(){
                if ($('input[name="make_checkbox"]').length == $('input[name="make_checkbox"]:checked').length) {
                    $('input[name="main_checkbox"]').prop('checked', true);
                } else {
                    $('input[name="main_checkbox"]').prop('checked', false);
                }
                toggledeleteAllBtn();
            });
    
            function toggledeleteAllBtn(){
                if ($('input[name="make_checkbox"]:checked').length > 0) {
                    $('button#deleteAllBtn').text('Delete (' + $('input[name="make_checkbox"]:checked').length + ')').removeClass('d-none');
                } else {
                    $('button#deleteAllBtn').addClass('d-none');
                }
            }
    
            // DELETE SELECTED CATEGORIES
            $(document).on('click', 'button#deleteAllBtn', function() {
                var checkedMakes = [];
                $('input[name="make_checkbox"]:checked').each(function() {
                    checkedMakes.push($(this).data('id'));
                });

                var url = "{{ route('delete.Selected.make') }}";
                if (checkedMakes.length > 0) {
                    swal.fire({
                        title: 'Are you sure?',
                        html: 'You want to delete <b>(' + checkedMakes.length + ')</b> Makes',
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
                            $.post(url, {make_ids: checkedMakes}, function(data) {
                                if (data.code == 1) {
                                    $('#make-table').DataTable().ajax.reload(null, true);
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

