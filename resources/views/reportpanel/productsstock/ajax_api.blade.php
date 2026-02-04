<script>
    $(document).ready(function() {
        var table = $('#productsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('products.filter') }}",
                type: 'POST',
                data: function(d) {
                    d._token = '{{ csrf_token() }}';
                    d.category_id = $('#category_name').val();
                    d.make_id = $('#make_name').val();
                    d.model_id = $('#model_name').val(); 
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.date_posted = $('#date_posted').val();
                    d.condition_status = $('#condition_status').val();
                    d.availability = $('#availability').val(); 
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'category_name', name: 'categories.category_name', title: 'Category' },
                { data: 'make_name', name: 'makes.make_name', title: 'Make' },
                { data: 'model', name: 'model', title: 'Item Name' }, // Ensure this matches the correct column name
                //{ data: 'condition_status', name: 'condition_status' },
                { data: 'serial_No', name: 'serial_No', title: 'Serial' },
                { data: 'price', name: 'price', title: 'Buying Price' },
                { data: 'purchase_date', name: 'purchase_date' },
                { data: 'Supplier_name', name: 'Supplier_name', title: 'Supplier' },
                { 
                    data: 'condition_status', 
                    name: 'condition_status', 
                    render: function(data, type, row) {
                        switch(data) {
                            case 'Good':
                                return '<span class="badge bg-success">Good Condition</span>';
                            case 'Damaged':
                                return '<span class="badge bg-primary">Damaged</span>';
                            case 'Lost':
                                return '<span class="badge bg-warning">Lost Item</span>';
                            case 'End Of Life':
                                return '<span class="badge bg-warning">End of Life</span>';
                            case 'Under Repair':
                                return '<span class="badge bg-info">Under Repair</span>';
                            case 'End of Support':
                                return '<span class="badge bg-danger">End of Support</span>';
                            default:
                                return data; // Return the original data if it doesn't match any case
                        }
                    }
                },
            ],
            lengthMenu: [[5, 10, 50, 100, -1], [5, 10, 50, 100, "All"]],
            dom: 'Blfrtip',
            buttons: [
                {
                    extend: 'copy',
                    className: 'btn btn-primary btn-sm'
                },
                {
                    extend: 'csv',
                    className: 'btn btn-success btn-sm'
                },
                {
                    extend: 'excel',
                    className: 'btn btn-info btn-sm'
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-warning btn-sm'
                }//,
                // {
                //     extend: 'print',
                //     className: 'btn btn-danger btn-sm'
                // }
            ],
            order: [[1, 'asc']],
            responsive: true
        });

        $('#filterButton').click(function() {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();

            if (startDate && endDate) {
                if (new Date(startDate) > new Date(endDate)) {
                    toastr.error('Start date should not be greater than end date.');
                    return false; // Prevents the table from reloading
                }
            }

            table.ajax.reload();
        });
        $('#resetButton').click(function() {
            $('#filterForm')[0].reset(); // Reset the form fields
            $('#category_name').val('').trigger('change'); // Reset Select2 or other select plugins if used
            $('#make_name').val('').trigger('change');
            $('#model_name').val('').trigger('change');
            $('#condition_status').val('').trigger('change');
            $('#availability').val('').trigger('change');
            table.ajax.reload(); // Reload the table with default parameters
        });
    });
</script>