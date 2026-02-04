<div class="col-md-4 mb-3">
    <div class="form-group form-float">
            <p>
                <b>Product Category</b>
            </p>
        <div class="input-group input-group-sm">
            <div class="form-line">
                {{-- <select class="bootstrap-select form-control show-tick input-lg dynamic" name="category" id="category_name">
                    <option value="">-- Select Category --</option>
                    <option value="desktop">Desktop</option>
                    <option value="server">Server</option>
                    <option value="printer">Printer</option>
                </select> --}}
                <select class="bootstrap-select form-control show-tick input-lg dynamic  @error('category') is-invalid @enderror" value="{{ old('category') }}" name="category"  data-dependent="make_name" id="category_name" >
                    <option value="">-- Select Category --</option>
                    @foreach($categorydata as $data)
                        @if (old('category_name') == $data->category_name)
                                <option value="{{ $data->category_name }}" selected>{{$data->category_name }}</option>
                        @else
                                <option value="{{ $data->category_name }}">{{$data->category_name }}</option>
                        @endif
                    @endforeach
                    
                </select>
            </div>
        </div>
    </div>
    <small class="error">{{ $errors->first('category') }}</small>
</div>
<div class="col-md-4 mb-3">
    <div class="form-group form-float">
            <p>
                <b>Manufacture</b>
            </p>
        <div class="input-group input-group-sm">
            <div class="form-line">
                <select class="bootstrap-select form-control show-tick input-lg dynamic @error('manufacture') is-invalid @enderror" value="{{ old('manufacture') }}" name="manufacture"  data-dependent="model_name" id="make_name" >
                    @if(old("make_name")!='')
                        <option value=" {{ (old("manufacture"))}}" selected>{{ (old("manufacture")) }}</option>
                    @endif
                </select>
            </div>
        </div>
    </div>
    <small class="error">{{ $errors->first('manufacture') }}</small>
</div>
<div class="col-md-4 mb-3">
    <div class="form-group form-float">
            <p>
                <b>Model</b>
            </p>
        <div class="input-group input-group-sm">
            <div class="form-line">
                <select class="bootstrap-select form-control show-tick input-lg @error('model') is-invalid @enderror" value="{{ old('model') }}" name="model" id="model_name" >
                    @if(old("model")!='')
                        <option value=" {{ (old("model"))}}" selected>{{ (old("model")) }}</option>
                    @endif
                </select>
            </div>
        </div>
    </div>
    <small class="error">{{ $errors->first('model') }}</small>
</div>