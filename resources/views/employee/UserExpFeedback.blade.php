@extends('layout.EmployeeLayout')

@section('title', 'User Experience Feedback')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">User Experience Feedback</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="userExpFeedback" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Feedback ID</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($feedbacks as $feedback)
                        <tr>
                            <td>{{ $feedback->feedbackID }}</td>
                            <td>{{ $feedback->feedbackEmail }}</td>
                            <td>{{ $feedback->feedbackSubject }}</td>
                            <td>{{ Str::limit($feedback->feedbackMessage, 20) }}</td>
                            <td>{{ \Carbon\Carbon::parse($feedback->created_at)->format('F j, Y g:i a') }}</td>
                            <td>
                                <button class="btn custom-btn-blue view-feedback-btn" type="button" data-bs-toggle="modal" data-bs-target="#viewUserExpModal"
                                    data-feedback-id="{{ $feedback->feedbackID }}"
                                    data-feedback-email="{{ $feedback->feedbackEmail }}"
                                    data-feedback-subject="{{ $feedback->feedbackSubject }}"
                                    data-feedback-message="{{ $feedback->feedbackMessage }}"
                                    data-feedback-created="{{ \Carbon\Carbon::parse($feedback->created_at)->format('F j, Y g:i a') }}">
                                    View Feedback
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- modal for viewing feedback details -->
<div class="modal fade" id="viewUserExpModal" tabindex="-1" aria-labelledby="viewUserExpModalLabel" aria-hidden="false">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">View User Experience Feedback</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-borderless compact-table">
                        <tbody>
                            <tr>
                                <td><strong>Feedback ID:</strong></td>
                                <td><span id="feedbackID"></span></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><span id="feedbackEmail"></span></td>
                            </tr>
                            <tr>
                                <td><strong>Subject:</strong></td>
                                <td><span id="feedbackSubject"></span></td>
                            </tr>
                            <tr>
                                <td><strong>Message:</strong></td>
                                <td><span id="feedbackMessage"></span></td>
                            </tr>
                            <tr>
                                <td><strong>Created At:</strong></td>
                                <td><span id="feedbackCreated"></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection