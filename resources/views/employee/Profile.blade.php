@extends('layout/EmployeeLayout')

@section('title', 'Profile')

@section('content')

<!-- hiwalay na file muna since wala pang backend for roles kung admin or employee, pang if -->
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<!-- admin profile -->

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Profile</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                    <tbody>
                        <!-- employee id -->
                        <tr>
                            <td><strong>Employee ID:</strong></td>
                            <td>{{$employee->employeeID}}</td>
                            <td><strong>Email:</strong></td>
                            <td>{{$employee->user->email}}</td>
                        </tr>
                        <!-- employee info -->
                        <tr>
                            <td><strong>First Name:</strong></td>
                            <td>{{$employee->firstName}}</td>
                            <td><strong>Middle Name:</strong></td>
                            <td>{{$employee->middleName}}</td>
                            <td><strong>Last Name:</strong></td>
                            <td>{{$employee->lastName}}</td>
                        </tr>

                        <tr>
                            <td><strong>Date of Birth:</strong></td>
                            <td>{{ \Carbon\Carbon::parse($employee->dateOfBirth)->format('F j, Y') }}</td>
                            <td><strong>Sex:</strong></td>
                            <td>{{$employee->sex}}</td>
                            <td><strong>Marital Status:</strong></td>
                            <td>{{$employee->maritalStatus}}</td>
                        </tr>

                        <tr>
                            <td><strong>Home Address:</strong></td>
                            <td colspan="5">{{$employee->homeAddress}}</td>
                        </tr>

                        <tr>
                            <td><strong>Phone Number:</strong></td>
                            <td>{{ $employee->phoneNumber ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Emergency Contact Person 1:</strong></td>
                            <td>{{ $employee->contacts->contactPerson1 ?? 'N/A' }}</td>
                            <td><strong>Emergency Contact No. 1:</strong></td>
                            <td>{{ $employee->contacts->contactNumber1 ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <td><strong>Emergency Contact Person 2:</strong></td>
                            <td>{{ $employee->contacts->contactPerson2 ?? 'N/A' }}</td>
                            <td><strong>Emergency Contact No. 2:</strong></td>
                            <td>{{ $employee->contacts->contactNumber2 ?? 'N/A' }}</td>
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
                            <td>{{ \Carbon\Carbon::parse($employee->jobDetail->hiredDate)->format('F j, Y') }}</td>
                            <td><strong>Position:</strong></td>
                            <td>{{ $employee->jobDetail->employeePosition ?? 'N/A' }}</td>
                        </tr>
                        <!-- Row 9 -->
                        <tr>
                            <td><strong>Sick Leave Credits:</strong></td>
                            <td>{{ number_format($employee->jobDetail->monthlySickLeave, 2) ?? 'N/A' }}</td>
                            <td><strong>Vacation Leave Credits:</strong></td>
                            <td>{{ number_format($employee->jobDetail->monthlyVacationLeave, 2) ?? 'N/A' }}</td>
                        </tr>
                        <!-- Row 10 -->
                        <tr>
                            <td><strong>Last Updated At:</strong></td>
                            <td>{{ $employee->user->updated_at ? \Carbon\Carbon::parse($employee->user->updated_at)->format('F j, Y g:i A') : 'N/A' }}</td>
                        </tr>
                        <!-- Row 11 -->
                        <tr>
                            <td><strong>Password:</strong></td>
                            <td>
                                <form action="{{ route('employee-change-password') }}" method="POST" id="change-password-form">
                                    @csrf
                                    <a class="m-0 p-0" id="change-password-btn">
                                        <button class="btn btn-yellow" type="button">Change Password</button>
                                    </a>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("change-password-btn").addEventListener("click", async function(e) {
        e.preventDefault();

        const form = document.getElementById("change-password-form");

        const {
            value: password
        } = await Swal.fire({
            title: "Verification",
            input: "password",
            inputLabel: "To continue, first verify if it's you",
            inputPlaceholder: "Enter your password",
            inputAttributes: {
                autocapitalize: "off",
                autocorrect: "off"
            },
            confirmButtonColor: "#ffd502",
            showCancelButton: true,
            reverseButtons: true
        });

        if (password) {
            fetch("{{ route('check-password') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        password: `${password}`
                    })
                })
                .then(response => response.json())
                .then(data => data.correct)
                .then(correct => {
                    if (correct) {
                        form.submit();
                    } else {
                        Swal.fire({
                            title: "Incorrect Password",
                            text: "Please try again.",
                            icon: "error",
                            confirmButtonColor: "#DC3545"
                        });
                        return;
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                });
        }
    });
</script>

@if (session('status') === 'password-updated')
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
        title: 'Password updated.'
    });
</script>
@endif

@endsection