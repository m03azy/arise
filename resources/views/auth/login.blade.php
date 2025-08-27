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
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" height="60">
                    <h2 class="mt-3">Member Login</h2>
                    <p class="text-muted">Enter your credentials to access your account</p>
                </div>
                
                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf
                    
                    <!-- Email Input -->
                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input id="email" type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" 
                                   placeholder="name@example.com" required autocomplete="email" autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <!-- Password Input -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <label for="password" class="form-label">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-primary small">Forgot password?</a>
                            @endif
                        </div>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input id="password" type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   name="password" placeholder="••••••••" required autocomplete="current-password">
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" 
                                   id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Login <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                    
                    <!-- Social Login (Optional) -->
                    <!-- <div class="text-center mb-4">
                        <p class="text-muted divider">or continue with</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-outline-primary rounded-circle">
                                <i class="fab fa-google"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary rounded-circle">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </div>
                    </div> -->
                    
                    <!-- Registration Link -->
                    <div class="text-center">
                        <p class="text-muted">Don't have an account? 
                            <a href="{{ route('register') }}" class="text-primary">Register here</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });
</script>
@endpush
@endsection