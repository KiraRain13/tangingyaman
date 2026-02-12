@extends('layout/AdminLayout')

@section('title', 'Profile')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Change Password</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <form method="post" action="{{ route('password.update') }}" id="update-password-form">
                @csrf
                @method('put')
                <div class="row">
                    <div class="col-lg-4"></div>
                    <div class="col-lg-4 col-sm-12">
                        <div class="row">
                            <div class="mb-3">
                                <label for="update_password_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="update_password_password" name="password" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}" required>
                                <i class="bi bi-eye-slash togglePassword" id="toggle1" style="margin-top: -30px;"></i>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3">
                                <label for="update_password_password_confirmation" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="update_password_password_confirmation" name="password_confirmation" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}" required>
                                <i class="bi bi-eye-slash togglePassword" id="toggle2" style="margin-top: -30px;"></i>
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4"></div>
                </div>
                <div class="row justify-content-center my-3">
                    <button type="button" class="btn btn-danger mx-2" id="cancel-btn" style="width: fit-content">Cancel</button>
                    <button type="submit" class="btn btn-approve" id="savePassword" style="width: fit-content">Save Changes</button>
                </div>
        </div>
        </form>
    </div>
</div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("update-password-form");

        const inputPatterns = {
            password: /^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}$/
        };

        const errorMessages = {
            password: "Password must be at least 8 characters long, include at least one uppercase letter, and one special character."
        };

        function showErrorMessage(inputField, message) {
            let errorId = inputField.id + "-error";
            let existingError = document.getElementById(errorId);

            if (!existingError) {
                let errorMessage = document.createElement("div");
                errorMessage.id = errorId;
                errorMessage.className = "error-message";
                errorMessage.style.color = "red";
                errorMessage.style.fontSize = "12px";
                errorMessage.style.marginTop = "5px";
                errorMessage.innerText = message;
                inputField.parentNode.appendChild(errorMessage);
            } else {
                existingError.innerText = message;
            }
        }

        function removeErrorMessage(inputField) {
            let errorId = inputField.id + "-error";
            let existingError = document.getElementById(errorId);
            if (existingError) existingError.remove();
        }

        function validateInput(inputField, patternKey) {
            if (!inputField) return true;
            let regex = inputPatterns[patternKey];
            let value = inputField.value.trim();

            if (!regex.test(value)) {
                showErrorMessage(inputField, errorMessages[patternKey]);
                return false;
            } else {
                removeErrorMessage(inputField);
                return true;
            }
        }

        function attachValidationListeners(form) {
            form.querySelectorAll("input").forEach(field => {
                field.addEventListener("input", function() {
                    if (inputPatterns[field.name]) {
                        validateInput(field, field.name);
                    }
                    formChanged = true;
                });

                field.addEventListener("change", function() {
                    formChanged = true;
                });
            });
        }

        function validateForm(form) {
            let valid = true;
            Object.keys(inputPatterns).forEach(patternKey => {
                const inputFields = form.querySelectorAll(`[name="${patternKey}"], [id="edit${patternKey.charAt(0).toUpperCase() + patternKey.slice(1)}"]`);
                inputFields.forEach(inputField => {
                    valid = validateInput(inputField, patternKey) && valid;
                });
            });
            return valid;
        }

        attachValidationListeners(form);

        document.getElementById("savePassword").addEventListener("click", function(e) {
            e.preventDefault();

            if (!validateForm(form)) {
                console.log("Form validation failed");
                return;
            }

            const newPassword = document.getElementById("update_password_password").value;
            const confirmNewPassword = document.getElementById("update_password_password_confirmation").value;

            if (newPassword === confirmNewPassword) {
                fetch("{{ route('check-new-password') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            password: newPassword
                        })
                    })
                    .then(response => response.json())
                    .then(data => data.newPassword)
                    .then(newPassword => {
                        if (newPassword) {
                            form.submit();
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: "The new password cannot be the same as the current password.",
                                icon: "error",
                                confirmButtonColor: "#DC3545"
                            });
                            return;
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                    });
            } else {
                Swal.fire({
                    title: "Error!",
                    text: "Passwords do not match.",
                    icon: "error",
                    confirmButtonColor: "#DC3545"
                });
            }
        });

        document.getElementById('cancel-btn').addEventListener('click', function(event) {
            event.preventDefault();

            Swal.fire({
                title: "Are you sure?",
                text: "You will need to confirm your password again if you exit. Do you want to leave this page?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, exit",
                cancelButtonText: "No, stay",
                confirmButtonColor: "#23943d",
                cancelButtonColor: "#DC3545",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('admin-profile') }}";
                }
            });
        });
    });


    document.querySelector('#toggle1').addEventListener('click', (e) => {
        const password = document.querySelector('#update_password_password');

        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        e.target.classList.toggle('bi-eye');
    });

    document.querySelector('#toggle2').addEventListener('click', (e) => {
        const password = document.querySelector('#update_password_password_confirmation');

        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        e.target.classList.toggle('bi-eye');
    });
</script>

@endsection