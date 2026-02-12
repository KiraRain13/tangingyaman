@extends('layout/AdminLayout')

@section('title', 'Employees Profile')

@section('content')


<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card shadow-sm header-card">
        <div class="d-flex card-body align-items-center justify-content-between">
            <h3 class="mb-0">Employees Profile</h3>
            <button class="btn btn-yellow" id="createEmployeeAcc" type="button" data-bs-toggle="modal" data-bs-target="#createEmployeeModal">
                Add Employee
            </button>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mb-4 mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="employeesProfile" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Hired Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                        <tr>
                            <td>{{ $employee->user->userID }}</td>
                            <td>{{ Str::limit($employee->employeeID, 10) }}</td>
                            <td>{{ $employee->firstName }} {{ $employee->lastName }}</td>
                            <td>{{ Str::limit($employee->jobDetail->employeePosition, 10) }}</td>
                            <td>{{ \Carbon\Carbon::parse($employee->jobDetail->hiredDate)->format('F j, Y') }}</td>
                            <td>
                                <a href="{{ route('admin-edit-employee-acc', $employee->userID) }}" class="p-0 text-decoration-none">
                                    <button class="btn p-1 custom-btn" id="editEmpProfile" type="button">
                                        <i class="fa-solid fa-user-pen" style="color: #ffffff;"></i>
                                    </button>
                                </a>
                                <button class="btn custom-btn-blue viewEmployeeProfile" type="button" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal"
                                    data-employee-id="{{ $employee->employeeID }}"
                                    data-name="{{ $employee->firstName }} {{ $employee->lastName }}"
                                    data-email="{{ $employee->user->email }}"
                                    data-phone-number="{{ $employee->phoneNumber }}"
                                    data-date-of-birth="{{ \Carbon\Carbon::parse($employee->dateOfBirth)->format('F j, Y') }}"
                                    data-sex="{{ $employee->sex }}"
                                    data-marital-status="{{ $employee->maritalStatus }}"
                                    data-home-address="{{ $employee->homeAddress }}"
                                    data-contact-person-1="{{ $employee->contacts->contactPerson1 }}"
                                    data-contact-number-1="{{ $employee->contacts->contactNumber1 }}"
                                    data-contact-person-2="{{ $employee->contacts->contactPerson2 }}"
                                    data-contact-number-2="{{ $employee->contacts->contactNumber2 }}"
                                    data-hired-date="{{ \Carbon\Carbon::parse($employee->jobDetail->hiredDate)->format('F j, Y') }}"
                                    data-employee-position="{{ $employee->jobDetail->employeePosition }}"
                                    data-monthly-sick-leave="{{ $employee->jobDetail->monthlySickLeave }}"
                                    data-monthly-vacation-leave="{{ $employee->jobDetail->monthlyVacationLeave }}"
                                    data-updated-at="{{ \Carbon\Carbon::parse($employee->updated_at)->format('F j, Y g:i A') }}"
                                    data-status="{{ $employee->user->status }}">View All</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- create acc modal -->
