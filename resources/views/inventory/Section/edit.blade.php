<!-- Edit Section Modal -->
<div class="modal fade editsection" id="editSectionModal" tabindex="-1" aria-labelledby="editSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSectionModalLabel">Edit Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
            </div>

            <div class="modal-body">
                <form id="update-section-form" name="editForm" method="POST" action="{{ route('update.section.details') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="sid" id="edit_section_id">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_section_name" class="form-label">Section Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="section_name" id="edit_section_name" placeholder="Enter Section Name">
                                <span class="text-danger error-text section_name_error"></span>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            {{-- Future Fields --}}
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Update Section</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
