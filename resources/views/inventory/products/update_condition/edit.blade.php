<!-- Modal -->
<!-- Modal -->
<div class="modal fade" id="conditionModal" tabindex="-1" role="dialog" aria-labelledby="conditionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="conditionModalLabel">Update Condition Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="conditionForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="product_id">
                    <div class="form-group">
                        <label for="condition_status">Condition Status</label>
                        <select class="form-control" id="condition_status" name="condition_status" required>
                            <option value="">-- Select Condition --</option>
                            @foreach($statusdata as $stat)
                                <option value="{{ $stat->condition_name }}">{{ $stat->condition_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize the first DataTable with id #data-table if it hasn't been initialized yet
        if (!$.fn.dataTable.isDataTable('#data-table')) {
            var dataTable = $('#data-table').DataTable({
                processing: true,
                serverSide: true
                // Removed the AJAX section
            });
        }

        // Initialize the second DataTable with id #products-table if it hasn't been initialized yet
        if (!$.fn.dataTable.isDataTable('#products-table')) {
            var productsTable = $('#products-table').DataTable({
                processing: true,
                serverSide: true
                // Removed the AJAX section
            });
        }

        // Function to reload both DataTables and reload the page
        function reloadDataTables() {
            // Reload data-table without resetting pagination
            if ($.fn.dataTable.isDataTable('#data-table')) {
                dataTable.clear().draw(); // Clear existing data
                dataTable.rows.add(newDataForDataTable); // Add new data
                dataTable.draw(); // Redraw the table
            }

            // Reload products-table without resetting pagination
            if ($.fn.dataTable.isDataTable('#products-table')) {
                productsTable.clear().draw(); // Clear existing data
                productsTable.rows.add(newDataForProductsTable); // Add new data
                productsTable.draw(); // Redraw the table
            }

            // Reload the entire page
            location.reload(); // This will refresh the entire page
        }
        // var table = $('#data-table').DataTable();

        // // Function to reload DataTable
        // function reloadDataTable() {
        //     // Check if DataTable instance is properly initialized
        //     if (table) {
        //         table.ajax.reload(null, false); // Reload DataTable without resetting pagination
        //     } else {
        //         console.error('DataTable instance is not initialized.');
        //     }
        // }
        // Show modal with product data
        $(document).on('click', '.update-condition', function() {
            var productId = $(this).data('id');
            var currentCondition = $(this).data('condition');

            // Set values in the modal
            $('#product_id').val(productId);
            $('#condition_status').val(currentCondition);
            
            // Show the modal
            $('#conditionModal').modal('show');
        });

        // Handle form submission via AJAX
        $('#conditionForm').on('submit', function(event) {
            event.preventDefault();

            $.ajax({
                url: "{{ route('products.update_Condition') }}", // Route without product_id in URL
                //url: "{{ route('products.update_Condition') }}", // Corrected route without product ID in URL
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    $('#conditionModal').modal('hide');
                    toastr.success('Condition status updated successfully!');
                    //reloadDataTable(); // Call function to reload DataTable
                    //$('#data-table').DataTable().ajax.reload(null, false); // Reload data table without resetting pagination
                },
                error: function(response) {
                    toastr.error('Error updating condition status.');
                }
            });
        });
    });
</script>
