 <!--bootstarp file input css --->
 <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/4.4.7/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/4.4.7/js/fileinput.js" type="text/javascript"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/4.4.7/themes/fa/theme.js" type="text/javascript"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" type="text/javascript"></script>


 <script>
    $("#cv").fileinput({
        required: true,
        showCancel:false,
        showUpload: false,
        showRemove: true,
        showCaption: true,
        showPreview: true,
        showClose: false,
        autoOrientImage: true,
        showUploadedThumbs: false,
        uploadAsync: false,
        uploadUrlThumb: false,

        theme: 'fa',
        allowedFileExtensions: ['docx','pdf'],
        overwriteInitial: false,
        maxFileSize: 2048,
        maxFilesNum: 10,
        slugCallback: function (filename) {
            return filename.replace('(', '_').replace(']', '_');
        }
    });
 </script>

<script>
    $(document).ready(function() {
        // Upload CV
        $('#upload-cv-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                method: $(this).attr('method'),
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    alert(response.message);
                },
                error: function(response) {
                    alert('Failed to upload CV.');
                }
            });
        });

        // Update individual sections
        // ['bio', 'skills', 'experience', 'education'].forEach(section => {
        //     $(`#update-${section}-form`).on('submit', function(e) {
        //         e.preventDefault();
        //         $.ajax({
        //             url: $(this).attr('action'),
        //             method: $(this).attr('method'),
        //             data: $(this).serialize(),
        //             success: function(response) {
        //                 alert(response.message);
        //             },
        //             error: function(response) {
        //                 alert(`Failed to update ${section}.`);
        //             }
        //         });
        //     });
        // });
        //  // Update position sections
        // $('#update-position-form').on('submit', function(e) {
        //     e.preventDefault();
        //     $.ajax({
        //         url: $(this).attr('action'),
        //         method: $(this).attr('method'),
        //         data: $(this).serialize(),
        //         success: function(response) {
        //             alert(response.message);
        //         },
        //         error: function(response) {
        //             alert('Failed to update position.');
        //         }
        //     });
        // });

        // // Import from LinkedIn
        // $('#import-linkedin-form').on('submit', function(e) {
        //     e.preventDefault();
        //     $.ajax({
        //         url: $(this).attr('action'),
        //         method: $(this).attr('method'),
        //         data: JSON.stringify({ linkedin_data: $('textarea[name="linkedin_data"]').val() }),
        //         contentType: 'application/json',
        //         success: function(response) {
        //             alert(response.message);
        //         },
        //         error: function(response) {
        //             alert('Failed to import from LinkedIn.');
        //         }
        //     });
        // });
    });

</script>