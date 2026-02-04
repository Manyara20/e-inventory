@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Category Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Create New Category
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/set/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">                              
                                <div class="card-body">
                                    <form action="{{ route('/add/cat') }}" method="post" id="add-category-form" autocomplete="off">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="category_name" placeholder="Enter Category  Name">
                                                    <span class="text-danger error-text category_name_error"></span>
                                                </div>
                                            </div><br>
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
                                        <table class="table table-hover table-condensed" id="category-table">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Category Name</th>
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
    @include('settings.categories.edit')
    @include('inventory.ajax.ajax')
    <script>
        toastr.options.preventDuplicates = true;
    
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });
    
        $(function(){
    
            // ADD NEW CATEGORY
            $('#add-category-form').on('submit', function(e){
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
                            $('#category-table').DataTable().ajax.reload(null, false);
                            toastr.success(data.msg);
                        }
                    }
                });
            });
    
            // GET ALL CATEGORY-TABLE
            var table = $('#category-table').DataTable({
                processing: true,
                info: true,
                ajax: "{{ route('get.category.List') }}",
                "pageLength": 5,
                "aLengthMenu": [[5,10,25,50,-1],[5,10,25,50,"All"]],
                columns: [
                    {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'category_name', name: 'category_name'},
                    {data: 'actions', name: 'actions', orderable: false, searchable: false},
                ]
            }).on('draw', function(){
                $('input[name="category_checkbox"]').each(function(){this.checked = false;});
                $('input[name="main_checkbox"]').prop('checked', false);
                $('button#deleteAllBtn').addClass('d-none');
            });
    
            // EDIT CATEGORY
            $(document).on('click', '#editcategoryBtn', function(){
                var category_id = $(this).data('id');
                $('.editcategory').find('form')[0].reset();
                $('.editcategory').find('span.error-text').text('');
                $.post("{{ route('get.category.Details') }}", {category_id: category_id}, function(data){
                    $('.editcategory').find('input[name="cid"]').val(data.details.category_id);
                    $('.editcategory').find('input[name="category_name"]').val(data.details.category_name);
                    $('.editcategory').modal('show');
                }, 'json');
            });
    
            // UPDATE CATEGORY DETAILS
            $('#update-category-form').on('submit', function(e){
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
                            $('#category-table').DataTable().ajax.reload(null, false);
                            $('.editcategory').modal('hide');
                            $('.editcategory').find('form')[0].reset();
                            toastr.success(data.msg);
                        }
                    }
                });
            });
    
            // DELETE CATEGORY RECORD
            $(document).on('click', '#deletecategoryBtn', function(){
                var category_id = $(this).data('id');
                var url = "{{ route('delete.category') }}";
    
                swal.fire({
                    title: 'Are you sure?',
                    html: 'You want to <b>delete</b> this category',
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
                        $.post(url, {category_id: category_id}, function(data){
                            if (data.code == 1) {
                                $('#category-table').DataTable().ajax.reload(null, false);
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
                    $('input[name="category_checkbox"]').each(function(){
                        this.checked = true;
                    });
                } else {
                    $('input[name="category_checkbox"]').each(function(){
                        this.checked = false;
                    });
                }
                toggledeleteAllBtn();
            });
    
            // TOGGLE DELETE ALL BUTTON
            $(document).on('change', 'input[name="category_checkbox"]', function(){
                if ($('input[name="category_checkbox"]').length == $('input[name="category_checkbox"]:checked').length) {
                    $('input[name="main_checkbox"]').prop('checked', true);
                } else {
                    $('input[name="main_checkbox"]').prop('checked', false);
                }
                toggledeleteAllBtn();
            });
    
            function toggledeleteAllBtn(){
                if ($('input[name="category_checkbox"]:checked').length > 0) {
                    $('button#deleteAllBtn').text('Delete (' + $('input[name="category_checkbox"]:checked').length + ')').removeClass('d-none');
                } else {
                    $('button#deleteAllBtn').addClass('d-none');
                }
            }
    
            // DELETE SELECTED CATEGORIES
            $(document).on('click', 'button#deleteAllBtn', function() {
                var checkedCategories = [];
                $('input[name="category_checkbox"]:checked').each(function() {
                    checkedCategories.push($(this).data('id'));
                });

                var url = "{{ route('delete.Selected.category') }}";
                if (checkedCategories.length > 0) {
                    swal.fire({
                        title: 'Are you sure?',
                        html: 'You want to delete <b>(' + checkedCategories.length + ')</b> categories',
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
                            $.post(url, {category_ids: checkedCategories}, function(data) {
                                if (data.code == 1) {
                                    $('#category-table').DataTable().ajax.reload(null, true);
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

