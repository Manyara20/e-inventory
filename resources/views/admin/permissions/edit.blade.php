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
                                    <h5 class="card-category">Permission Panel</h5>
                                    <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="">
                                        <i class="fa-solid fa-plus"></i> {{ __('Edit Permission') }}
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
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif

                                </div>
                                <div class="col-sm-6 text-right">
                                    <i class="ni ni-air-baloon"></i>
                                    <a class="d-none d-sm-inline-block btn btn-success  shadow-sm btn-sm" href="{{ route('permissions.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                                </div>  
                                <hr>
                                <div class="container-fluid manage-projects">

                                    <div class="col-lg-12">
                                    
                                        <div class="card-body"> 
                                            {!! Form::model($permission, ['route' => ['permissions.update', $permission->id], 'method' => 'PUT']) !!}
                                                <div class="row align-items-end">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <strong>Name:</strong>
                                                            {!! Form::text('name', null, ['placeholder' => 'Name', 'class' => 'form-control']) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <strong>Permission Guard:</strong>
                                                            {!! Form::select('guard_name', ['web' => 'Web', 'api' => 'API'], null, ['placeholder' => 'Select Guard', 'class' => 'form-control']) !!}
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <button type="submit" class="d-none d-sm-inline-block btn btn-primary btn-outline-primary shadow-lg btn-md">Update Permission<i class="fas fa-save"></i></button>
                                                        </div>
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
