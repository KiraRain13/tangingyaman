@extends('layout/PartnerLayout')

@section('title', 'Profile')

@section('content')
<h3 class="fw-bold section-title">PARTNER'S PROFILE</h3>
<hr />
<div class="mt-3">
    <table style="border-collapse: collapse; width: 60%;">
        <tr>
            <td class="p-2" colspan="1"><strong>Email Address</strong></td>
            <td>{{Auth::user()->email}}</td>
        </tr>
        <tr>
            <td class="p-2" colspan="1"><strong>Handler Name</strong></td>
            <td>{{Auth::user()->Partner->handlerName}}</td>
        </tr>
        <tr>
            <td class="p-2" colspan="1"><strong>Partner Category</strong></td>
            <td>{{Auth::user()->Partner->partnerCategory}}</td>
        </tr>
        <tr>
            <td class="p-2" colspan="1"><strong>Foundation Name</strong></td>
            <td>{{Auth::user()->Partner->partnerName}}</td>
        </tr>
        <tr>
            <td class="p-2" colspan="1"><strong>Password</strong></td>
            <td>
                <form action="{{ route('partner-change-password') }}" method="POST" id="change-password-form">
                    @csrf
                    <a class="m-0 p-0" id="change-password-btn">
                        <button class="btn btn-yellow" type="button">Change Password</button>
                    </a>
                </form>
            </td>
        </tr>
    </table>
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