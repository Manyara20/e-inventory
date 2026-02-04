<script>
    $(document).on('change', '.condition-select', function() {
        var productId = $(this).data('product-id');
        var newCondition = $(this).val();

        $.ajax({
            url: '/products/' + productId + '/update-condition',
            method: 'POST',
            data: {
                condition_status: newCondition,
                _token: $('meta[name="csrf-token"]').attr('content') // Ensure you include CSRF token
            },
            success: function(response) {
                if (response.success) {
                    // Optionally update the UI to reflect changes
                    alert('Product condition updated successfully!');
                    // Reload or update the relevant part of the UI here
                }
            },
            error: function(xhr) {
                // Handle errors here
                alert('Error updating product condition');
            }
        });
    });
</script>