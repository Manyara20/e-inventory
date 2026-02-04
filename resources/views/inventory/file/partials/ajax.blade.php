<script>
    $(document).ready(function () {
        $('#submit-document').click(function (e) {
            e.preventDefault();

            // Optional: change button state during submission
            let $btn = $(this);
            $btn.prop('disabled', true).text('Saving...');

            let formData = {
                _token: '{{ csrf_token() }}',
                document_title: $('#document_title').val(),
                document_type: $('#document_type').val(),
                reason: $('#reason').val(),
                destination: $('#destination').val(),
                return_date: $('#return_date').val(),
                remarks: $('#remarks').val()
            };

            $.ajax({
                url: "{{ route('document.generate', ['product_id' => $product->product_id]) }}",
                type: 'POST',
                data: formData,
                success: function (response) {
                    toastr.success('Document saved successfully!');
                    $('#generate-document-form')[0].reset(); // Reset form
                    $('.error').html(''); // Clear validation messages

                    // Reset button
                    $btn.prop('disabled', false).text('Submit Document');
                    // Refresh document section
                    $('#document-section').html(response.html);
                    location.reload();
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        $('.error').html('');
                        $.each(errors, function (key, value) {
                            $(`#${key}`)
                                .closest('.form-group')
                                .find('.error')
                                .text(value[0]);
                        });
                    } else if (xhr.status === 403 && xhr.responseJSON.error_type === 'restriction') {
                        toastr.warning(xhr.responseJSON.message);
                    } else {
                        toastr.error('Something went wrong. Try again.');
                    }

                    // Re-enable button even on error
                    $btn.prop('disabled', false).text('Submit Document');
                }
            });
        });
    });
</script>

