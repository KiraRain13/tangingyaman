@extends('layout/AdminLayout')

@section('title', 'Dashboard')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">
<div class="container-fluid card-container mb-5 p-0">
    <!-- header -->
    <div class="card  header-card">
        <div class="d-flex card-body align-items-center justify-content-between">
            <h3 class="mb-0">Dashboard</h3>
        </div>
    </div>
    @if($totalLogsCount>0 || $totalUserSubmissionCount>0)
    <div class="logs-alert alert alert-warning text-center rounded  mt-4 mb-1 mx-5 "
        style="background-color: #fff3cd; color: #856404; font-weight: 500;">
        <p class="m-0">
            ⚠️
            @if($totalLogsCount == 1)
            There is <strong>1 new request</strong> pending
            @elseif($totalLogsCount > 1)
            There are <strong>{{ $totalLogsCount }} new requests</strong> pending
            @endif

            @if($totalLogsCount > 0 && $totalUserSubmissionCount > 0)
            and
            @endif

            @if($totalUserSubmissionCount == 1)
            <strong>1 new user submission</strong>!
            @elseif($totalUserSubmissionCount > 1)
            <strong>{{ $totalUserSubmissionCount }} new user submissions</strong>!
            @endif <!-- totalLogsCount = reqs, totalUserSubmissionCount = uxp, breports  -->
        </p>
    </div>
    @endif

    <!-- card wrapper -->
    <div class="logs-card d-flex flex-wrap justify-content-center gap-4 mt-4 mx-5">

        <!-- overtime request -->
        <div class="card flex-fill  border-1 p-1 " style="flex: 1 1 calc(20% - 16px); transition: 0.3s; ;">
            <div class="card-body text-center">
                <span class="badge bg-warning text-dark mb-2">Total</span>
                <div class="mb-3">
                    <i class="fa-solid fa-stopwatch fa-2x" style="color: #ffd502;"></i>
                </div>
                <h5 class="card-title fw-bold">Overtime Requests</h5>
                <p class="card-text text-secondary">{{ $overtimeRequests->count() }} Pending</p>
            </div>
        </div>

        <!-- leave requests -->
        <div class="card flex-fill  border-1 p-1 " style="flex: 1 1 calc(20% - 16px); transition: 0.3s; ;">
            <div class="card-body text-center">
                <span class="badge bg-warning text-dark mb-2">Total</span>
                <div class="mb-3">
                    <i class="fas fa-calendar-alt fa-2x" style="color: #ffd502;"></i>
                </div>
                <h5 class="card-title fw-bold">Leave Requests</h5>
                <p class="card-text text-secondary ">
                    {{$leaveRequests->count()}}
                    Pending
                </p>
            </div>
        </div>

        <!-- pending posts -->
        <div class="card flex-fill  border-1 p-1 " style="flex: 1 1 calc(20% - 16px); transition: 0.3s; ;">
            <div class="card-body text-center">
                <span class="badge bg-warning text-dark mb-2">Total</span>
                <div class="mb-3">
                    <i class="fas fa-file-alt fa-2x" style="color: #ffd502;"></i>
                </div>
                <h5 class="card-title fw-bold">Pending Posts</h5>
                <p class="card-text text-secondary ">
                    @php
                    $postCount = $pendingPosts->count();
                    @endphp

                    @if($postCount == 1)
                    {{$postCount}} Post
                    @else
                    {{$postCount}} Posts
                    @endif
                </p>
            </div>
        </div>

        <!-- user feedback -->
        <div class="card flex-fill border-1 p-1" style="flex: 1 1 calc(20% - 16px); transition: 0.3s; ;">
            <div class="card-body text-center">
                <span class="badge bg-warning text-dark mb-2">Weekly</span>
                <div class="mb-3">
                    <i class="fa-solid fa-comment-dots fa-2x" style="color: #ffd502;"></i>
                </div>
                <h5 class="card-title fw-bold">User Feedback</h5>
                <p class="card-text text-secondary">{{$userFeedbacks->count()}} Submitted</p>
            </div>
        </div>

        <!-- beneficiary report -->
        <div class="card flex-fill border-1 p-1" style="flex: 1 1 calc(20% - 16px); transition: 0.3s; ;">
            <div class="card-body text-center">
                <span class="badge bg-warning text-dark mb-2">Weekly</span>
                <div class="mb-3">
                    <i class="fa-solid fa-file fa-2x" style="color: #ffd502;"></i>
                </div>
                <h5 class="card-title fw-bold">Beneficiary Report</h5>
                <p class="card-text text-secondary">
                    @php
                    $count = $beneficiaryReports->count();
                    @endphp

                    @if($count == 1)
                    {{$count}} Report
                    @else
                    {{$count}} Reports
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="logs-table table-container ms-5 me-5 mt-4">
        <!-- requests table -->
        <div class="card mb-3">
            <div class="card-body">
                <h4 class="card-title ps-3 pt-2">Employee Requests Table</h4>
                <div class="table-responsive">
                    <table id="requestsTable" class="table" style="width:100%">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Requester</th>
                                <th>Requested At</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($overtimeRequests as $otr)
                            <tr>
                                <td>Overtime</td>
                                <td>{{ "{$otr->employee->firstName} {$otr->employee->lastName}" }}</td>
                                <td>{{\Carbon\Carbon::parse($otr->created_at)->format('F j, Y, g:iA')}}</td>
                                <td>{{$otr->status}}</td>
                                <td> <a href="{{ route('admin-overtime-requests') }}" class="btn custom-btn-blue">View</a></td>
                            </tr>
                            @endforeach
                            @foreach($leaveRequests as $lreq)
                            <tr>
                                <td>{{$lreq->requestType}}</td>
                                <td>{{ "{$lreq->employee->firstName} {$lreq->employee->lastName}" }}</td>
                                <td>{{\Carbon\Carbon::parse($lreq->created_at)->format('F j, Y, g:iA')}}</td>
                                <td>{{$lreq->status}}</td>
                                <td> <a href="{{ route('admin-leave-requests') }}" class="btn custom-btn-blue">View</a></td>
                            </tr>
                            @endforeach
                            @foreach($pendingPosts as $post)
                            <tr>
                                <td>Post</td>
                                <td>{{ "{$post->userCreator->firstName} {$post->userCreator->lastName}" }}</td>
                                <td>{{\Carbon\Carbon::parse($post->createdAt)->format('F j, Y, g:iA')}}</td>
                                <td>{{$post->postStatus}}</td>
                                <td> <a href="{{ route('admin-pending-post') }}" class="btn custom-btn-blue">View</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- user submissions table -->
        <div class="card ">
            <div class="card-body">
                <h4 class="card-title ps-3 pt-2">User Submissions Table</h4>
                <div class="table-responsive">
                    <table id="submissionsTable" class="table" style="width:100%">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Subject / Category</th>
                                <th>Message / Disaster</th>
                                <th>Submitted On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($userFeedbacks as $usf)
                            <tr>
                                <td>UXP Feedback</td>
                                <td>Feedback ID: {{$usf->feedbackID}} </td>
                                <td>{{Str::limit($usf->feedbackEmail, 25)}}</td>
                                <td>{{Str::limit($usf->feedbackSubject, 25)}}</td>
                                <td>{{Str::limit($usf->feedbackMessage, 25)}}</td>
                                <td>{{ \Carbon\Carbon::parse($usf->created_at)->format('F j, Y, g:iA') }}</td>
                                <td> <a href="{{ route('admin-user-experience-feedback') }}" class="btn custom-btn-blue">View</a></td>
                            </tr>
                            @endforeach
                            @foreach($beneficiaryReports as $bfr)
                            <tr>
                                <td>Beneficiary Report</td>
                                <td>{{$bfr->partner->partnerName}} </td>
                                <td>{{ Str::limit($bfr->partner->user->email, 25) }}</td>
                                <td>{{ Str::limit($bfr->disasterName, 25) }}</td>
                                <td>{{ Str::limit($bfr->reportContent, 25) }}</td>
                                <td>{{ \Carbon\Carbon::parse($bfr->reportCreatedAt)->format('F j, Y, g:iA') }}</td>
                                <td> <a href="{{ route('admin-display-beneficiary-reports') }}" class="btn custom-btn-blue">View</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- privacy policy modal -->
