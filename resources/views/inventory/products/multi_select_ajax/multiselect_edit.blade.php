<script>
    $(document).ready(function() {
        // Fetch categories only if they aren't pre-loaded
        if ($('#category_name option').length <= 1) {
            fetchCategories();
        }

        // Fetch makes when category is selected
        $('#category_name').on('change', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                fetchMakes(categoryId);
            } else {
                $('#make_name').html('<option value="">--- Select Make ---</option>');
                $('#model_name').html('<option value="">--- Select Model ---</option>');
            }
        });

        // Fetch models when make is selected
        $('#make_name').on('change', function() {
            var makeId = $(this).val();
            if (makeId) {
                fetchModels(makeId);
            } else {
                $('#model_name').html('<option value="">--- Select Model ---</option>');
            }
        });

        // Function to fetch makes based on the selected category
        function fetchMakes(categoryId) {
            $.ajax({
                url: '/fetch-makes',  // Update this URL to your route that returns makes based on category
                type: 'GET',
                data: { category_id: categoryId },
                success: function(response) {
                    $('#make_name').html('<option value="">--- Select Make ---</option>');
                    $.each(response, function(key, make) {
                        // Adjust property names based on the actual response structure
                        $('#make_name').append('<option value="' + make.make_id + '">' + make.make_name + '</option>');
                    });
                    $('#model_name').html('<option value="">--- Select Model ---</option>');  // Reset model select box
                },
                error: function() {
                    alert('Error fetching makes.');
                }
            });
        }

        // Function to fetch models based on the selected make
        function fetchModels(makeId) {
            $.ajax({
                url: '/fetch-models',  // Update this URL to your route that returns models based on make
                type: 'GET',
                data: { make_id: makeId },
                success: function(response) {
                    $('#model_name').html('<option value="">--- Select Model ---</option>');
                    $.each(response, function(key, model) {
                        // Use model_id and model_name based on your server response
                        $('#model_name').append('<option value="' + model.model_name + '">' + model.model_name + '</option>');
                    });
                },
                error: function() {
                    alert('Error fetching models.');
                }
            });
        }

    });
</script>