@extends('layout/AdminLayout')

@section('title', 'Partners Profile')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<!-- partners profile (admin)-->

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Partners Profile</h3>
            <button class="btn btn-yellow" id="createPartnerAcc" type="button" data-bs-toggle="modal" data-bs-target="#createPartnerModal">
                Add Partner
            </button>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="partnersProfile" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th id="partner-id">ID</th>
                            <th>Email</th>
                            <th>Organization Name</th>
                            <th>Area</th>
                            <th>Coordinator</th>
                            <th>Partner Category</th>
                            <th>Account Created At</th>
                            <th id="partner-status">Status</th>
                            <th id="action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($partners as $partner)
                        <tr>
                            <td id="partner-id">{{ $partner->user->userID }}</td>
                            <td>{{ $partner->user->email }}</td>
                            <td>{{ $partner->partnerName }}</td>
                            <td>{{ $partner->userArea }}</td>
                            <td>{{ $partner->handlerName }}</td>
                            <td>{{ $partner->partnerCategory }}</td>
                            <td>{{ \Carbon\Carbon::parse($partner->created_at)->format('F j, Y') }}</td>
                            <td id="partner-status">{{ $partner->user->status }}</td>
                            <td id="action">
                                <a href="{{ route('admin-edit-partner-acc', $partner->user->userID) }}" class="p-0 text-decoration-none">
                                    <button class="btn custom-btn p-1" id="editPartnerProfile" type="button">
                                        <i class="fa-solid fa-user-pen" style="color: #ffffff;"></i>
                                    </button>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- create partner acc modal-->