<div class="modal fade" id="createEmployeeModal" tabindex="-1" aria-labelledby="createEmployeeModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 68%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="createEmployeeModalLabel">Create Employee Account</h2>
            </div>
            <div class="modal-body">
                <form id="createEmployeeAccForm" method="post" action="{{ route('admin-store-employee') }}">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-borderless p-0 compact-table">
                            <tbody>
                                <tr>
                                    <td><strong>Employee ID:</strong></td>
                                    <td><input type="text" class="form-control form-control-sm" id="employeeID" name="employeeID" pattern="[a-zA-z0-9\-_]+" maxlength="32" required></td>
                                    <td><strong>Email:</strong></td>
                                    <td><input type="email" class="form-control form-control-sm" id="email" name="email" pattern="[a-zA-Z0-9._+%-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" maxlength="254" required></td>
                                    <td><strong>Phone Number:</strong></td>
                                    <td><input type="tel" class="form-control form-control-sm" id="phoneNumber" name="phoneNumber" pattern="^09\d{9}$" required></td>
                                </tr>
                                <tr>
                                    <td><strong>First Name:</strong></td>
                                    <td><input type="text" class="form-control form-control-sm" id="firstName" name="firstName" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="50" required></td>
                                    <td><strong>Middle Name:</strong><span class="optional-field"> (Optional)</span></td>
                                    <td><input type="text" class="form-control form-control-sm" id="middleName" name="middleName" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="50"></td>
                                    <td><strong>Last Name:</strong></td>
                                    <td><input type="text" class="form-control form-control-sm" id="lastName" name="lastName" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="50" required></td>
                                </tr>
                                <tr>
                                    <td><strong>Date of Birth:</strong></td>
                                    <td><input type="date" class="form-control form-control-sm" id="dateOfBirth" name="dateOfBirth" max="{{ date('Y-m-d', strtotime('-18 years')) }}" required></td>
                                    <td><strong>Sex:</strong></td>
                                    <td>
                                        <select class="form-select form-select-sm" id="sex" name="sex" required>
                                            <option value="" disabled selected></option>
                                            <option value="M">Male</option>
                                            <option value="F">Female</option>
                                        </select>
                                    </td>
                                    <td><strong>Marital Status:</strong></td>
                                    <td>
                                        <select class="form-select form-select-sm" id="maritalStatus" name="maritalStatus" required>
                                            <option value="" disabled selected></option>
                                            <option value="Single">Single</option>
                                            <option value="Married">Married</option>
                                            <option value="Divorced">Divorced</option>
                                            <option value="Separated">Separated</option>
                                            <option value="Widowed">Widowed</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Home Address:</strong></td>
                                    <td colspan="5"><input type="text" class="form-control form-control-sm" id="homeAddress" name="homeAddress" pattern="^[a-zA-Z0-9.,\sáéíóúÁÉÍÓÚñÑçÇ\-]*$" maxlength="255" required></td>
                                </tr>
                                <tr>
                                    <td colspan="2" id="td-emergency"><strong>Emergency Contact Person 1:</strong></td>
                                    <td><input type="text" class="form-control form-control-sm" id="contactPerson1" name="contactPerson1" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="100" required></td>
                                    <td colspan="2" id="td-emergency"><strong>Emergency Contact No. 1:</strong></td>
                                    <td><input type="tel" class="form-control form-control-sm" id="contactNumber1" name="contactNumber1" pattern="^09\d{9}$" required></td>
                                </tr>
                                <tr>
                                    <td colspan="2" id="td-emergency"><strong>Emergency Contact Person 2:</strong><span class="optional-field"> (Optional)</span></td>
                                    <td><input type="text" class="form-control form-control-sm" id="contactPerson2" name="contactPerson2" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-.']+$" maxlength="100"></td>
                                    <td colspan="2" id="td-emergency"><strong>Emergency Contact No. 2:</strong><span class="optional-field"> (Optional)</span></td>
                                    <td><input type="tel" class="form-control form-control-sm" id="contactNumber2" name="contactNumber2" pattern="^09\d{9}$"></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><strong>Date Hired:</strong></td>
                                    <td><input type="date" class="form-control form-control-sm" id="hiredDate" name="hiredDate" min="1992-01-01" required></td>
                                    <td colspan="2"><strong>Position:</strong></td>
                                    <td><input type="text" class="form-control form-control-sm" id="employeePosition" name="employeePosition" pattern="^[a-zA-Z\s]+$" maxlength="50" required></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><strong>Sick Leave Credits (Monthly):</strong></td>
                                    <td><input type="number" class="form-control form-control-sm" id="monthlySickLeave" name="monthlySickLeave" step="0.01" pattern="^\d{1,2}(\.\d{0,2})?$" required></td>
                                    <td colspan="2"><strong>Vacation Leave Credits (Monthly):</strong></td>
                                    <td><input type="number" class="form-control form-control-sm" id="monthlyVacationLeave" name="monthlyVacationLeave" step="0.01" pattern="^\d{1,2}(\.\d{0,2})?$" required></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><strong>Password:</strong></td>
                                    <td>
                                        <input type="password" class="form-control form-control-sm" id="password" name="password" minlength="6" required>
                                        <i class="bi bi-eye-slash togglePassword" id="toggle" style="margin-top: -25px;"></i>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal" id="cancel-btn">Cancel</button>
                <button type="submit" class="btn btn-approve" id="saveProfile">Create</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- view employee profile modal-->
