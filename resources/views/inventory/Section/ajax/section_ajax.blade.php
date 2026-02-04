<script>
    toastr.options.preventDuplicates = true;

    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
        }
    });

    $(function(){

        // GET SECTION LIST
        var table = $('#section-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('get.section.list') }}",
            pageLength: 5,
            aLengthMenu: [[5, 10, 25, 50, -1],[5, 10, 25, 50, "All"]],
            columns:[
                {data:'checkbox', name:'checkbox', orderable:false, searchable:false},
                {data:'DT_RowIndex', name:'DT_RowIndex'},
                {data:'section_name', name:'section_name'},
                {data:'actions', name:'actions', orderable:false, searchable:false},
            ]
        }).on('draw', function(){
            $('input[name="section_checkbox"]').prop('checked', false);
            $('input[name="main_checkbox"]').prop('checked', false);
            $('button#deleteAllBtn').addClass('d-none');
        });

        // ADD NEW SECTION
        $('#add-section-form').on('submit', function(e){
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
                success: function(data) {
                    // if (data.code == 0) {
                    //     $.each(data.errors, function(field, messages) {
                    //         $(form).find('span.' + field + '_error').text(messages[0]);
                    //     });
                    if(data.code == 0){
                        $.each(data.error, function(prefix, val){
                            $(form).find('span.'+prefix+'_error').text(val[0]);
                        });
                        toastr.error('Please fix the validation errors.');
                    } else {
                        $(form)[0].reset();
                        $('#sectionpostmodal').modal('hide'); // ✅ This hides the modal
                        $('#add-section-form').modal('hide');
                        table.ajax.reload(null, false);
                        toastr.success(data.msg);
                    }
                }
            });
        });

        // EDIT SECTION OPEN EDIT SECTION MODAL
        $(document).on('click', '#editSectionBtn', function () {
            var section_id = $(this).data('id');
            $('.editsection').find('form')[0].reset();
            $('.editsection').find('span.error-text').text('');

            $.post("{{ route('get.section.details') }}", {
                section_id: section_id,
                _token: '{{ csrf_token() }}'
            }, function (data) {
                if (data.details) {
                    $('.editsection').find('input[name="sid"]').val(data.details.section_id);
                    $('.editsection').find('input[name="section_name"]').val(data.details.section_name);
                    $('.editsection').modal('show');
                } else {
                    toastr.error('Section data not found.');
                }
            }, 'json');
        });

        // UPDATE SECTION
        $('#update-section-form').on('submit', function (e) {
            e.preventDefault();
            var form = this;

            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: new FormData(form),
                processData: false,
                dataType: 'json',
                contentType: false,
                beforeSend: function () {
                    $(form).find('span.error-text').text('');
                },
                success: function (data) {
                    if (data.code === 0) {
                        $.each(data.error, function (prefix, val) {
                            $(form).find('span.' + prefix + '_error').text(val[0]);
                        });
                    } else {
                        $('#section-table').DataTable().ajax.reload(null, false);
                        $('.editsection').modal('hide');
                        $('.editsection').find('form')[0].reset();
                        toastr.success(data.msg);
                    }
                },
                error: function () {
                    toastr.error('Something went wrong while updating.');
                }
            });
        });

        // DELETE SECTION
        $(document).on('click', '#deleteSectionBtn', function(){
            var section_id = $(this).data('id');
            var url = "{{ route('delete.section') }}";

            swal.fire({
                title: 'Are you sure?',
                html: 'You want to <b>delete</b> this section',
                showCancelButton: true,
                showCloseButton: true,
                cancelButtonText: 'Cancel',
                confirmButtonText: 'Yes, Delete',
                cancelButtonColor: '#d33',
                confirmButtonColor: '#556ee6',
                width: 300,
                allowOutsideClick: false
            }).then(function(result){
                if(result.value){
                    $.post(url, {section_id: section_id}, function(data){
                        if(data.code == 1){
                            $('#section-table').DataTable().ajax.reload(null, false);
                            toastr.success(data.msg);
                        }else{
                            toastr.error(data.msg);
                        }
                    }, 'json');
                }
            });
        });

        // CHECKBOX FUNCTIONS
        $(document).on('click', 'input[name="main_checkbox"]', function(){
            $('input[name="section_checkbox"]').prop('checked', this.checked);
            toggleDeleteAllBtn();
        });

        $(document).on('change', 'input[name="section_checkbox"]', function(){
            let total = $('input[name="section_checkbox"]').length;
            let checked = $('input[name="section_checkbox"]:checked').length;
            $('input[name="main_checkbox"]').prop('checked', total === checked);
            toggleDeleteAllBtn();
        });

        function toggleDeleteAllBtn(){
            let totalChecked = $('input[name="section_checkbox"]:checked').length;
            if(totalChecked > 0){
                $('button#deleteAllBtn').text('Delete (' + totalChecked + ')').removeClass('d-none');
            }else{
                $('button#deleteAllBtn').addClass('d-none');
            }
        }

        // DELETE SELECTED SECTIONS
        $(document).on('click', 'button#deleteAllBtn', function(){
            var checkedSections = [];
            $('input[name="section_checkbox"]:checked').each(function(){
                checkedSections.push($(this).data('id'));
            });

            var url = "{{ route('delete.selected.section') }}";
            if(checkedSections.length > 0){
                swal.fire({
                    title: 'Are you sure?',
                    html: 'You want to delete <b>(' + checkedSections.length + ')</b> section(s)',
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#556ee6',
                    cancelButtonColor: '#d33',
                    width: 300,
                    allowOutsideClick: false
                }).then(function(result){
                    if(result.value){
                        $.post(url, {section_ids: checkedSections}, function(data){
                            if(data.code == 1){
                                $('#section-table').DataTable().ajax.reload(null, true);
                                toastr.success(data.msg);
                            }
                        }, 'json');
                    }
                });
            }
        });

    });
