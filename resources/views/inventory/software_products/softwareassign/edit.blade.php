<!-- Edit Software Assignment Modal -->
<div class="modal fade" id="editSoftwareAssignmentModal" tabindex="-1" aria-labelledby="editSoftwareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSoftwareModalLabel">Edit Software Assignment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('assign.software.update') }}" method="POST" id="editSoftwareAssignmentForm">
                    @csrf
                    <input type="hidden" name="assign_softwareproduct_id" id="edit_assign_softwareproduct_id">

                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_software_products_id" class="form-label">Select Software <span class="text-danger">*</span></label>
                                <select class="form-control" name="software_products_id" id="edit_software_products_id">
                                    <option value="" disabled selected>-- Select Software --</option>
                                    @foreach($softwareProducts as $software)
                                        <option value="{{ $software->software_products_id }}">{{ $software->software_name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-text software_products_id_error"></span>
                            </div>

                            <div class="mb-3">
                                <label for="edit_product_id" class="form-label">Assign to Product (optional)</label>
                                <select class="form-control" name="product_id" id="edit_product_id">
                                    <option value="">Standalone Software (e.g., Zoom)</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->product_id }}">{{ $product->model }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-text product_id_error"></span>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_assigned_date" class="form-label">Assigned Date</label>
                                <input type="date" class="form-control" name="assigned_date" id="edit_assigned_date">
                                <span class="text-danger error-text assigned_date_error"></span>
                            </div>

                            <div class="mb-3">
                                <label for="edit_remarks" class="form-label">Remarks</label>
                                <textarea class="form-control" name="remarks" id="edit_remarks" rows="3"></textarea>
                                <span class="text-danger error-text remarks_error"></span>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Update Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
