<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
{{-- <script src="https://code.jquery.com/jquery-3.3.1.js"></script> --}}
<script>
    $(document).ready(function() {
        $('#category_name').change(function() {
            var selectedCategoryId = $(this).val();
            if (selectedCategoryId !== '') {
                $.ajax({
                    url: '{{ route("getAdditionalFields") }}',
                    method: 'GET',
                    data: { category_id: selectedCategoryId },
                    success: function(response) {
                        console.log(response);  // Log the response for debugging
                        if (response.html) {
                            $('#additionalFieldsContainer').html(response.html);
                        } else if (response.error) {
                            toastr.error(response.error);
                            $('#additionalFieldsContainer').html('');  // Clear the container
                        } else {
                            $('#additionalFieldsContainer').html('');  // Clear the container if no HTML content
                            toastr.error('No additional fields found.');
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON?.error || 'An error occurred while fetching additional fields.';
                        toastr.error(errorMessage);
                        $('#additionalFieldsContainer').html('');  // Clear the container on error
                        console.error('Error:', error);
                    }
                });
            } else {
                $('#additionalFieldsContainer').html('');
            }
        });

        
        $('#product-form').submit(function(e) {
            e.preventDefault();
            
            var additionalFields = {};
            $('#additionalFieldsContainer').find('input, select').each(function() {
                var name = $(this).attr('name');
                var value = $(this).val();
                additionalFields[name] = value;
            });

            console.log('Additional Fields:', additionalFields); // Debug: Check additional fields

            $('<input>').attr({
                type: 'hidden',
                name: 'additional_fields',
                value: JSON.stringify(additionalFields)
            }).appendTo(this);

            this.submit(); // Submit the form after appending the hidden input
        });
    });
</script>


{{-- <script>
    $(document).ready(function() {
        $('#category_name').change(function() {
            var selectedCategoryId = $(this).val();
            if (selectedCategoryId !== '') {
                $.ajax({
                    url: '{{ route("getAdditionalFields") }}',
                    method: 'GET',
                    data: { category_id: selectedCategoryId },
                    success: function(response) {
                        console.log(response);  // Log the response for debugging
                        if (response.html) {
                            $('#additionalFieldsContainer').html(response.html);
                        } else if (response.error) {
                            toastr.error(response.error);
                            $('#additionalFieldsContainer').html('');  // Clear the container
                        } else {
                            $('#additionalFieldsContainer').html('');  // Clear the container if no HTML content
                            toastr.error('No additional fields found.');
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON?.error || 'An error occurred while fetching additional fields.';
                        toastr.error(errorMessage);
                        $('#additionalFieldsContainer').html('');  // Clear the container on error
                        console.error('Error:', error);
                    }
                });
            } else {
                $('#additionalFieldsContainer').html('');
            }
        });
    });
</script> --}}