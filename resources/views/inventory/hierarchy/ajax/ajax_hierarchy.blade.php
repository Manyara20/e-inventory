    <script>

        toastr.options.preventDuplicates = true;

        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });


        $(function(){

               //ADD NEW category
               $('#add-hierarchy-form').on('submit', function(e){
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
                               $('#hierarchy-table').DataTable().ajax.reload(null, false);
                               toastr.success(data.msg);
                            }
                       }
                   });
               });

               //GET ALL COUNTRIES
              var table =  $('#hierarchy-table').DataTable({
                    processing:true,
                    info:true,
                     ajax:"{{ route('get.hierarchy.List') }}",
                    "pageLength":5,
                    "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
                    columns:[
                       //  {data:'id', name:'id'},
                        {data:'checkbox', name:'checkbox', orderable:false, searchable:false},
                        {data:'DT_RowIndex', name:'DT_RowIndex'},
                        {data:'directorate_name', name:'directorate_name'},
                        {data:'department_name', name:'department_name'},
                        {data:'section_name', name:'section_name'},
                        {data:'unit_name', name:'unit_name'},
                        {data:'actions', name:'actions', orderable:false, searchable:false},
                    ]
               }).on('draw', function(){
                   $('input[name="hierarchy_checkbox"]').each(function(){this.checked = false;});
                   $('input[name="main_checkbox"]').prop('checked', false);
                   $('button#deleteAllBtn').addClass('d-none');
               });

               $(document).on('click','#edithierarchyBtn', function(){
                   var hierarchy_id = $(this).data('id');
                   $('.edithierarchy').find('form')[0].reset();
                   $('.edithierarchy').find('span.error-text').text('');
                   $.post('<?= route("get.hierarchy.Details") ?>',{hierarchy_id:hierarchy_id}, function(data){
                       //  alert(data.details.category_name);
                       $('.edithierarchy').find('input[name="sid"]').val(data.details.id);
                       $('.edithierarchy').find('select[name="directorate_name"]').val(data.details.directorate_name);
                       $('.edithierarchy').find('select[name="department_name"]').val(data.details.department_name);
                       $('.edithierarchy').find('select[name="section_name"]').val(data.details.section_name);
                       $('.edithierarchy').find('select[name="unit_name"]').val(data.details.unit_name);
                       $('.edithierarchy').modal('show');
                   },'json');
               });


               //UPDATE hierarchy DETAILS
               $('#update-hierarchy-form').on('submit', function(e){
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
                                 $('#hierarchy-table').DataTable().ajax.reload(null, false);
                                 $('.edithierarchy').modal('hide');
                                 $('.edithierarchy').find('form')[0].reset();
                                 toastr.success(data.msg);
                             }
                       }
                   });
               });

               //DELETE hierarchy RECORD
               $(document).on('click','#deletehierarchyBtn', function(){
                   var status_id = $(this).data('id');
                   var url = '<?= route("delete.hierarchy") ?>';

                   swal.fire({
                        title:'Are you sure?',
                        html:'You want to <b>delete</b> this hierarchy',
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
                             $.post(url,{hierarchy_id:hierarchy_id}, function(data){
                                  if(data.code == 1){
                                      $('#hierarchy-table').DataTable().ajax.reload(null, false);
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
                   $('input[name="hierarchy_checkbox"]').each(function(){
                       this.checked = true;
                   });
                 }else{
                    $('input[name="hierarchy_checkbox"]').each(function(){
                        this.checked = false;
                    });
                 }
                 toggledeleteAllBtn();
          });

          $(document).on('change','input[name="hierarchy_checkbox"]', function(){

              if( $('input[name="hierarchy_checkbox"]').length == $('input[name="hierarchy_checkbox"]:checked').length ){
                  $('input[name="main_checkbox"]').prop('checked', true);
              }else{
                  $('input[name="main_checkbox"]').prop('checked', false);
              }
              toggledeleteAllBtn();
          });


          function toggledeleteAllBtn(){
              if( $('input[name="hierarchy_checkbox"]:checked').length > 0 ){
                  $('button#deleteAllBtn').text('Delete ('+$('input[name="hierarchy_checkbox"]:checked').length+')').removeClass('d-none');
              }else{
                  $('button#deleteAllBtn').addClass('d-none');
              }
          }


          $(document).on('click','button#deleteAllBtn', function(){
              var checkedhierarchy = [];
              $('input[name="hierarchy_checkbox"]:checked').each(function(){
                  checkedhierarchy.push($(this).data('id'));
              });

              var url = '{{ route("delete.Selected.hierarchy") }}';
              if(checkedhierarchy.length > 0){
                  swal.fire({
                      title:'Are you sure?',
                      html:'You want to delete <b>('+checkedhierarchy.length+')</b> hierarchy',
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
                          $.post(url,{hierarchy_ids:checkedhierarchy},function(data){
                             if(data.code == 1){
                                 $('#hierarchy-table').DataTable().ajax.reload(null, true);
                                 toastr.success(data.msg);
                             }
                          },'json');
                      }
                  })
              }
          });
       



        });

    </script> 