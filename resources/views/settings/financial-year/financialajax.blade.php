<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        // Initialize DataTable
        let table = $('#financialYearsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/financial-years/list', // Update with your correct route
                type: 'GET',
            },
            columns: [
                {
                    data: 'checkbox',
                    name: 'checkbox',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return data; // Return checkbox HTML (from controller)
                    },
                },
                { data: 'year_name', name: 'year_name' },
                { data: 'start_date', name: 'start_date' },
                { data: 'end_date', name: 'end_date' },
                {
                    data: 'status', // Update column name here to match the one in the controller
                    name: 'status',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return data; // Return the status HTML from controller
                    },
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return data; // Return actions HTML (from controller)
                    },
                },
            ],
            order: [[1, 'asc']], // Default sorting by the first column
        });

        // Bulk delete functionality
        $('#main_checkbox').on('click', function () {
            $('.row-checkbox').prop('checked', $(this).is(':checked'));
            toggleDeleteAllButton();
        });

        $(document).on('change', '.row-checkbox', function () {
            toggleDeleteAllButton();
        });

        function toggleDeleteAllButton() {
            const anyChecked = $('.row-checkbox:checked').length > 0;
            $('#deleteAllBtn').toggleClass('d-none', !anyChecked);
        }

        // Bulk delete functionality with SweetAlert2
        $('#deleteAllBtn').on('click', function () {
            let ids = [];
            $('.row-checkbox:checked').each(function () {
                ids.push($(this).data('financial-id'));
            });

            if (ids.length > 0) {
                // SweetAlert2 for bulk delete confirmation
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover these financial years!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete them!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/financial-years/delete-multiple', // Add correct URL for bulk delete
                            type: 'POST',
                            data: { ids },
                            success: function (response) {
                                toastr.success(response.message);
                                table.ajax.reload(); // Reload the DataTable
                            },
                            error: function (error) {
                                toastr.error(error.responseJSON.message || 'An error occurred.');
                            },
                        });
                    }
                });
            }
        });

        // Activate button functionality
        $(document).on('click', '.activate-btn', function () {
            let financial_id = $(this).data('financial-id');
            $.ajax({
                url: `/financial-years/activate/${financial_id}`,
                type: 'POST',
                success: function (response) {
                    toastr.success(response.message);
                    table.ajax.reload(); // Reload the DataTable
                },
                error: function (error) {
                    toastr.error(error.responseJSON.message || 'An error occurred.');
                },
            });
        });

        // Delete button functionality
        $(document).on('click', '.delete-btn', function () {
            let financial_id = $(this).data('financial_id');

            if (!financial_id) {
                toastr.error('Invalid financial year ID.');
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this financial year!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/financial-years/delete/${financial_id}`, // URL to the route
                        type: 'POST', // Use POST to match your route definition
                        data: {
                           // _method: 'DELETE', // Simulate a DELETE request
                            _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token
                        },
                        success: function (response) {
                            toastr.success(response.message);
                            table.ajax.reload(); // Reload the DataTable
                        },
                        error: function (error) {
                            toastr.error(error.responseJSON.message || 'An error occurred.');
                        },
                    });
                }
            });
        });


        
        // Create Financial Year
        $('#createFinancialYearForm').submit(function (e) {
            e.preventDefault(); // Prevent default form submission

            // Clear previous validation error messages
            $('.error-text').text('');

            let formData = $(this).serialize();

            $.ajax({
                url: '/financial-years/create', // Update with your correct route
                type: 'POST',
                data: formData,
                success: function (response) {
                    toastr.success(response.message);
                    $('#financialYearsTable').DataTable().ajax.reload();
                    $('#createFinancialYearForm')[0].reset(); // Reset the form
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        // Handle validation and other 422 errors
                        if (xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            for (let field in errors) {
                                if (errors.hasOwnProperty(field)) {
                                    $(`.${field}_error`).text(errors[field][0]);
                                }
                            }
                        } else if (xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('An unknown validation error occurred.');
                        }
                    } else {
                        toastr.error(xhr.responseJSON.message || 'An error occurred.');
                    }
                },
            });
        });


        // Edit Button: Fetch data to prefill the form
        $(document).on('click', '.edit-btn', function () {
            // Get the financial_id from the clicked button
            let financial_id = $(this).data('financial_id');
            
            // Prefill the form fields (optional step based on your requirements)
            $.ajax({
                url: `/financial-years/${financial_id}`, // Assuming you have a GET route to fetch data
                type: 'GET',
                success: function (data) {
                    $('#year_name_update').val(data.year_name);
                    $('#start_date_update').val(data.start_date);
                    $('#end_date_update').val(data.end_date);
                    $('#updateFinancialYearId').val(data.id);
                    $('#updateFinancialYearModal').modal('show');
                }
            });
        });

        // Handle form submission for updating the financial year
        $('#updateFinancialYearForm').submit(function (e) {
            e.preventDefault(); // Prevent form submission

            let financial_id = $('#updateFinancialYearId').val(); // Get the financial year ID
            let formData = new FormData(this); // Gather all form data
            
            $.ajax({
                url: `/financial-years/update/${financial_id}`,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    toastr.success(response.message);
                    $('#updateFinancialYearModal').modal('hide');
                    // Reload the DataTable after successful update
                    $('#financialYearsTable').DataTable().ajax.reload();  // Assuming your DataTable has an ID of 'financialYearTable'
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON.message || 'Failed to update financial year.');
                }
            });
        });

        // edit Financial Year
        $(document).on('click', '.edit-btn', function () {
            // Get the financial_id from the clicked button
            let financial_id = $(this).data('financial_id');
            
            // Send an AJAX GET request to fetch financial year data
            $.ajax({
                url: `/financial-years/edit/${financial_id}`,
                type: 'GET',
                success: function (response) {
                    // Populate the modal form fields with the fetched data
                    $('#updateFinancialYearId').val(response.financial_id);
                    $('#year_name_update').val(response.year_name);
                    $('#start_date_update').val(response.start_date);
                    $('#end_date_update').val(response.end_date);

                    // Clear any previous validation errors
                    $('.error-text').text('');

                    // Debugging: Check if the modal is being triggered
                    console.log('Opening the modal');

                    // Show the modal
                    $('#updateFinancialYearModal').modal('show');
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON.message || 'Failed to fetch financial year data.');
                },
            });
        });


        // Function to handle validation errors and display them in the specific input field
        function handleValidationErrors(xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                
                // Clear previous error messages
                $('.error-text').text('');
                
                for (let field in errors) {
                    if (errors.hasOwnProperty(field)) {
                        let errorMessage = errors[field][0];
                        let errorSpan = $(`#${field}`).closest('.form-group').find('.error-text');
                        
                        // Display the error message next to the corresponding field
                        errorSpan.text(errorMessage);
                    }
                }
            } else {
                toastr.error(xhr.responseJSON.message || 'An error occurred.');
            }
        }

        // Disable Financial Year
        $(document).on('click', '.disable-btn', function () {
            let financial_id = $(this).data('financial-id');

            $.ajax({
                url: `/financial-years/disable/${financial_id}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // CSRF token
                },
                success: function (response) {
                    toastr.success(response.message); // Display success message
                    table.ajax.reload(); // Reload the DataTable
                },
                error: function (xhr) {
                    toastr.error('An error occurred while disabling the financial year.');
                },
            });
        });
        //financial year opening a closed financial year 
        $(document).on('click', '.reopen-btn', function () {
            let financialId = $(this).data('financial-id');
            $('#reopen_financial_id').val(financialId);

            // Fetch active financial year and populate the dropdown
            $.ajax({
                url: '/financial-years/active',
                method: 'GET',
                success: function (data) {
                    $('#current_active').empty();
                    if (data.active) {
                        $('#current_active').append(`<option value="${data.active.financial_id}">${data.active.year_name}</option>`);
                    } else {
                        $('#current_active').append('<option value="">No active financial year</option>');
                    }
                    $('#reopenModal').modal('show');
                },
                error: function () {
                    toastr.error('Failed to fetch the active financial year.');
                }
            });
        });


        $('#reopenForm').on('submit', function (e) {
            e.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                url: '/financial-years/reopen',
                method: 'POST',
                data: formData,
                success: function (response) {
                    toastr.success(response.message);
                    $('#reopenModal').modal('hide');
                    $('#financialYearsTable').DataTable().ajax.reload();
                },
                error: function (xhr) {
                    toastr.error('Failed to reopen financial year.');
                }
            });
        });


        // close again a open financial year
        $(document).on('click', '.close-btn', function () {
            let financialId = $(this).data('financial-id');
            $('#close_financial_id').val(financialId);
            $('#close_reason').val(''); // Clear previous reason text
            $('.error-text').text(''); // Clear previous error messages
            $('#closeModal').modal('show');
        });

        $('#closeForm').on('submit', function (e) {
            e.preventDefault();

            let financialId = $('#close_financial_id').val();
            let reason = $('#close_reason').val();

            $.ajax({
                url: '/financial-years/close-again', // Backend endpoint
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                    financial_id: financialId,
                    reason: reason,
                },
                success: function (response) {
                    toastr.success(response.message); // Display success message
                    $('#closeModal').modal('hide');
                    $('#financialYearsTable').DataTable().ajax.reload();
                    //location.reload(); // Optionally reload DataTable or update the row
                },
                error: function (xhr) {
                    // Clear any previous error messages
                    $('.error-text').text('');

                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        // Display validation errors
                        if (xhr.responseJSON.errors.reason) {
                            $('.reason_error').text(xhr.responseJSON.errors.reason[0]);
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        // Show general error message
                        toastr.error(xhr.responseJSON.message);
                    } else {
                        toastr.error('An error occurred while closing the financial year.');
                    }
                }
            });
        });

 



    });
</script>
