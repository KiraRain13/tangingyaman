<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- css -->
    <link rel="stylesheet" href="{{ URL::asset('css/sidebar-style.css'); }}" type="text/css">

    <!-- icons-->
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script src="https://kit.fontawesome.com/98eccb1a67.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- bootstrap links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />

    <!-- full calendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

    <!-- datatable jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <!-- bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!--data tables js -->
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.bootstrap5.js"></script>

    <!-- Quill -->
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- for zip -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

    <title>@yield('title') | Bayanihan Portal</title>
</head>

<body>
    <div>
        <nav class="shadow-sm sidebar">
            <header style="display: flex;">
                <a href="{{ route('home') }}" style="all: unset; cursor: pointer; display: inline-flex; align-items: center; gap: 10px;">
                    <div class="image-text" style="display: flex; align-items: center; gap: 10px;">
                        <span class="image">
                            <img class="ty-logo" src="{{ URL::to('/') }}/images/icon.png" alt="Tanging Yaman Foundation Inc. Logo">
                        </span>
                        <h2 class="bayanihan-title">TANGING YAMAN FOUNDATION INC.</h2>
                    </div>
                </a>
                <i class="fa-angle-left fa-solid toggle" style="color: #ffffff;"></i>
            </header>
            <div class="menu-bar">
                <div class="menu" style="margin: 0 !important;">
                    <li class="p-0 admin-panel">
                        <span class="close-text fw-bold profession" style="margin-left: 25px;">Admin Dashboard</span>
                    </li>
                    <li class="p-0 welcome">
                        <span class="close-text fw-bold welcome" style="margin-left: 25px !important;">
                            Welcome Back, {{Auth::user()->userInfo->firstName}}!
                        </span>
                    </li>

                    <ul class="p-0 menu-links">
                        <div class="accordion" id="sidebarAccordion">
                            <div class="log-link">
                                <h2>
                                    <a href="/admin/dashboard" class="d-flex align-items-center text-decoration-none log-button">
                                        <i class="fa-solid fa-hard-drive icon-manage pe-3" style="color: #ffd502;"></i>
                                        Dashboard
                                    </a>
                                </h2>
                            </div>
                            <!-- manage account -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="collapsed accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManageAccount" aria-expanded="false">
                                        <i class="fa-solid fa-users-gear icon-manage" style="color: #ffd502;"></i>
                                        Manage Accounts
                                    </button>
                                </h2>
                                <div id="collapseManageAccount" class="collapse accordion-collapse" data-bs-parent="#sidebarAccordion">
                                    <div class="p-1 accordion-body">
                                        <ul>
                                            <li><a id="profileLink" href="/admin/profile">Profile</a></li>
                                            <li><a id="employeesProfileLink" href="/admin/employees-profile">Employees Profile</a></li>
                                            <li><a id="partnersProfileLink " href="/admin/partners-profile">Partners Profile</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- manage employees -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="collapsed accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManageEmployees" aria-expanded="false">
                                        <i class="fa-address-book fa-solid icon-manage" style="color: #ffd502;"></i>
                                        Manage Employees
                                    </button>
                                </h2>
                                <div id="collapseManageEmployees" class="collapse accordion-collapse" data-bs-parent="#sidebarAccordion">
                                    <div class="p-1 accordion-body">
                                        <ul>
                                            <li><a href="/admin/requests-logs">Request Logs</a></li>
                                            <li><a href="/admin/leave-requests">Leave Requests</a></li>
                                            <li><a href="/admin/overtime-requests">Overtime Requests</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- manage content -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="collapsed accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManageContent" aria-expanded="false">
                                        <i class="fa-file-pen fa-solid icon-manage" style="color: #ffd502;"></i> Manage Content
                                    </button>
                                </h2>
                                <div id="collapseManageContent" class="collapse accordion-collapse" data-bs-parent="#sidebarAccordion">
                                    <div class="p-1 accordion-body">
                                        <ul>
                                            <li><a id="websiteContentLink" href="/admin/website-content">Website Content</a></li>
                                            <li><a id="publishedContentLink" href="/admin/published-post">Published Posts</a></li>
                                            <li><a id="pendingContentLink" href="/admin/pending-post">Pending Posts</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- manage submissions -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="collapsed accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManageSubmissions" aria-expanded="false">
                                        <i class="fa-file-lines fa-solid icon-manage" style="color: #ffd502;"></i> Manage User Submissions
                                    </button>
                                </h2>
                                <div id="collapseManageSubmissions" class="collapse accordion-collapse" data-bs-parent="#sidebarAccordion">
                                    <div class="p-1 accordion-body mt-3">
                                        <ul>
                                            <li class="mb-3"><a href="/admin/user-experience-feedback" class="uxp-fb">User Experience Feedback</a></li>
                                            <li><a href="/admin/beneficiaries-report">Beneficiaries Report</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ul>
                </div>

                <div class="bottom-content mb-4">
                    <li class="mb-3">
                        <a href="/admin/privacy-policy" class="custom-sidebar-link sidebar-link">
                            <i class="fa-solid fa-flag icon-manage ms-2 me-2" style="color: #ffd502;"></i>
                            <span class="nav-text ms-1 text">Privacy Policy</span>
                        </a>
                    </li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <li class="">
                            <a href="{{ route('logout') }}" class="custom-sidebar-link sidebar-link" onclick="event.preventDefault();
                                this.closest('form').submit();">
                                <i class="fa-flip-horizontal fa-right-from-bracket fa-solid icon-manage" style="color: #ffd502;"></i>
                                <span class="nav-text ms-3 text">Sign Out</span>
                            </a>
                        </li>
                    </form>
                </div>
            </div>
        </nav>

        <section class="home">
            @yield('content')
        </section>

        <script>
            // toggle switch for sidebar
            const body = document.querySelector('body');
            const sidebar = body.querySelector('nav');
            const toggle = body.querySelector(".toggle");

            const savedState = localStorage.getItem("sidebarState");
            if (savedState === "closed") {
                sidebar.classList.add("close");
            }

            toggle.addEventListener("click", () => {
                sidebar.classList.toggle("close");
                const isClosed = sidebar.classList.contains("close");
                localStorage.setItem("sidebarState", isClosed ? "closed" : "open");
            });


            // active sidebar
            document.addEventListener('DOMContentLoaded', function() {
                const sidebarLinks = document.querySelectorAll('.menu-links a, .accordion-body ul li a');

                function removeActiveClass() {
                    sidebarLinks.forEach(link => link.classList.remove('active'));
                }

                function setActiveLink() {
                    removeActiveClass();

                    const currentPath = window.location.pathname + window.location.hash;

                    sidebarLinks.forEach(link => {
                        const linkHref = link.getAttribute('href')?.replace('~', '');
                        if (currentPath.includes(linkHref)) {
                            link.classList.add('active');
                        }
                    });
                }

                sidebarLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        setActiveLink();
                    });
                });

                setActiveLink();

                window.addEventListener('hashchange', setActiveLink);
            });

            // save state for accordion
            document.addEventListener('DOMContentLoaded', function() {
                const accordionItems = document.querySelectorAll('.accordion-item');
                const accordionStateKey = 'accordionState';

                let savedAccordionState = JSON.parse(localStorage.getItem(accordionStateKey)) || {};

                accordionItems.forEach((item, index) => {
                    const button = item.querySelector('.accordion-button');
                    const collapse = item.querySelector('.accordion-collapse');

                    if (savedAccordionState[index]) {
                        collapse.classList.add('show');
                        button.classList.remove('collapsed');
                        button.setAttribute('aria-expanded', 'true');
                    } else {
                        collapse.classList.remove('show');
                        button.classList.add('collapsed');
                        button.setAttribute('aria-expanded', 'false');
                    }

                    button.addEventListener('click', () => {
                        const isExpanded = collapse.classList.contains('show');
                        savedAccordionState[index] = !isExpanded;
                        localStorage.setItem(accordionStateKey, JSON.stringify(savedAccordionState));
                    });
                });

                const accordionLinks = document.querySelectorAll('.accordion-body a');
                accordionLinks.forEach((link) => {
                    link.addEventListener('click', () => {
                        localStorage.setItem(accordionStateKey, JSON.stringify(savedAccordionState));
                    });
                });

                const allButtons = document.querySelectorAll('.accordion-button');
                allButtons.forEach((button, index) => {
                    button.addEventListener('click', () => {
                        accordionItems.forEach((item, i) => {
                            if (i !== index) {
                                const otherButton = item.querySelector('.accordion-button');
                                const otherCollapse = item.querySelector('.accordion-collapse');
                                otherCollapse.classList.remove('show');
                                otherButton.classList.add('collapsed');
                                otherButton.setAttribute('aria-expanded', 'false');
                                savedAccordionState[i] = false;
                            }
                        });
                        localStorage.setItem(accordionStateKey, JSON.stringify(savedAccordionState));
                    });
                });
            });

            // data tables
            $(document).ready(function() {
                $('#employeesProfile').DataTable({
                    responsive: true,
                    autoWidth: false
                });

                $('#leaveRequests').DataTable({
                    responsive: true,
                    autoWidth: false
                });


                $('#overtimeRequests').DataTable({
                    responsive: true,
                    autoWidth: false
                });

                $('#partnersProfile').DataTable({
                    responsive: true,
                    autoWidth: false
                });

                $('#webContent').DataTable({
                    responsive: true,
                    autoWidth: false
                });

                $('#webContentImages').DataTable({
                    responsive: true,
                    autoWidth: false
                });

                $('#pendingPost').DataTable({
                    responsive: true,
                    autoWidth: false,
                    "order": [
                        [3, "desc"]
                    ]
                });

                $('#publishedPost').DataTable({
                    responsive: true,
                    autoWidth: false,
                    order: []
                });

                $('#userExpFeedback').DataTable({
                    "order": [
                        [0, "desc"]
                    ]
                });

                $('#beneficiariesReport').DataTable({
                    "order": [
                        [0, "desc"]
                    ],
                    responsive: true,
                    autoWidth: false,
                    dom: 'Bfrtip',
                    buttons: [
                        'excel', 'pdf', 'print'
                    ]
                });

                // feedback
                $('.view-feedback-btn').click(function() {
                    let modal = $('#viewUserExpModal');

                    modal.find('#feedbackID').text($(this).data('feedback-id'));
                    modal.find('#feedbackEmail').text($(this).data('feedback-email'));
                    modal.find('#feedbackSubject').text($(this).data('feedback-subject'));
                    modal.find('#feedbackMessage').text($(this).data('feedback-message'));
                    modal.find('#feedbackCreated').text($(this).data('feedback-created'));
                });
            });
        </script>
    </div>

    <!-- scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script defer src="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.1.8/b-3.2.0/b-html5-3.2.0/b-print-3.2.0/datatables.min.js"></script>
</body>

</html>