</script>



{{-- <script type="text/javascript">
    $(document).ready(function($){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": true,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }


        var table = $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            select: true,
            info: true,
            paging: true,
            filter:true,
            ajax: "{{ url('/sect/in/dex') }}",
            "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', class:'text-center'},
                {data: 'section_name', name: 'section_name'},
                {data: 'action', name: 'action', orderable: false, searchable: false, class:'text-center'},
            ]
        });

        $('#createNewsection').click(function () {
            $('#savedata').html('Save Post Data');
            $('#section_id').val('');
            $('#postForm').trigger("reset");
            $('#modelHeading').html("Create New Section'");
            $('#postmodal').modal('show');
            $('#error').html('');
        });

        $('body').on('click', '.editsection', function () {
            $('#savedata').html('Update Section Data');
            var section_id = $(this).data('section_id');

            $.ajax({
                type:"POST",
                url: "{{ url('/sect/ed/it/{section_id}') }}",
                data: { section_id: section_id },
                dataType: 'json',
                success: function(data){
                    $('#modelHeading').html("Edit Section");
                    $('#postmodal').modal('show');
                    $('#section_id').val(data.section_id);
                    $('#section_name').val(data.section_name);
                    $('#error').html('');
                }
            });

        });

        $('#savedata').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            $.ajax({
                data: $('#postForm').serialize(),
                url: "{{ url('/store') }}",
                type: "POST",
                dataType: 'json',
                success: function (data) {
                    $('#postForm').trigger("reset");
                    $('#postmodal').modal('hide');
                    table.draw();
                    toastr.success('section saved successfully','Success');

                },
                error: function (data) {
                    console.log('Error:', data);
                    $('#error').html("<div class='alert alert-danger'>"+data['responseJSON']['message'] + "</div>");
                    $('#savedata').html('Save Post Data');
                }
            });
        });

        $('body').on('click', '.deletesection', function () {
            var section_id = $(this).data("section_id");
            if (confirm("Are You sure want to delete this Post!") === true) {
                $.ajax({
                    type: "DELETE",
                    url: "{{ url('posts/destroy')}}",
                    data:{
                        section_id:section_id
                    },
                    success: function (data) {
                        table.draw();
                    },
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });
            }

        });
    });
</script> --}}