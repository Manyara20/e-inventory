<!-- Update Total Licenses Modal -->
<div class="modal fade" id="updateTotalLicensesModal" tabindex="-1" aria-labelledby="updateTotalLicensesLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="updateTotalLicensesForm" method="POST">
            @csrf
            <input type="hidden" name="software_products_id" id="updateTotalLicensesId">
            <div class="modal-content bg-white">
                <div class="modal-header">
                    <h5 class="modal-title">Update Total Licenses</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">Close</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mt-2">
                        <label for="total_licenses">New Total Licenses</label>
                        <input type="number" class="form-control" name="total_licenses" id="totalLicensesInput" required>
                        <span class="text-danger error-text total_licenses_error"></span>
                    </div>
                </div>
                <div class="modal-footer bg-white"> <!-- ✅ Now inside form -->
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>        
    </div>
</div>


