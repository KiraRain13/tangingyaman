@extends('layout/LoginLayout')

@section('title', 'Login')

@section('content')

<div class="card p-4 p-md-5 login-card shadow-lg">
    <div class="card-body p-0 p-sm-3">
        <!-- media query: [img] smaller width on screens below 768px width -->
        <div class="col d-flex align-items-center justify-content-center mb-2">
            <img class="me1" src="{{ URL::to('/') }}/images/icon.png" width="50" alt="Icon">
            <h5 class="tyf-title mb-0">TANGING YAMAN FOUNDATION INC.</h5>
        </div>
        <h1 class="fw-bold mb-4 text-nowrap">BAYANIHAN PORTAL</h1>
        <!-- Session Status -->
        <x-auth-session-status class="mb-2" id="inactive-error" :status="session('inactive')" />
        <x-auth-session-status class="mb-2" :status="session('status')" />
        <x-input-error :messages="$errors->get('email')" class="m-2" />
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="row pt-1 justify-content-center mb-3">
                <!-- media query: [input-group] smaller width on screens below 768px width -->
                <div class="input-group">
                    <!-- css input field design according to mockup -->
                    <span class="input-group-text"><i class="bi bi-envelope-fill login-icon" style="color: #ffd403"></i></span>
                    <div class="form-floating">
                        <input type="email" class="form-control input-login" id="email" placeholder="Email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" onkeydown="restrictSpaces(event)">
                        <label for="email" :value="__('Email')">Email</label>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mb-4">
                <!-- media query: [input-group] smaller width on screens below 768px width -->
                <div class="input-group">
                    <!-- css input field design according to mockup -->
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill login-icon" style="color: #ffd403"></i></span>
                    <div class="form-floating">
                        <input type="password" class="form-control input-login" id="password" placeholder="Password" name="password" required autocomplete="current-password">
                        <label for="password" :value="__('Password')">Password</label>
                        <i class="bi bi-eye-slash togglePassword"></i>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mb-3">
                <x-primary-button onclick="this.disabled = true; this.form.submit();">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
        <div class="row justify-content-center mb-1">
            <a href="{{ route('password.request') }}" class="text-decoration-none text-black fw-bold mb-3 hover-text mt-1">Forgot password?</a>
            <a href="{{ route('home') }}" class="text-decoration-none text-black hover-text">Return to Homepage</a>
        </div>
    </div>
</div>
<script>

    function restrictSpaces(event) {
        if (event.key === " ") {
            event.preventDefault();
            return false;
        }
    }

    const togglePassword = document.querySelector('.togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', (e) => {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        e.target.classList.toggle('bi-eye');
    });
</script>
@endsection