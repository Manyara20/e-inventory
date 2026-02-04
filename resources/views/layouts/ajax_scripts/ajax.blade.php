
<meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/datatable/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('vendor/js/toastr/toastr.min.css') }}">


<script src="{{ URL::asset('vendor/js/jquery/jquery-3.6.0.min.js') }}"></script>
<script src="{{ URL::asset('vendor/js/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ URL::asset('vendor/js/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL::asset('vendor/js/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('vendor/js/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('vendor/js/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('vendor/js/toastr/toastr.min.js') }}"></script>
<!-- Include TinyMCE -->
<script src="https://cdn.tiny.cloud/1/hpw4qi4rm3gw09d5fay4eto02r3w1wkpjnas6vwgdznz4k1h/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
 <!-- Include CKEditor -->
 <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>




<style>
    .card-invoice {
        border: 1px solid #ddd;
        padding: 20px;
    }
    .invoice-header h4, .invoice-header h5 {
        margin: 0;
    }
    .invoice-header h4 {
        padding-bottom: 10px;
    }
    .invoice-header h5 {
        padding-bottom: 10px;
    }
    .job-info {
        margin-top: 15px;
    }
    .job-info div {
        margin-bottom: 10px;
    }
    .table-bordered {
        border: 1px solid #ddd;
    }
    .table-bordered td {
        border: 1px solid #ddd;
    }
    .bg-danger { background-color: red; color: white; }
    .bg-warning { background-color: yellow; color: black; }
    .bg-success { background-color: green; color: white; }
</style>

<script type="text/javascript">
   $('#job-table').dataTable( {
       "aaSorting": [],
       "paging": true,
       "pageLength":5,
                    "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
   } );
</script>
<script type="text/javascript">
    $('#Published-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
 <script type="text/javascript">
    $('#Draft-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
  <script type="text/javascript">
    $('#Disabled-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
 <script type="text/javascript">
    $('#expired-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#dev-table').dataTable({
            "aaSorting": [],
            "paging": true,
            "pageLength": 5,
            "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        });
        $('#dev-table1').dataTable({
            "aaSorting": [],
            "paging": true,
            "pageLength": 5,
            "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        });

        $('#dev-table2').dataTable({
            "aaSorting": [],
            "paging": true,
            "pageLength": 5,
            "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        });

        $('#dev-table3').dataTable({
            "aaSorting": [],
            "paging": true,
            "pageLength": 5,
            "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        });
        $('#dev-table4').dataTable({
            "aaSorting": [],
            "paging": true,
            "pageLength": 5,
            "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        });
        $('#dev-table5').dataTable({
            "aaSorting": [],
            "paging": true,
            "pageLength": 5,
            "aLengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        });
    });
</script>