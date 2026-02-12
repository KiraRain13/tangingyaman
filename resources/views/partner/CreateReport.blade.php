@extends('layout/PartnerLayout')

@section('title', 'Create Beneficiary Report')

@section('content')

<h3 class="fw-bold section-title">BENEFICIARY REPORT</h3>
<hr />
<div>
    <p>Kindly submit your beneficiary report to help us track progress and ensure support is reaching those in need. Thank you for your cooperation! The following can serve as a helpful guide:</p>
    <ul>
        <li><strong>Disaster Category:</strong> Choose what type of disaster it is (like flood, earthquake, etc.).</li>
        <li><strong>Disaster Name:</strong> Name the specific disaster (for example, "Bagyong Carina").</li>
        <li><strong>Content:</strong> Tell us more about what happened.</li>
        <li><strong>Attachments:</strong> If you have any photos that can help, please attach them.</li>
    </ul>

    <form id="beneficiaryForm" action="{{ route('partner-store-beneficiary-reports') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf

        <table style="border-collapse: collapse; width: 70%;">
            <tr>
                <td style="width: 30%; padding: 8px; vertical-align: top"><strong>Disaster Category</strong></td>
                <td style="padding: 8px;">
                    <select id="disasterCategory" class="form-select form-select-sm w-100" name="disasterCategory" required>
                        <option value="" disabled {{ old('disasterCategory') == '' ? 'selected' : '' }}>-- Select a Disaster Category --</option>
                        <option value="Typhoon" {{ old('disasterCategory') == 'Typhoon' ? 'selected' : '' }}>Typhoon</option>
                        <option value="Earthquake" {{ old('disasterCategory') == 'Earthquake' ? 'selected' : '' }}>Earthquake</option>
                        <option value="Landslide" {{ old('disasterCategory') == 'Landslide' ? 'selected' : '' }}>Landslide</option>
                        <option value="Wildfire" {{ old('disasterCategory') == 'Wildfire' ? 'selected' : '' }}>Wildfire</option>
                        <option value="Tsunami" {{ old('disasterCategory') == 'Tsunami' ? 'selected' : '' }}>Tsunami</option>
                        <option value="Volcanic Eruption" {{ old('disasterCategory') == 'Volcanic Eruption' ? 'selected' : '' }}>Volcanic Eruption</option>
                        <option value="Pandemic" {{ old('disasterCategory') == 'Pandemic' ? 'selected' : '' }}>Pandemic</option>
                        <option value="Others" {{ old('disasterCategory') == 'Others' ? 'selected' : '' }}>Others</option>
                    </select>
                    <input type="text" id="otherCategoryInput" class="form-control form-control-sm"
                        placeholder="Please specify..." maxlength="50"
                        value="{{ old('disasterCategoryFinal') }}"
                        style="{{ old('disasterCategory') == 'Others' ? '' : 'display: none;' }}"
                        {{ old('disasterCategory') == 'Others' ? 'required' : '' }}>
                    <input type="hidden" name="disasterCategoryFinal" id="disasterCategoryFinal">
                    <div id="categoryError" class="text-danger mt-1" style="display: none;">Please select a valid disaster category.</div>
                </td>
            </tr>

            <tr>
                <td style="width: 30%; padding: 8px; vertical-align: top;">
                    <strong>Disaster Name</strong>
                </td>
                <td style="padding: 8px;">
                    <input id="disasterName" type="text" class="form-control form-control-sm w-100" name="disasterName" placeholder="e.g. Bagyong Kristine" maxlength="128" value="{{ old('disasterName') }}" required>
                    <div id="nameError" class="text-danger mt-1" style="display: none;">Please enter a disaster name.</div>
                </td>
            </tr>

            <tr>
                <td style="width: 30%; padding: 8px; vertical-align: top;">
                    <strong>Message</strong>
                </td>
                <td style="padding: 8px;">
                    <textarea id="reportContent" class="form-control form-control-sm w-100" name="reportContent" rows="3" placeholder="Tell us more about what happened" maxlength="5000" required>{{ old('reportContent') }}</textarea>
                    <div id="messageError" class="text-danger mt-1" style="display: none;">Please provide a report message.</div>
                    <span id="charCount" class="optional-field" style="float: right;">0 / 5000 Character Limit</span>
                </td>
            </tr>

            <tr>
                <td style="width: 30%; padding: 8px; vertical-align: top"><strong>Attachment/s</strong><span class="optional-field"> (Optional)</span></td>
                <td style="padding: 8px;">
                    <input id="fileInput" type="file" class="form-control form-control-sm w-100" name="disasterFiles[]" accept="image/.jpeg, .jpg, .png, .gif, .webp, .bmp, .tiff, .tif, video/.mp4, .webm" multiple>
                    <small class="text-muted">You can upload up to 30 images or videos, with a maximum size of 25MB each.</small>
                    <div id="fileError" class="text-danger mt-2" style="display: none;"></div>
                </td>
            </tr>
        </table>

        <div class="d-flex justify-content-center mt-2">
            <button type="submit" class="btn btn-approve" id="submitReport">Submit</button>
        </div>
    </form>
</div>

