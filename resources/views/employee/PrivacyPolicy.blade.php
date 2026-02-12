@extends('layout/EmployeeLayout')

@section('title', 'Privacy Policy')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Privacy Policy</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body p-5" style="white-space: pre-wrap;">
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
    </div>
</div>

@endsection