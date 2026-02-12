@extends('layout/EmployeeLayout')

@section('title', 'Leave Requests')

@section('content')
<!-- hiwalay na file muna since wala pang backend for roles kung admin or employee, pang if -->
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<!-- leave requests (employee) -->
<style>
    #leaveRequestsEmployee th,
    #leaveRequestsEmployee td {
        border-bottom: 1px solid #e8e8e8 !important;
        padding: 8px !important;
    }
</style>

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card shadow-sm header-card">
        <div class="d-flex card-body align-items-center justify-content-between">
            <h3 class="mb-0">Leave Requests</h3>
            <button class="btn btn-yellow" id="createRequest" type="button" data-bs-toggle="modal" data-bs-target="#createLeaveRequestModal">
                Create Leave Request
            </button>
        </div>
    </div>

    <!-- calendar -->
    <div class="card content-card mt-4">
        <div class="card-body">
            <h3>Leaves Calendar</h3>
            <div id="employee-leaves-calendar"></div>
        </div>
    </div>

    <!-- credit status table-->
    <div class="card content-card mb-3 mt-3">
        <div class="card-body">
            <h3>Credit Status Table</h3>
            <div class="table-responsive">
                <table class="table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="3" class="text-center">Sick Leave</th>
                            <th colspan="3" class="text-center">Vacation Leave</th>
                        </tr>
                        <tr>
                            <th class="text-center">Credit</th>
                            <th class="text-center">Availed</th>
                            <th class="text-center">Balance</th>
                            <th class="text-center">Credit</th>
                            <th class="text-center">Availed</th>
                            <th class="text-center">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @php
                            $sickLeaveBalance = $employee->leaveCredits->sickLeaveCredit - $employee->leaveCredits->sickLeaveAvailed;
                            $vacationLeaveBalance = $employee->leaveCredits->vacationLeaveCredit - $employee->leaveCredits->vacationLeaveAvailed;
                            @endphp
                            <td class="text-center">{{ $employee->leaveCredits->sickLeaveCredit }}</td>
                            <td class="text-center">{{ $employee->leaveCredits->sickLeaveAvailed }}</td>
                            <td class="text-center">{{ $sickLeaveBalance }}</td>
                            <td class="text-center">{{ $employee->leaveCredits->vacationLeaveCredit }}</td>
                            <td class="text-center">{{ $employee->leaveCredits->vacationLeaveAvailed }}</td>
                            <td class="text-center">{{ $vacationLeaveBalance }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- leave requests table -->
    <div class="card content-card mb-4">
        <div class="card-body">
            <h3>Leave Requests Table</h3>
            <div class="table-responsive">
                <table id="leaveRequestsEmployee" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Date Range</th>
                            <th class="text-center">Cost</th>
                            <th>Requested At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                        @php
                        $start = \Carbon\Carbon::parse($request->dateRangeStart);
                        $end = \Carbon\Carbon::parse($request->dateRangeEnd);

                        $totalDays = $start->diffInDays($end, true) + 1;

                        if ($request->start_isHalf) {
                        $totalDays -= 0.5;
                        }

                        if ($request->end_isHalf) {
                        $totalDays -= 0.5;
                        }
                        @endphp
                        <tr>
                            <td>{{ $request->requestType }}</td>
                            <td> @if ($start->isSameDay($end))
                                {{ $start->format('F j, Y') }}
                                @else
                                {{ $start->format('F j, Y') }} to {{ $end->format('F j, Y') }}
                                @endif
                            </td>
                            <td class="text-center">{{ $totalDays }}</td>
                            <td>{{ \Carbon\Carbon::parse($request->created_at)->isoFormat('MMMM DD YYYY, h:mm a') }}</td>
                            <td>{{ $request->status }}</td>
                            <td><button class="btn custom-btn-blue viewLeaveRequest" type="button" data-bs-toggle="modal" data-bs-target="#viewLeaveRequestModal"
                                    data-type="{{ $request->requestType }}"
                                    data-date-range="{{ $start->isSameDay($end) ? $start->format('F j, Y') : $start->format('F j, Y') . ' to ' . $end->format('F j, Y') }}"
                                    data-start-date="{{ $start->format('F j') }}"
                                    data-end-date="{{ $end->format('F j') }}"
                                    data-start-half="{{ $request->start_isHalf }}"
                                    data-end-half="{{ $request->end_isHalf }}"
                                    data-reason="{{ $request->requestorMessage }}"
                                    data-total-days="{{ $totalDays }} {{ $totalDays > 1 ? 'days' : 'day' }}"
                                    data-status="{{ $request->status }}"
                                    data-admin-message="{{ $request->adminMessage }}"
                                    data-images='@json($request->requestAttachments->pluck("attachmentLink"))'>View</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- create leave request modal -->
<div class="modal fade" id="createLeaveRequestModal" tabindex="-1" aria-labelledby="createLeaveRequestModalLabel" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="createLeaveRequestModalLabel">Create Leave Request</h2>
            </div>
            <form method="post" action="{{ route('employee-store-leave-request') }}" id="createLeaveRequestForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-borderless p-0 compact-table">
                            <tbody>
                                <tr>
                                    <td id="td-content"><strong>Type:</strong></td>
                                    <td>
                                        <div class="col-4">
                                            <select class="form-select form-select-sm" id="requestType" name="requestType" required>
                                                <option value="" disabled selected></option>
                                                <option value="Sick Leave">Sick Leave</option>
                                                <option value="Vacation Leave">Vacation Leave</option>
                                                <option value="Leave Without Pay">Leave Without Pay</option>
                                                @if (Auth::user()->userInfo->sex === 'F')
                                                <option value="Maternity Leave">Maternity Leave</option>
                                                @else
                                                <option value="Paternity Leave">Paternity Leave</option>
                                                @endif
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td id="td-content"><strong>Date Range:</strong></td>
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
                                                <td>
                                                    <input type="date" class="form-control form-control-sm" id="dateRangeStart" name="dateRangeStart" style="width: 100%;" required>
                                                </td>
                                                <td>
                                                    <input type="date" class="form-control form-control-sm" id="dateRangeEnd" name="dateRangeEnd" style="width: 100%;" required>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="form-check my-0">
                                                        <input class="form-check-input" type="checkbox" name="start_isHalf" value="1" id="start_isHalf">
                                                        <label class="form-check-label" for="start_isHalf">
                                                            Half-day
                                                        </label>
                                                    </div>
                                                </td>
                                                <td id="end-half-row">
                                                    <div class="form-check my-0">
                                                        <input class="form-check-input" type="checkbox" name="end_isHalf" value="1" id="end_isHalf">
                                                        <label class="form-check-label" for="end_isHalf">
                                                            Half-day
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div id="startDateError" class="text-danger" style="font-size: 12px; height: 18px; line-height: 18px; overflow: hidden; text-align: left;"></div>
                                                </td>
                                                <td>
                                                    <div id="endDateError" class="text-danger" style="font-size: 12px; height: 18px; line-height: 18px; overflow: hidden; text-align: left;"></div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>

                                </tr>
                                <tr>
                                    <td id="td-content"><strong>Reason:</strong></td>
                                    <td colspan="5"><textarea class="form-control form-control-sm" id="requestorMessage" name="requestorMessage" rows="3" placeholder="Enter Reason here" required></textarea></td>
                                </tr>
                                <tr>
                                    <td id="td-content"><strong>Attachments:</strong><span class="optional-field"> (Optional)</span></td>
                                    <td>
                                        <div class="col-12">
                                            <input type="file" class="form-control form-control-sm" id="attachment" name="attachments[]" accept="image/jpeg, image/jpg, image/png, image/gif, image/webp, image/bmp, image/tiff,, .pdf" multiple />
                                            <small class="text-muted">You can upload up to 5 files, each with a maximum size of 10MB. Only image and PDF files are accepted.</small>
                                            <div id="fileError" class="text-danger mt-1" style="height: 20px; font-size: 12px; display: none;"></div>
                                        </div>
                                    </td>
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

<!-- view leave request modal-->
<div class="modal fade" id="viewLeaveRequestModal" tabindex="-1" aria-labelledby="viewLeaveRequestModalLabel" aria-hidden="true" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 40%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="viewLeaveRequestModalLabel">View Leave Request</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-borderless p-0 compact-table">
                        <tbody>
                            <tr>
                                <td class="w-25"><strong>Type:</strong></td>
                                <td id="showType"></td>
                            </tr>
                            <tr>
                                <td><strong>Date Range:</strong></td>
                                <td id="showDateRange"></td>
                            </tr>
                            <tr id="half-day-row">
                                <td><strong>Half-day/s:</strong></td>
                                <td id="showHalfDay"></td>
                            </tr>
                            <tr>
                                <td><strong>Total Day/s:</strong></td>
                                <td id="showTotalDays"></td>
                            </tr>
                            <tr>
                                <td><strong>Reason:</strong></td>
                                <td id="showReason"></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td id="showStatus"></td>
                            </tr>
                            <tr>
                            <tr>
                                <td><strong>Attachment/s:</strong></td>
                                <td>
                                    <div class="col-12">
                                        <div id="viewMedia" class="d-flex vetical-align-top">
                                        </div>
                                    </div>
                                </td>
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

<!-- Zoomed media modal -->
<div id="zoomedImageModal" class="modal fade" tabindex="-1" aria-labelledby="zoomedImageModalLabel">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 70%; max-height: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="zoomedImageModalLabel">Zoomed Attachment/s</h4>
                <button type="button" data-bs-dismiss="modal" class="btn-close" aria-label="Close"></button>
            </div>
            <div class="d-flex modal-body align-items-center justify-content-center" style="min-height: 60vh;">
                <div id="modalZoomedMediaContainer" class="text-center d-flex justify-content-center" style="width: 100%; height: 100%;">
                    <img id="modalZoomedImage" src="" alt="Zoomed Image" class="img-fluid"
                        style="max-width: 100%; max-height: 70vh; object-fit: contain; display: none;">

                    <iframe id="modalZoomedPdf" style="width: 100%; height: 70vh; border: none; display: none;"></iframe>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button id="prevImage" class="btn custom-btn">&lt; Prev</button>
                <button id="nextImage" class="btn custom-btn">Next &gt;</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('employee-leaves-calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 'auto',
            contentHeight: 500,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            aspectRatio: 1.5,
            events: {
                url: '{{ route("employee-display-calendar-events") }}',
                method: 'POST',
                extraParams: function() {
                    return {
                        _token: '{{ csrf_token() }}'
                    };
                }
            },
            handleWindowResize: !0,
            windowResizeDelay: 100,
            eventClick: function(info) {
                let endDate = new Date(info.event.end);
                endDate.setDate(endDate.getDate() - 1);

                let description = "";

                if (info.event.start.toDateString() === endDate.toDateString()) {
                    description += info.event.start.toDateString();
                } else {
                    description += info.event.start.toDateString() +
                        " to " + endDate.toDateString();
                }

                Swal.fire({
                    title: info.event.title,
                    html: description,
                    icon: "info",
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "OK"
                });
            }
        });
        calendar.render();

        const form = document.getElementById("createLeaveRequestForm");

        const dateRangeStartField = document.getElementById("dateRangeStart");
        const dateRangeEndField = document.getElementById("dateRangeEnd");

        // Check if start and end dates are the same
        dateRangeStartField.addEventListener('change', checkDates);
        dateRangeEndField.addEventListener('change', checkDates);

        // Hide end date half-day checkbox if dates are the same
        function checkDates() {
            const startDate = dateRangeStartField.value;
            const endDate = dateRangeEndField.value;

            if (startDate && endDate && startDate === endDate) {
                document.getElementById('end_isHalf').checked = false;
                document.getElementById("end-half-row").style.display = "none";
            } else {
                document.getElementById("end-half-row").style.display = "block";
            }
        }

        form.addEventListener("submit", function(event) {
            event.preventDefault();

            const requestTypeField = document.getElementById("requestType");

            // validate dates and attachment
            const validDates = validateDates();
            const validAttachments = validateAttachments();

            // console.log('Dates Valid:', validDates);
            // console.log('Attachments Valid:', validAttachments);

            if (!validDates || !validAttachments) {
                // console.log('Form submission blocked due to validation errors.');

                let errorMessage = '';

                if (!validDates) {
                    errorMessage += 'Please enter a valid date range.\n';
                }

                if (!validAttachments) {
                    errorMessage += 'Please ensure the attachments are valid (size, quantity).\n';
                }

                Swal.fire({
                    title: "Form Validation Errors",
                    text: errorMessage,
                    icon: "error",
                    confirmButtonText: "OK"
                });

                return;
            }

            let requestData = {};
            requestData.requestType = requestTypeField.value;
            requestData.dateRangeStart = dateRangeStartField.value;
            requestData.dateRangeEnd = dateRangeEndField.value;
            requestData.start_isHalf = document.getElementById("start_isHalf").value;
            requestData.end_isHalf = document.getElementById("end_isHalf").value;

            fetch("{{ route('employee-check-leave-credits') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.insufficientBalance) {
                        Swal.fire({
                            title: "Error!",
                            html: "You have insufficient credit balance for this request type.",
                            icon: "error",
                            confirmButtonColor: "#DC3545",
                            confirmButtonText: "OK"
                        });
                    } else {
                        // console.log('Form submitted successfully');
                        form.submit();
                    }
                })
                .catch(error => {
                    console.log('Error during fetch request:', error);
                });
        });
    });

    $(document).ready(function() {
        $('.viewLeaveRequest').click(function() {
            let modal = $('#viewLeaveRequestModal');

            modal.find('#showType').text($(this).data('type'));
            modal.find('#showDateRange').text($(this).data('date-range'));
            modal.find('#showTotalDays').text($(this).data('total-days'));
            modal.find('#showReason').text($(this).data('reason'));
            modal.find('#showStatus').text($(this).data('status'));

            if ($(this).data('start-half') || $(this).data('end-half')) {
                modal.find('#half-day-row').removeClass('d-none');

                $halfDays = "";

                if ($(this).data('start-half') && $(this).data('end-half')) {
                    $halfDays = $(this).data('start-date') + " and " + $(this).data('end-date');
                } else if ($(this).data('start-half')) {
                    $halfDays = $(this).data('start-date');
                } else {
                    $halfDays = $(this).data('end-date');
                }

                modal.find('#showHalfDay').text($halfDays);
            } else {
                modal.find('#half-day-row').addClass('d-none');
            }

            if ($(this).data('status') === "Pending") {
                modal.find('#admin-message').addClass('d-none');
            } else {
                modal.find('#admin-message').removeClass('d-none');
                modal.find('#showAdminMessage').text($(this).data('admin-message'));
            }
        });
    });

    let formChanged = false;
    const leaveForm = document.getElementById("createLeaveRequestForm");

    leaveForm.addEventListener("input", () => {
        formChanged = true;
    });

    document.getElementById('cancel-btn').addEventListener('click', function handler(event) {
        event.preventDefault();

        const form = document.querySelector("#createLeaveRequestForm");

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
                    document.getElementById('createLeaveRequestForm').reset();
                    form.querySelectorAll(".error-message").forEach(error => error.remove());
                    formChanged = false;
                } else {
                    var createLeaveRequestForm = new bootstrap.Modal(document.getElementById('createLeaveRequestModal'));
                    createLeaveRequestForm.show();
                }
            });
        }
    });

    // error messages
    const showErrorMessage = (elementId, message) => {
        const errorDiv = document.getElementById(elementId);
        const errorMessageClass = 'error-message';

        if (message) {
            errorDiv.classList.add(errorMessageClass);
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
        } else {
            errorDiv.classList.remove(errorMessageClass);
            errorDiv.style.display = 'none';
        }
    };

    const form = document.getElementById('createLeaveRequestForm');
    const requestType = document.getElementById('requestType');
    const startDateInput = document.getElementById('dateRangeStart');
    const endDateInput = document.getElementById('dateRangeEnd');
    const fileInput = document.getElementById('attachment');

    const today = new Date();
    const nextYear = new Date();
    nextYear.setFullYear(today.getFullYear() + 1);

    const lastMonth = new Date();
    lastMonth.setMonth(today.getMonth() - 1); // 1 month in the past

    const normalizeDate = (date) => {
        const normalized = new Date(date);
        normalized.setHours(0, 0, 0, 0);
        return normalized;
    };

    const formatDate = (date) => date.toISOString().split('T')[0];

    startDateInput.min = formatDate(today);
    startDateInput.max = formatDate(nextYear);
    endDateInput.min = formatDate(today);
    endDateInput.max = formatDate(nextYear);

    const updateDateConstraints = () => {
        const leaveType = requestType.value;

        if (leaveType === 'Sick Leave') {
            // sick seave: allow past month date
            startDateInput.min = formatDate(lastMonth);
            endDateInput.min = formatDate(lastMonth);
        } else {
            // vacation vleave: no past dates
            startDateInput.min = formatDate(today);
            endDateInput.min = formatDate(today);
        }

        startDateInput.max = formatDate(nextYear);
        endDateInput.max = formatDate(nextYear);
    };

    // validate date inputs
    const validateDates = () => {
        const leaveType = requestType.value;
        const startDateValue = startDateInput.value;
        const endDateValue = endDateInput.value;

        const startDate = startDateValue ? normalizeDate(new Date(startDateValue)) : null;
        const endDate = endDateValue ? normalizeDate(new Date(endDateValue)) : null;
        const todayNormalized = normalizeDate(today);
        const tomorrowNormalized = normalizeDate(new Date(today));
        tomorrowNormalized.setDate(today.getDate() + 1);
        const lastMonthNormalized = normalizeDate(lastMonth);

        showErrorMessage('startDateError', '');
        showErrorMessage('endDateError', '');

        let isValid = true;

        if (startDate) {
            // console.log('Validating start date:', startDate);

            if (leaveType === 'Sick Leave') {
                // sick leave: allow past month
                if (startDate < lastMonthNormalized) {
                    showErrorMessage('startDateError', 'Start date cannot be older than 1 month.');
                    // console.log('Start date is too old for Sick Leave');
                    isValid = false;
                }
            } else if (leaveType === 'Vacation Leave') {
                // vacation leave: future dates only excluding the next day
                if (startDate <= tomorrowNormalized) {
                    showErrorMessage('startDateError', 'Start date must be at least 2 days in the future.');
                    // console.log('Start date is too soon for Vacation Leave');
                    isValid = false;
                }
            } else {
                if (startDate < todayNormalized) {
                    showErrorMessage('startDateError', 'Start date cannot be in the past.');
                    // console.log('Start date is in the past for other leave types');
                    isValid = false;
                }
            }
            if (startDate > nextYear) {
                showErrorMessage('startDateError', 'Start date cannot exceed 1 year from today.');
                // console.log('Start date exceeds 1 year from today');
                isValid = false;
            }

            if (startDate && (startDate.getDay() === 0 || startDate.getDay() === 6)) {
                showErrorMessage('startDateError', 'Start date cannot be on a weekend.');
                // console.log('Start date is on a weekend.');
                isValid = false;
            }

            endDateInput.min = formatDate(startDate);
            // console.log('Updated min date for end date input:', formatDate(startDate));
        } else {
            endDateInput.removeAttribute('min');
            // console.log('No start date entered, removing min for end date');
        }

        if (endDate) {
            // console.log('Validating end date:', endDate);

            if (startDate && endDate < startDate) {
                showErrorMessage('endDateError', 'End date cannot be earlier than start date.');
                // console.log('End date is earlier than start date');
                isValid = false;
            }

            if (endDate > nextYear) {
                showErrorMessage('endDateError', 'End date cannot exceed 1 year from today.');
                // console.log('End date exceeds 1 year from today');
                isValid = false;
            }

            if (endDate && (endDate.getDay() === 0 || endDate.getDay() === 6)) {
                showErrorMessage('endDateError', 'End date cannot be on a weekend.');
                // console.log('End date is on a weekend.');
                isValid = false;
            }
        }
        // console.log('Validation result:', isValid ? 'Valid' : 'Invalid');
        return isValid;
    };

    // validate attachments
    const validateAttachments = () => {
        const files = fileInput.files;
        const maxFiles = 5;
        const maxFileSize = 10 * 1024 * 1024; // 10 MB
        let isValid = true;
        let errorMessage = '';

        if (files.length > maxFiles) {
            errorMessage = `You can only upload a maximum of ${maxFiles} files.`;
            isValid = false;
        } else {
            for (const file of files) {
                if (file.size > maxFileSize) {
                    errorMessage = `File "${file.name}" exceeds 10MB.`;
                    isValid = false;
                    break;
                }
            }
        }

        showErrorMessage('fileError', errorMessage);
        return isValid;
    };

    requestType.addEventListener('change', () => {
        updateDateConstraints();
        validateDates();
    });

    startDateInput.addEventListener('change', validateDates);
    endDateInput.addEventListener('change', validateDates);
    fileInput.addEventListener('change', validateAttachments);
