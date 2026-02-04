<script>
    function approverejected(productId) {
        $.ajax({
            url: '{{ route("rejected.approve") }}', // URL to your route
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: productId
            },
            success: function(response) {
                if (response.status == 'success') {
                    toastr.success(response.message);
                    // Optionally, refresh the table or update the row
                    location.reload(); // This reloads the page to show the updated data
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('An error occurred while processing your request.');
            }
        });
    }
</script>