<div class="modal fade" id="viewEmployeeModal" tabindex="-1" aria-labelledby="viewEmployeeModalLabel" aria-hidden="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 68%;">
        <div class="modal-content" id="view-modal">
            <div class="modal-header">
                <h2 class="modal-title" id="viewEmployeeModalLabel">View Employee Profile</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless">
                    <tbody>
                        <!-- employee id -->
                        <tr>
                            <td><strong>Employee ID:</strong></td>
                            <td id="showEmployeeID"></td>
                            <td><strong>Name:</strong></td>
                            <td id="showName">name</td>
                        </tr>
                        <!-- employee info -->
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td id="showEmail">email</td>
                            <td><strong>Phone Number:</strong></td>
                            <td id="showPhoneNumber">phoneNumber</td>
                        </tr>

                        <tr>
                            <td><strong>Date of Birth:</strong></td>
                            <td id="showDateOfBirth">dateOfBirth</td>
                            <td><strong>Sex:</strong></td>
                            <td id="showSex">sex</td>
                            <td><strong>Marital Status:</strong></td>
                            <td id="showMaritalStatus">maritalStatus</td>
                        </tr>

                        <tr>
                            <td><strong>Home Address:</strong></td>
                            <td colspan="5" id="showHomeAddress">homeAddress</td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Emergency Contact Person 1:</strong></td>
                            <td id="showContactPerson1">contactPerson1</td>
                            <td colspan="2"><strong>Emergency Contact No. 1:</strong></td>
                            <td id="showContactNumber1">contactNumber1</td>
                        </tr>

                        <tr>
                            <td colspan="2"><strong>Emergency Contact Person 2:</strong></td>
                            <td id="showContactPerson2">emergencycontactperson2</td>
                            <td colspan="2"><strong>Emergency Contact No. 2:</strong></td>
                            <td id="showContactNumber2">emergencycontact2</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <hr />
            <div class="table-responsive">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td><strong>Date Hired:</strong></td>
                            <td id="showHiredDate">hiredDate</td>
                            <td><strong>Position:</strong></td>
                            <td id="showEmployeePosition">employeePosition</td>
                        </tr>
                        <tr>
                            <td><strong>Sick Leave Credits (Monthly):</strong></td>
                            <td id="showMonthlySickLeave">monthlySickLeave</td>
                            <td><strong>Vacation Leave Credits (Monthly):</strong></td>
                            <td id="showMonthlyVacationLeave">monthlyVacationLeave</td>
                        </tr>
                        <tr>
                            <td><strong>Last Updated At:</strong></td>
                            <td id="showUpdated_at">updated_at</td>
                            <td><strong>Account Status:</strong></td>
                            <td id="showStatus">Active</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function formatDateTime(timestamp) {
        let date = new Date(timestamp);

        let options = {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        };

        return date.toLocaleString('en-US', options).replace(',', '');
    }

    $(document).ready(function() {
        $('.viewEmployeeProfile').click(function() {
            let modal = $('#viewEmployeeModal');

            modal.find('#showEmployeeID').text($(this).data('employee-id'));
            modal.find('#showName').text($(this).data('name'));

            modal.find('#showEmail').text($(this).data('email'));
            modal.find('#showPhoneNumber').text($(this).data('phone-number'));

            modal.find('#showDateOfBirth').text($(this).data('date-of-birth'));
            modal.find('#showSex').text($(this).data('sex'));
            modal.find('#showMaritalStatus').text($(this).data('marital-status'));

            modal.find('#showHomeAddress').text($(this).data('home-address'));

            modal.find('#showContactPerson1').text($(this).data('contact-person-1'));
            modal.find('#showContactNumber1').text($(this).data('contact-number-1'));

            modal.find('#showContactPerson2').text($(this).data('contact-person-2'));
            modal.find('#showContactNumber2').text($(this).data('contact-number-2'));

            modal.find('#showHiredDate').text($(this).data('hired-date'));
            modal.find('#showEmployeePosition').text($(this).data('employee-position'));

            modal.find('#showMonthlySickLeave').text($(this).data('monthly-sick-leave'));
            modal.find('#showMonthlyVacationLeave').text($(this).data('monthly-vacation-leave'));

            modal.find('#showUpdated_at').text($(this).data('updated-at'));
            modal.find('#showStatus').text($(this).data('status'));
        });
    });

    // create employee acc
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("createEmployeeAccForm");
        const dobField = document.getElementById("dateOfBirth");
        const hiredDateField = document.getElementById("hiredDate");

        const inputPatterns = {
            employeeID: /^[a-zA-Z0-9\-_]*$/,
            email: /^[a-zA-Z0-9._+%-]*@?[a-zA-Z0-9.-]*\.?[a-zA-Z]{0,}$/,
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
            email: "Must be a valid email (e.g., user@example.com).",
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
            monthlySickLeave: "Only numbers allowed with up to 2 digits and 2 decimal places (e.g., 3.5, 10, 12.34).",
            monthlyVacationLeave: "Only numbers allowed with up to 2 digits and 2 decimal places (e.g., 3.5, 10, 12.34).",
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
            today.setHours(0, 0, 0, 0);

            if (hiredDate > today || hiredDate < minHiredDate) {
                showErrorMessage(hiredDateField, "Date hired must be between 1992 and today.");
                return false;
            } else {
                removeErrorMessage(hiredDateField);
                return true;
            }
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

        document.getElementById('cancel-btn').addEventListener('click', function handler(event) {
            event.preventDefault();

            const form = document.querySelector("#createEmployeeAccForm");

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
                        document.getElementById('createEmployeeAccForm').reset();
                        form.querySelectorAll(".error-message").forEach(error => error.remove());

                        formChanged = false;
                    } else {
                        Swal.close();

                        var createEmployeeModal = new bootstrap.Modal(document.getElementById('createEmployeeModal'));
                        createEmployeeModal.show();
                    }
                });
            }
        });

        form.addEventListener("submit", function(event) {
            event.preventDefault();
            let valid = validateDOB() & validateHiredDate() & validatePhoneNumbers();

            const emailField = document.getElementById("email");
            emailField.value = emailField.value.toLowerCase();

            if (!valid) return;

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

            const employeeIDField = document.getElementById("employeeID");

            let requestData = {};
            requestData.employeeID = employeeIDField.value;
            requestData.email = emailField.value;

            fetch("{{ route('admin-check-unique-info') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    let duplicateMessage = "";

                    if (data.employeeIDExists) duplicateMessage += "The employee ID has already been taken.<br>";
                    if (data.emailExists) duplicateMessage += "The email has already been taken. <br>";

                    if (duplicateMessage) {
                        Swal.fire({
                            title: "Error!",
                            html: duplicateMessage,
                            icon: "error",
                            confirmButtonColor: "#DC3545",
                            confirmButtonText: "OK"
                        });
                    } else {
                        form.submit();
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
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
    console.log(errorText)
</script>
@endif

@if (session('status') === 'employee-profile-created')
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
        title: 'Employee profile created.'
    });
</script>
@endif

@if (session('status') === 'employee-profile-updated')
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
        title: 'Employee profile updated.'
    });
</script>
@endif

@endsection