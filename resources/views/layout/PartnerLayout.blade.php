<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- css -->
    <link rel="stylesheet" href="{{ URL::asset('css/partner-style.css'); }}" type="text/css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- bootstrap links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />

    <!-- datatable jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <!-- bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!--data tables js -->
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.bootstrap5.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <title>@yield('title') | Bayanihan Portal</title>
</head>

<body>
    <nav class="navbar navbar-expand-md fixed-top shadow-sm py-3 ps-3 pe-3">
        <div class="container-fluid">
            <!-- media query: [navbar-brand] smaller width on screens below 375 px width -->
            <a class="navbar-brand m-0 p-0" href="/home">
                <img id="navbar-logo" src="{{ URL::to('/') }}/images/p-logo.png" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggler" aria-controls="navbarToggler" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarToggler">
                <!-- media query: [form] add margin-top on screens 768px width and below -->
                <button type="button" class="btn btn-warning text-white fw-bold">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <a :href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </a>
                    </form>
                </button>
            </div>
        </div>
    </nav>
    <div class="container-fluid mb-4 mt-4">
        <!-- media query: [row] flex-direction: column-reverse on screens below 768px width -->
        <div class="row gx-md-3 gy-2 mx-md-3">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div id="navigation-pane" class="card-body p-4">
                        <h3 class="fw-bold welcome-title">Welcome, {{Auth::user()->Partner->partnerName}}!</h3>
                        <hr />
                        <a id="profileLink" class="nav-link" href="/partner/profile">Profile</a>
                        <hr />
                        <a id="reportLink" class="nav-link" href="/partner/create-beneficiary-report">Create Beneficiary Report</a>
                        <hr />
                        <a id="submissionsLink" class="nav-link" href="/partner/view-submissions">View Submissions</a>
                        <hr />
                        <a id="privacyLink" class="nav-link" href="/partner/privacy-policy">Privacy Policy</a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card shadow-sm">
                    <!-- css [card-body] padding specific px -->
                    <div class="card-body p-4">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // data tables
        $(document).ready(function() {
            $('#beneficiaryReportsPartner').DataTable({
                responsive: true,
                autoWidth: false,
                "order": []
            });
        });

        //active sidebar
        document.addEventListener('DOMContentLoaded', function() {
            function removeActiveClass() {
                document.querySelectorAll('#navigation-pane .nav-link').forEach(link => {
                    link.classList.remove('active');
                });
            }

            function setActiveLink() {
                removeActiveClass();
                const path = window.location.pathname;

                if (path.includes('/partner/profile')) {
                    document.getElementById('profileLink').classList.add('active');
                } else if (path.includes('/partner/create-beneficiary-report')) {
                    document.getElementById('reportLink').classList.add('active');
                } else if (path.includes('/partner/view-submissions')) {
                    document.getElementById('submissionsLink').classList.add('active');
                } else if (path.includes('/partner/privacy-policy')) {
                    document.getElementById('privacyLink').classList.add('active');
                } else {
                    document.getElementById('reportLink').classList.add('active');
                }
            }

            setActiveLink();

            const links = document.querySelectorAll('#navigation-pane .nav-link');
            links.forEach(link => {
                link.addEventListener('click', function() {
                    removeActiveClass();
                    this.classList.add('active');
                });
            });
        });

        // image zoom with buttons
        document.addEventListener("DOMContentLoaded", function() {
            const images = document.querySelectorAll('.zoomable-image');
            const modal = new bootstrap.Modal(document.getElementById('zoomedImageModal'));
            const modalImage = document.getElementById('modalZoomedImage');
            const prevButton = document.getElementById('prevImage');
            const nextButton = document.getElementById('nextImage');

            let currentIndex = 0;

            const updateModalImage = () => {
                const currentImg = images[currentIndex];
                modalImage.src = currentImg.src;
            };

            images.forEach((img, index) => {
                img.addEventListener('click', function() {
                    currentIndex = index;
                    updateModalImage();
                    modal.show();
                });
            });

            prevButton.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                updateModalImage();
            });

            nextButton.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % images.length;
                updateModalImage();
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script defer src="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.1.8/b-3.2.0/b-html5-3.2.0/b-print-3.2.0/datatables.min.js"></script>

</body>

</html>