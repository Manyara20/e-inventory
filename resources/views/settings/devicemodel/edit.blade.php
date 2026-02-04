<!-- modal form start here-->
<div class="modal fade editmodel" tabindex="-1" role="dialog" aria-labelledby="editModelLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModelLabel">Edit Model</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= route('update.model.details') ?>" method="post" id="update-model-form">
                    @csrf
                    <input type="hidden" name="cid">
                    <div class="form-group">
                        <label for="model_name">Model Name</label>
                        <input type="text" class="form-control" name="model_name" id="model_name" placeholder="Enter Model Name">
                        <span class="text-danger error-text model_name_error"></span>
                    </div>
                    <div class="form-group">
                        <label for="make_id">Make</label>
                        <select class="form-control" name="make_id" id="make_id">
                            <option value="">-- Select Make --</option> 
                            @foreach($datamake as $make)
                                @if (old('category_id') == $make->make_id)
                                    <option value="{{ $make->make_id }}">{{ $make->make_name }}</option>
                                @else
                                    <option value="{{ $make->make_id }}">{{ $make->make_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <span class="text-danger error-text make_id_error"></span>
                    </div>
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select class="form-control" name="category_id" id="category_id">
                            <option value="">-- Select Category --</option> 
                            @foreach($datacat as $category)
                                @if (old('category_id') == $category->category_id)
                                    <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                                @else
                                    <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <span class="text-danger error-text category_id_error"></span>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-block btn-success">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- modal form end here-->
