    <!-- Reject Transfer Modal -->
    <div class="modal fade" id="rejectTransferModal" tabindex="-1" aria-labelledby="rejectTransferModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectTransferModalLabel">Reject Transfer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="rejectTransferForm">
                        @csrf
                        <input type="hidden" name="product_id" id="reject_product_id">
                        <div class="mb-3">
                            <label for="reject_reason" class="form-label">Reason for Rejection</label>
                            <textarea class="form-control" id="reject_reason" name="reject_reason" rows="3" required placeholder="Enter Reason Here"></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger">Reject Transfer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>