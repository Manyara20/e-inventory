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
                                        <i class="fa-solid fa-plus"></i> Edit New Management Users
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
                                    <a class="d-none d-sm-inline-block btn btn-success  shadow-sm btn-sm" href="{{ route('users.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                                </div>  
                                <hr>
                                <div class="container-fluid manage-projects">

                                    <div class="col-lg-12">
                                    
                                        <div class="card-body">
                                            {!! Form::model($user, ['method' => 'PATCH','route' => ['users.update', $user->id]]) !!}
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>First Name:</strong>
                                                            {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Last Name:</strong>
                                                            {!! Form::text('last_name', null, array('placeholder' => 'Last Name','class' => 'form-control')) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Employer Number:</strong>
                                                            {!! Form::text('employee_number', null, array('placeholder' => 'Employer Number','class' => 'form-control')) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Email:</strong>
                                                            {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control')) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Password:</strong>
                                                            {!! Form::password('password', array('placeholder' => 'Password','class' => 'form-control')) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Confirm Password:</strong>
                                                            {!! Form::password('confirm-password', array('placeholder' => 'Confirm Password','class' => 'form-control')) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <strong>Role:</strong>
                                                            {!! Form::select('roles[]', $roles,$userRole, array('class' => 'form-control','multiple')) !!}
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
@endsection
