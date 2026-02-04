  <!-- modal form start here-->
  <div class="modal fade edithierarchy" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Hierarchy</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                 <form action="<?= route('update.hierarchy.details') ?>" method="post" id="update-hierarchy-form">
                    @csrf
                    <input type="hidden" name="sid">
                    <div class="form-group">
                         <label for="">Directorate Name</label>
                         <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('directorate_name') }}" name="directorate_name" id="directorate_name" >
                            <option value="">-- Select Directorate --</option>
                            @foreach($directoratedata as $data)
                                @if (old('directorate_name') == $data->directorate_name)
                                        <option value="{{ $data->directorate_name }}" selected>{{$data->directorate_name }}</option>
                                @else
                                        <option value="{{ $data->directorate_name }}">{{$data->directorate_name }}</option>
                                @endif
                            @endforeach
                            
                        </select>
                        <span class="text-danger error-text directorate_name_error"></span>
                    </div>
                    <div class="form-group">
                        <label for="">Department Name</label>
                        <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('department_name') }}" name="department_name" id="department_name" >
                            <option value="">-- Select Department --</option>
                            @foreach($departmentdata as $dep)
                                @if (old('department_name') == $dep->department_name)
                                        <option value="{{ $dep->department_name }}" selected>{{$dep->department_name }}</option>
                                @else
                                        <option value="{{ $dep->department_name }}">{{$dep->department_name }}</option>
                                @endif
                            @endforeach
                            
                        </select>
                        <span class="text-danger error-text department_name_error"></span>
                    </div>
                    <div class="form-group">
                        <label for="">Section Name</label>
                        <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('section_name') }}" name="section_name" id="section_name" >
                            <option value="">-- Select Section --</option>
                            @foreach($sectiondata as $sect)
                                @if (old('section_name') == $sect->section_name)
                                        <option value="{{ $sect->section_name }}" selected>{{$sect->section_name }}</option>
                                @else
                                        <option value="{{ $sect->section_name }}">{{$sect->section_name }}</option>
                                @endif
                            @endforeach
                            
                        </select>
                        <span class="text-danger error-text section_name_error"></span>
                    </div>
                    <div class="form-group">
                        <label for="">Unit Name</label>
                        <select class="bootstrap-select form-control show-tick input-lg" value="{{ old('unit_name') }}" name="unit_name" id="unit_name" >
                            <option value="">-- Select Unit --</option>
                            @foreach($unitdata as $uni)
                                @if (old('unit_name') == $uni->unit_name)
                                        <option value="{{ $uni->unit_name }}" selected>{{$uni->unit_name }}</option>
                                @else
                                        <option value="{{ $uni->unit_name }}">{{$uni->unit_name }}</option>
                                @endif
                            @endforeach
                            
                        </select>
                        <span class="text-danger error-text unit_name_error"></span>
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