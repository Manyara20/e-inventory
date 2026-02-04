<!-- Edit Software Modal -->
<div class="modal fade editSoftware" tabindex="-1" aria-labelledby="editSoftwareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('software.update') }}" method="POST" id="editSoftwareForm">
                @csrf
                <input type="hidden" name="sid">

                <div class="modal-header">
                    <h5 class="modal-title" id="editSoftwareModalLabel">Edit Software Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Software Name</label>
                                <input type="text" class="form-control" name="software_name">
                                <span class="text-danger error-text software_name_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Version</label>
                                <input type="text" class="form-control" name="version">
                                <span class="text-danger error-text version_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">License Type</label>
                                <select class="form-control" name="license_type" id="edit_license_type">
                                    <option value="">Select License Type</option>
                                    <option value="perpetual">Perpetual License</option>
                                    <option value="subscription">Subscription License</option>
                                    <option value="user_based">User-Based License</option>
                                    <option value="device_based">Device-Based License</option>
                                    <option value="concurrent">Concurrent (Floating) License</option>
                                    <option value="enterprise">Enterprise License</option>
                                </select>
                                <span class="text-danger error-text license_type_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">License Key</label>
                                <input type="text" class="form-control" name="license_key">
                                <span class="text-danger error-text license_key_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Number of Licenses</label>
                                <input type="number" class="form-control" name="num_licenses">
                                <span class="text-danger error-text num_licenses_error"></span>
                            </div>

                            <div class="mb-3" id="edit_expiry_date_field">
                                <label class="form-label">Expiration Date</label>
                                <input type="date" class="form-control" name="expiry_date">
                                <span class="text-danger error-text expiry_date_error"></span>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="mb-3" id="edit_renewal_date_field">
                                <label class="form-label">Renewal Date</label>
                                <input type="date" class="form-control" name="renewal_date">
                                <span class="text-danger error-text renewal_date_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Vendor</label>
                                <select class="form-control" name="vendor">
                                    <option value="">-- Select Vendor --</option>
                                    @foreach($vendorsdata as $vendor)
                                        <option value="{{ $vendor->vendor_name }}">{{ $vendor->vendor_name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-text vendor_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Installation Date</label>
                                <input type="date" class="form-control" name="installation_date">
                                <span class="text-danger error-text installation_date_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-control" name="category">
                                    <option value="">-- Select Category --</option>
                                    @foreach($softwarecategoriesdata as $cat)
                                        <option value="{{ $cat->category_name }}">{{ $cat->category_name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-text category_error"></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Compliance Info</label>
                                <textarea class="form-control" name="compliance_info" rows="3"></textarea>
                                <span class="text-danger error-text compliance_info_error"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end p-3">
                    <button type="submit" class="btn btn-primary">Update Software</button>
                </div>
            </form>
        </div>
    </div>
</div>
