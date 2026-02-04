<div class="modal fade" id="reopenModal" tabindex="-1" aria-labelledby="reopenModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="reopenForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="reopenModalLabel">Reopen Financial Year</h5>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="reopen_financial_id" name="financial_id">
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Reopening</label>
                        <textarea id="reason" name="reason" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="current_active" class="form-label">Currently Active Financial Year</label>
                        <select id="current_active" name="current_active" class="form-select">
                            <!-- Active financial years will be populated dynamically -->
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Reopen</button>
                </div>
            </form>
        </div>
    </div>
</div>
