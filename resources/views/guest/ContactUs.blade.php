@extends('layout/BayanihanPortalLayout')

@section('title', 'Contact Us')

@section('content')

<h2 class="contactUs" id="contact-us">CONTACT US</h2>
<hr />
<div>
    <p>Your feedback helps us improve—share your thoughts and make a difference!</p>
    <p>User Experience Feedback Guide:</p>
    <ul>
        <li class="contact-content"><span class="fw-semibold">Email:</span> Enter your email address.</li>
        <li class="contact-content"><span class="fw-semibold">Subject:</span> Write a short title about your feedback.</li>
        <li class="contact-content"><span class="fw-semibold">Message:</span> Share your thoughts, suggestions, or experience.</li>
    </ul>

    <form id="feedbackForm">
        @csrf
        <table style="border-collapse: collapse; width: 100%;">
            <tr>
                <td class="fw-semibold" style="width: 20%; padding: 8px;">Email</td>
                <td style="padding: 8px;">
                    <input type="email" class="form-control form-control-sm w-100" name="email"
                        value="{{ old('email') }}" placeholder="e.g. example123@gmail.com">
                    <span class="text-danger" id="error-email"></span>
                </td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 20%; padding: 8px;">Subject</td>
                <td style="padding: 8px;">
                    <input type="text" class="form-control form-control-sm w-100" name="subject"
                        value="{{ old('subject') }}" placeholder="e.g. Slow Website">
                    <span class="text-danger" id="error-subject"></span>
                </td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 20%; padding: 8px;">Message</td>
                <td style="padding: 8px;">
                    <textarea class="form-control form-control-sm w-100" name="message" rows="3"
                        placeholder="Tell us about your experience">{{ old('message') }}</textarea>
                    <span class="text-danger" id="error-message"></span>
                </td>
            </tr>
        </table>
        <div class="d-flex justify-content-center align-items-center">
            <div class="d-flex justify-content-center align-items-center flex-column mt-1">
                <div class="g-recaptcha mb-2" data-sitekey="6Ldr3icrAAAAAKLyNFSpqDf9KNACCmii6gjv5EcU"></div>
                <span class="text-danger" id="error-captcha"></span>
                <div class="mt-3">
                    <button type="submit" class="btn btn-yellow" id="submitReport">Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection