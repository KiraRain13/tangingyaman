@extends('layout/EmployeeLayout')

@section('title', 'Overtime Requests')

@section('content')
<!-- hiwalay na file muna since wala pang backend for roles kung admin or employee, pang if -->
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<!-- overtime requests (employee) -->
<style>
    #overtimeRequests th,
    #overtimeRequests td {
        border-bottom: 1px solid #e8e8e8 !important;
        padding: 8px !important;
    }
</style>

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card shadow-sm header-card">
        <div class="d-flex card-body align-items-center justify-content-between">
            <h3 class="mb-0">Overtime Requests</h3>
            <button class="btn btn-yellow" id="createOvertimeRequest" type="button" data-bs-toggle="modal" data-bs-target="#createOvertimeRequestModal">
                Create Overtime Request
            </button>
        </div>
    </div>

    <!-- table -->
    <div class="card content-card mb-4 mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="overtimeRequests" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Requested At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                        @php
                        $date = \Carbon\Carbon::parse($request->overtimeDate);
                        $start = \Carbon\Carbon::parse($request->overtimeRangeStart);
                        $end = \Carbon\Carbon::parse($request->overtimeRangeEnd);

                        $totalHours = round($start->diffInHour($end, true), 2);
                        @endphp
                        <tr>
                            <td>{{ $date->format('F j, Y') }}</td>
                            <td>{{ $date->englishDayOfWeek }}</td>
                            <td>{{ $start->isoFormat('h:mm a') }} to {{ $end->isoFormat('h:mm a') }}</td>
                            <td>{{ \Carbon\Carbon::parse($request->created_at)->isoFormat('MMMM DD YYYY, h:mm a') }}</td>
                            <td>{{ $request->status }}</td>
                            <td>
                                <button class="btn custom-btn-blue viewOvertimeRequest" type="button" data-bs-toggle="modal" data-bs-target="#viewOvertimeRequestModal"
                                    data-date="{{ $date->format('F j, Y') }}"
                                    data-time="{{ $start->isoFormat('h:mm a') }} to {{ $end->isoFormat('h:mm a') }}"
                                    data-reason="{{ $request->requestorMessage }}"
                                    data-total-hours="{{ $totalHours }} {{ $totalHours > 1 ? 'hours' : 'hour' }}"
                                    data-status="{{ $request->status }}"
                                    data-admin-message="{{ $request->adminMessage }}">View</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- create overtime request modal-->
<div class="modal fade" id="createOvertimeRequestModal" tabindex="-1" aria-labelledby="createOvertimeRequestModalLabel" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 40%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="createOvertimeRequestModalLabel">Create Overtime Request</h2>
            </div>
            <form id="createOvertimeRequestForm" method="post" action="{{ route('employee-store-overtime-request') }}">
                @csrf
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-borderless p-0 compact-table">
                            <tbody>
                                <tr>
                                    <td class="w-25"><strong>Date:</strong></td>
                                    <td><input type="date" class="form-control form-control-sm" id="overtimeDate" name="overtimeDate" required></td>
                                </tr>
                                <tr>
                                    <td><strong>Time:</strong></td>
                                    <td colspan="10">
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <tr>
                                                <td style="text-align: center; vertical-align: top; padding-bottom: 5px;">
                                                    <strong>From</strong>
                                                </td>
                                                <td style="text-align: center; vertical-align: top; padding-bottom: 5px;">
                                                    <strong>To</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="vertical-align: top; padding: 5px;">
                                                    <input type="time" class="form-control form-control-sm" id="overtimeRangeStart" name="overtimeRangeStart" style="width: 100%;" required min="17:01" max="23:58">
                                                    <div id="startTimeError" class="text-danger mt-1" style="height: 20px; display: none;">Invalid start time.</div>
                                                </td>
                                                <td style="vertical-align: top; padding: 5px;">
                                                    <input type="time" class="form-control form-control-sm" id="overtimeRangeEnd" name="overtimeRangeEnd" style="width: 100%;" required min="17:02" max="23:59">
                                                    <div id="endTimeError" class="text-danger mt-1" style="height: 20px; display: none;">Invalid end time.</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Reason: </strong></td>
                                    <td colspan="5"><textarea class="form-control form-control-sm" id="requestorMessage" name="requestorMessage" rows="3" placeholder="Enter Reason here" maxlength="255" required></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-danger" id="cancel-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-approve" id="submitRequest">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- view overtime request modal-->
