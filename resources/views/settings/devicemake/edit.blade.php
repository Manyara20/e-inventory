    <!-- modal form start here-->
    <div class="modal fade editmake" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Make</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                     <form action="<?= route('update.make.details') ?>" method="post" id="update-make-form">
                        @csrf
                         <input type="hidden" name="cid">
                        <div class="form-group">
                            <label for="">Make Name</label>
                            <input type="text" class="form-control" name="make_name" placeholder="Enter Make name">
                            <span class="text-danger error-text make_name_error"></span>
                        </div>
                         <div class="form-group">
                             <button type="submit" class="btn btn-block btn-success">Save Changes</button>
                         </div>
                     </form>

                </div>
            </div>
        </div>
    </div>
    <!-- modal form end here-->