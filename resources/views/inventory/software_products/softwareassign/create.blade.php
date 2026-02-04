<!-- Assign Software Modal -->
<div class="modal fade" id="productSoftwareAssignmentModal" tabindex="-1" aria-labelledby="assignSoftwareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignSoftwareModalLabel">Assign Software to Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('assign.software.store') }}" method="POST" id="productSoftwareAssignmentForm">
                    @csrf
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="software_products_id" class="form-label">Select Software <span class="text-danger">*</span></label>
                                <select class="form-control" name="software_products_id" id="software_products_id">
                                    <option value="" disabled selected>-- Select Software --</option>
                                    @foreach($softwareProducts as $software)
                                        <option value="{{ $software->software_products_id }}">{{ $software->software_name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-text software_products_id_error"></span>
                            </div>

                            <div class="mb-3">
                                <label for="product_id" class="form-label">Assign to Product (optional)</label>
                                <select class="form-control" name="product_id" id="product_id">
                                    <option value="">Standalone Software (e.g., Zoom)</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->product_id }}">{{ $product->model }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-text product_id_error"></span>
                            </div>

                            {{-- <div class="mb-3">
                                <label for="product_serial_no" class="form-label">Product Serial No (optional)</label>
                                <input type="text" class="form-control" name="product_serial_no" id="product_serial_no">
                            </div> --}}
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            {{-- <div class="mb-3">
                                <label for="license_key" class="form-label">License Key (optional)</label>
                                <input type="text" class="form-control" name="license_key" id="license_key">
                            </div> --}}

                            {{-- <div class="mb-3">
                                <label for="assigned_by" class="form-label">Assigned By</label>
                                <input type="text" class="form-control" name="assigned_by" id="assigned_by">
                            </div> --}}

                            <div class="mb-3">
                                <label for="assigned_date" class="form-label">Assigned Date</label>
                                <input type="date" class="form-control" name="assigned_date" id="assigned_date">
                                <span class="text-danger error-text assigned_date_error"></span>
                            </div>

                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea class="form-control" name="remarks" id="remarks" rows="3"></textarea>
                                <span class="text-danger error-text remarks_error"></span>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Assign Software</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
