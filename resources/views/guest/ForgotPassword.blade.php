@extends('layout/LoginLayout')

@section('title', 'Forgot Password')

@section('content')
<div class="card p-4 shadow-sm login-card">
    <div class="row text-start">
        <a href="{{ route('login') }}" class="text-decoration-none text-black mb-3 mb-md-0">
            < Return</a>
    </div>
    <div class="card-body p-0 p-sm-3">
        <h2 class="fw-bold mb-4">FORGOT YOUR PASSWORD?</h2>
        <div id="forgotpw-verifyEmail">
            <div class="row justify-content-center">
                <div id="forgotpw-guide" class="col">
                    <p class="fw-bold mb-1 text-start">Change your password in 3 steps:</p>
                    <p class="text-start mb-2">
                        1. Enter your email address below.<br />
                        2. A password reset link will be sent to your email. Please check your inbox, including the spam folder. <br />
                        3. Click the link in your email to reset your password.
                    </p>
                </div>
                <!-- Session Status -->
                <x-auth-session-status class="m-3" :status="session('status')" />
            </div>
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div id="forgotpw-email">
                    <div class="row justify-content-center mb-3">
                        <!-- media query: [input-group] smaller width on screens below 768px width -->
                        <div class="input-group">
                            <!-- css input field design according to mockup -->
                            <span class="input-group-text"><i class="bi bi-envelope-fill" style="color: #ffd403"></i></span>
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" placeholder="Email" name="email" :value="old('email')" required autofocus>
                                <label for="email">Email</label>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-3" />
                    </div>
                    <div class="row justify-content-center mb-3">
                        <button type="submit" class="btn btn-warning text-white">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endsection
</div>