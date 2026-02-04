1    <!-- modal form start here-->
<div class="modal fade editdepartment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Department</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                 <form action="<?= route('update.department.details') ?>" method="post" id="update-department-form">
                    @csrf
                     <input type="hidden" name="sid">
                     <div class="form-group">
                         <label for="">Department Name</label>
                         <input type="text" class="form-control" name="department_name" placeholder="Enter Department name">
                         <span class="text-danger error-text department_name_error"></span>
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