<!-- privacy policy modal -->
@if($userPrivacyStatus != 'Accepted, Do not Show Again')
<div class="modal fade" id="privacyPolicyModal" tabindex="-1" aria-labelledby="privacyPolicyLabel" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" style="max-width: 70%;">
        <div class="modal-content p-3">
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
    document.addEventListener('DOMContentLoaded', function() {
        // Privacy Notice Accept/Do not show again

        const modalElement = document.getElementById('privacyPolicyModal');
        if (modalElement) {

            const modal = new bootstrap.Modal(modalElement);
            modal.show();

            document.getElementById('understandBtn').addEventListener('click', function() {
                const dontShowAgain = document.getElementById('dontShowAgain').checked;
                const status = dontShowAgain ? 'Accepted, Do not Show Again' : 'Accepted';

                fetch("{{ route('partner-update-privacy-status') }}", {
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
                    .catch(error => console.error('Error:', error));
            });

            const textarea = document.getElementById("reportContent");
            const charCount = document.getElementById("charCount");

            function updateCharCount() {
                const count = textarea.value.length;
                charCount.textContent = `${count} / 5000 Character Limit`;
            }

            // Initialize count on page load in case of pre-filled content
            updateCharCount();

            // Update count on input
            textarea.addEventListener("input", updateCharCount);
        }
    });
</script>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById("disasterCategory");
        const otherInput = document.getElementById("otherCategoryInput");
        const form = document.getElementById("beneficiaryForm");
        const finalInput = document.getElementById("disasterCategoryFinal");

        if (select.value === "Others") {
            otherInput.style.display = "block";
            otherInput.required = true;
        }

        select.addEventListener("change", function() {
            if (this.value === "Others") {
                otherInput.style.display = "block";
                otherInput.required = true;
            } else {
                otherInput.style.display = "none";
                otherInput.required = false;
            }
        });

        document.getElementById('beneficiaryForm').addEventListener('submit', function(e) {
            if (select.value === "Others" && otherInput.value.trim() === "") {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Input',
                    text: 'Please input a category.',
                });
                return;
            }
            if (select.value === "Others") {
                finalInput.value = otherInput.value.trim();
            } else {
                finalInput.value = select.value;
            }

            const maxFileSize = 50 * 1024 * 1024; // max 50MB
            const maxFileCount = 30; // max 30 files
            const fileInput = document.getElementById('fileInput');
            const category = document.querySelector('[name="disasterCategory"]');
            const name = document.querySelector('[name="disasterName"]');
            const message = document.querySelector('[name="reportContent"]');

            const categoryError = document.getElementById('categoryError');
            const nameError = document.getElementById('nameError');
            const messageError = document.getElementById('messageError');
            const fileError = document.getElementById('fileError');

            let isValid = true;

            categoryError.style.display = 'none';
            nameError.style.display = 'none';
            messageError.style.display = 'none';
            fileError.style.display = 'none';
            fileError.innerHTML = '';

            if (!category || category.value === "") {
                categoryError.style.display = 'block';
                isValid = false;
            }

            if (!name || name.value.trim() === "") {
                nameError.style.display = 'block';
                isValid = false;
            }

            if (!message || message.value.trim() === "") {
                messageError.style.display = 'block';
                isValid = false;
            }

            // validate files if selected
            if (fileInput.files.length > 0) {
                let oversizedFiles = [];

                if (fileInput.files.length > maxFileCount) {
                    fileError.innerHTML = `You can upload a maximum of ${maxFileCount} attachments. You selected ${fileInput.files.length}.`;
                    fileError.style.display = 'block';
                    isValid = false;
                } else {
                    for (let i = 0; i < fileInput.files.length; i++) {
                        if (fileInput.files[i].size > maxFileSize) {
                            oversizedFiles.push(`The file '${fileInput.files[i].name}' exceeds the 50MB limit.`);
                            isValid = false;
                        }
                    }

                    if (oversizedFiles.length > 0) {
                        fileError.innerHTML = oversizedFiles.join('<br>');
                        fileError.style.display = 'block';
                    }
                }
            }

            // show loading SweetAlert if validation passes
            if (isValid) {
                Swal.fire({
                    title: 'Submitting...',
                    text: 'Please wait while we process your report.',
                    icon: 'info',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

            } else {
                e.preventDefault();
            }
        });


        // Prevent images bigger than 25mb from being submitted:
        document.getElementById("fileInput").addEventListener("change", function(e) {
            const files = e.target.files;
            let invalidFile = null;

            for (let file of files) {
                if (file.size > 25 * 1024 * 1024) { // 25MB 
                    invalidFile = file.name;
                    break;
                }
            }

            if (invalidFile) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: `An image exceeds 25MB and cannot be uploaded.`,
                }).then(() => {
                    e.target.value = "";
                });
            }
        });

        // privacy policy modal
        // const privacyModal = new bootstrap.Modal(document.getElementById('privacyPolicyModal'));
        // privacyModal.show();
    });

    // error handling
    document.getElementById('fileInput').addEventListener('change', function() {
        const fileError = document.getElementById('fileError');
        fileError.style.display = 'none';
        fileError.innerHTML = '';
    });

    document.querySelectorAll('input, textarea, select').forEach(input => {
        input.addEventListener('input', () => {
            const errorDiv = input.nextElementSibling;
            if (errorDiv && errorDiv.classList.contains('text-danger')) {
                errorDiv.style.display = 'none';
            }
        });
    });

    $(document).ready(function() {
        var initial_form_state = $('#beneficiaryForm').serialize();

        $('#beneficiaryForm').submit(function() {
            initial_form_state = $('#beneficiaryForm').serialize();
        });

        // Check form changes before leaving the page and warn user if needed
        $(window).bind('beforeunload', function(e) {
            var form_state = $('#beneficiaryForm').serialize();
            if (initial_form_state != form_state) {
                e.preventDefault();
                return true;
            }
        });
    });
</script>

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: "Success!",
            text: "{{ session('success') }}",
            icon: "success",
            confirmButtonColor: "#23943d",
            confirmButtonText: "OK"
        });
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: "Upload Error",
            text: "{{ session('error') }}",
            icon: "error",
            confirmButtonColor: "#23943d",
            confirmButtonText: "OK"
        });
    });
</script>
@endif

@endsection