<div class="modal fade" id="viewOvertimeRequestModal" tabindex="-1" aria-labelledby="viewOvertimeRequestModalLabel" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 40%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="viewOvertimeRequestModalLabel">View Overtime Request</h2>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-borderless p-0 compact-table">
                        <tbody>
                            <tr>
                                <td class="w-25"><strong>Date:</strong></td>
                                <td id="showDate"></td>
                            </tr>
                            <tr>
                                <td><strong>Time:</strong></td>
                                <td id="showTime"></td>
                            </tr>
                            <tr>
                                <td><strong>Total Hour/s:</strong></td>
                                <td id="showTotalHours"></td>
                            </tr>
                            <tr>
                                <td><strong>Reason:</strong></td>
                                <td id="showReason"></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td id="showStatus"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-start" id="admin-message">
                <div class="table-responsive">
                    <table class="table table-borderless p-0 compact-table">
                        <tbody>
                            <tr>
                                <td><strong>Admin Message:</strong></td>
                                <td id="showAdminMessage"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.viewOvertimeRequest').click(function() {
            let modal = $('#viewOvertimeRequestModal');

            modal.find('#showDate').text($(this).data('date'));
            modal.find('#showTime').text($(this).data('time'));
            modal.find('#showTotalHours').text($(this).data('total-hours'));
            modal.find('#showStatus').text($(this).data('status'));

            if ($(this).data('reason') !== '') {
                modal.find('#showReason').removeClass('text-muted');
                modal.find('#showReason').text($(this).data('reason'));
            } else {
                modal.find('#showReason').addClass('text-muted');
                modal.find('#showReason').text('N/A');
            }

            if ($(this).data('status') === "Pending") {
                modal.find('#admin-message').addClass('d-none');
            } else {
                modal.find('#admin-message').removeClass('d-none');
                modal.find('#showAdminMessage').text($(this).data('admin-message'));
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const overtimeForm = document.getElementById("createOvertimeRequestForm");
        const overtimeDateField = document.getElementById("overtimeDate");
        const overtimeStartField = document.getElementById("overtimeRangeStart");
        const overtimeEndField = document.getElementById("overtimeRangeEnd");

        const form = document.getElementById("createOvertimeRequestForm");

        const inputs = form.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                formChanged = true;
            });
        });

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
            inputField.classList.add("is-invalid");
        }

        function removeErrorMessage(inputField) {
            let errorId = inputField.id + "-error";
            let existingError = document.getElementById(errorId);
            if (existingError) {
                existingError.remove();
            }
            inputField.classList.remove("is-invalid");
        }

        function validateDateField() {
            const selectedDate = new Date(overtimeDateField.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const oneMonthAgo = new Date();
            oneMonthAgo.setMonth(oneMonthAgo.getMonth() - 1);
            oneMonthAgo.setHours(0, 0, 0, 0);

            if (!overtimeDateField.value) {
                showErrorMessage(overtimeDateField, "Please select a date.");
                return false;
            } else if (selectedDate < oneMonthAgo) {
                showErrorMessage(overtimeDateField, "Date must be within the last month or in the future.");
                return false;
            } else {
                removeErrorMessage(overtimeDateField);
                return true;
            }
        }

        function validateTimeFields() {
            const startTime = overtimeStartField.value;
            const endTime = overtimeEndField.value;

            let isValid = true;

            if (!startTime) {
                showErrorMessage(overtimeStartField, "Start time is required.");
                isValid = false;
            } else {
                removeErrorMessage(overtimeStartField);
            }

            if (!endTime) {
                showErrorMessage(overtimeEndField, "End time is required.");
                isValid = false;
            } else {
                removeErrorMessage(overtimeEndField);
            }

            if (startTime && endTime) {
                const start = new Date(`1970-01-01T${startTime}`);
                const end = new Date(`1970-01-01T${endTime}`);

                if (start < new Date("1970-01-01T17:01:00")) {
                    showErrorMessage(overtimeStartField, "Start time must be after 5:00 PM.");
                    isValid = false;
                } else {
                    removeErrorMessage(overtimeStartField);
                }

                if (end > new Date("1970-01-01T23:59:00")) {
                    showErrorMessage(overtimeEndField, "End time must be before 11:59 PM.");
                    isValid = false;
                } else {
                    removeErrorMessage(overtimeEndField);
                }

                if (start >= end) {
                    showErrorMessage(overtimeEndField, "End time must be later than start time.");
                    isValid = false;
                }
            }

            return isValid;
        }

        function setDateLimits() {
            const oneMonthAgo = new Date();
            oneMonthAgo.setMonth(oneMonthAgo.getMonth() - 1);
            const formattedOneMonthAgo = oneMonthAgo.toISOString().split("T")[0];

            const nextMonth = new Date();
            nextMonth.setMonth(nextMonth.getMonth() + 1);
            const formattedNextMonth = nextMonth.toISOString().split("T")[0];

            overtimeDateField.setAttribute("min", formattedOneMonthAgo);
            overtimeDateField.setAttribute("max", formattedNextMonth);
        }

        setDateLimits();
        overtimeDateField.addEventListener("change", validateDateField);
        overtimeStartField.addEventListener("change", validateTimeFields);
        overtimeEndField.addEventListener("change", validateTimeFields);

        overtimeForm.addEventListener("submit", function(event) {
            console.log("🚀 Form submission started...");
            let isDateValid = validateDateField();
            let isTimeValid = validateTimeFields();

            if (!isDateValid || !isTimeValid) {
                console.log("Validation failed, preventing form submission.");
                event.preventDefault();
                event.stopPropagation();
            } else {
                console.log("Validation passed, form will submit.");
            }
        });
    });

    let formChanged = false;
    const leaveForm = document.getElementById("createOvertimeRequestForm");

    leaveForm.addEventListener("input", () => {
        formChanged = true;
    });

    document.getElementById('cancel-btn').addEventListener('click', function handler(event) {
        event.preventDefault();
        const form = document.querySelector("#createOvertimeRequestForm");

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
                    document.getElementById('createOvertimeRequestForm').reset();
                    form.querySelectorAll(".error-message").forEach(error => error.remove());
                    form.querySelectorAll("input").forEach(input => {
                        input.classList.remove("is-invalid");
                    });
                    formChanged = false;
                } else {
                    var createOvertimeRequestModal = new bootstrap.Modal(document.getElementById('createOvertimeRequestModal'));
                    createOvertimeRequestModal.show();
                }
            });
        }
    });
</script>

@if (session('status') === 'create-success')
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
        title: 'Overtime request created.'
    });
</script>
@endif

@endsection