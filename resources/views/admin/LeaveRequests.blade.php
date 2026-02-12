@extends('layout/AdminLayout')

@section('title', 'Leave Requests')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<style>
    #leaveRequests th,
    #leaveRequests td,
    #creditStatusTable th,
    #creditStatusTable td {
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
        <div class="card-body calendar-container">
            <h3>Employee Leaves Calendar</h3>
            <div id="leaves-calendar"></div>
        </div>
    </div>

    <!-- credit status table -->
    <div class="card content-card mb-4 mt-4">
        <div class="card-body">
            <h3>Credit Status Table</h3>
            <div class="table-responsive">
                <table id="creditStatusTable" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th colspan="1 border-start border-top"></th>
                            <th colspan="3" class="text-center border-start border-end ">Sick Leave</th>
                            <th colspan="3" class="text-center">Vacation Leave</th>

                        </tr>
                        <tr>
                            <th class="border-end">Name</th>
                            <th class="text-center">Credit</th>
                            <th class="text-center">Availed</th>
                            <th class="text-center border-end">Balance</th>
                            <th class="text-center">Credit</th>
                            <th class="text-center">Availed</th>
                            <th class="text-center">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                        @php
                        $sickLeaveBalance = $employee->leaveCredits->sickLeaveCredit - $employee->leaveCredits->sickLeaveAvailed;
                        $vacationLeaveBalance = $employee->leaveCredits->vacationLeaveCredit - $employee->leaveCredits->vacationLeaveAvailed;
                        @endphp
                        <tr>
                            <td class=" border-end">{{ $employee->firstName }} {{ $employee->lastName }}</td>
                            <td class="text-center">{{ $employee->leaveCredits->sickLeaveCredit }}</td>
                            <td class="text-center">{{ $employee->leaveCredits->sickLeaveAvailed }}</td>
                            <td class="text-center border-end">{{ $sickLeaveBalance }}</td>
                            <td class="text-center">{{ $employee->leaveCredits->vacationLeaveCredit }}</td>
                            <td class="text-center">{{ $employee->leaveCredits->vacationLeaveAvailed }}</td>
                            <td class="text-center">{{ $vacationLeaveBalance }}</td>
                        </tr>
                        @endforeach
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
                <table id="leaveRequests" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Name</th>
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
                            <td>{{ $request->employee->firstName }} {{ $request->employee->lastName }}</td>
                            <td>{{ $request->requestType }}</td>
                            <td>
                                @if ($start->isSameDay($end))
                                {{ $start->format('F j, Y') }}
                                @else
                                {{ $start->format('F j, Y') }} to {{ $end->format('F j, Y') }}
                                @endif
                            </td>
                            <td class="text-center">{{ $totalDays }}</td>
                            <td>{{ \Carbon\Carbon::parse($request->created_at)->isoFormat('MMMM DD YYYY, h:mm a') }}</td>
                            <td>{{ $request->status }}</td>
                            <td>
                                <button class="btn custom-btn-blue viewLeaveRequest" id="viewLeaveRequest" type="button" data-bs-toggle="modal" data-bs-target="#viewLeaveRequestModal"
                                    data-request-id="{{ $request->requestID }}"
                                    data-user-id="{{ $request->employee->userID }}"
                                    data-name="{{ $request->employee->firstName }} {{ $request->employee->lastName }}"
                                    data-type="{{ $request->requestType }}"
                                    data-date-range="{{ $start->isSameDay($end) ? $start->format('F j, Y') : $start->format('F j, Y') . ' to ' . $end->format('F j, Y') }}"
                                    data-start-date="{{ $start->format('F j') }}"
                                    data-end-date="{{ $end->format('F j') }}"
                                    data-start-half="{{ $request->start_isHalf }}"
                                    data-end-half="{{ $request->end_isHalf }}"
                                    data-total-days="{{ $totalDays }} {{ $totalDays > 1 ? 'days' : 'day' }}"
                                    data-reason="{{ $request->requestorMessage }}"
                                    data-balance="{{ $request->requestType === 'Sick Leave' ? $request->leaveCredits->sickLeaveCredit - $request->leaveCredits->sickLeaveAvailed : $request->leaveCredits->vacationLeaveCredit - $request->leaveCredits->vacationLeaveAvailed }}"
                                    data-cost="{{ $totalDays }}"
                                    data-status="{{ $request->status }}"
                                    data-admin-message="{{ $request->adminMessage }}"
                                    data-images='@json($request->requestAttachments->pluck("attachmentLink"))'>{{ $request->status === "Pending" ? 'Review' : 'View' }}</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- create leave request modal -->
