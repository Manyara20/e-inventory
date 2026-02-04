<!-- Modal Structure -->
<div class="modal fade" id="updateFinancialYearModal" tabindex="-1" aria-labelledby="updateFinancialYearModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateFinancialYearModalLabel">Update Financial Year</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Update Financial Year Form -->
                <form action="{{ route('financial-years.update', ':id') }}" method="post" id="updateFinancialYearForm" autocomplete="off">
                    @csrf
                    @method('POST')
                    <!-- Hidden field for the financial year ID -->
                    <input type="hidden" id="updateFinancialYearId" name="financial_id">

                    <div class="row">
                        <!-- Year Name Field -->
                        <div class="form-group row">
                            <div class="col-md-8">
                                <label for="year_name_update" class="col-form-label text-md-right">{{ __('Year Name') }}</label>
                                <input type="text" class="form-control @error('year_name') is-invalid @enderror" 
                                       name="year_name" id="year_name_update" 
                                       placeholder="e.g., 2024" value="{{ old('year_name') }}" required>
                                @error('year_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span class="text-danger error-text year_name_error"></span>
                            </div>
                        </div>

                        <!-- Start Date Field -->
                        <div class="form-group row">
                            <div class="col-md-10">
                                <label for="start_date_update" class="col-form-label text-md-right">{{ __('Start Date') }}</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                       name="start_date" id="start_date_update" 
                                       value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span class="text-danger error-text start_date_error"></span>
                            </div>
                        </div>

                        <!-- End Date Field -->
                        {{-- <div class="form-group row">
                            <label for="end_date_update" class="col-md-4 col-form-label text-md-right">{{ __('End Date') }}</label>
                            <div class="col-md-8">
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                       name="end_date" id="end_date_update" 
                                       value="{{ old('end_date') }}" required>
                                @error('end_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span class="text-danger error-text end_date_error"></span>
                            </div>
                        </div> --}}
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" form="updateFinancialYearForm" class="btn btn-primary">
                    Update Financial Year
                </button>
            </div>
        </div>
    </div>
</div>
