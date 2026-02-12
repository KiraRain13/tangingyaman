@extends('layout/AdminLayout')

@section('title', 'Edit Partner Profile')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<!-- partners profile (admin)-->
@php
$defaultCategories = ['Non-Government Organization', 'Diocesan Parish', 'School'];
$isCustomCategory = !in_array($partner->partnerCategory, $defaultCategories);
@endphp

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Edit Partner Profile</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <form id="editPartnerAccForm" method="post" action="{{ route('admin-update-partner-acc') }}">
                <div class="row">
                    <div class="col-lg-3"></div>
                    @method('PATCH')
                    @csrf
                    <div class="col-lg-6 col-sm-12">
                        <div class="row mb-2 align-items-center">
                            <input type="hidden" id="userID" name="userID" value="{{ $partner->user->userID }}" required>
                            <div class="col-4">
                                <label for="editEmail" class="form-label"><strong>Email:</strong></label>
                            </div>
                            <div class="col-8">
                                <input type="email" class="form-control form-control-sm" id="email" name="email" pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}" value="{{ $partner->user->email }}" maxlength="254" required>
                            </div>
                        </div>
                        <div class="row mb-2 align-items-center">
                            <div class="col-4">
                                <label for="editPartnerName" class="form-label"><strong>Organization Name:</strong></label>
                            </div>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="partnerName" name="partnerName" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ\s\-.']+$" value="{{ $partner->partnerName }}" maxlength="100" minlength="3" required>
                            </div>
                        </div>
                        <div class="row mb-2 align-items-center">
                            <div class="col-4">
                                <label for="editUserArea" class="form-label"><strong>Area:</strong></label>
                            </div>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="userArea" name="userArea" attern="^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑçÇ\s,.\-]+$" value="{{ $partner->userArea }}" maxlength="100" minlength="3" required>
                            </div>
                        </div>
                        <div class="row mb-2 align-items-center">
                            <div class="col-4">
                                <label for="editHandlerName" class="form-label"><strong>Coordinator Name:</strong></label>
                            </div>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="handlerName" name="handlerName" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑçÇ\s\-.']+$" value="{{ $partner->handlerName }}" maxlength="100" minlength="3" required>
                            </div>
                        </div>
                        <div class="row mb-2 align-items-center">
                            <div class="col-4">
                                <label for="createdAt" class="form-label"><strong>Account Created At:</strong></label>
                            </div>
                            <div class="col-8">
                                <div class=" form-control-sm" id="createdAtAcc" name="accountCreatedAt">{{ \Carbon\Carbon::parse($partner->created_at)->format('F j, Y') }}</div>
                            </div>
                        </div>
                        <div class="row mb-2 align-items-center">
                            <div class="col-4">
                                <label for="editPartnerCategory" class="form-label"><strong>Partner Category:</strong></label>
                            </div>
                            <div class="col-8">
                                <select class="form-select form-select-sm" id="partnerCategory" name="partnerCategory" required>
                                    <option value="Non-Government Organization" {{$partner->partnerCategory == "Non-Government Organization"}}>Non-Government Organization</option>
                                    <option value="Diocesan Parish" {{ $partner->partnerCategory == 'Diocesan Parish' ? 'selected' : '' }}>Diocesan Parish</option>
                                    <option value="School" {{ $partner->partnerCategory == 'School' ? 'selected' : '' }}>School</option>
                                    <option value="Others" @if($isCustomCategory) selected @endif>Others</option>
                                </select>
                                <input type="text"
                                    id="otherCategoryInput"
                                    class="form-control form-control-sm mt-2"
                                    placeholder="Please specify..."
                                    maxlength="128"
                                    value="{{ $isCustomCategory ? $partner->partnerCategory : '' }}"
                                    style="display: {{ $isCustomCategory ? 'block' : 'none' }};" />
                            </div>
                        </div>
                        <div class="row mb-2 align-items-center">
                            <div class="col-4">
                                <label for="editStatus" class="form-label"><strong>Status:</strong></label>
                            </div>
                            <div class="col-8">
                                <select class="form-select form-select-sm" id="status" name="status" required>
                                    <option value="Active" {{ $partner->user->status == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ $partner->user->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center pb-0 pt-2">
                            <a href="{{ route('admin-partners-profile') }}" class="p-0" id="cancel-btn"><button type="button" class="btn btn-danger me-2" data-bs-dismiss="modal">Cancel</button></a>
                            <button type="submit" class="btn btn-approve" id="savePartnerProfile">Update Profile</button>
                        </div>
                    </div>
                    <div class="col-lg-3"></div>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        const select = document.getElementById("partnerCategory");
        const otherInput = document.getElementById("otherCategoryInput");
        const form = select.closest("form");

        select.addEventListener("change", function() {
            if (this.options[this.selectedIndex].text === "Others") {
                otherInput.style.display = "block";
                otherInput.required = true;
            } else {
                otherInput.style.display = "none";
                otherInput.required = false;
            }
        });

        form.addEventListener("submit", function() {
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

        function handleSubmit(event, form) {
            event.preventDefault();

            // console.log("Form is being submitted");

            // if (!validateForm(form)) {
            //     console.log("Form validation failed");
            //     return;
            // }

            if (!formChanged) {
                Swal.fire({
                    title: "No Changes Detected",
                    text: "You haven't made any changes to the form.",
                    icon: "info",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#3085d6"
                });
                return;
            }
            form.submit();
        }

        forms.forEach(form => {
            attachValidationListeners(form);
            form.addEventListener("submit", function(event) {
                handleSubmit(event, form);
            });
        });

        document.getElementById('cancel-btn').addEventListener('click', function handler(event) {
            event.preventDefault();

            editForm = document.getElementById("editPartnerAccForm");

            if (formChanged) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You have unsaved changes. Do you want to discard them?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, discard",
                    cancelButtonText: "No, stay",
                    confirmButtonColor: "#23943d",
                    cancelButtonColor: "#DC3545",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        editForm.reset();
                        editForm.querySelectorAll(".error-message").forEach(error => error.remove());
                        window.location.href = "{{ route('admin-partners-profile') }}";
                        Swal.close();
                    }
                });
            } else {
                window.location.href = "{{ route('admin-partners-profile') }}";
            }
        });
    });
</script>

@if ($errors->any())
<script>
    Swal.fire({
        title: "Error!",
        text: "The email has already been taken.",
        icon: "error",
        confirmButtonText: "OK",
        confirmButtonColor: "#DC3545"
    });
</script>
@endif
@endsection