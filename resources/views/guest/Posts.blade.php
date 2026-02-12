@extends('layout/BayanihanPortalLayout')

@section('title', 'Post')

@section('content')
<style>
    .media-gallery {
        column-count: 3;
        column-gap: 10px;
    }

    .gallery-item {
        width: 100%;
        margin-bottom: 10px;
        break-inside: avoid;
        border-radius: 8px;
    }

    .carousel-media {
        width: auto;
        max-height: 600px;
        object-fit: contain;
        margin: auto;
        display: block;
        border-radius: 20px;
    }

    .carousel-control-prev-btn,
    .carousel-control-next-btn {
        width: 50px;
        height: 50px;
        background-color: #ffd502;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.8;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
    }

    .carousel-control-prev:hover,
    .carousel-control-next:hover {
        opacity: 1;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        filter: invert(0);
        /* Ensures icon color contrasts well */
        width: 20px;
        height: 20px;
    }

    .container{
        margin: 0px !important;
        min-width: 100% !important;
    }


    @media (max-width: 400px){
        .carousel-media{
            max-width: 150px !important;
        }
    }
    </style>
<h2 id="read-post">READ FULL POST</h1>
    <hr>
    <div class="container mt-lg-5 mb-lg-5 pb-lg-5">
        <!-- post -->
        <div class="row">
            <div class="col-md-8">
                <div class="post-details">
                    <!--  Media Start -->
                    <div id="mediaCarousel" class="carousel slide my-5" data-bs-ride="carousel" data-bs-interval="3000">
                        <div class="carousel-inner">
                            @foreach ($post->attachmentPosts as $key => $attachment)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                @if (Str::endsWith($attachment->attachmentLink, ['.mp4', '.webm', '.ogg']))
                                <video class="carousel-media" controls autoplay>
                                    <source src="{{ asset($attachment->attachmentLink) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                @else
                                <img src="{{ asset($attachment->attachmentLink) }}" class="carousel-media" alt="Post Media">
                                @endif
                            </div>
                            @endforeach
                        </div>

                        @if(count($post->attachmentPosts) > 1)
                            <button class="carousel-control-prev carousel-control-prev-btn ms-4" type="button" data-bs-target="#mediaCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next carousel-control-next-btn me-4" type="button" data-bs-target="#mediaCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
                        @endif
                    </div>
                    <!-- Media End -->
                     <span class="text-sm" style="color: gray"> {{ $post->createdAt ? 'Date: ' . \Carbon\Carbon::parse($post->createdAt)->format('F j, Y') : 'No date available' }} | Posted By: {{ $post->userCreator->user->full_name ?? 'N/A' }}</span>
                     <h2 class="post-title mt-3">{{$post->postTitle}}</h2>
                    <p class="post-content text-justify">{!! $post->postBody !!}</p>
                </div>
            </div>

            <!-- other posts-->
            <div class="col-md-4 ps-4">
                <div class="latest-post selected-post">
                    <div class="col d-flex justify-content-between align-items-center">
                        <h3 class="fw-bold section-title-home pb-4">OTHER POSTS</h3>
                        <a href="{{ route('show-all-posts') }}#browse-all-posts" class="btn btn-fw-yellow pb-0 mt-2">Show All Posts</a>
                    </div>

                    <!-- posts -->
                    <div class="row">
                        @foreach ($otherPosts as $otherPost)
                        <a href="{{url('post/' . $otherPost->postID)}}" style="text-decoration: none; color: inherit;">
                            <div class="col-md-12">
                                <div class="card card-post" style="width: 100%;">
                                    <img src="{{ asset($otherPost->attachmentPosts->first()->attachmentLink ?? 'images/sample1.jpg') }}" class="card-img-top-post  post-image" alt="..." style="max-height: 100px; object-fit: cover; width: 100%;">
                                    <div class="card-body pe-0 ps-0 pb-0">
                                        <h5 class="card-title ps-0">{{ Str::limit($otherPost->postTitle, 60, '...') }}</h5>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="date-post"> {{ $otherPost->createdAt ? 'Date: ' . \Carbon\Carbon::parse($otherPost->createdAt)->format('F j, Y') : 'No date available' }} | Posted By: {{ $otherPost->userCreator->user->full_name ?? 'N/A' }} </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let carousel = document.querySelector("#mediaCarousel");
            let bootstrapCarousel = new bootstrap.Carousel(carousel, {
                interval: 3000
            });

            let resetTimeout;

            function resetCarousel() {
                clearTimeout(resetTimeout);
                bootstrapCarousel.pause();
                resetTimeout = setTimeout(() => {
                    bootstrapCarousel._config.interval = 3000;
                    bootstrapCarousel.cycle();
                }, 5000);
            }

            let videos = carousel.querySelectorAll("video");
            videos.forEach(video => {
                video.addEventListener("play", function() {
                    bootstrapCarousel.pause();
                    carousel.classList.add("stop-swipe");
                });

                video.addEventListener("pause", function() {
                    resetCarousel();
                    carousel.classList.remove("stop-swipe");
                });

                video.addEventListener("ended", function() {
                    resetCarousel();
                    carousel.classList.remove("stop-swipe");
                });

                video.addEventListener("pointerdown", function(event) {
                    event.stopPropagation();
                }, {
                    passive: true
                });

            });

            let buttons = carousel.querySelectorAll(".carousel-control-prev, .carousel-control-next");
            buttons.forEach(button => {
                button.addEventListener("click", resetCarousel);
            });
        });
    </script>



    @endsection