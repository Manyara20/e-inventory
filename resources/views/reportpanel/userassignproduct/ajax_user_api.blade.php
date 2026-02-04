<script>
    $(document).ready(function() {
        var table = $('#productsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('user.products.filter') }}",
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
                    d.search_query = $('#search_input').val(); // Add search input value 
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'category_name', name: 'categories.category_name', title: 'Category' },
                { data: 'make_name', name: 'makes.make_name', title: 'Manufacture' },
                { data: 'model', name: 'model', title: 'Model Name' },
                { data: 'serial_No', name: 'serial_No', title: 'Serial Number' },
                { data: 'KFS_number', name: 'KFS_number', title: 'KFS Number' },
                { data: 'assign_date', name: 'assign_date', title: 'Date Assigned' },
                { data: 'staff_name', name: 'staff_name', title: 'Staff Name' },
                { data: 'current_location', name: 'current_location', title: 'Location' },
                { 
                    data: 'condition_status', 
                    name: 'condition_status', 
                    title: 'Condition',
                    render: function(data) {
                        let conditionClasses = {
                            'Good': 'bg-success',
                            'Damaged': 'bg-primary',
                            'Lost': 'bg-warning',
                            'End Of Life': 'bg-warning',
                            'Under Repair': 'bg-danger',
                            'End of Support': 'bg-secondary'
                        };

                        let badgeClass = conditionClasses[data] || 'bg-info'; // Default color if not found
                        return `<span class="badge ${badgeClass}">${data}</span>`;
                    }
                },
            ],
            lengthMenu: [[5, 10, 50, 100, -1], [5, 10, 50, 100, "All"]],
            dom: 'Blfrtip',
            searching: false,
            buttons: [
                { extend: 'copy', className: 'btn btn-primary btn-sm' },
                { extend: 'csv', className: 'btn btn-success btn-sm' },
                { extend: 'excel', className: 'btn btn-info btn-sm' },
                { extend: 'pdf', className: 'btn btn-warning btn-sm' }
            ],
            order: [[6, 'asc']], // Default order by Date Assigned
            responsive: true
        });

        $('#filterButton').click(function() {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();

            if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
                toastr.error('Start date should not be greater than end date.');
                return false;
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
            $('#search_input').val(''); // Clear search input
            table.ajax.reload(); // Reload the table with default parameters
        });
    });
</script>