<div class="modal fade" id="createLeaveRequestModal" tabindex="-1" aria-labelledby="createLeaveRequestModalLabel" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="createLeaveRequestModalLabel">Create Leave Request</h2>
            </div>
            <form method="post" action="{{ route('admin-store-leave-request') }}" id="createLeaveRequestForm" enctype="multipart/form-data">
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
                                    <td colspan="5"><textarea class="form-control form-control-sm" id="requestorMessage" name="requestorMessage" rows="3" placeholder="Enter Reason here" maxlength="255" required></textarea></td>
                                </tr>
                                <tr>
                                    <td id="td-content"><strong>Attachments:</strong><span class="optional-field"> (Optional)</span></td>
                                    <td>
                                        <div class="col-12">
                                            <input type="file" class="form-control form-control-sm" id="attachment" name="attachments[]" accept="image/jpeg, image/jpg, image/png, image/gif, image/webp, image/bmp, image/tiff, .pdf" multiple />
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

<!-- review leave request modal-->
<div class="modal fade" id="viewLeaveRequestModal" tabindex="-1" aria-labelledby="viewLeaveRequestModalLabel" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 40% !important; max-height: 55vh !important;">
        <div class="modal-content" style="max-width: 100% !important; max-height: 100% !important;">
            <div class="modal-header">
                <h2 class="modal-title" id="viewLeaveRequestModalLabel"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: calc(65vh - 56px); overflow-y: auto;">
                <div class="table-responsive">
                    <table class="table table-borderless p-0 compact-table">
                        <tbody>
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td id="showName"></td>
                            </tr>
                            <tr>
                                <td><strong>Type:</strong></td>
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
                            <tr id="balance-row">
                                <td><strong id="showBalanceLabel"></strong></td>
                                <td id="showBalance"></td>
                            </tr>
                            <tr>
                                <td><strong>Credit Cost:</strong></td>
                                <td id="showCost"></td>
                            </tr>
                            <tr id="new-balance-row">
                                <td><strong>Balance After Approval:</strong></td>
                                <td id="showNewBalance"></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td id="showStatus"></td>
                            </tr>
                            <tr id="admin-message">
                                <td><strong>Admin Message:</strong></td>
                                <td id="showAdminMessage"></td>
                            </tr>
                            <tr>
                                <td><strong>Attachment/s:</strong></td>
                                <td>
                                    <div class="col-12">
                                        <div id="viewMedia" class="d-flex flex-wrap align-items-start">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-center" id="admin-action-buttons">
                <form action="{{ route('admin-deny-leave-request') }}" method="POST" id="deny-leave-request-form">
                    @method('PATCH')
                    @csrf
                    <input type="hidden" id="denyID" name="requestID" required>
                    <input type="hidden" id="denyUserID" name="userID" required>
                    <input type="hidden" id="denyMessage" name="adminMessage">
                    <a class="m-0 p-0" id="deny-request-btn">
                        <button class="btn btn-danger" id="denyRequest" type="submit">
                            Deny
                        </button>
                    </a>
                </form>
                <form action="{{ route('admin-approve-leave-request') }}" method="POST" id="approve-leave-request-form">
                    @method('PATCH')
                    @csrf
                    <input type="hidden" id="approveID" name="requestID" required>
                    <input type="hidden" id="approveUserID" name="userID" required>
                    <input type="hidden" id="approveRequestType" name="requestType" required>
                    <input type="hidden" id="approveCost" name="cost" required>
                    <a class="m-0 p-0" id="approve-request-btn">
                        <button class="btn btn-approve" id="approveRequest" type="submit">
                            Approve
                        </button>
                    </a>
                </form>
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
    document.querySelectorAll('.viewLeaveRequest').forEach(button => {
        button.addEventListener('click', function() {
            const type = this.getAttribute('data-type');

            if (type === 'Leave Without Pay') {
                $('#showCost').closest('tr').hide();
            } else {
                $('#showCost').closest('tr').show();
            }
        });
    });

    $(document).ready(function() {
        $('#creditStatusTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            columnDefs: [{
                orderable: false,
                targets: 0
            }]
        });
    });


    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('leaves-calendar');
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
                url: '{{ route("admin-display-calendar-events") }}',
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

            fetch("{{ route('admin-check-leave-credits') }}", {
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

            modal.find('#approveID').val($(this).data('request-id'));
            modal.find('#denyID').val($(this).data('request-id'));

            modal.find('#approveUserID').val($(this).data('user-id'));
            modal.find('#denyUserID').val($(this).data('user-id'));

            modal.find('#approveRequestType').val($(this).data('type'));
            modal.find('#approveCost').val($(this).data('cost'));

            modal.find('#showName').text($(this).data('name'));
            modal.find('#showType').text($(this).data('type'));
            modal.find('#showDateRange').text($(this).data('date-range'));
            modal.find('#showTotalDays').text($(this).data('total-days'));
            modal.find('#showReason').text($(this).data('reason'));
            modal.find('#showBalance').text($(this).data('balance'));
            modal.find('#showCost').text($(this).data('cost'));
            modal.find('#showNewBalance').text($(this).data('balance') - $(this).data('cost'));
            modal.find('#showStatus').text($(this).data('status'));

            if ($(this).data('type') === "Sick Leave") {
                modal.find('#showBalanceLabel').text('Sick Leave Balance:');
            } else {
                modal.find('#showBalanceLabel').text('Vacation Leave Balance:');
            }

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

            if ($(this).data('balance') - $(this).data('cost') < 0) {
                modal.find('#showNewBalance').addClass('text-danger');
                modal.find('#showNewBalance').addClass('fw-bold');
            }

            if ($(this).data('status') !== "Pending") {
                modal.find('#viewLeaveRequestModalLabel').text('View Leave Request');
                modal.find('#balance-row').addClass('d-none');
                modal.find('#new-balance-row').addClass('d-none');
                modal.find('#admin-message').removeClass('d-none');
                modal.find('#showAdminMessage').text($(this).data('admin-message'));
                modal.find('#admin-action-buttons').addClass('d-none');
            } else {
                modal.find('#viewLeaveRequestModalLabel').text('Review Leave Request');
                modal.find('#admin-message').addClass('d-none');
                modal.find('#admin-action-buttons').removeClass('d-none');

                if ($(this).data('type') === 'Sick Leave' || $(this).data('type') === 'Vacation Leave') {
                    modal.find('#balance-row').removeClass('d-none');
                    modal.find('#new-balance-row').removeClass('d-none');
                } else {
                    modal.find('#balance-row').addClass('d-none');
                    modal.find('#new-balance-row').addClass('d-none');
                }
            }

            $('#denyRequest').click(async function(e) {
                e.preventDefault();

                const {
                    value: text
                } = await Swal.fire({
                    input: "textarea",
                    title: "Reason for Denial",
                    inputLabel: "Please provide a reason:",
                    inputPlaceholder: "Type your message here...",
                    inputAttributes: {
                        "aria-label": "Type your message here",
                        "required": true
                    },
                    showCancelButton: true,
                    reverseButtons: true,
                    confirmButtonText: "Submit",
                    cancelButtonText: "Return",
                    confirmButtonColor: "#28a745"
                });
                if (text) {
                    modal.find('#denyMessage').val(text);
                    $('#deny-leave-request-form').submit();
                }
            });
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
            // sick leave: allow past month date
            startDateInput.min = formatDate(lastMonth);
            endDateInput.min = formatDate(lastMonth);
        } else {
            // vacation leave: no past dates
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

    // logs date picker
    $(document).ready(function() {
        var table = $('#leaveRequestsLogs').DataTable();

        function customFilter(settings, data, dataIndex) {
            const employee = $('#employee').val().toLowerCase();
            const startDate = $('#start-date').val();
            const endDate = $('#end-date').val();

            const rowEmployee = data[0].toLowerCase(); // employee name
            const rowDateRange = data[2]; // date range column

            const rowDateParts = rowDateRange.split(' to ');
            const rowStartDate = new Date(rowDateParts[0]);
            const rowEndDate = new Date(rowDateParts[1] || rowDateParts[0]);

            const inputStartDate = startDate ? new Date(startDate) : null;
            const inputEndDate = endDate ? new Date(endDate) : null;

            // esure that the comparison works even with empty inputs
            const matchEmployee = !employee || rowEmployee.includes(employee);

            const isOverlapping = (
                (!inputStartDate || rowEndDate >= inputStartDate) && // end date is after or on the filter start date
                (!inputEndDate || rowStartDate <= inputEndDate) // start date is before or on the filter end date
            );

            return matchEmployee && isOverlapping;
        }

        // filter on the "Filter" button click
        $('#filter').on('click', function() {
            $.fn.dataTable.ext.search = []; // clear any existing filters

            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                const employee = $('#employee').val()?.toLowerCase() || '';
                const startDate = $('#start-date').val();
                const endDate = $('#end-date').val();

                const rowEmployee = data[0].toLowerCase();
                const rowDateRange = data[2];

                const rowDateParts = rowDateRange.split(' to ');

                const rowStart = parseDateFromString(rowDateParts[0].trim());
                const rowEnd = rowDateParts[1] ?
                    parseDateFromString(rowDateParts[1].trim()) :
                    rowStart;

                const inputStart = startDate ? new Date(startDate + 'T00:00:00') : null;
                const inputEnd = endDate ? new Date(endDate + 'T23:59:59') : null;

                const employeeMatch = !employee || rowEmployee.includes(employee);

                // overlap logic
                const isOverlapping = (
                    (!inputStart || rowEnd >= inputStart) &&
                    (!inputEnd || rowStart <= inputEnd)
                );

                return employeeMatch && isOverlapping;
            });

            function parseDateFromString(dateStr) {
                const parsed = Date.parse(dateStr);
                return isNaN(parsed) ? null : new Date(parsed);
            }

            table.draw();
        });


        $('#clear').on('click', function() {
            $('#employee').val('');
            $('#start-date').val('');
            $('#end-date').val('');
            $.fn.dataTable.ext.search = [];
            table.search('').columns().search('').draw();
        });

        // generate pdf
        $('#generate-pdf').on('click', function() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();

            const employeeRaw = $('#employee').val().trim();
            const employee = employeeRaw ? employeeRaw.replace(/\s+/g, '_') : 'All_Employees';
            const startDate = $('#start-date').val();
            const endDate = $('#end-date').val();

            const displayName = employeeRaw || 'All Employees';

            // filename
            let filename = 'Leave Logs';
            if (employee) filename += `_${employee}`;
            if (startDate && endDate) {
                filename += `_${startDate}_to_${endDate}`;
            } else if (startDate) {
                filename += `_from_${startDate}`;
            } else if (endDate) {
                filename += `_until_${endDate}`;
            }
            filename += '.pdf';

            // title
            let titleText = 'Leave Requests Logs';
            if (employeeRaw) {
                titleText += ` of ${employeeRaw}`;
            }
            if (startDate && endDate) {
                titleText += ` from ${new Date(startDate).toLocaleDateString()} until ${new Date(endDate).toLocaleDateString()}`;
            } else if (startDate) {
                titleText += ` from ${new Date(startDate).toLocaleDateString()}`;
            } else if (endDate) {
                titleText += ` until ${new Date(endDate).toLocaleDateString()}`;
            }

            // pdf text setup 
            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(255, 213, 2);

            const pageWidth = doc.internal.pageSize.width;
            const maxTextWidth = pageWidth - 40; // 20px margin on both sides
            const wrappedTitle = doc.splitTextToSize(titleText, maxTextWidth);

            const titleY = 20;
            doc.text(wrappedTitle, pageWidth / 2, titleY, {
                align: 'center'
            });

            const afterTitleY = titleY + (wrappedTitle.length * 8) + 5;

            // horizontal line
            doc.setLineWidth(1);
            doc.setDrawColor(255, 213, 2);
            doc.line(14, afterTitleY, pageWidth - 14, afterTitleY);

            // table rows
            const rows = [];
            table.rows({
                filter: 'applied'
            }).every(function() {
                const data = this.data();
                rows.push([data[0], data[1], data[2], data[3]]);
            });

            // table
            doc.autoTable({
                startY: afterTitleY + 5,
                head: [
                    ['Name', 'Type', 'Date Range', 'Reason']
                ],
                body: rows,
                styles: {
                    fontSize: 9,
                    cellPadding: {
                        top: 3,
                        right: 2,
                        bottom: 3,
                        left: 2
                    },
                    textColor: [0, 0, 0],
                    lineWidth: 0.3,
                    lineColor: [255, 255, 255],
                    halign: 'left',
                },
                headStyles: {
                    fillColor: [255, 213, 2],
                    textColor: [255, 255, 255],
                    fontStyle: 'bold',
                    halign: 'center',
                    fontSize: 10,
                    textTransform: 'uppercase',
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245],
                },
                margin: {
                    top: 20
                },
            });

            // footer
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(85, 85, 85);

            const footerText = '© 2025 Bayanihan Portal. All rights reserved.';
            const footerWidth = doc.getTextWidth(footerText);
            const footerX = (pageWidth - footerWidth) / 2;

            doc.text(footerText, footerX, doc.autoTable.previous.finalY + 15);

            doc.save(filename);
        });

    });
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

        // Make image and PDF clickable
        viewMediaContainer.addEventListener("click", function(event) {
            const target = event.target.closest(".clickable-media");
            if (target) {
                const type = target.getAttribute("data-type");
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

        // Display media in review modal
        document.querySelectorAll(".viewLeaveRequest").forEach(button => {
            button.addEventListener("click", function() {
                let media = this.getAttribute("data-images") || "";
                let viewMediaDiv = document.getElementById("viewMedia");
                viewMediaDiv.innerHTML = "";

                if (media.trim() !== "") {
                    let mediaObjects = JSON.parse(media);
                    if (mediaObjects.length > 0) {
                        mediaObjects.forEach(item => {
                            let filePath = item.trim();
                            if (filePath.charAt(0) !== "/") {
                                filePath = "/" + filePath;
                            }

                            if (filePath.endsWith('.pdf')) {
                                // PDF with clickable overlay
                                let wrapper = document.createElement("div");
                                wrapper.className = "clickable-media pdf-wrapper me-2 position-relative";
                                wrapper.setAttribute("data-src", filePath);
                                wrapper.setAttribute("data-type", "pdf");
                                wrapper.style.display = "inline-block";
                                wrapper.style.cursor = "pointer";

                                // PDF preview
                                let pdfElement = document.createElement("object");
                                pdfElement.data = filePath;
                                pdfElement.type = "application/pdf";
                                pdfElement.className = "pdf-thumbnail";
                                pdfElement.style.width = "200px";
                                pdfElement.style.height = "230px";

                                // Transparent overlay to capture clicks
                                let overlay = document.createElement("div");
                                overlay.className = "pdf-overlay";
                                overlay.style.position = "absolute";
                                overlay.style.top = "0";
                                overlay.style.left = "0";
                                overlay.style.width = "100%";
                                overlay.style.height = "100%";
                                overlay.style.background = "rgba(0, 0, 0, 0)";
                                overlay.style.zIndex = "2";

                                wrapper.appendChild(pdfElement);
                                wrapper.appendChild(overlay);
                                viewMediaDiv.appendChild(wrapper);
                            } else {
                                // Image preview
                                let imgWrapper = document.createElement("div");
                                imgWrapper.className = "clickable-media me-2";
                                imgWrapper.setAttribute("data-src", filePath);
                                imgWrapper.setAttribute("data-type", "img");
                                imgWrapper.style.display = "inline-block";
                                imgWrapper.style.cursor = "pointer";

                                let imgElement = document.createElement("img");
                                imgElement.src = filePath;
                                imgElement.alt = "Report Image";
                                imgElement.className = "img-thumbnail";
                                imgElement.style.width = "200px";
                                imgElement.style.height = "auto";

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

@if (session('status') === 'approve-success')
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
        title: 'Employee leave request approved.'
    });
</script>
@endif

@if (session('status') === 'deny-success')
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
        title: 'Employee leave request denied.'
    });
</script>
@endif

@endsection