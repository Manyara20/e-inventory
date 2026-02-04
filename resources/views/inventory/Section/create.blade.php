<!-- Section Modal -->
<div class="modal fade" id="sectionpostmodal" tabindex="-1" aria-labelledby="sectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sectionModalLabel">Add Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
            </div>

            <div class="modal-body">
                <form id="add-section-form" name="postForm" method="POST" action="{{ route('add.section') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="section_id" id="section_id">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="section_name" class="form-label">Section Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="section_name" id="section_name" placeholder="Enter Section Name">
                                <span class="text-danger error-text section_name_error"></span>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            {{-- Future Fields --}}
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Save Section</button>
                        <a href="{{ url('/sect/in/dex') }}" class="btn btn-secondary">Close</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