<div class="modal fade" id="createPartnerModal" tabindex="-1" aria-labelledby="createPartnerModalLabel" data-bs-keyboard="false" aria-hidden="false" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 40%; max-height: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="createPartnerModalLabel">Create Partner Account</h2>
            </div>
            <div class="modal-body">
                <form id="createPartnerAccForm" method="post" action="{{ route('admin-store-partner') }}">
                    @csrf
                    <div class="row mb-2 align-items-center">
                        <div class="col-4">
                            <label for="email" class="form-label"><strong>Email:</strong></label>
                        </div>
                        <div class="col-8">
                            <input type="email" class="form-control form-control-sm" id="email" placeholder="Enter partner email" name="email" pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}" maxlength="254" required>
                        </div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <div class="col-4">
                            <label for="partnerName" class="form-label"><strong>Organization Name:</strong></label>
                        </div>
                        <div class="col-8">
                            <input type="text" class="form-control form-control-sm" id="partnerName" placeholder="Enter organization name" name="partnerName" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ\s\-.']+$" maxlength="100" minlength="3" required>
                        </div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <div class="col-4">
                            <label for="userArea" class="form-label"><strong>Area:</strong></label>
                        </div>
                        <div class="col-8">
                            <input type="text" class="form-control form-control-sm" id="userArea" placeholder="Enter partner area" name="userArea" pattern="^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑçÇ\s,.\-]+$" maxlength="100" minlength="3" required>
                        </div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <div class="col-4">
                            <label for="handlerName" class="form-label"><strong>Coordinator Name:</strong></label>
                        </div>
                        <div class="col-8">
                            <input type="text" class="form-control form-control-sm" id="handlerName" placeholder="Enter coordinator name" name="handlerName" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ\s\-.']+$" maxlength="100" minlength="3" required>
                        </div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <div class="col-4">
                            <label for="partnerCategory" class="form-label"><strong>Partner Category:</strong></label>
                        </div>
                        <div class="col-8">
                            <select class="form-select form-select-sm" id="partnerCategory" name="partnerCategory" required>
                                <option value="" disabled selected>-- Select an Option --</option>
                                <option value="Non-Government Organization">Non-Government Organization</option>
                                <option value="Diocesan Parish">Diocesan Parish</option>
                                <option value="School">School</option>
                                <option value="Others">Others</option>
                            </select>
                            <input type="text" id="otherCategoryInput" class="form-control form-control-sm" placeholder="Please specify..." maxlength="128" style="display: none;" />
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4">
                            <label for="password" class="form-label"><strong>Password:</strong></label>
                        </div>
                        <div class="col-8">
                            <input type="password" class="form-control form-control-sm" id="password" placeholder="Enter partner password" name="password" pattern="^(?=.*[A-Z])(?=.*[\W_]).{6,}$" required>
                            <i class="bi bi-eye-slash togglePassword" id="toggle" style="margin-top: -25px;"></i>
                        </div>
                    </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal" id="cancel-btn">Cancel</button>
                <button type="submit" class="btn btn-approve" id="createPartnerProfile">Create</button>
            </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        const select = document.getElementById("partnerCategory");
        const otherInput = document.getElementById("otherCategoryInput");
        const form = document.getElementById("createPartnerAccForm");

        select.addEventListener("change", function() {
            if (this.options[this.selectedIndex].text === "Others") {
                otherInput.style.display = "block";
                otherInput.required = true;
            } else {
                otherInput.style.display = "none";
                otherInput.required = false;
            }
        });

        form.addEventListener("submit", function(e) {
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption.text === "Others" && otherInput.value.trim() !== "") {
                selectedOption.value = otherInput.value.trim();
                select.value = otherInput.value.trim();
            }
        });
    });


    document.addEventListener("DOMContentLoaded", function() {
        const forms = document.querySelectorAll("form");
        let formChanged = false;

        const inputPatterns = {
            email: /^[a-zA-Z0-9._+%\-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
            partnerName: /^(?=(?:.*[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ]){3})[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ\s\-.']+$/,
            userArea: /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑçÇ\s,.\-]+$/,
            handlerName: /^(?=(?:.*[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ]){3})[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ\s\-.']+$/,
            password: /^(?=.*[A-Z])(?=.*[\W_]).{6,}$/
        };

        const errorMessages = {
            email: "Must be a valid email (e.g., user@example.com).",
            partnerName: "Must contain at least three letters. Only letters (including accented), spaces, hyphens (-), periods (.), and apostrophes (') are allowed.",
            userArea: "Only letters (including accented), numbers, spaces, commas, periods, and hyphens are allowed.",
            handlerName: "Must contain at least three letters. Only letters (including accented), spaces, hyphens (-), periods (.), and apostrophes (') are allowed.",
            password: "Password must be at least 6 characters long, include at least one uppercase letter, and one special character."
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
            form.querySelectorAll("input, select").forEach(field => {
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

        document.getElementById('cancel-btn').addEventListener('click', function handler(event) {
            event.preventDefault();

            const form = document.querySelector("#createPartnerAccForm");

            if (formChanged) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You have unsaved changes. Do you want to discard them?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, discard",
                    cancelButtonText: "No, stay",
                    confirmButtonColor: "#DC3545",
                    cancelButtonColor: "#23943d",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('createPartnerAccForm').reset();
                        form.querySelectorAll(".error-message").forEach(error => error.remove());

                        formChanged = false;
                    } else {
                        Swal.close();

                        var createPartnerModal = new bootstrap.Modal(document.getElementById('createPartnerModal'));
                        createPartnerModal.show();
                    }
                });
            }
        });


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

        function checkEmailExists(email) {
            return fetch("{{ route('admin-check-email') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    },
                    body: JSON.stringify({
                        email: email
                    })
                })
                .then(response => response.json())
                .then(data => data.exists);
        }

        function handleSubmit(event, form) {
            event.preventDefault();

            // console.log("Form is being submitted");

            // if (!validateForm(form)) {
            //     console.log("Form validation failed");
            //     return;
            // }

            const emailInput = form.querySelector("#email");
            const emailValue = emailInput.value.trim();

            checkEmailExists(emailValue).then(emailExists => {
                if (emailExists) {
                    Swal.fire({
                        title: "Error!",
                        text: "The email has already been taken.",
                        icon: "error",
                        confirmButtonText: "OK",
                        confirmButtonColor: "#DC3545"
                    });
                    return;
                } else {
                    form.submit();
                }
            }).catch(error => {
                console.error("Error checking email:", error);
            });
        }

        forms.forEach(form => {
            attachValidationListeners(form);
            form.addEventListener("submit", function(event) {
                const emailField = document.getElementById("email");
                emailField.value = emailField.value.toLowerCase();
                handleSubmit(event, form);
            });
        });
    });

    document.querySelector('#toggle').addEventListener('click', (e) => {
        const password = document.querySelector('#password');

        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        e.target.classList.toggle('bi-eye');
    });
</script>

@if (session('status') === 'partner-profile-created')
<script>
    Swal.mixin({
        toast: true,
        position: 'bottom-end',
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
    }).fire({
        icon: 'success',
        title: 'Partner profile created.'
    });
</script>
@endif

@if (session('status') === 'partner-profile-updated')
<script>
    Swal.mixin({
        toast: true,
        position: 'bottom-end',
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
    }).fire({
        icon: 'success',
        title: 'Partner profile updated.'
    });
</script>
@endif
@endsection