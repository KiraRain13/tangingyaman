@extends('layout/AdminLayout')

@section('title', 'Edit Employee Profile')

@section('content')


<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card shadow-sm header-card">
        <div class="d-flex card-body align-items-center justify-content-between">
            <h3 class="mb-0">Edit Employee Profile</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mb-4 mt-4">
        <div class="card-body">
            <form id="editEmployeeProfileForm" method="post" action="{{ route('admin-update-employee-acc') }}">
                @method('PATCH')
                @csrf
                <div class="table-responsive">
                    <table class="table table-borderless p-0 compact-table">
                        <tbody>

                            <input type="hidden" id="userID" name="userID" value="{{ $employee->userID }}" required>

                            <!-- employee id -->
                            <tr>
                                <td><strong>Employee ID:</strong></td>
                                <td><input type="text" class="form-control form-control-sm" id="employeeID" name="employeeID" value="{{ $employee->employeeID }}" pattern="[a-zA-z0-9\-_]+" maxlength="32" required></td>
                                <td><strong>Phone Number:</strong></td>
                                <td><input type="text" class="form-control form-control-sm" id="phoneNumber" name="phoneNumber" value="{{ $employee->phoneNumber }}" pattern="^09\d{9}$" required></td>
                            </tr>
                            <!-- employee personal info-->
                            <tr>
                                <td><strong>First Name:</strong></td>
                                <td><input type="text" class="form-control form-control-sm" id="firstName" name="firstName" value="{{ $employee->firstName }}" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="50" required></td>
                                <td><strong>Middle Name:</strong><span class="optional-field"> (Optional)</span></td>
                                <td><input type="text" class="form-control form-control-sm" id="middleName" name="middleName" value="{{ $employee->middleName }}" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="50"></td>
                                <td><strong>Last Name:</strong></td>
                                <td><input type="text" class="form-control form-control-sm" id="lastName" name="lastName" value="{{ $employee->lastName }}" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" required maxlength=" 50"></td>
                            </tr>
                            <tr>
                                <td><strong>Date of Birth:</strong></td>
                                <td><input type="date" class="form-control form-control-sm" id="dateOfBirth" name="dateOfBirth" value="{{ $employee->dateOfBirth }}" max="{{ date('Y-m-d', strtotime('-18 years')) }}" required></td>
                                <td><strong>Sex:</strong></td>
                                <td>
                                    <select class="form-select form-select-sm" id="sex" name="sex" required>
                                        <option value="M" {{ $employee->sex == 'M' ? 'selected' : '' }}>Male</option>
                                        <option value="F" {{ $employee->sex == 'F' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </td>
                                <td><strong>Marital Status:</strong></td>
                                <td>
                                    <select class="form-select form-select-sm" id="maritalStatus" name="maritalStatus" required>
                                        <option value="Single" {{ $employee->maritalStatus == 'Single' ? 'selected' : '' }}>Single</option>
                                        <option value="Married" {{ $employee->maritalStatus == 'Married' ? 'selected' : '' }}>Married</option>
                                        <option value="Divorced" {{ $employee->maritalStatus == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                        <option value="Separated" {{ $employee->maritalStatus == 'Separated' ? 'selected' : '' }}>Separated</option>
                                        <option value="Widowed" {{ $employee->maritalStatus == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Home Address:</strong></td>
                                <td colspan="5"><input type="text" class="form-control form-control-sm" id="homeAddress" name="homeAddress" value="{{ $employee->homeAddress }}" pattern="^[a-zA-Z0-9.,\sáéíóúÁÉÍÓÚñÑçÇ\-]*$" maxlength="100" required></td>
                            </tr>
                            <tr>
                                <td colspan=" 2"><strong>Emergency Contact Person 1:</strong></td>
                                <td><input type="text" class="form-control form-control-sm" id="contactPerson1" name="contactPerson1" value="{{ $employee->contacts->contactPerson1 }}" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="100" required></td>
                                <td colspan=" 2"><strong>Emergency Contact No. 1:</strong></td>
                                <td><input type="text" class="form-control form-control-sm" id="contactNumber1" name="contactNumber1" value="{{ $employee->contacts->contactNumber1 }}" pattern="^09\d{9}$" required></td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Emergency Contact Person 2:</strong><span class="optional-field"> (Optional)</span></td>
                                <td><input type="text" class="form-control form-control-sm" id="contactPerson2" name="contactPerson2" value="{{ $employee->contacts->contactPerson2 }}" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="100"></td>
                                <td colspan=" 2"><strong>Emergency Contact No. 2:</strong><span class="optional-field"> (Optional)</span></td>
                                <td><input type="text" class="form-control form-control-sm" id="contactNumber2" name="contactNumber2" value="{{ $employee->contacts->contactNumber2 }}" pattern="^09\d{9}$"></td>
                            </tr>
                            <!-- job details -->
                            <tr>
                                <td colspan="2"><strong>Date Hired:</strong></td>
                                <td><input type="date" class="form-control form-control-sm" id="hiredDate" name="hiredDate" value="{{ $employee->jobDetail->hiredDate }}" min="1992-01-01" required></td>
                                <td colspan="2"><strong>Position:</strong></td>
                                <td><input type="text" class="form-control form-control-sm" id="employeePosition" name="employeePosition" value="{{ $employee->jobDetail->employeePosition }}" pattern="^[a-zA-Z\s]+$" maxlength="50" required></td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Sick Leave Credits (Monthly):</strong></td>
                                <td><input type="number" class="form-control form-control-sm" id="monthlySickLeave" name="monthlySickLeave" value="{{ $employee->jobDetail->monthlySickLeave }}" step="0.01" pattern="^\d{1,2}(\.\d{0,2})?$" max="5" maxlength="4" required></td>
                                <td colspan="2"><strong>Vacation Leave Credits (Monthly):</strong></td>
                                <td><input type="number" class="form-control form-control-sm" id="monthlyVacationLeave" name="monthlyVacationLeave" value="{{ $employee->jobDetail->monthlyVacationLeave }}" step="0.01" pattern="^\d{1,2}(\.\d{0,2})?$" max="5" maxlength="4" required></td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Account Status:</strong></td>
                                <td>
                                    <select class="form-select form-select-sm" id="status" name="status" required>
                                        <option value="Active" {{ $employee->user->status == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ $employee->user->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
        </div>
        <div class="d-flex justify-content-center pb-3">
            <a href="{{ route('admin-employees-profile') }}" class="p-0" id="cancel-btn"><button type="button" class="btn btn-danger me-2">Cancel</button></a>
            <button type="submit" class="btn btn-approve" id="saveProfile">Update Profile</button>
        </div>
        </form>
        @if ($errors->any())
        <div id="errors-container" style="display: none;">
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif
    </div>
</div>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("editEmployeeProfileForm");
        const dobField = document.getElementById("dateOfBirth");
        const hiredDateField = document.getElementById("hiredDate");

        const inputs = form.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                formChanged = true;
            });
        });

        const inputPatterns = {
            employeeID: /^[a-zA-Z0-9\-_]*$/,
            firstName: /^(?=.*[a-zA-ZáéíóúÁÉÍÓÚñÑ])[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']*$/,
            middleName: /^(?=.*[a-zA-ZáéíóúÁÉÍÓÚñÑ])[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']*$/,
            lastName: /^(?=.*[a-zA-ZáéíóúÁÉÍÓÚñÑ])[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']*$/,
            homeAddress: /^[a-zA-Z0-9.,\sáéíóúÁÉÍÓÚñÑçÇ\-]*$/,
            phoneNumber: /^09\d{9}$/,
            contactPerson1: /^(?=(?:.*[a-zA-ZáéíóúÁÉÍÓÚñÑ]){3})[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']*$/,
            contactNumber1: /^09\d{9}$/,
            contactPerson2: /^(?=(?:.*[a-zA-ZáéíóúÁÉÍÓÚñÑ]){3})[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']*$/,
            contactNumber2: /^09\d{9}$/,
            employeePosition: /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]*$/,
            monthlySickLeave: /^\d{1,2}(\.\d{0,2})?$/,
            monthlyVacationLeave: /^\d{1,2}(\.\d{0,2})?$/,
            password: /^(?=.*[A-Z])(?=.*[\W_]).{6,}$/
        };

        const errorMessages = {
            employeeID: "Only letters, numbers, '-' and '_' allowed.",
            firstName: "Must contain at least one letter. Only spaces, hyphens (-), periods (.), apostrophes (') and accented letters are allowed.",
            middleName: "Must contain at least one letter. Only spaces, hyphens (-), periods (.), apostrophes (') and accented letters are allowed.",
            lastName: "Must contain at least one letter. Only spaces, hyphens (-), periods (.), apostrophes (') and accented letters are allowed.",
            homeAddress: "Only letters, numbers, accented letters, hyphens (-), periods (.), commas, and spaces are allowed.",
            phoneNumber: "Must start with 09 and have 11 digits.",
            contactPerson1: "Must contain at least three letters. Only spaces, hyphens (-), periods (.), apostrophes (') and accented letters are allowed.",
            contactNumber1: "Must start with 09 and have 11 digits.",
            contactPerson2: "Must contain at least three letters. Only spaces, hyphens (-), periods (.), apostrophes (') and accented letters are allowed.",
            contactNumber2: "Must start with 09 and have 11 digits.",
            employeePosition: "Only letters and spaces allowed. No numbers or special characters.",
            monthlySickLeave: "Only numbers allowed with up to 2 digits and 2 decimal places (e.g., 1.50, 2.5). Maximum value is 5.",
            monthlyVacationLeave: "Only numbers allowed with up to 2 digits and 2 decimal places (e.g., 1.50, 2.5). Maximum value is 5.",
            dateOfBirth: "You must be at least 18 years old.",
            hiredDate: "Date hired must be between 1992 and today.",
            password: "Password must be at least 6 characters long, include at least one uppercase letter and one special character.",
            duplicatePhone: "Phone numbers must be unique."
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
            if (existingError) {
                existingError.remove();
            }
        }

        function validateDOB() {
            if (!dobField) return;
            let dob = new Date(dobField.value);
            let today = new Date();
            today.setHours(0, 0, 0, 0);
            let age = today.getFullYear() - dob.getFullYear();
            let monthDiff = today.getMonth() - dob.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            if (dob > today || age < 18) {
                showErrorMessage(dobField, errorMessages.dateOfBirth);
                return false;
            } else {
                removeErrorMessage(dobField);
                return true;
            }
        }

        function validateHiredDate() {
            const hiredDateField = document.getElementById('hiredDate');

            if (!hiredDateField || !hiredDateField.value) return;

            let hiredDate = new Date(hiredDateField.value);

            hiredDate.setHours(0, 0, 0, 0);

            let minHiredDate = new Date("1992-01-01");
            minHiredDate.setHours(0, 0, 0, 0);

            let today = new Date();

            if (hiredDate > today || hiredDate < minHiredDate) {
                showErrorMessage(hiredDateField, "Date hired must be between 1992 and today.");
                return false;
            } else {
                removeErrorMessage(hiredDateField);
                return true;
            }
        }

        let initialFormData = new FormData(form);
        let formChanged = false;

        form.addEventListener("input", function() {
            let currentFormData = new FormData(form);
            formChanged = false;

            for (let [key, value] of currentFormData.entries()) {
                if (value !== initialFormData.get(key)) {
                    formChanged = true;
                    break;
                }
            }
        });

        function trimTrailingSpaces() {
            Object.keys(inputPatterns).forEach(id => {
                const inputField = document.getElementById(id);
                if (inputField) {
                    inputField.value = inputField.value.trimEnd();
                }
            });
        }

        function validatePhoneNumbers() {
            const phone = document.getElementById("phoneNumber");
            const contact1 = document.getElementById("contactNumber1");
            const contact2 = document.getElementById("contactNumber2");

            if (!phone || !contact1 || !contact2) {
                return true;
            }

            const phoneValue = phone.value.trim();
            const contact1Value = contact1.value.trim();
            const contact2Value = contact2.value.trim();

            let isValid = true;

            removeErrorMessage(phone);
            removeErrorMessage(contact1);
            removeErrorMessage(contact2);

            if (phoneValue && contact1Value && phoneValue === contact1Value) {
                showErrorMessage(phone, errorMessages.duplicatePhone);
                showErrorMessage(contact1, errorMessages.duplicatePhone);
                isValid = false;
            }

            if (phoneValue && contact2Value && phoneValue === contact2Value) {
                showErrorMessage(phone, errorMessages.duplicatePhone);
                showErrorMessage(contact2, errorMessages.duplicatePhone);
                isValid = false;
            }

            if (contact1Value && contact2Value && contact1Value === contact2Value) {
                showErrorMessage(contact1, errorMessages.duplicatePhone);
                showErrorMessage(contact2, errorMessages.duplicatePhone);
                isValid = false;
            }
            return isValid;
        }

        function validateAllInputs() {
            let allValid = true;

            Object.keys(inputPatterns).forEach(id => {
                const inputField = document.getElementById(id);
                const pattern = inputPatterns[id];

                if (!inputField) return;

                const value = inputField.value.trim();

                if (["phoneNumber", "contactNumber1", "contactNumber2"].includes(id)) {
                    if (value && !/^09\d{9}$/.test(value)) {
                        showErrorMessage(inputField, errorMessages[id]);
                        allValid = false;
                    } else {
                        removeErrorMessage(inputField);
                    }
                } else if (["middleName", "contactPerson2", "contactNumber2"].includes(id) && value !== "") {
                    if (!pattern.test(value)) {
                        showErrorMessage(inputField, errorMessages[id]);
                        allValid = false;
                    } else {
                        removeErrorMessage(inputField);
                    }
                } else if (value && !pattern.test(value)) {
                    showErrorMessage(inputField, errorMessages[id]);
                    allValid = false;
                } else {
                    removeErrorMessage(inputField);
                }
            });

            return allValid;
        }

        Object.keys(inputPatterns).forEach(id => {
            const inputField = document.getElementById(id);
            if (inputField) {
                inputField.addEventListener("input", function() {
                    let regex = inputPatterns[id];

                    if (["phoneNumber", "contactNumber1", "contactNumber2"].includes(id)) {
                        inputField.value = inputField.value.replace(/[^0-9]/g, "");
                        if (inputField.value.length > 11) {
                            inputField.value = inputField.value.substring(0, 11);
                        }

                        if (!/^09\d{9}$/.test(inputField.value)) {
                            showErrorMessage(inputField, errorMessages[id]);
                        } else {
                            removeErrorMessage(inputField);
                            validatePhoneNumbers();
                        }
                    } else if (!regex.test(inputField.value)) {
                        showErrorMessage(inputField, errorMessages[id]);
                    } else {
                        removeErrorMessage(inputField);
                    }
                });
            }
        });

        if (dobField) dobField.addEventListener("change", validateDOB);
        if (hiredDateField) hiredDateField.addEventListener("change", validateHiredDate);

        form.addEventListener("submit", function(event) {
            event.preventDefault();
            let valid = validateDOB() && validateHiredDate() && validatePhoneNumbers() && validateAllInputs();

            if (!valid) return;

            if (!formChanged) {
                Swal.fire({
                    title: "No Changes Detected",
                    text: "You haven't made any changes to the form.",
                    icon: "info",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#28a745"
                });
                return;
            }
            trimTrailingSpaces();
            form.submit();
        });

        document.getElementById('cancel-btn').addEventListener('click', function handler(event) {
            event.preventDefault();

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
                        form.reset();
                        form.querySelectorAll(".error-message").forEach(error => error.remove());
                        window.location.href = "{{ route('admin-employees-profile') }}";
                        Swal.close();
                    }
                });
            } else {
                window.location.href = "{{ route('admin-employees-profile') }}";
            }
        });
    });
</script>

@if ($errors->any())
<script>
    var errorMessages = document.querySelectorAll('#errors-container p');

    var errorText = '';

    errorMessages.forEach(function(message) {
        errorText += message.textContent + '<br>';
    });

    Swal.fire({
        title: "Error!",
        html: errorText,
        icon: "error",
        confirmButtonColor: "#DC3545"
    });
</script>
@endif

@endsection