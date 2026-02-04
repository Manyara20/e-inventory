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
                            <h5 class="card-category">Directorate Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Create Directorate
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/inve/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">                              
                                <div class="card-body">
                                    <form action="{{ route('/add/dire') }}" method="post" id="add-directorate-form" autocomplete="off">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="directorate_name" placeholder="Enter Directorate Name">
                                                    <span class="text-danger error-text directorate_name_error"></span>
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
                                        <table class="table table-hover table-condensed" id="directorate-table">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Directorate</th>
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
    @include('inventory.directorate.edit')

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

               //ADD NEW category
               $('#add-directorate-form').on('submit', function(e){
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
                               $('#directorate-table').DataTable().ajax.reload(null, false);
                               toastr.success(data.msg);
                            }
                       }
                   });
               });

               //GET ALL COUNTRIES
              var table =  $('#directorate-table').DataTable({
                    processing:true,
                    info:true,
                     ajax:"{{ route('get.directorate.List') }}",
                    "pageLength":5,
                    "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
                    columns:[
                       //  {data:'id', name:'id'},
                        {data:'checkbox', name:'checkbox', orderable:false, searchable:false},
                        {data:'DT_RowIndex', name:'DT_RowIndex'},
                        {data:'directorate_name', name:'directorate_name'},
                        {data:'actions', name:'actions', orderable:false, searchable:false},
                    ]
               }).on('draw', function(){
                   $('input[name="directorate_checkbox"]').each(function(){this.checked = false;});
                   $('input[name="main_checkbox"]').prop('checked', false);
                   $('button#deleteAllBtn').addClass('d-none');
               });

               $(document).on('click','#editdirectorateBtn', function(){
                   var directorate_id = $(this).data('id');
                   $('.editdirectorate').find('form')[0].reset();
                   $('.editdirectorate').find('span.error-text').text('');
                   $.post('<?= route("get.directorate.Details") ?>',{directorate_id:directorate_id}, function(data){
                       //  alert(data.details.category_name);
                       $('.editdirectorate').find('input[name="sid"]').val(data.details.id);
                       $('.editdirectorate').find('input[name="directorate_name"]').val(data.details.directorate_name);
                       $('.editdirectorate').modal('show');
                   },'json');
               });


               //UPDATE department DETAILS
               $('#update-directorate-form').on('submit', function(e){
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
                                 $('#directorate-table').DataTable().ajax.reload(null, false);
                                 $('.editdirectorate').modal('hide');
                                 $('.editdirectorate').find('form')[0].reset();
                                 toastr.success(data.msg);
                             }
                       }
                   });
               });

               //DELETE department RECORD
               $(document).on('click','#deletedirectorateBtn', function(){
                   var directorate_id = $(this).data('id');
                   var url = '<?= route("delete.directorate") ?>';

                   swal.fire({
                        title:'Are you sure?',
                        html:'You want to <b>delete</b> this directorate',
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
                             $.post(url,{directorate_id:directorate_id}, function(data){
                                  if(data.code == 1){
                                      $('#directorate-table').DataTable().ajax.reload(null, false);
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
                   $('input[name="directorate_checkbox"]').each(function(){
                       this.checked = true;
                   });
                 }else{
                    $('input[name="directorate_checkbox"]').each(function(){
                        this.checked = false;
                    });
                 }
                 toggledeleteAllBtn();
          });

          $(document).on('change','input[name="directorate_checkbox"]', function(){

              if( $('input[name="directorate_checkbox"]').length == $('input[name="directorate_checkbox"]:checked').length ){
                  $('input[name="main_checkbox"]').prop('checked', true);
              }else{
                  $('input[name="main_checkbox"]').prop('checked', false);
              }
              toggledeleteAllBtn();
          });


          function toggledeleteAllBtn(){
              if( $('input[name="directorate_checkbox"]:checked').length > 0 ){
                  $('button#deleteAllBtn').text('Delete ('+$('input[name="directorate_checkbox"]:checked').length+')').removeClass('d-none');
              }else{
                  $('button#deleteAllBtn').addClass('d-none');
              }
          }


          $(document).on('click','button#deleteAllBtn', function(){
              var checkeddirectorate = [];
              $('input[name="directorate_checkbox"]:checked').each(function(){
                  checkeddirectorate.push($(this).data('id'));
              });

              var url = '{{ route("delete.Selected.directorate") }}';
              if(checkeddirectorate.length > 0){
                  swal.fire({
                      title:'Are you sure?',
                      html:'You want to delete <b>('+checkeddirectorate.length+')</b> category',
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
                          $.post(url,{directorate_ids:checkeddirectorate},function(data){
                             if(data.code == 1){
                                 $('#directorate-table').DataTable().ajax.reload(null, true);
                                 toastr.success(data.msg);
                             }
                          },'json');
                      }
                  })
              }
          });
       



        });

    </script> 

@endsection



