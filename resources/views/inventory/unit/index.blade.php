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
                            <h5 class="card-category">Unit Panel</h5>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                <i class="fa-solid fa-plus"></i> Create Unit
                            </a>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/inve/in/dex') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">                              
                                <div class="card-body">
                                    <form action="{{ route('/add/uni') }}" method="post" id="add-unit-form" autocomplete="off">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="unit_name" placeholder="Enter Unit Name">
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
                                </div>
                            </div>
                        </div> 
                        <hr>
                        <div class="container-fluid manage-projects">

                            <div class="col-lg-12">
                               
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-condensed" id="unit-table">
                                            <thead>
                                                <th><input type="checkbox" name="main_checkbox"><label></label></th>
                                                <th>#</th>
                                                <th>Unit</th>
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
    @include('inventory.unit.edit')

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
               $('#add-unit-form').on('submit', function(e){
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
                               $('#unit-table').DataTable().ajax.reload(null, false);
                               toastr.success(data.msg);
                            }
                       }
                   });
               });

               //GET ALL COUNTRIES
              var table =  $('#unit-table').DataTable({
                    processing:true,
                    info:true,
                     ajax:"{{ route('get.unit.List') }}",
                    "pageLength":5,
                    "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
                    columns:[
                       //  {data:'id', name:'id'},
                        {data:'checkbox', name:'checkbox', orderable:false, searchable:false},
                        {data:'DT_RowIndex', name:'DT_RowIndex'},
                        {data:'unit_name', name:'unit_name'},
                        {data:'actions', name:'actions', orderable:false, searchable:false},
                    ]
               }).on('draw', function(){
                   $('input[name="unit_checkbox"]').each(function(){this.checked = false;});
                   $('input[name="main_checkbox"]').prop('checked', false);
                   $('button#deleteAllBtn').addClass('d-none');
               });

               $(document).on('click','#editunitBtn', function(){
                   var unit_id = $(this).data('id');
                   $('.editunit').find('form')[0].reset();
                   $('.editunit').find('span.error-text').text('');
                   $.post('<?= route("get.unit.Details") ?>',{unit_id:unit_id}, function(data){
                       //  alert(data.details.category_name);
                       $('.editunit').find('input[name="sid"]').val(data.details.id);
                       $('.editunit').find('input[name="unit_name"]').val(data.details.unit_name);
                       $('.editunit').modal('show');
                   },'json');
               });


               //UPDATE department DETAILS
               $('#update-unit-form').on('submit', function(e){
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
                                 $('#unit-table').DataTable().ajax.reload(null, false);
                                 $('.editunit').modal('hide');
                                 $('.editunit').find('form')[0].reset();
                                 toastr.success(data.msg);
                             }
                       }
                   });
               });

               //DELETE department RECORD
               $(document).on('click','#deleteunitBtn', function(){
                   var unit_id = $(this).data('id');
                   var url = '<?= route("delete.unit") ?>';

                   swal.fire({
                        title:'Are you sure?',
                        html:'You want to <b>delete</b> this unit',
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
                             $.post(url,{unit_id:unit_id}, function(data){
                                  if(data.code == 1){
                                      $('#unit-table').DataTable().ajax.reload(null, false);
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
                   $('input[name="unit_checkbox"]').each(function(){
                       this.checked = true;
                   });
                 }else{
                    $('input[name="unit_checkbox"]').each(function(){
                        this.checked = false;
                    });
                 }
                 toggledeleteAllBtn();
          });

          $(document).on('change','input[name="unit_checkbox"]', function(){

              if( $('input[name="unit_checkbox"]').length == $('input[name="unit_checkbox"]:checked').length ){
                  $('input[name="main_checkbox"]').prop('checked', true);
              }else{
                  $('input[name="main_checkbox"]').prop('checked', false);
              }
              toggledeleteAllBtn();
          });


          function toggledeleteAllBtn(){
              if( $('input[name="unit_checkbox"]:checked').length > 0 ){
                  $('button#deleteAllBtn').text('Delete ('+$('input[name="unit_checkbox"]:checked').length+')').removeClass('d-none');
              }else{
                  $('button#deleteAllBtn').addClass('d-none');
              }
          }


          $(document).on('click','button#deleteAllBtn', function(){
              var checkedunit = [];
              $('input[name="unit_checkbox"]:checked').each(function(){
                  checkedunit.push($(this).data('id'));
              });

              var url = '{{ route("delete.Selected.unit") }}';
              if(checkedunit.length > 0){
                  swal.fire({
                      title:'Are you sure?',
                      html:'You want to delete <b>('+checkedunit.length+')</b> category',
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
                          $.post(url,{unit_ids:checkedunit},function(data){
                             if(data.code == 1){
                                 $('#unit-table').DataTable().ajax.reload(null, true);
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



