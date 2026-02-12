<!DOCTYPE html>

<html>

<head>
    <meta name="viewport" content="width=device-width" />

    <!-- bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- css -->
    <link rel="stylesheet" href="{{ URL::asset('css/bayanihan-portal-style.css'); }}" type="text/css">

    <!-- icons -->
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.7.1/css/all.css">

    <!-- google captcha -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- sweet alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <title>@yield('title') | Bayanihan Portal</title>

</head>


<body id="top">
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm py-3 ps-5 pe-5">
        <div class="container-fluid">
            <a class="navbar-brand m-0 p-0" href="{{ route('home') }}">
                <img id="navbar-logo" src="{{ URL::asset('images/navbar-logo.png'); }}" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggler" aria-controls="navbarToggler" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarToggler">
                <div class="container-fluid px-lg-3">
                    <ul class="navbar-nav mb-lg-0 justify-content-lg-evenly">
                        <!-- home -->
                        <li class="nav-item">
                            <a class="nav-link" id="homeLink" href="{{ route('home') }}">HOME</a>
                        </li>

                        <!-- how you can help-->
                        <li class="nav-item">
                            <a class="nav-link" id="supportUsLink" href="{{ route('how-you-can-help') }}#support-us">HOW YOU CAN HELP</a>
                        </li>

                        <!-- who we are (about us)-->
                        <li class="nav-item dropdown">
                            <a class="nav-link" id="whoWeAreLink">WHO WE ARE <i class="fa-solid fa-caret-down" style="color: #636262;"></i></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('who-we-are') }}#our-history">Our History and Purpose</a></li>
                                <li><a class="dropdown-item" href="{{ route('who-we-are') }}#our-philosophy">Our Philosophy</a></li>
                                <li><a class="dropdown-item" href="{{ route('who-we-are') }}#qa">Q&A About Tanging Yaman</a></li>
                                <li><a class="dropdown-item" href="{{ route('who-we-are') }}#people-behind">People Behind Tanging Yaman</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" id="whomWeHelpLink">WHOM WE HELP <i class="fa-solid fa-caret-down" style="color: #636262;"></i></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('whom-we-help') }}#basic-needs">Basic Needs</a></li>
                                <li><a class="dropdown-item" href="{{ route('whom-we-help') }}#education-and-formation">Education and Formation</a></li>
                                <li><a class="dropdown-item" href="{{ route('whom-we-help') }}#environment-and-livelihood">Environment and Livelihood</a></li>
                                <li><a class="dropdown-item" href="{{ route('whom-we-help') }}#relief-and-rehabilitation">Relief and Rehabilitation</a></li>
                                <li><a class="dropdown-item" href="{{ route('whom-we-help') }}#care-for-elderly">Care for the Elderly</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contactUsLink" href="{{ route('contact-us') }}#contact-us">CONTACT US</a>
                        </li>
                    </ul>

                </div>
                <!-- media query: [form] add margin-bottom on screens 768px width and below -->
                <div class="d-flex social-media me-5">
                    <a href="https://www.facebook.com/tangingyamanofficial/" target="_blank" style="margin-right: 15px;">
                        <i class="bi bi-facebook socmed-icon" style="color: #ffd502; font-size: 20px;" alt="Tanging Yaman Foundation Facebook page"></i>
                    </a>
                    <a href="https://x.com/_tangingyaman" target="_blank" style="margin-right: 15px;">
                        <i class="bi bi-twitter socmed-icon" style="color: #ffd502; font-size: 20px;"></i>
                    </a>
                    <a href="https://www.instagram.com/tangingyamanofficial" target="_blank">
                        <i class="bi bi-instagram socmed-icon" style="color: #ffd502; font-size: 20px;"></i>
                    </a>
                </div>
                @if (Route::has('login'))
                <nav class="-mx-3 flex flex-1 justify-end">
                    @auth
                    <a href="{{ route('profile') }}"><button type="button" class="btn btn-warning text-white btn-login">PROFILE</button></a>
                    @else
                    <a href="{{ route('login') }}"><button type="button" class="btn btn-warning text-white btn-login">LOGIN</button></a>
                    @endauth
                </nav>
                @endif
            </div>
        </div>
    </nav>
    <div id="carousel" class="carousel slide carousel-fade my-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @isset($banner)
            @foreach ($banner->attachment as $index => $attachment)
            <button
                type="button"
                data-bs-target="#carousel"
                data-bs-slide-to="{{ $index }}"
                class="{{ $index == 0 ? 'active' : '' }}"
                aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                aria-label="Slide {{ $index + 1 }}">
            </button>
            @endforeach
            @endisset
        </div>
        <div class="carousel-inner">
            @isset($banner)
            @foreach ($banner->attachment as $index => $attachment)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" class="d-block" alt="Banner Image">
            </div>
            @endforeach
            @endisset
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <div class="content-section">
        @yield('content')
    </div>

    <footer class="footer shadow-lg">
        <div class="footer-container">
            <div class="row">

                <div class="col-md-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-envelope"></i> Contact Us</h5>
                    <p>
                        <i class="fas fa-map-marker-alt"></i> Room 107, Benigno Mayo, S.J. Hall<br>
                        Social Development Complex<br>
                        Ateneo de Manila University<br>
                        Loyola Heights, Quezon City 1108
                    </p>
                    <p>
                        <i class="fas fa-phone"></i> <strong>Telephone No.:</strong>
                        <!-- <a href="tel:+63284266001"> (632) 8426-6001 local 4889</a> or -->
                        <a href="tel:+63284265996">(632) 8426-5996</a>
                    </p>
                    <p>
                        <i class="fab fa-viber"></i> <strong>Viber/Mobile No.: </strong>
                        <a href="tel:+639475659544">0947-565-9544</a>
                    </p>
                </div>

                <div class="col-md-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-hand-holding-heart"></i> Certified NGO of</h5>
                    <p>We are a certified NGO, supporting communities and initiatives for a better future.</p>
                    <a href="http://www.dswd.gov.ph/" target="_blank">
                        <img src=" {{ URL::asset('images/dswd.jpg') }}" style="width: auto; height: 75px; max-width: 160px; border-radius: 10px; margin-bottom: 5px;" />
                    </a>
                    <a href="http://www.pcnc.com.ph/" target="_blank">
                        <img src="{{ URL::asset('images/pcnc.jpg') }}" style="width: auto; height: 75px; max-width: 170px; border-radius: 10px;  margin-bottom: 5px;" />
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-credits d-flex justify-content-between align-items-center">
            <p><i class="fas fa-copyright"></i> 2025 Tanging Yaman Foundation, Inc. All Rights Reserved.</p>
            <!-- <div class="bottom-link">
                <ul class="footer-bottom-list d-flex list-unstyled mb-0">
                    <li>
                        <a href="#" class="footer-bottom-link">Privacy Policy</a>
                    </li>
                    <li class="px-2">|</li>
                    <li>
                        <a href="#" class="footer-bottom-link">Terms & Condition</a>
                    </li>
                    <li class="px-2">|</li>
                    <li>
                        <a href="#" class="footer-bottom-link">FAQs</a>
                    </li>
                </ul>
            </div> -->
        </div>

    </footer>

    <a href="#top" class="go-top" data-go-top>
        <i class="fa-duotone fa-solid fa-location-arrow-up" style="--fa-primary-color: white; --fa-secondary-color: white; --fa-secondary-opacity:1;"></i> </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // active navbar
        document.addEventListener('DOMContentLoaded', function() {
            function removeActiveClass() {
                document.querySelectorAll('.navbar-nav .nav-item .nav-link').forEach(link => {
                    link.classList.remove('active');
                });
            }

            function setActiveLink() {
                removeActiveClass();
                const sectionId = window.location.hash;

                if (sectionId === '#home' || sectionId === '') {
                    document.getElementById('homeLink').classList.add('active');
                } else if (sectionId === '#support-us') {
                    document.getElementById('supportUsLink').classList.add('active');
                } else if (sectionId === '#whoWeAre') {
                    document.getElementById('whoWeAreLink').classList.add('active');
                } else if (sectionId === '#whomWeHelp') {
                    document.getElementById('whomWeHelpLink').classList.add('active');
                } else if (sectionId === '#contact-us') {
                    document.getElementById('contactUsLink').classList.add('active');
                }

                if (sectionId === '#our-history' || sectionId === '#our-philosophy' || sectionId === '#qa' || sectionId === '#people-behind') {
                    document.getElementById('whoWeAreLink').classList.add('active');
                }

                if (sectionId === '#basic-needs' || sectionId === '#education-and-formation' || sectionId === '#environment-and-livelihood' || sectionId === '#relief-and-rehabilitation' || sectionId === '#care-for-elderly') {
                    document.getElementById('whomWeHelpLink').classList.add('active');
                }

                if (sectionId === '#photo-gallery' || sectionId === "#video-gallery") {
                    document.getElementById('galleryLink').classList.add('active');
                }
            }

            setActiveLink();
            window.addEventListener('hashchange', setActiveLink);
        });

        // animation upon scroll
        document.addEventListener("DOMContentLoaded", () => {
            const observerOptions = {
                root: null,
                threshold: 0.2,
            };

            const elementsToAnimate = document.querySelectorAll('.card-post, #scholarship');

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            elementsToAnimate.forEach(element => observer.observe(element));
        });

        // go to top
        document.addEventListener("DOMContentLoaded", function() {
            const goTopButton = document.querySelector(".go-top");
            window.addEventListener("scroll", function() {
                if (window.scrollY > 200) {
                    goTopButton.classList.add("visible");
                } else {
                    goTopButton.classList.remove("visible");
                }
            });

            goTopButton.addEventListener("click", function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            });
        });

        // about us faq
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', function() {
                    const answer = item.querySelector('.faq-answer');

                    if (item.classList.contains('active')) {
                        item.classList.remove('active');
                    } else {
                        item.classList.add('active');
                    }
                });
            });
        });

        // captcha
        $(document).ready(function() {
            $('#feedbackForm').submit(function(event) {
                event.preventDefault();

                let formData = new FormData(this);
                let submitButton = $('#submitReport');
                submitButton.prop('disabled', true).text('Submitting...');

                $.ajax({
                    url: "{{ route('feedback.submit') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Feedback Submitted',
                            text: 'Your feedback has been submitted successfully!',
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;

                        if (errors) {
                            $('#error-email').text(errors.email ? errors.email[0] : '');
                            $('#error-subject').text(errors.subject ? errors.subject[0] : '');
                            $('#error-message').text(errors.message ? errors.message[0] : '');

                            if (errors['g-recaptcha-response']) {
                                $('#error-captcha').text(errors['g-recaptcha-response'][0]);
                            } else {
                                $('#error-captcha').text('');
                            }
                        }
                    },
                    complete: function() {
                        submitButton.prop('disabled', false).text('Submit');
                    }
                });
            });
        });
    </script>
    <script>
        // 1) Prevent the browser from restoring scroll on back/forward
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        // 2) If there's a hash, immediately jump to top on DOM ready
        document.addEventListener('DOMContentLoaded', () => {
            if (location.hash) {
                window.scrollTo(0, 0);
            }
        });

        // 3) After everything loads, smooth‐scroll to the anchor
        window.addEventListener('load', () => {
            const hash = location.hash;
            if (hash) {
                const target = document.querySelector(hash);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }
        });
    </script>

</body>

</html>