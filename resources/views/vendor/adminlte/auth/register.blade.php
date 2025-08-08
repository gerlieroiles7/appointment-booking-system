@extends('adminlte::auth.auth-page', ['auth_type' => 'register'])

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('assets/css/auth-style.css') }}">
@stop

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
@endif

@section('auth_header')
    <div class="text-center">
        <i class="fas fa-user-plus mb-3" style="font-size: 2rem; color: rgba(255,255,255,0.9);"></i>
        <h3 class="mb-2">{{ __('adminlte::adminlte.register_message') }}</h3>
        <p class="mb-0" style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
            Join AppointEase and start booking appointments with ease
        </p>
    </div>
@stop

@section('auth_body')
    <form action="{{ $register_url }}" method="post" id="registerForm">
        @csrf

        {{-- Name field --}}
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <div class="input-group-text" style="border-radius: 12px 0 0 12px; border: 2px solid #e9ecef; border-right: none;">
                    <span class="fas fa-user" style="color: #667eea;"></span>
                </div>
            </div>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="{{ __('adminlte::adminlte.full_name') }}" autofocus
                   style="border-radius: 0 12px 12px 0; border-left: none;">
        </div>
        @error('name')
            <div class="invalid-feedback d-block mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>{{ $message }}</strong>
            </div>
        @enderror

        {{-- Email field --}}
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <div class="input-group-text" style="border-radius: 12px 0 0 12px; border: 2px solid #e9ecef; border-right: none;">
                    <span class="fas fa-envelope" style="color: #667eea;"></span>
                </div>
            </div>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="{{ __('adminlte::adminlte.email') }}"
                   style="border-radius: 0 12px 12px 0; border-left: none;">
        </div>
        @error('email')
            <div class="invalid-feedback d-block mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>{{ $message }}</strong>
            </div>
        @enderror

        {{-- Phone field --}}
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <div class="input-group-text" style="border-radius: 12px 0 0 12px; border: 2px solid #e9ecef; border-right: none;">
                    <span class="fas fa-phone" style="color: #667eea;"></span>
                </div>
            </div>
            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone') }}" placeholder="Phone Number"
                    style="border-radius: 0 12px 12px 0; border-left: none;">
        </div>
        @error('phone')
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

        {{-- Confirm password field --}}
        <div class="input-group mb-4">
            <div class="input-group-prepend">
                <div class="input-group-text" style="border-radius: 12px 0 0 12px; border: 2px solid #e9ecef; border-right: none;">
                    <span class="fas fa-shield-alt" style="color: #667eea;"></span>
                </div>
            </div>
            <input type="password" name="password_confirmation"
                   class="form-control @error('password_confirmation') is-invalid @enderror"
                   placeholder="{{ __('adminlte::adminlte.retype_password') }}"
                   style="border-radius: 0 12px 12px 0; border-left: none;">
        </div>
        @error('password_confirmation')
            <div class="invalid-feedback d-block mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>{{ $message }}</strong>
            </div>
        @enderror

        {{-- Terms and Conditions --}}
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="terms" required>
            <label class="form-check-label" for="terms" style="font-size: 0.9rem; color: #6c757d;">
                I agree to the <a href="#" style="color: #667eea; text-decoration: none;">Terms of Service</a> and 
                <a href="#" style="color: #667eea; text-decoration: none;">Privacy Policy</a>
            </label>
        </div>

        {{-- Register button --}}
        <button type="submit" class="btn btn-primary btn-block" id="registerBtn">
            <span class="fas fa-user-plus me-2"></span>
            {{ __('adminlte::adminlte.register') }}
        </button>

    </form>
@stop

@section('auth_footer')
    <div class="text-center">
        <p class="mb-2" style="color: #6c757d; font-size: 0.9rem;">
            Already have an account?
        </p>
        <a href="{{ $login_url }}" class="btn btn-outline-primary btn-sm">
            <span class="fas fa-sign-in-alt me-2"></span>
            {{ __('adminlte::adminlte.i_already_have_a_membership') }}
        </a>
    </div>
@stop

@section('adminlte_js')
    <script>
        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const submitBtn = document.getElementById('registerBtn');
            
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="fas fa-spinner fa-spin me-2"></span>Creating Account...';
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
