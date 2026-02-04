<!-- Modal for Closing Financial Year -->
<div class="modal fade" id="closeModal" tabindex="-1" aria-labelledby="closeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="closeForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="closeModalLabel">Close Financial Year</h5>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="financial_id" id="close_financial_id">
                    <div class="mb-3">
                        <label for="close_reason" class="form-label">Reason for Closing</label>
                        <textarea class="form-control @error('reason') is-invalid @enderror" id="close_reason" name="reason" rows="3"></textarea>
                        @error('reason')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <span class="text-danger error-text reason_error"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Close Financial Year</button>
                </div>
            </div>
        </form>
    </div>
</div>
