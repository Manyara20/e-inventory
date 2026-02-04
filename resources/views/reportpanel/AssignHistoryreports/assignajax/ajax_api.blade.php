<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css" rel="stylesheet">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.2.2/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#assign-history-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('api.assign-history') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'product_name', name: 'product_name' },
                { data: 'staff_name', name: 'staff_name' },
                { 
                    data: 'assign_date', 
                    name: 'assign_date',
                    render: function(data, type, row) {
                        // Create a Date object from the data
                        var date = new Date(data);
                        
                        // Format the date to get the month name
                        var options = { year: 'numeric', month: 'long', day: 'numeric' };
                        return date.toLocaleDateString('en-US', options);
                    }
                },
                { data: 'KFS_number', name: 'KFS_number' },
                { data: 'Serial', name: 'Serial' },
                { data: 'conservancy', name: 'conservancy' },
                { data: 'county', name: 'county' },
                { data: 'directorate_name', name: 'directorate_name' },
                { 
                    data: 'department_name', 
                    name: 'department_name',
                    render: function(data, type, row) {
                        return data ? data : '<span class="badge bg-success">Doesn\'t have department</span>';
                    }
                },
                { 
                    data: 'section_name', 
                    name: 'section_name',
                    render: function(data, type, row) {
                        return data ? data : '<span class="badge bg-warning">Doesn\'t have section</span>';
                    }
                },
                { 
                    data: 'unit_name', 
                    name: 'unit_name',
                    render: function(data, type, row) {
                        return data ? data : '<span class="badge bg-danger">Doesn\'t have unit</span>';
                    }
                },
                { data: 'action', name: 'action', orderable: false, searchable: false },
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
            responsive: true
        });
    });
</script>