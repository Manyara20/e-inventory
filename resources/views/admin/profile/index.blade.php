@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Profile Panel</h5>
                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs shadow-sm btn-sm" href="{{ url('/home') }}">
                                <i class="fa-solid fa-arrow-left"></i> Back
                            </a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">
                            
                            <div class="col-lg-12">
                                <div class="card-body">
                                    <div class="card-header">{{ __('Profile') }}</div>

                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="profile-picture">
                                                <!-- Show user's avatar -->
                                                <img src="{{ $user->avatar_url ? Storage::url($user->avatar_url) : asset('storage/avatars/default.jpg') }}" 
                                                    alt="{{ __('User Avatar') }}" 
                                                    class="rounded-circle" 
                                                    style="width: 150px; height: 150px; object-fit: cover; border: 2px solid #007bff;">
                                            </div>
                                            <div class="ml-4">
                                                <h3>{{ $user->name }}</h3>
                                                <p>{{ $user->email }}</p>
                                                <span class="badge bg-primary">
                                                    {{ $roles->join(', ') }} <!-- Display user roles -->
                                                </span>
                                            </div>
                                        </div>
                    
                                        <hr>
                    
                                        <div>
                                            <h4>{{ __('Profile Details') }}</h4>
                                            <p><strong>{{ __('Name:') }}</strong> {{ $user->name }}</p>
                                            <p><strong>{{ __('Email:') }}</strong> {{ $user->email }}</p>
                                            <p><strong>{{ __('Joined:') }}</strong> {{ $user->created_at->format('M d, Y') }}</p>
                                            <!-- Add more user details here if needed -->
                                        </div>
                    
                                        <hr>
                    
                                        <div>
                                            <a href="{{ route('settings') }}" class="btn btn-primary">{{ __('Edit Profile') }}</a>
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
    @include('inventory.products.additionalfields.ajax_addtionalfield')
    @include('inventory.ajax.ajax')
    @include('inventory.products.multi_select_ajax.multiselect_ajax')
@endsection
