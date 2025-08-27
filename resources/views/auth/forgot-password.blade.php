@extends('layouts.auth')

@section('content')
<div class="auth-container">
    <div class="row g-0 min-vh-100">
        <!-- Left Panel (Illustration) - Hidden on mobile -->
        <div class="col-lg-6 d-none d-lg-block">
            <div class="auth-illustration h-100 d-flex align-items-center justify-content-center bg-primary">
                <div class="text-center text-white p-5">
                    <h1 class="display-5 fw-bold mb-4">Arise family</h1>
                    <p class="lead">Efficiently manage member contributions and loans</p>
                    <img src="{{ asset('images/auth-illustration.svg') }}" alt="Illustration" class="img-fluid mt-4">
                </div>
            </div>
        </div>
        
        <!-- Right Panel (Form) -->
        <div class="col-lg-6 d-flex align-items-center">
            <div class="auth-form-container p-4 p-md-5 w-100">
                <div class="text-center mb-5">
                    {{-- Removed logo image and heading --}}
                </div>
                
                <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                    @csrf

                    <div class="mb-4 text-sm text-gray-600">
                        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <!-- Email Address -->
                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input id="email" type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" 
                                   placeholder="name@example.com" required autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Email Password Reset Link
                        </button>
                    </div>

                    <div class="text-center">
                        <p class="text-muted">Remember your password? 
                            <a href="{{ route('login') }}" class="text-primary">Login here</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
