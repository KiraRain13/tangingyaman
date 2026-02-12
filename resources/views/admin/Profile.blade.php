@extends('layout/AdminLayout')

@section('title', 'Profile')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<!-- admin profile -->

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Profile</h3>
            <a href="{{ route('admin-edit-profile') }}" class="p-0"><button class="btn btn-yellow" id="edit-profile" type="button">Edit</button></a>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                    <tbody>
                        <!-- employee id and name -->
                        <tr>
                            <td><strong>Employee ID:</strong></td>
                            <td>{{ $admin->employeeID }}</td>
                            <td><strong>Name:</strong></td>
                            <td>{{ $admin->firstName }} {{ $admin->lastName }}</td>
                        </tr>
                        <!-- email and phone number -->
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $admin->user->email }}</td>
                            <td><strong>Phone Number:</strong></td>
                            <td>{{ $admin->phoneNumber }}</td>
                        </tr>

                        <tr>
                            <td><strong>Date of Birth:</strong></td>
                            <td>{{ \Carbon\Carbon::parse($admin->dateOfBirth)->format('F j, Y') }}</td>
                            <td><strong>Sex:</strong></td>
                            <td>{{ $admin->sex }}</td>
                            <td><strong>Marital Status:</strong></td>
                            <td>{{ $admin->maritalStatus }}</td>
                        </tr>

                        <tr>
                            <td><strong>Home Address:</strong></td>
                            <td colspan="5">{{ $admin->homeAddress }}</td>
                        </tr>

                        <tr>
                            <td><strong>Emergency Contact Person 1:</strong></td>
                            <td>{{ $admin->contacts->contactPerson1 }}</td>
                            <td><strong>Emergency Contact No. 1:</strong></td>
                            <td>{{ $admin->contacts->contactNumber1 }}</td>
                        </tr>

                        <tr>
                            <td><strong>Emergency Contact Person 2:</strong></td>
                            <td>{{ $admin->contacts->contactPerson2 }}</td>
                            <td><strong>Emergency Contact No. 2:</strong></td>
                            <td>{{ $admin->contacts->contactNumber2 }}</td>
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
                            <td>{{ $admin->jobDetail->hiredDate ? \Carbon\Carbon::parse($admin->jobDetail->hiredDate)->format('F j, Y') : 'N/A'  }}</td>
                            <td><strong>Position:</strong></td>
                            <td>{{ $admin->jobDetail->employeePosition }}</td>
                        </tr>
                        <!-- Row 9 -->
                        <tr>
                            <td><strong>Sick Leave Credits (Monthly):</strong></td>
                            <td>{{ $admin->jobDetail->monthlySickLeave }}</td>
                            <td><strong>Vacation Leave Credits (Monthly):</strong></td>
                            <td>{{ $admin->jobDetail->monthlyVacationLeave }}</td>
                        </tr>
                        <!-- Row 10 -->
                        <tr>
                            <td><strong>Last Updated At:</strong></td>
                            <td>{{ $admin->updated_at ? \Carbon\Carbon::parse($admin->updated_at)->format('F j, Y g:i A') : 'N/A' }} </td>
                        </tr>
                        <!-- Row 11 -->
                        <tr>
                            <td class="p-2" colspan="1"><strong>Password</strong></td>
                            <td>
                                <form action="{{ route('admin-change-password') }}" method="POST" id="change-password-form">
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

@if (session('status') === 'profile-updated')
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
        title: 'Profile updated.'
    });
</script>
@endif

@endsection