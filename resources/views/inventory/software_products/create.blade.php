<div class="modal fade" id="softwareModal" tabindex="-1" aria-labelledby="softwareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Make modal wider -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="softwareModalLabel">Add New Software Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('software.store') }}" method="post" id="softwareForm" autocomplete="off">
                    @csrf
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="software_name" class="form-label">Software Name</label>
                                <input type="text" class="form-control" id="software_name" name="software_name" value="{{ old('software_name') }}">
                                <span class="text-danger error-text software_name_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="version" class="form-label">Version</label>
                                <input type="text" class="form-control" id="version" name="version" value="{{ old('version') }}">
                                <span class="text-danger error-text version_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="license_type" class="form-label">License Type</label>
                                <select class="form-control" id="license_type" name="license_type">
                                    <option value="" disabled {{ old('license_type') ? '' : 'selected' }}>Select License Type</option>
                                    <option value="perpetual" {{ old('license_type') == 'perpetual' ? 'selected' : '' }}>Perpetual License</option>
                                    <option value="subscription" {{ old('license_type') == 'subscription' ? 'selected' : '' }}>Subscription License</option>
                                    <option value="user_based" {{ old('license_type') == 'user_based' ? 'selected' : '' }}>User-Based License</option>
                                    <option value="device_based" {{ old('license_type') == 'device_based' ? 'selected' : '' }}>Device-Based License</option>
                                    <option value="concurrent" {{ old('license_type') == 'concurrent' ? 'selected' : '' }}>Concurrent (Floating) License</option>
                                    <option value="enterprise" {{ old('license_type') == 'enterprise' ? 'selected' : '' }}>Enterprise License</option>                                
                                </select>
                                <span class="text-danger error-text license_type_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="license_key" class="form-label">License Key</label>
                                <input type="text" class="form-control" id="license_key" name="license_key" value="{{ old('license_key') }}">
                                <span class="text-danger error-text license_key_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="num_licenses" class="form-label">Number of Licenses</label>
                                <input type="number" class="form-control" id="num_licenses" name="num_licenses" value="{{ old('num_licenses') }}>
                                <span class="text-danger error-text num_licenses_error"></span>
                            </div>
                
                            <div class="mb-3" id="expiry_date_field">
                                <label for="expiry_date" class="form-label">Expiration Date</label>
                                <input type="date" class="form-control" id="expiry_date" name="expiry_date"  value="{{ old('expiry_date') }}">
                                <span class="text-danger error-text expiry_date_error"></span>
                            </div>
                        </div>
                
                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="mb-3" id="renewal_date_field">
                                <label for="renewal_date" class="form-label">Renewal Date</label>
                                <input type="date" class="form-control" id="renewal_date" name="renewal_date" value="{{ old('renewal_date') }}">
                                <span class="text-danger error-text renewal_date_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="vendor" class="form-label">Vendor</label>
                                <select class="bootstrap-select form-control  input-lg" name="vendor" id="vendor" value="{{ old('vendor') }}">
                                    <option value="">-- Select vendor --</option>
                                    @foreach($vendorsdata as $vendorsdata)
                                        @if (old('vendor') == $vendorsdata->vendor_name)
                                                <option value="{{ $vendorsdata->vendor_name }}" selected>{{$vendorsdata->vendor_name }}</option>
                                        @else
                                                <option value="{{ $vendorsdata->vendor_name }}">{{$vendorsdata->vendor_name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                {{-- <input type="text" class="form-control" id="vendor" name="vendor" value="{{ old('vendor') }}"> --}}
                                <span class="text-danger error-text vendor_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="installation_date" class="form-label">Installation Date</label>
                                <input type="date" class="form-control" id="installation_date" name="installation_date" value="{{ old('installation_date') }}">
                                <span class="text-danger error-text installation_date_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="bootstrap-select form-control  input-lg" name="category" id="category" value="{{ old('category') }}">
                                    <option value="">-- Select Category --</option>
                                    @foreach($softwarecategoriesdata as $datacategory)
                                        @if (old('category') == $datacategory->category_name)
                                                <option value="{{ $datacategory->category_name }}" selected>{{$datacategory->category_name }}</option>
                                        @else
                                                <option value="{{ $datacategory->category_name }}">{{$datacategory->category_name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                {{-- <input type="text" class="form-control" id="category" name="category" value="{{ old('category') }}"> --}}
                                <span class="text-danger error-text category_error"></span>
                            </div>
                
                            <div class="mb-3">
                                <label for="compliance_info" class="form-label">Compliance Info</label>
                                <textarea class="form-control" id="compliance_info" name="compliance_info" rows="3">{{ old('compliance_info') }}</textarea>
                                <span class="text-danger error-text compliance_info_error"></span>
                            </div>
                        </div>
                    </div>
                
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Save Software</button>
                    </div>
                </form>                
            </div>
        </div>
    </div>
</div>
