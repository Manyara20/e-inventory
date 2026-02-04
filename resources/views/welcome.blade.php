@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="header py-7 py-lg-8" style="background: linear-gradient(135deg, #007bff, #28a745); min-height: 60vh; display: flex; align-items: center; color: #ffffff;">
        <div class="container">
            <div class="header-body text-center mb-7">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <!-- Title -->
                        <h1 class="display-4 font-weight-bold">{{ __('Welcome!') }}</h1>
                        
                        <!-- Subtitle -->
                        <p class="text-lead mt-3" style="font-size: 1.25rem;">
                            {{ __('Manage ICT Inventory System efficiently and effectively.') }}
                        </p>
                        
                        <!-- Call to Action Button -->
                        <a href="{{ route('home') }}" class="btn btn-light btn-lg mt-4 px-5" style="border-radius: 25px;">
                            {{ __('Get Started') }}
                        </a>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="row justify-content-center mt-6">
                    <div class="col-lg-4 col-md-6">
                        <div class="card shadow-sm border-0" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-boxes fa-3x text-primary mb-3"></i>
                                <h5 class="card-title font-weight-bold">{{ __('Track Inventory') }}</h5>
                                <p class="card-text text-muted">
                                    {{ __('Keep track of stock levels in real-time with our intuitive system.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt-4 mt-md-0">
                        <div class="card shadow-sm border-0" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                                <h5 class="card-title font-weight-bold">{{ __('Analyze Performance') }}</h5>
                                <p class="card-text text-muted">
                                    {{ __('Analyze data trends and inventory turnover with powerful reporting tools.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt-4 mt-lg-0">
                        <div class="card shadow-sm border-0" style="border-radius: 15px;">
                            <div class="card-body text-center">
                                <i class="fas fa-shipping-fast fa-3x text-warning mb-3"></i>
                                <h5 class="card-title font-weight-bold">{{ __('Streamline Orders') }}</h5>
                                <p class="card-text text-muted">
                                    {{ __('Streamline the issue process and reduce lead times with automated workflows.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
