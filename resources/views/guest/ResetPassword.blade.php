@extends('layout/LoginLayout')

@section('title', 'Reset Password')

@section('content')
<div class="card p-4 shadow-sm">
    <div class="row text-start">
        <a href="{{ route('login') }}" class="text-decoration-none text-black mb-3 mb-md-0">
            < Return</a>
    </div>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="card-body p-0 p-sm-3">
            <h2 class="fw-bold mb-4">ENTER NEW PASSWORD</h2>

            <div id="forgotpw-verifyEmail">
                <div id="forgotpw-resetPassword">
                    <x-input-error :messages="$errors->get('email')" class="mb-3" />
                    <div class="row justify-content-center mb-2">
                        <input class="form-control mb-2 forgotpw-input-short input-login"
                            type="email" id="email" name="email" placeholder="Email"
                            value="{{ request('email') }}" required autofocus autocomplete="username">
                    </div>

                    <div class="row justify-content-center mb-2">
                        <input class="form-control mb-2 forgotpw-input-short input-login"
                            type="password" id="password" name="password"
                            placeholder="New Password" required autocomplete="new-password"
                            onkeyup="checkPassword()">
                        <i class="bi bi-eye-slash togglePassword-reset p-0" id="toggle1"></i>
                        </input>
                        <div id="password-error" class="text-danger" style="font-size: 12px; margin-top: 5px; display: none;">
                            Password must be at least 6 characters long, contain 1 uppercase letter, and 1 special character.
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <input class="form-control mb-2 forgotpw-input-short input-login"
                            type="password" id="password_confirmation"
                            name="password_confirmation" placeholder="Re-enter new password"
                            required autocomplete="new-password">
                        <i class="bi bi-eye-slash togglePassword-reset p-0" id="toggle2"></i>
                        </input>
                        <x-input-error :messages="$errors->get('password')" class="m-2" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="m-2" />
                    </div>

                    @if (session('status') === 'old-password')
                    <div>
                        <p
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            x-init="setTimeout(() => show = false, 2000)"
                            class="text-danger m-0 p-0 mt-2">
                            {{ __('The new password cannot be the same as the current password.') }}
                        </p>
                    </div>
                    @endif

                    <div class="row justify-content-center mt-2 mb-3 mb-lg-0">
                        <button type="submit" class="btn btn-warning text-white">Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function checkPassword() {
        const password = document.getElementById('password').value;
        const errorDiv = document.getElementById('password-error');

        const pattern = /^(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{6,}$/;

        if (!pattern.test(password)) {
            errorDiv.style.display = 'block';
        } else {
            errorDiv.style.display = 'none';
        }
    }

    document.querySelector('#toggle1').addEventListener('click', (e) => {
        const password = document.querySelector('#password');

        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        e.target.classList.toggle('bi-eye');
    });

    document.querySelector('#toggle2').addEventListener('click', (e) => {
        const password = document.querySelector('#password_confirmation');

        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        e.target.classList.toggle('bi-eye');
    });
</script>
@endsection