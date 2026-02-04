<!-- edit-->
<div class="modal fade editadditionalField" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Additional Field</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('update.field.details') }}" method="post" id="update-additional-field-form" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="cid">
                    
                    <!-- Category Dropdown -->
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="category_id">
                            @foreach($datacat as $category)
                                <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger error-text category_id_error"></span>
                    </div>

                    <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label">
                        <span class="text-danger error-text label_error"></span>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select id="type" type="type" name="type" class="form-control">
                            <option value="">Select Type</option>
                            <option value="text">Text</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="radio">Radio</option>
                            <option value="number">Number</option>
                            <option value="date">Date</option>
                            <option value="time">Time</option>
                            <option value="month">Month</option>
                            <option value="year">Year</option>
                            <option value="select">Select</option>
                        </select>
                        {{-- <input type="text" class="form-control" name="type"> --}}
                        <span class="text-danger error-text type_error"></span>
                    </div>
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name">
                        <span class="text-danger error-text name_error"></span>
                    </div>
                    <div class="form-group">
                        <label>Placeholder</label>
                        <input type="text" class="form-control" name="placeholder">
                        <span class="text-danger error-text placeholder_error"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

