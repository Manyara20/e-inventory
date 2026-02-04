<script>
    toastr.options.preventDuplicates = true;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(function() {
        function saveData() {
            var formData = $('#add-division-form').serialize();
            $.ajax({
                url: '{{ route('live.save', ['product_id' => $dataproduct_id->product_id]) }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response.status == 'success') {
                        console.log('Data saved successfully');
                        toastr.success('Data saved successfully');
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
                        toastr.error('An error occurred while processing your request');
                    }
                }
            });
        }

        $('#add-division-form').find('input, select').on('change', function() {
            saveData();
        });

        $('#add-division-form').on('submit', function(e) {
            e.preventDefault();
            var form = this;
            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: new FormData(form),
                processData: false,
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
                        $(form)[0].reset();
                        $('#division-table').DataTable().ajax.reload(null, false);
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

        var table =  $('#division-table').DataTable({
                processing:true,
                info:true,
                 ajax:"{{ route('get.division.List',[$dataproduct_id->product_id]) }}",
                "pageLength":5,
                "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
                columns:[
                   //  {data:'id', name:'id'},'directorate_name','department_name','section_name','unit_name'
                    {data:'checkbox', name:'checkbox', orderable:false, searchable:false},
                    {data:'DT_RowIndex', name:'DT_RowIndex'},
                    {data:'staff_name', name:'staff_name'},
                    {data:'KFS_number', name:'KFS_number'},
                    {data:'conservancy', name:'conservancy'},
                    {data:'county', name:'county'},
                    {data:'directorate_name', name:'directorate_name'},
                    {data:'department_name', name:'department_name'},
                    {data:'section_name', name:'section_name'},
                    {data:'unit_name', name:'unit_name'},
                    { data: 'created_at', name: 'created_at', render: function(data, type, row) {
                        // Ensure the date is formatted correctly
                        return new Date(data).toLocaleDateString(); // Format date in JavaScript
                    }},
                    //{ data: 'created_at', name: 'created_at', render: function(data, type, row) {
                     //  return new Date(data).toLocaleString(); }},
                    //{data:'created_at', name:'created_at'},
                    {data:'actions', name:'actions', orderable:false, searchable:false},
                ]
           }).on('draw', function(){
               $('input[name="division_checkbox"]').each(function(){this.checked = false;});
               $('input[name="main_checkbox"]').prop('checked', false);
               $('button#deleteAllBtn').addClass('d-none');
           });

        // Function to handle checkbox state changes
        function toggledeleteAllBtn() {
            var numChecked = $('input[name="division_checkbox"]:checked').length;
            if (numChecked > 0) {
                $('button#deleteAllBtn').text('Delete (' + numChecked + ')').removeClass('d-none');
            } else {
                $('button#deleteAllBtn').addClass('d-none');
            }
        }

        $(document).on('click', 'input[name="main_checkbox"]', function() {
            var isChecked = this.checked;
            $('input[name="division_checkbox"]').each(function() {
                this.checked = isChecked;
            });
            toggledeleteAllBtn();
        });

        $(document).on('change', 'input[name="division_checkbox"]', function() {
            var allChecked = ($('input[name="division_checkbox"]').length === $('input[name="division_checkbox"]:checked').length);
            $('input[name="main_checkbox"]').prop('checked', allChecked);
            toggledeleteAllBtn();
        });

        $(document).on('click', 'button#deleteAllBtn', function() {
            var checkeddivision = [];
            $('input[name="division_checkbox"]:checked').each(function() {
                checkeddivision.push($(this).data('id'));
            });

            var url = '{{ route("delete.Selected.division") }}';
            if (checkeddivision.length > 0) {
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: { division_ids: checkeddivision },
                    success: function(data) {
                        if (data.code == 1) {
                            $('#division-table').DataTable().ajax.reload(null, false);
                            toastr.success(data.msg);
                        } else {
                            toastr.error(data.msg);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error('An error occurred while processing your request');
                    }
                });
            }
        });
    });
</script>


    {{-- <script>
        $(document).ready(function() {
            function saveData() {
                var formData = $('#add-division-form').serialize();
                $.ajax({
                    url: '{{ route('live.save',[$dataproduct_id->product_id]) }}',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if(response.status == 'success') {
                            console.log('Data saved successfully');
                        } else {
                            $.each(response.errors, function(key, value) {
                                $('.' + key + '_error').text(value[0]);
                            });
                        }
                    }
                });
            }

            // Bind change event to all input fields
            $('#add-division-form').find('input, select').on('change', function() {
                saveData();
            });
        });
    </script> --}}