</script>

<script>
    // ==============================
    document.addEventListener("DOMContentLoaded", function() {
        const zoomedImageModalElement = document.getElementById("zoomedImageModal");
        const zoomedImageModal = new bootstrap.Modal(zoomedImageModalElement, {
            backdrop: true,
            keyboard: false
        });

        const viewLeaveRequestModalElement = document.getElementById("viewLeaveRequestModal");
        const viewLeaveRequestModal = new bootstrap.Modal(viewLeaveRequestModalElement);

        const viewMediaContainer = document.getElementById("viewMedia");
        const modalZoomedImage = document.getElementById("modalZoomedImage");
        const modalZoomedPdf = document.getElementById("modalZoomedPdf");
        const prevButton = document.getElementById("prevImage");
        const nextButton = document.getElementById("nextImage");

        let mediaItems = [];
        let currentIndex = 0;

        viewMediaContainer.addEventListener("click", function(event) {
            const target = event.target.closest(".clickable-media");

            if (target) {
                const src = target.getAttribute("data-src");

                mediaItems = Array.from(viewMediaContainer.querySelectorAll(".clickable-media")).map(media => ({
                    src: media.getAttribute("data-src"),
                    type: media.getAttribute("data-type")
                }));

                currentIndex = mediaItems.findIndex(item => item.src === src);

                updateZoomedMedia(currentIndex);
                zoomedImageModal.show();
                updateNavigationButtons();
            }
        });

        function updateMedia(index) {
            if (index >= 0 && index < mediaItems.length) {
                currentIndex = index;
                updateZoomedMedia(currentIndex);
                updateNavigationButtons();
            }
        }

        function updateZoomedMedia(index) {
            const mediaItem = mediaItems[index];

            if (mediaItem.type === "img") {
                modalZoomedImage.src = mediaItem.src;
                modalZoomedImage.style.display = "block";
                modalZoomedPdf.style.display = "none";
            } else if (mediaItem.type === "pdf") {
                modalZoomedPdf.src = mediaItem.src;
                modalZoomedPdf.style.display = "block";
                modalZoomedImage.style.display = "none";
            }
        }

        function updateNavigationButtons() {
            const hasMultipleMedia = mediaItems.length > 1;

            prevButton.style.display = hasMultipleMedia ? "inline-block" : "none";
            nextButton.style.display = hasMultipleMedia ? "inline-block" : "none";

            prevButton.disabled = currentIndex === 0;
            nextButton.disabled = currentIndex === mediaItems.length - 1;
        }

        prevButton.addEventListener("click", function(event) {
            event.preventDefault();
            updateMedia(currentIndex - 1);
        });

        nextButton.addEventListener("click", function(event) {
            event.preventDefault();
            updateMedia(currentIndex + 1);
        });

        document.querySelectorAll(".viewLeaveRequest").forEach(button => {
            button.addEventListener("click", function() {
                const media = this.getAttribute("data-images") || "";
                const viewMediaDiv = document.getElementById("viewMedia");
                viewMediaDiv.innerHTML = "";

                if (media.trim() !== "") {
                    const mediaObjects = JSON.parse(media);
                    if (mediaObjects.length > 0) {
                        mediaObjects.forEach(item => {
                            let filePath = item.trim();

                            if (!filePath.startsWith("/") && !filePath.startsWith("http")) {
                                filePath = "/" + filePath;
                            }

                            if (filePath.endsWith(".pdf")) {
                                // pdf preview
                                const pdfWrapper = document.createElement("div");
                                pdfWrapper.className = "clickable-media pdf-wrapper me-2 position-relative";
                                pdfWrapper.setAttribute("data-src", filePath);
                                pdfWrapper.setAttribute("data-type", "pdf");
                                pdfWrapper.style.display = "inline-block";
                                pdfWrapper.style.cursor = "pointer";

                                const pdfElement = document.createElement("object");
                                pdfElement.data = filePath;
                                pdfElement.type = "application/pdf";
                                pdfElement.className = "pdf-thumbnail";
                                pdfElement.style.width = "200px";
                                pdfElement.style.height = "230px";

                                const overlay = document.createElement("div");
                                overlay.className = "pdf-overlay";
                                overlay.style.position = "absolute";
                                overlay.style.top = "0";
                                overlay.style.left = "0";
                                overlay.style.width = "100%";
                                overlay.style.height = "100%";
                                overlay.style.background = "rgba(0, 0, 0, 0)";
                                overlay.style.zIndex = "2";

                                pdfWrapper.appendChild(pdfElement);
                                pdfWrapper.appendChild(overlay);
                                viewMediaDiv.appendChild(pdfWrapper);

                                // image preview
                            } else if (filePath.match(/\.(jpg|jpeg|png|gif)$/i)) {
                                const imgWrapper = document.createElement("div");
                                imgWrapper.className = "clickable-media me-2";
                                imgWrapper.setAttribute("data-src", filePath);
                                imgWrapper.setAttribute("data-type", "img");
                                imgWrapper.style.display = "inline-block";
                                imgWrapper.style.cursor = "pointer";

                                const imgElement = document.createElement("img");
                                imgElement.src = `${filePath}?t=${new Date().getTime()}`;
                                imgElement.alt = "Report Image";
                                imgElement.className = "img-thumbnail";
                                imgElement.style.maxWidth = "200px";
                                imgElement.style.maxHeight = "230px";
                                imgElement.style.objectFit = "cover";
                                imgElement.onerror = () => {
                                    imgElement.src = "/path/to/placeholder.jpg";
                                };

                                imgWrapper.appendChild(imgElement);
                                viewMediaDiv.appendChild(imgWrapper);
                            }
                        });
                    } else {
                        viewMediaDiv.classList.add("text-muted");
                        viewMediaDiv.innerHTML = "<p>No media included</p>";
                    }
                } else {
                    viewMediaDiv.classList.add("text-muted");
                    viewMediaDiv.innerHTML = "<p>No media included</p>";
                }
            });
        });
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
        title: 'Leave request created.'
    });
</script>
@endif

@endsection