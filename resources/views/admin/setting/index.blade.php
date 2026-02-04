@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-chart text-bg-primary">
                <div class="card-header ">
                    <div class="row">
                        <div class="col-sm-6 text-left">
                            <h5 class="card-category">Setting Panel</h5>

                        </div>
                        <div class="col-sm-6 text-right">
                            <i class="ni ni-air-baloon"></i>
                            <a class="d-none d-sm-inline-block btn btn-success btn-xs  shadow-sm btn-sm" href="{{ url('/home') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                        </div>
                        <hr>
                        <div class="container-fluid manage-projects">
                            
                            <div class="col-lg-12">
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                               
                                <div class="card-body">
                                    <div class="card-header">{{ __('User Settings') }}</div>
                                    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
                                        @csrf
                
                                        <!-- Name -->
                                        <div class="form-group">
                                            <label for="name">{{ __('Name') }}</label>
                                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" autofocus>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                
                                        <!-- Email -->
                                        <div class="form-group">
                                            <label for="email">{{ __('Email') }}</label>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                
                                        <!-- Password -->
                                        <div class="form-group">
                                            <label for="password">{{ __('Password') }}</label>
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="new-password">
                                            <small class="form-text text-muted">{{ __('Leave blank if you do not wish to change your password.') }}</small>
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                
                                        <!-- Confirm Password -->
                                        <div class="form-group">
                                            <label for="password-confirm">{{ __('Confirm Password') }}</label>
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" autocomplete="new-password">
                                        </div>



                                        <!-- Avatar Upload -->
                                        <div class="form-group">
                                            <label for="avatar">{{ __('Profile Picture') }}</label>
                                            
                                            <div class="custom-file">
                                                <input id="avatar" type="file" class="custom-file-input @error('avatar') is-invalid @enderror" name="avatar" onchange="previewAvatar(event)">
                                                <label class="custom-file-label" for="avatar">{{ __('Choose file') }}</label>
                                                @error('avatar')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            
                                            <!-- Preview uploaded avatar before submission -->
                                            <div class="mt-2">
                                                <!-- Placeholder for a default image if the avatar is not set -->
                                                <img src="{{ route('user.photo.preview', $user->id) }}" alt="{{ __('User Avatar') }}" class="rounded-circle" style="width: 100px; height: 100px;">
                                                <!-- User's avatar -->
                                                <img id="avatarPreview" 
                                                    src="{{ $user->avatar_url ? route('user.avatar', $user->id) : asset('storage/avatars/default.png') }}" 
                                                    class="rounded-circle" 
                                                    style="width: 100px; height: 100px; display: {{ $user->avatar_url ? 'block' : 'none' }};" 
                                                    alt="{{ __('User Avatar') }}">
                                            </div>
                                            
                                            <!-- Option to remove current avatar -->
                                            @if ($user->avatar_url)
                                                <div class="form-group mt-2">
                                                    <label>
                                                        <input type="checkbox" name="remove_avatar"> {{ __('Remove current avatar') }}
                                                    </label>
                                                </div>
                                            @endif
                                        </div>


                                        
                                        <div class="form-group mb-0">
                                            <button type="submit" class="btn btn-primary">
                                                {{ __('Update Settings') }}
                                            </button>
                                        </div>
                                    </form>
                                    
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
    <script>
        function previewAvatar(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('avatarPreview');
        
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block'; // Show the image
                };
                reader.readAsDataURL(file);
            } else {
                preview.src = ''; // Reset the src if no file is selected
                preview.style.display = 'none'; // Hide the image
            }
        }
        </script>
        
        
    
@endsection
