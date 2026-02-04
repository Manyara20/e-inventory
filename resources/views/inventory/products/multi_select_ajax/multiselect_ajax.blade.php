<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).ready(function() {
        // Fetch and populate categories
        fetchCategories();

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
    });

    function fetchCategories() {
        fetch('/api/categories')
            .then(response => response.json())
            .then(data => {
                const categorySelect = $('#category_name');
                categorySelect.html('<option value="">--- Select Category ---</option>');
                data.forEach(category => {
                    const option = new Option(category.category_name, category.category_id);
                    categorySelect.append(option);
                });
            })
            .catch(error => console.error('Error fetching categories:', error));
    }

    function fetchMakes(categoryId) {
        fetch(`/api/makes?category_id=${categoryId}`)
            .then(response => response.json())
            .then(data => {
                const makeSelect = $('#make_name');
                makeSelect.html('<option value="">--- Select Make ---</option>');
                data.forEach(make => {
                    const option = new Option(make.make_name, make.make_id); // Use make_name and make_id
                    makeSelect.append(option);
                });
                $('#model_name').html('<option value="">--- Select Model ---</option>');
            })
            .catch(error => console.error('Error fetching makes:', error));
    }

    // function fetchMakes(categoryId) {
    //     fetch(`/api/makes?category_id=${categoryId}`)
    //         .then(response => response.json())
    //         .then(data => {
    //             const makeSelect = $('#make_name');
    //             makeSelect.html('<option value="">--- Select Make ---</option>');
    //             data.forEach(make => {
    //                 const option = new Option(make, make); // Assuming make is a simple value (make_id)
    //                 makeSelect.append(option);
    //             });
    //             $('#model_name').html('<option value="">--- Select Model ---</option>');
    //         })
    //         .catch(error => console.error('Error fetching makes:', error));
    // }

    function fetchModels(makeId) {
        fetch(`/api/models?make_id=${makeId}`)
            .then(response => response.json())
            .then(data => {
                const modelSelect = $('#model_name');
                modelSelect.html('<option value="">--- Select Model ---</option>');
                data.forEach(model => {
                    const option = new Option(model.model_name, model.model_name);
                    modelSelect.append(option);
                });
            })
            .catch(error => console.error('Error fetching models:', error));
    }

</script>


