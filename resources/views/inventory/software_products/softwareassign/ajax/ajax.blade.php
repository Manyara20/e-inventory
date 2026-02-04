<script>
    // ProductSoftwareAssignment.js

    toastr.options.preventDuplicates = true;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(function() {

        // Initialize DataTable
        var table = $('#productSoftwareAssignmentTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('assign.software.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'product_name', name: 'product_name' },
                { data: 'product_serial_no', name: 'product_serial_no' },
                { data: 'software_name', name: 'software.software_name' },
                { data: 'license_key', name: 'license_key' },
                {
                    data: 'expiration_status',
                    name: 'expiration_status',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row, meta) {
                        return data;
                    }
                },
                { data: 'assigned_by', name: 'assigned_by' },
                { data: 'assigned_date', name: 'assigned_date' },
                { data: 'remarks', name: 'remarks' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ]
        });


        // Create assignment
        $('#productSoftwareAssignmentForm').on('submit', function(e) {
            e.preventDefault();
            var form = this;

            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: new FormData(form),
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: function() {
                    $(form).find('span.error-text').text('');
                },
                success: function(data) {
                    if (data.code === 0) {
                        // Handle form field validation errors
                        if (data.error) {
                            $.each(data.error, function(prefix, val) {
                                $(form).find('span.' + prefix + '_error').text(val[0]);
                            });
                            toastr.error('Please fix the errors and try again.');
                        } else if (data.msg) {
                            // General error message like license expired, about to expire, or no licenses
                            toastr.error(data.msg);
                        }
                    } else {
                        // Success
                        $(form)[0].reset();
                        $('#productSoftwareAssignmentModal').modal('hide');
                        table.ajax.reload(null, false);
                        toastr.success(data.msg);
                    }
                },
                error: function(xhr, status, error) {
                    toastr.error('An unexpected error occurred. Please try again.');
                }
            });
        });


        // Edit software assignment
        $(document).on('click', '#editAssignedSoftwareBtn', function () {
            let id = $(this).data('id');

            $.post("{{ route('get.assignment.details') }}", { assign_softwareproduct_id: id }, function (data) {
                if (data.details) {
                    let modal = $('#editSoftwareAssignmentModal'); // Updated modal ID

                    // Populate form fields
                    modal.find('input[name="assign_softwareproduct_id"]').val(data.details.assign_softwareproduct_id);
                    modal.find('select[name="software_products_id"]').val(data.details.software_products_id);
                    modal.find('select[name="product_id"]').val(data.details.product_id);
                    modal.find('input[name="assigned_date"]').val(data.details.assigned_date);
                    modal.find('textarea[name="remarks"]').val(data.details.remarks);

                    // Show the modal
                    modal.modal('show');
                } else {
                    toastr.error('Failed to load assignment details.');
                }
            }, 'json');
        });


        // Update assignment
        $('#editSoftwareAssignmentForm').on('submit', function(e) {
            e.preventDefault();
            var form = this;

            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: new FormData(form),
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: function() {
                    $(form).find('span.error-text').text('');
                },
                success: function(data) {
                    if (data.code === 0) {
                        // Handle form field validation errors
                        if (data.error) {
                            $.each(data.error, function(prefix, val) {
                                $(form).find('span.' + prefix + '_error').text(val[0]);
                            });
                            toastr.error('Please fix the errors and try again.');
                        } else if (data.msg) {
                            // General error message like license expired, about to expire, or no licenses
                            toastr.error(data.msg);
                        }
                    } else {
                        // Success
                        $(form)[0].reset();
                        $('#editSoftwareAssignmentModal').modal('hide');
                        table.ajax.reload(null, false);
                        toastr.success(data.msg);
                    }
                },
                error: function(xhr, status, error) {
                    toastr.error('An unexpected error occurred. Please try again.');
                }
            });
        });

        // Unassign software
        $(document).on('click', '#unassignSoftwareBtn', function() {
            var assignmentId = $(this).data('id'); // This should be the assignment ID
            var softwareProductId = $(this).data('software-id'); // Make sure you have this in the button

            var url = '{{ route("unassign.software") }}';

            swal.fire({
                title: 'Are you sure?',
                html: 'You want to <b>Unassign</b> this software',
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: 'Yes, Unassign',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#556ee6',
                cancelButtonColor: '#d33',
                width: 300,
                allowOutsideClick: false
            }).then(function(result) {
                if (result.value) {
                    $.post(url, {
                        assign_softwareproduct_id: assignmentId,
                        software_products_id: softwareProductId,
                        _token: '{{ csrf_token() }}'
                    }, function(data) {
                        if (data.code == 1) {
                            table.ajax.reload(null, false);
                            toastr.success(data.msg);
                        } else {
                            toastr.error(data.msg);
                        }
                    }, 'json');
                }
            });
        });

        //reassign software that was previosly unssigned
        $(document).on('click', '#assignSoftwareBtn', function() {
            var assignmentId = $(this).data('id');
            var softwareProductId = $(this).data('software-id');
            var url = '{{ route("assign.software") }}';

            swal.fire({
                title: 'Are you sure?',
                html: 'You want to <b>Reassign</b> this software',
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: 'Yes, Assign',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                width: 300,
                allowOutsideClick: false
            }).then(function(result) {
                if (result.value) {
                    $.post(url, {
                        assign_softwareproduct_id: assignmentId,
                        software_products_id: softwareProductId,
                        _token: '{{ csrf_token() }}'
                    }, function(data) {
                        if (data.code == 1) {
                            table.ajax.reload(null, false);
                            toastr.success(data.msg);
                        } else {
                            toastr.error(data.msg);
                        }
                    }, 'json');
                }
            });
        });


        // $(document).on('click', '#unassignSoftwareBtn', function() {
        //     var assign_softwareproduct_id = $(this).data('id');
        //     var url = '{{ route("unassign.software") }}';

        //     swal.fire({
        //         title: 'Are you sure?',
        //         html: 'You want to <b>Unassign</b> this software',
        //         showCancelButton: true,
        //         showCloseButton: true,
        //         confirmButtonText: 'Yes, Delete',
        //         cancelButtonText: 'Cancel',
        //         confirmButtonColor: '#556ee6',
        //         cancelButtonColor: '#d33',
        //         width: 300,
        //         allowOutsideClick: false
        //     }).then(function(result) {
        //         if (result.value) {
        //             $.post(url, { assign_softwareproduct_id: assign_softwareproduct_id }, function(data) {
        //                 if (data.code == 1) {
        //                     table.ajax.reload(null, false);
        //                     toastr.success(data.msg);
        //                 } else {
        //                     toastr.error(data.msg);
        //                 }
        //             }, 'json');
        //         }
        //     });
        // });

    });

</script>