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

    <!-- favicon-->
    <link rel="icon" type="image/x-icon" href="{{ URL::asset('images/icon.png'); }}" />

    <title>Home | Bayanihan Portal</title>

</head>
<style>
    .partners {
        background-color: #ffd502;
        padding-bottom: 100px !important;
    }

    .partners-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;

    }

    .partner-card {
        text-decoration: none;
        width: 200px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        opacity: 0;
        transform: translateY(20px);
        transition: transform 0.3s ease-out, opacity 0.3s ease-out;
    }

    .partner-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .partner-card:hover {
        transform: translateY(-5px);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 10px;
        background-color: #fff;
    }

    .partner-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 10px;
    }

    .partner-name {
        font-size: 1rem;
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-top: 10px;
    }

    @media (max-width: 768px) {
        .partner-card {
            width: 200px;
        }

        .partners-container {
            margin: 2px;
        }
    }
</style>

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
                    @php
                    $user = Auth::user();
                    if ($user->role === 'admin') {
                    $dashboardRoute = '/admin/dashboard';
                    } elseif ($user->role === 'employee') {
                    $dashboardRoute = '/employee/dashboard';
                    } elseif ($user->role === 'partner') {
                    $dashboardRoute = '/partner/create-beneficiary-report';
                    }
                    @endphp
                    <a href="{{ url($dashboardRoute) }}">
                        <button type="button" class="btn btn-warning text-white btn-login">DASHBOARD</button>
                    </a>
                    @else
                    <a href="{{ route('login') }}">
                        <button type="button" class="btn btn-warning text-white btn-login">LOGIN</button>
                    </a>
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
                <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" class="d-block w-100" alt="Banner Image">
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

    <!-- TYF vid -->
    <div class="container-fluid tyf-history">
        <div class="row">
            <div class="col-md-6">
                <iframe src="https://www.youtube.com/embed/bpkPMLGFf00"
                    frameborder="0"
                    allowfullscreen
                    class="history-video"
                    style="width: 100%; height: 400px; border-radius: 5px;">
                </iframe>
            </div>
            <div class="col-md-6 text-center d-flex flex-column align-items-start justify-content-center">
                <h1 class="fw-bold text-white mb-0 section-title-home">OUR HISTORY</h1>
                <hr class="w-25 text-white" style="border-width: 7px;">
                <p class="mb-4 tyf-history-text">
                    This video presents the history of Tanging Yaman Foundation's involvement in bridging the generosity of Filipinos to their kababayans who are in need.
                    Schol. Francis Alvarez, S.J. wrote and directed this 9-minute video, with technical support coming from the SFX studio of Jesuit Communications, Inc.
                </p>
            </div>
        </div>
    </div>

    <!-- latest posts -->
    <div class="latest-post">
        <div class="container my-4 mt-lg-5 pt-lg-5 mb-lg-5 pb-lg-5">
            <h1 class="text-center fw-bold section-title-home mb-3">OUR LATEST POSTS</h1>
            <div class="row justify-content-center g-3">
                @foreach($posts as $post)
                <div class="col-md-4">
                    <div class="card card-post" style="width: 100%;">
                        <a href="{{ url('post/' . $post->postID) }}" style="text-decoration: none; color: inherit;">
                            @if($post->attachmentPosts->isNotEmpty()) <!-- First Pic is header -->
                            <img src="{{ asset($post->attachmentPosts->first()->attachmentLink) }}" class="card-img-top-post" alt="Post Image" style="max-height: 200px; object-fit: cover; width: 100%;">
                            @else
                            <img src="{{ URL::asset('images/sample1.jpg') }}" class="card-img-top-post" alt="Default Image" style="max-height: 200px; object-fit: cover; width: 100%;">
                            @endif
                            <div class="card-body pe-0 ps-0">
                                <!-- Post Title -->
                                <h5 class="card-title ps-0">{{ $post->postTitle }}</h5>
                                <p class="card-text card-text-post ps-0">{{ Str::limit(strip_tags($post->postBody), 200) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="date-post">{{ $post->createdAt ? 'Date: ' . \Carbon\Carbon::parse($post->createdAt)->format('F j, Y') : 'No date available' }}</span>
                                    Read post <i class="bi bi-arrow-right" style="color: #ffd502;"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                @endforeach
                <a href="{{ route('show-all-posts') }}#browse-all-posts" class="btn btn-fw-yellow pt-0 mt-3">Show All Posts</a>
            </div>
        </div>
    </div>

    <!-- whom we help -->
    <div class="whom-we-help-home p-5" id="whom-we-help">
        <div class="row d-flex justify-content-center align-items-center">
            <h1 class="fw-bold text-white text-center t-lg-5 mt-lg-5 mb-3">WHOM WE HELP</h1>
            <hr class="text-white mb-3 pb-lg-5" style="border-width: 7px; width: 10%;">
        </div>
        <div class="row d-flex justify-content-center align-items-center gap-1">
            <div class="col-md-4 mb-4">
                <a href="{{ route('whom-we-help') }}#basic-needs" class="text-decoration-none">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="fas fa-child fa-3x mb-3"></i>
                            <h5 class="card-title fw-semibold">Children's Basic Needs</h5>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-4">
                <a href="{{ route('whom-we-help') }}#education-and-formation" class="text-decoration-none">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                            <h5 class="card-title fw-semibold">Education and Formation</h5>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-4">
                <a href="{{ route('whom-we-help') }}#environment-and-livelihood" class="text-decoration-none">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="fas fa-leaf fa-3x mb-3"></i>
                            <h5 class="card-title fw-semibold">Environment and Livelihood</h5>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-4">
                <a href="{{ route('whom-we-help') }}#relief-and-rehabilitation" class="text-decoration-none">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="fas fa-hand-holding-heart fa-3x mb-3"></i>
                            <h5 class="card-title fw-semibold">Relief and Rehabilitation</h5>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-4">
                <a href="{{ route('whom-we-help') }}#care-for-elderly" class="text-decoration-none">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <h5 class="card-title fw-semibold">Care for the Elderly</h5>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- partners -->
    <div class="partners">
        <div class="row d-flex justify-content-center align-items-center">
            <h1 class="fw-bold text-white text-center t-lg-5 mt-lg-5 mb-3">PARTNERS</h1>
            <hr class="text-white mb-3 pb-lg-5" style="border-width: 7px; width: 10%;">
        </div>
        <div class="partners-container">
            <a href="http://www.bukaspalad.com/" target="_blank" class="partner-card">
                <div class="card-content">
                    <img src="{{ URL::asset('images/bukas-palad-ministry.jpg'); }}" alt="Bukaspalad" class="partner-img" />
                    <h5 class="partner-name">Bukaspalad</h5>
                </div>
            </a>

            <a href="http://www.jescom.ph/" target="_blank" class="partner-card">
                <div class="card-content">
                    <img src="{{ URL::asset('images/jes-com.jpg'); }}" alt="Jescom" class="partner-img" />
                    <h5 class="partner-name">Jescom</h5>
                </div>
            </a>

            <a href="https://www.phjesuits.org/portal/" target="_blank" class="partner-card">
                <div class="card-content">
                    <img src="{{ URL::asset('images/philippine-jesuits.png'); }}" alt="Jesuit Philippines" class="partner-img" />
                    <h5 class="partner-name">Jesuit Philippines</h5>
                </div>
            </a>

            <a href="http://www.lst.edu/" target="_blank" class="partner-card">
                <div class="card-content">
                    <img src="{{ URL::asset('images/lst.jpg'); }}" alt="LST" class="partner-img" />
                    <h5 class="partner-name">LST</h5>
                </div>
            </a>

            <a href="http://slb.ph/" target="_blank" class="partner-card">
                <div class="card-content">
                    <img src="{{ URL::asset('images/simbahayang-lingkod-ng-bayan.jpg'); }}" alt="SLB" class="partner-img" />
                    <h5 class="partner-name">SLB</h5>
                </div>
            </a>

            <a href="http://www.jesuitprisonservice.org/" target="_blank" class="partner-card">
                <div class="card-content">
                    <img src="{{ URL::asset('images/pjps.jpg'); }}" alt="Jesuit Prison Service" class="partner-img" />
                    <h5 class="partner-name">Jesuit Prison Service</h5>
                </div>
            </a>
        </div>
    </div>

    <!-- scholarship-->
    <div class="col scholarship mb-4 mt-lg-5 mb-lg-5" id="scholarship">
        <div class="row">
            <div class="col-12 col-md-6 mb-4 mb-md-0 ps-5">
                <h1 class="text-start fw-bold">SCHOLARSHIP OPPORTUNITIES WITH TANGING YAMAN</h1>
                <p class="scholarship-text pe-4">Download the application form, complete the required information, and submit your application for the scholarship opportunity with Tanging Yaman Foundation Inc.</p>
                <a href="https://www.tangingyaman.org/images/Documents/New%20Application%20form%20for%20a%20college%20scholar%20edited%202014-final.pdf">
                    <button class="btn btn-yellow">Download Scholarship Form</button>
                </a>
            </div>
            <div class="col-12 col-md-6 d-flex justify-content-center align-contents-center">
                <img src="{{ URL::asset('images/sample1.jpg'); }}" alt="Image 1" class="img-fluid zoomable-image image-fluid rounded" style="width: 100%; height: 100%;">
            </div>
        </div>
    </div>

    <footer class="footer shadow-lg">
        <div class="container">
            <div class="row">

                <div class="col-md-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-envelope"></i> Contact Us</h5>
                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        Room 107, Benigno Mayo, S.J. Hall<br>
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
                    <h5 class="fw-bold mb-3"><i class="fas fa-hand-holding-heart"></i> About Us</h5>
                    <p>We are a certified NGO, supporting communities and initiatives for a better future.</p>
                    <a href="http://www.dswd.gov.ph/" target="_blank">
                        <img src=" {{ URL::asset('images/dswd.jpg') }}" style="width: auto; height: 70px; max-width: 160px; border-radius: 10px; margin-bottom: 5px;" />
                    </a>
                    <a href="http://www.pcnc.com.ph/" target="_blank">
                        <img src="{{ URL::asset('images/pcnc.jpg') }}" style="width: auto; height: 70px; max-width: 170px; border-radius: 10px;  margin-bottom: 5px;" />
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
        <i class="fa-duotone fa-solid fa-location-arrow-up" style="--fa-primary-color: white; --fa-secondary-color: white; --fa-secondary-opacity:1;"></i>
    </a>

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

        document.addEventListener("DOMContentLoaded", () => {
            const observerOptions = {
                root: null,
                threshold: 0.2,
            };

            const elementsToAnimate = document.querySelectorAll('.whom-we-help-home .card, .card-post, #scholarship, .tyf-history, .section-title-home, .partner-card');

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
    </script>

</body>

</html>