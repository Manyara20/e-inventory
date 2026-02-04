<div class="row">
    @if (!empty($additionalFields))
        @foreach ($additionalFields as $field)
            <div class="col-md-4 mb-3">
                <label for="{{ $field->name }}" class="col-form-label col-md-5">{{ $field->label }}</label>
                <div class="form-group d-flex align-items-center">  
                    <div class="col-md-6">
                        <input type="{{ $field->type }}" class="form-control" id="{{ $field->name }}" name="{{ $field->name }}" placeholder="{{ $field->placeholder }}">
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>




{{-- @if (!empty($additionalFields))
    @foreach ($additionalFields as $field)
        <div class="col-md-8 mb-6">
            <div class="form-group">
                <label for="{{ $field->name }}">{{ $field->label }}</label>
                <input type="{{ $field->type }}" class="form-control" id="{{ $field->name }}" name="{{ $field->name }}" placeholder="{{ $field->placeholder }}">
            </div>
        </div>
    @endforeach
@endif --}}

{{-- <div class="row">  //used for edit
    @if (is_array($additionalFieldsData) || is_object($additionalFieldsData))
        @foreach ($additionalFieldsData as $key => $value)
            @php
                // Remove 'additional_fields[' and ']' from the key to display a cleaner label
                $label = str_replace(['additional_fields[', ']'], '', $key);
            @endphp
            <div class="col-md-4 mb-3">
                <label for="additional_fields[{{ $label }}]" class="col-form-label col-md-5">{{ ucfirst($label) }}</label>
                <div class="form-group d-flex align-items-center">
                    <div class="col-md-6">
                        <input type="text" name="additional_fields[{{ $label }}]" id="additional_fields[{{ $label }}]" value="{{ $value }}" class="form-control">
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <p>No additional fields available.</p>
    @endif
</div> --}}
