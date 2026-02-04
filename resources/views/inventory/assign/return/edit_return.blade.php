<!-- modal form start here-->
<div class="modal fade editreturn" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Request Return</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= route('update.return.details', ['product_id' => $dataproduct_id->product_id]) ?>" method="post" id="update-return-form">
                    @csrf  
                    <input type="hidden" name="sid">
                    <div class="form-group">
                        <label for="">Staff Name</label>
                        <input type="text" class="form-control" name="staff_name" placeholder="Enter Staff Name">
                        <span class="text-danger error-text staff_name_error"></span>
                    </div>
                    <div class="form-group">
                        <label for="">KFS Number</label>
                        <input type="text" class="form-control" name="KFS_number" placeholder="Enter KFS Number">
                        <span class="text-danger error-text KFS_number_error"></span>
                    </div>
                    <div class="form-group">
                        <label for="" class="col-lg-4 control-label">Return Reason</label>
                        <div class="col-lg-10">
                            <textarea name="return_reason" id="return_reason" class="form-control" cols="30" rows="10" placeholder="Enter Reason for Return"></textarea>
                            <span class="text-danger error-text return_reason_error"></span>
                        </div>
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
