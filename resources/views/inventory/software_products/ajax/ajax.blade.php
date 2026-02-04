<script>
    toastr.options.preventDuplicates = true;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(function() {

        // Initialize DataTable
        var table = $('#softwareTable').DataTable({
            processing: true,
            info: true,
            ajax: "{{ route('software.data') }}",
            "pageLength": 5,
            "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
            columns: [
                { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false },
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'software_name', name: 'software_name' },
                { data: 'version', name: 'version' },
                { data: 'license_type', name: 'license_type' },
                { data: 'license_key', name: 'license_key' },
                { data: 'num_licenses', name: 'num_licenses' },
                { data: 'total_licenses', name: 'total_licenses' },
                {
                    data: 'expiry_date',
                    name: 'expiry_date',
                    defaultContent: 'N/A',
                    render: function(data, type, row) {
                        if (row.license_type && row.license_type.toLowerCase() === 'perpetual') {
                            return '<span class="badge bg-success">License is lifetime</span>';
                        }

                        if (data) {
                            var expirationDate = new Date(data);
                            var currentDate = new Date();
                            var timeDifference = expirationDate - currentDate;
                            var daysLeft = Math.floor(timeDifference / (1000 * 3600 * 24)); // Calculate days left

                            // Highlight the expiration date based on how close it is
                            if (daysLeft < 0) {
                                return '<span class="badge bg-danger">Expired</span>';
                            } else if (daysLeft <= 30) {
                                return '<span class="badge bg-warning">Expiring soon (' + daysLeft + ' days left)</span>';
                            } else {
                                return data; // Normal expiration date display
                            }
                        }

                        return 'N/A'; // If no expiration date
                    }
                },
                {
                    data: 'renewal_date',
                    name: 'renewal_date',
                    defaultContent: 'N/A',
                    render: function(data, type, row) {
                        if (row.license_type && row.license_type.toLowerCase() === 'perpetual') {
                            return '<span class="badge bg-success">License is lifetime</span>';
                        }
                        return data ? data : 'N/A';
                    }
                },
                // { data: 'expiry_date', name: 'expiry_date', defaultContent: 'N/A' },
                // { data: 'renewal_date', name: 'renewal_date', defaultContent: 'N/A' },
                { data: 'vendor', name: 'vendor' },
                { data: 'installation_date', name: 'installation_date' },
                { data: 'category', name: 'category' },
                { data: 'compliance_info', name: 'compliance_info' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false },
            ],
            createdRow: function(row, data, dataIndex) {
                // Skip rows with 'perpetual' license type (lifetime license)
                if (data.license_type && data.license_type.toLowerCase() === 'perpetual') {
                    return; // No highlighting for lifetime licenses
                }

                // Check if the expiration date is approaching or expired
                var expirationDate = new Date(data.expiry_date);
                var currentDate = new Date();
                var timeDifference = expirationDate - currentDate;
                var daysLeft = Math.floor(timeDifference / (1000 * 3600 * 24)); // Calculate days left

                // Apply the 'danger' class if expiring soon or expired
                if (daysLeft <= 30 && daysLeft >= 0) {
                    $(row).addClass('table-warning');  // Highlight expiring soon
                } else if (daysLeft < 0) {
                    $(row).addClass('table-danger');  // Highlight expired
                }
            }

        });

        // Add New Software
        $('#softwareForm').on('submit', function(e) {
            e.preventDefault();
            var form = this;

            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: new FormData(form),
                processData: false,
                dataType: 'json',
                contentType: false,
                beforeSend: function() {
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
                        $('#softwareModal').modal('hide');
                        table.ajax.reload(null, false);
                        toastr.success(data.msg);
                    }
                }
            });
        });

        // Edit Software Details
        $(document).on('click', '#editSoftwareBtn', function() {
            var software_products_id = $(this).data('id');
            $('.editSoftware').find('form')[0].reset();
            $('.editSoftware').find('span.error-text').text('');

            $.post('{{ route("get.software.Details") }}', { software_products_id: software_products_id }, function(data) {
                if (data.details) {
                    $('.editSoftware').find('input[name="sid"]').val(data.details.software_products_id);
                    $('.editSoftware').find('input[name="software_name"]').val(data.details.software_name);
                    $('.editSoftware').find('input[name="version"]').val(data.details.version);
                    $('.editSoftware').find('select[name="license_type"]').val(data.details.license_type);
                    $('.editSoftware').find('input[name="license_key"]').val(data.details.license_key);
                    $('.editSoftware').find('input[name="num_licenses"]').val(data.details.num_licenses);
                    $('.editSoftware').find('input[name="expiry_date"]').val(data.details.expiry_date);
                    $('.editSoftware').find('input[name="renewal_date"]').val(data.details.renewal_date);
                    $('.editSoftware').find('select[name="vendor"]').val(data.details.vendor);
                    $('.editSoftware').find('input[name="installation_date"]').val(data.details.installation_date);
                    $('.editSoftware').find('select[name="category"]').val(data.details.category);
                    $('.editSoftware').find('textarea[name="compliance_info"]').val(data.details.compliance_info);
                    $('.editSoftware').modal('show');
                } else {
                    toastr.error('Failed to load software details. Please try again.');
                }
            }, 'json');
        });


        // Update Software Details editAssignedSoftwareModal
        $('#editSoftwareForm').on('submit', function(e) {
            e.preventDefault();
            var form = this;

            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: new FormData(form),
                processData: false,
                dataType: 'json',
                contentType: false,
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
                        $('#softwareTable').DataTable().ajax.reload(null, false);
                        $('.editSoftware').modal('hide');
                        $('.editSoftware').find('form')[0].reset();
                        toastr.success(data.msg);


                        // $(form)[0].reset();
                        // $('#editSoftware').modal('hide');
                        // table.ajax.reload(null, false);
                        // toastr.success(data.msg);
                    }
                },
                error: function(xhr, status, error) {
                    toastr.error('An unexpected error occurred. Please try again.');
                }
            });
        });


        // Open modal and populate data
        $(document).on('click', '.updateTotalLicensesBtn', function () {
            let id = $(this).data('id');

            $.post('{{ route("get.software.Details") }}', { software_products_id: id }, function (data) {
                if (data.details) {
                    let modal = $('#updateTotalLicensesModal'); // use modal reference

                    modal.find('input[name="software_products_id"]').val(data.details.software_products_id);
                    modal.find('input[name="total_licenses"]').val(data.details.total_licenses);
                    // Optional: Display current total licenses separately if needed
                    modal.find('#currentTotalLicenses').val(data.details.total_licenses); // if using a readonly input

                    modal.modal('show'); // trigger the modal manually
                } else {
                    toastr.error('Failed to load license info.');
                }
            }, 'json');
        });

        // update Total Licenses Software
        $('#updateTotalLicensesForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('admin.software.updateLicenses') }}", // You'll define this route
                method: "POST",
                data: $(this).serialize(),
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
                        $('#softwareTable').DataTable().ajax.reload(null, false);
                        $('#updateTotalLicensesModal').modal('hide');
                        $('#updateTotalLicensesModal').find('form')[0].reset();
                        toastr.success(data.msg);
                    }
                },
                error: function(xhr, status, error) {
                    toastr.error('An unexpected error occurred. Please try again.');
                }
            });
        });


        // delete Software
        $(document).on('click', '#deleteSoftwareBtn', function() {
            var software_products_id = $(this).data('id');
            var url = '{{ route("delete.software") }}';

            swal.fire({
                title: 'Are you sure?',
                html: 'You want to <b>delete</b> this software',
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
                    $.post(url, { software_products_id: software_products_id }, function(data) {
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

        // Handle Bulk Selection
        $(document).on('click', 'input[name="main_checkbox"]', function() {
            $('input[name="software_checkbox"]').prop('checked', this.checked);
            toggleDeleteAllBtn();
        });

        $(document).on('change', 'input[name="software_checkbox"]', function() {
            if ($('input[name="software_checkbox"]').length === $('input[name="software_checkbox"]:checked').length) {
                $('input[name="main_checkbox"]').prop('checked', true);
            } else {
                $('input[name="main_checkbox"]').prop('checked', false);
            }
            toggleDeleteAllBtn();
        });

        function toggleDeleteAllBtn() {
            if ($('input[name="software_checkbox"]:checked').length > 0) {
                $('button#deleteAllBtn').text('Delete (' + $('input[name="software_checkbox"]:checked').length + ')').removeClass('d-none');
            } else {
                $('button#deleteAllBtn').addClass('d-none');
            }
        }

        // Bulk Delete
        $(document).on('click', 'button#deleteAllBtn', function() {
            var selectedSoftware = [];
            $('input[name="software_checkbox"]:checked').each(function() {
                selectedSoftware.push($(this).data('id'));
            });

            var url = '{{ route("delete.Selected.software") }}';
            if (selectedSoftware.length > 0) {
                swal.fire({
                    title: 'Are you sure?',
                    html: 'You want to delete <b>(' + selectedSoftware.length + ')</b> software',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#556ee6',
                    cancelButtonColor: '#d33',
                    width: 300,
                    allowOutsideClick: false
                }).then(function(result) {
                    if (result.value) {
                        $.post(url, { software_products_ids: selectedSoftware }, function(data) {
                            if (data.code == 1) {
                                table.ajax.reload(null, true);
                                toastr.success(data.msg);
                            }
                        }, 'json');
                    }
                });
            }
        });
        //edit_license_type
        $(document).on('change', '#edit_license_type', function () {
            let licenseType = $(this).val();
            if (licenseType === 'perpetual') {
                $('#edit_expiry_date_field, #edit_renewal_date_field').html('<span class="badge bg-success">License is lifetime</span>');
            } else {
                $('#edit_expiry_date_field').html(`
                    <label class="form-label">Expiration Date</label>
                    <input type="date" class="form-control" name="expiry_date">
                    <span class="text-danger error-text expiry_date_error"></span>
                `);
                $('#edit_renewal_date_field').html(`
                    <label class="form-label">Renewal Date</label>
                    <input type="date" class="form-control" name="renewal_date">
                    <span class="text-danger error-text renewal_date_error"></span>
                `);
            }
        });

        // Toggle expiration and renewal date fields based on license type
        function toggleDateFields() {
            var licenseType = $('#license_type').val();
            $('#expiry_date_field, #renewal_date_field').toggle(licenseType !== 'perpetual');
        }

        // Run on page load
        toggleDateFields();

        // Run when dropdown changes
        $('#license_type').on('change', toggleDateFields);

    });
</script>