@if($userPrivacyStatus != 'Accepted, Do not Show Again')
<div class="modal fade" id="privacyPolicyModal" tabindex="-1" aria-labelledby="privacyPolicyLabel" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" style="max-width: 70%;">
        <div class=" modal-content p-3">
            <div class="modal-header p-3">
                <h5 class="modal-title fw-bold" id="privacyPolicyLabel">Tanging Yaman Foundation Privacy Policy</h5>
            </div>
            <div class="modal-body" style="white-space: pre-wrap;">
                <br><strong>Date:</strong> April 02, 2025

                <br><strong>Who We Are</strong><br>
                The organization is devoted to protecting the privacy and security of its employees and external stakeholders/partners’ personal data that is collected from the use of the web portal. This policy shall explain how we collect, use, disclose, and safeguard the information that flows within the organization in compliance with the applicable data protection laws and regulations of the country, such as Philippine Data Privacy Act of 2012 (Republic Act No.10173).

                By engaging with or participating in our foundation’s web portal (e.g. as an employee or partner), you acknowledge and comply with the terms of this policy.

                <br><strong>The Data We Collect & Purpose of Processing</strong><br>
                Tanging Yaman may collect the data provided for by employees and partners such as:

                <strong>Employees</strong>:
                - Name, contact details, and other personal information
                - Emergency contact details
                - Information or data provided to website input forms

                <strong>Partners</strong>:
                - Business contact information
                - Possible collaborative community events proposal details
                - Information or data provided to website input forms

                The foundation’s data collection process is for the purpose of:
                - Maintaining employee records, including secured logging of data for HR administration and operational requirements
                - Administering employment relationships
                - Complying with legal obligations
                - Ensuring operational efficiency
                - Protecting the security of systems and stakeholders
                - Fulfilling mission-driven activities
                - Safeguarding the welfare of employees, partners, and beneficiaries

                *Sensitive data (e.g. health records, religious affiliations) will only be processed with explicitly given consent or where it is legally required.

                <br><strong>How We Gather Data, Secure it, and Retain it</strong><br>
                Tanging Yaman Foundation collects personal data directly from employees and partners through system use, submitted forms, login activities, and how they use the internal systems. This includes names, contact details, and, for partners, information such as the name of the organization, coordinator or handler name, partner category (e.g. diocesan parish, school, NGO), and coverage area. For guest users, we collect data from their user experience feedback submissions, including their email address, the subject of their feedback, and their message content. We only collect what’s necessary to support our operations, fulfill legal requirements, and ensure the safety and well-being of everyone involved in the organization.

                To keep your information safe, we use password-protected systems, role-based access, time-based auto-logout, and collect only the data we need. Access to sensitive data is limited to authorized staff. Our goal is to keep your data confidential while making sure it’s accessible when necessary, such as for HR processes, legal compliance, or security-related matters. We regularly review how we handle data to make sure we continue to meet both legal standards and our commitment to protecting your privacy.

                <br><strong>Data Sharing and Handling within the Organization</strong><br>
                Tanging Yaman Foundation takes all necessary measures to guarantee the privacy, security, and integrity of personal information. The information is shared and managed responsibly within the organization and is subject to strict access control to prevent any misuse or disclosure. To further enhance data protection, the organization utilizes encryption, secure storage space, and regular audits to measure privacy regulation compliance. Policies are reviewed and updated constantly to address changing security risks and regulatory standards, ensuring the information of all stakeholders is protected at all times.

                <strong>Authorized Internal Use</strong>:
                - Employee and Partner data can only be accessed by authorized personnel in line with their job and responsibilities.
                - Sensitive information, in particular, health notices for requesting sick leave, is managed strictly with confidentiality.

                <strong>Security Controls</strong>:
                - Collected personal data is protected through secure storage and controlled access.
                - Measures are in place to prevent unauthorized access and protect the well-being of the organization’s employees, partners, and beneficiaries.

                <strong>Data Exchange Policies</strong>:
                - Contact information and contract details of employees and partners may be shared within the organization as needed for purpose-driven activities.
                - Individual information is not disclosed to outside parties except when required by law or specifically agreed upon by the individual as well as the organization.

                <strong>Information Lifecycle Management</strong>:
                - Data is stored only for as long as necessary, for the purpose intended, and in accordance with relevant regulations.
                - The organization regularly reviews stored data to ensure outdated or irrelevant information is properly disposed of.

            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="dontShowAgain">
                    <label class="form-check-label small">Do not show again</label>
                </div>
                <button type="button" class="btn btn-yellow" data-bs-dismiss="modal" id="understandBtn">I Understand</button>
            </div>
        </div>
    </div>
</div>
<script>
    // Privacy Notice Accept/Do not show again
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('understandBtn').addEventListener('click', function() {
            const dontShowAgain = document.getElementById('dontShowAgain').checked;
            const status = dontShowAgain ? 'Accepted, Do not Show Again' : 'Accepted';

            fetch("{{ route('admin-update-privacy-status') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Privacy status updated to:', status);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });
</script>
@endif
<script>
    // privacy notice modal 
    document.addEventListener('DOMContentLoaded', function() {
        const privacyModal = new bootstrap.Modal(document.getElementById('privacyPolicyModal'));
        privacyModal.show();
    });

    $(document).ready(function() {
        $('#requestsTable').DataTable({
            searching: true,
            paging: true,
            lengthChange: true,
            ordering: true,
            info: true,
            autoWidth: false,
            responsive: true,
            "order": [
                [2, "desc"]
            ]
        });

        $('#submissionsTable').DataTable({
            searching: true,
            paging: true,
            lengthChange: true,
            ordering: true,
            info: true,
            autoWidth: false,
            responsive: true,
            "order": [
                [5, "desc"]
            ]
        });
    });
</script>

@endsection