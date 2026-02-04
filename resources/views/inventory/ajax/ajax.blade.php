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
<!-- Bootstrap Bundle (Includes Popper.js for modal support) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}");
    @endif

    @if(Session::has('error'))
        toastr.error("{{ Session::get('error') }}");
    @endif
</script>

<script type="text/javascript">
   $('#products-table').dataTable( {
       "aaSorting": [],
       "paging": true,
       "pageLength":5,
                    "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
   } );
</script>
<script type="text/javascript">
    $('#products-table1').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
 <script type="text/javascript">
    $('#products-table2').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
  <script type="text/javascript">
    $('#Assigned-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
<script type="text/javascript">
    $('#Approved-table1').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
 <script type="text/javascript">
    $('#Returned-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
<script type="text/javascript">
    $('#History-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>
<script type="text/javascript">
    $('#data-table').dataTable( {
        "aaSorting": [],
        "paging": true,
        "pageLength":5,
                     "aLengthMenu":[[5,10,25,50,-1],[5,10,25,50,"All"]],
    } );
 </script>