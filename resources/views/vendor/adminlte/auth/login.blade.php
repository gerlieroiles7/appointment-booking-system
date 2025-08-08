@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('assets/css/auth-style.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
@stop

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )
@php( $password_reset_url = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? route($password_reset_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? url($password_reset_url) : '' )
@endif

@section('auth_header')
    <div class="text-center">
        <i class="fas fa-sign-in-alt mb-3" style="font-size: 2rem; color: rgba(255,255,255,0.9);"></i>
        <h3 class="mb-2">{{ __('adminlte::adminlte.login_message') }}</h3>
        <p class="mb-0" style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
            Welcome back to AppointEase
        </p>
    </div>
@stop

@section('auth_body')
    @if (count($errors) > 0)
    <div class="alert alert-dismissable alert-danger mt-3" style="border-radius: 12px; border: none; background: rgba(220, 53, 69, 0.1); color: #dc3545;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong><i class="fas fa-exclamation-triangle me-2"></i>Oops!</strong> There were some problems with your input.<br>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <form action="{{ $login_url }}" method="post" id="loginForm">
        @csrf

        {{-- Email field --}}
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <div class="input-group-text" style="border-radius: 12px 0 0 12px; border: 2px solid #e9ecef; border-right: none;">
                    <span class="fas fa-envelope" style="color: #667eea;"></span>
                </div>
            </div>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="{{ __('adminlte::adminlte.email') }}" autofocus
                   style="border-radius: 0 12px 12px 0; border-left: none;">
        </div>
        @error('email')
            <div class="invalid-feedback d-block mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>{{ $message }}</strong>
            </div>
        @enderror

        {{-- Password field --}}
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <div class="input-group-text" style="border-radius: 12px 0 0 12px; border: 2px solid #e9ecef; border-right: none;">
                    <span class="fas fa-lock" style="color: #667eea;"></span>
                </div>
            </div>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="{{ __('adminlte::adminlte.password') }}"
                   style="border-radius: 0 12px 12px 0; border-left: none;">
        </div>
        @error('password')
            <div class="invalid-feedback d-block mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>{{ $message }}</strong>
            </div>
        @enderror

        {{-- Login field --}}
        <div class="row mb-4">
            <div class="col-7">
                <div class="icheck-primary" title="{{ __('adminlte::adminlte.remember_me_hint') }}">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                    <label for="remember" style="color: #6c757d; font-size: 0.9rem;">
                        {{ __('adminlte::adminlte.remember_me') }}
                    </label>
                </div>
            </div>

            <div class="col-5">
                <button type=submit class="btn btn-primary btn-block" id="loginBtn">
                    <span class="fas fa-sign-in-alt me-2"></span>
                    {{ __('adminlte::adminlte.sign_in') }}
                </button>
            </div>
        </div>

    </form>
@stop

@section('auth_footer')
    <div class="text-center">
        {{-- Password reset link --}}
        @if($password_reset_url)
            <p class="mb-2">
                <a href="{{ $password_reset_url }}" style="color: #667eea; text-decoration: none; font-size: 0.9rem;">
                    <i class="fas fa-key me-1"></i>
                    {{ __('adminlte::adminlte.i_forgot_my_password') }}
                </a>
            </p>
        @endif

        {{-- Register link --}}
        @if($register_url)
            <p class="mb-2" style="color: #6c757d; font-size: 0.9rem;">
                Don't have an account?
            </p>
            <a href="{{ $register_url }}" class="btn btn-outline-primary btn-sm">
                <span class="fas fa-user-plus me-2"></span>
                {{ __('adminlte::adminlte.register_a_new_membership') }}
            </a>
        @endif
    </div>
@stop

@section('adminlte_js')
    <script>
        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const submitBtn = document.getElementById('loginBtn');
            
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="fas fa-spinner fa-spin me-2"></span>Signing In...';
            });
            
            // Add focus effects to inputs
            const inputs = form.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
@stop
