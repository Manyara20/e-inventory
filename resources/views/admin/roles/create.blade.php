@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-chart text-bg-primary">
                        <div class="card-header ">
                            <div class="row">
                                <div class="col-sm-6 text-left">
                                    <h5 class="card-category">Users Panel</h5>
                                    <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                        <i class="fa-solid fa-plus"></i> Create New Role
                                    </a>
                                    @include('sweetalert::alert')
                                    @php
                                        use Carbon\Carbon;
                                    @endphp
                                    @if (count($errors) > 0)
                                        <div class="alert alert-danger">
                                            <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                            <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                </div>
                                <div class="col-sm-6 text-right">
                                    <i class="ni ni-air-baloon"></i>
                                    <a class="d-none d-sm-inline-block btn btn-success  shadow-sm btn-sm" href="{{ route('roles.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                                </div>  
                                <hr>
                                <div class="container-fluid manage-projects">

                                    <div class="col-lg-12">
                                    
                                        <div class="card-body">
                                            {!! Form::open(array('route' => 'roles.store','method'=>'POST')) !!}
                                                <div class="row">
                                                    <div class="col-xs-3 col-sm-3 col-md-3">
                                                        <div class="form-group">
                                                            <strong>Name:</strong>
                                                            {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                            <strong>Permission:</strong>
                                                            {{-- <br>
                                                            <button type="button" id="select-all" class="btn btn-secondary mb-2">Select All</button>
                                                            <button type="button" id="unselect-all" class="btn btn-secondary mb-2">Unselect All</button> --}}
                                                            <br>

                                                            @foreach($permission as $value)
                                                                <label>{{ Form::checkbox('permission[]', $value->id, false, array('class' => 'name')) }}
                                                                    {{ $value->name }}</label>
                                                                <br/>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                </div>
                                            {!! Form::close() !!}   
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.ajax_scripts.ajax')
    @include('layouts.ajax_scripts.animation')
    <!-- Ensure jQuery is included -->

    
    {{-- <script>
        $(document).ready(function() {
            $('#select-all').on('click', function() {
                $.ajax({
                    url: "{{ route('permissions.select-all') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        console.log('Response from select-all:', response);

                        if (response.permissions && Array.isArray(response.permissions)) {
                            $('.permission-checkbox').each(function() {
                                var permissionId = $(this).val();
                                if (response.permissions.includes(permissionId.toString())) {
                                    $(this).prop('checked', true);
                                } else {
                                    $(this).prop('checked', false);
                                }
                            });
                        } else {
                            console.error('Invalid or empty response from server');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error in select-all AJAX:', error);
                    }
                });
            });

            // Handle Unselect All
            $('#unselect-all').on('click', function() {
                $('.permission-checkbox').prop('checked', false);
            });
        });

    </script> --}}
    
@endsection
