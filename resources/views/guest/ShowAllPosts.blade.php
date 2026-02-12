@extends('layout/BayanihanPortalLayout')

@section('title', 'Browse All Posts')

@section('content')
<h2 id="browse-all-posts">BROWSE ALL POSTS</h1>
    <hr>
    <div class="container my-2 mt-lg-5 pb-lg-4">
        <div class="row justify-content-start mb-4">
            <form method="GET" action="{{ url()->current() }}#browse-all-posts" class="d-flex">
                <!-- by category -->
                <select name="category" class="form-select me-3" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="Home" {{ request('category') == 'Home' ? 'selected' : '' }}>Home</option>
                    <option value="How You Can Help" {{ request('category') == 'How You Can Help' ? 'selected' : '' }}>How You Can Help</option>
                    <option value="Basic Needs" {{ request('category') == 'Basic Needs' ? 'selected' : '' }}>Basic Needs</option>
                    <option value="Education and Formation" {{ request('category') == 'Education and Formation' ? 'selected' : '' }}>Education and Formation</option>
                    <option value="Environment and Livelihood" {{ request('category') == 'Environment and Livelihood' ? 'selected' : '' }}>Environment and Livelihood</option>
                    <option value="Relief and Rehabilitation" {{ request('category') == 'Relief and Rehabilitation' ? 'selected' : '' }}>Relief and Rehabilitation</option>
                    <option value="Care for the Elderly" {{ request('category') == 'Care for the Elderly' ? 'selected' : '' }}>Care for the Elderly</option>
                </select>

                <!-- sort by -->
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="" disabled selected>Sort By</option>
                    <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Oldest to Newest</option>
                    <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Newest to Oldest</option>
                </select>
            </form>
        </div>

        <div class="row justify-content-center g-3">
            @if($posts->isEmpty())
            <div class="col-12 text-center">
                <p>No posts found.</p>
            </div>
            @else
            @foreach($posts as $post)
            <div class="col-md-3">
                <a href="{{ url('post/' . $post->postID) }}" style="text-decoration: none; color: inherit;">
                    <div class="card card-post" style="width: 100%;">
                        <img src="{{ asset($post->attachmentPosts->first()->attachmentLink ?? 'images/sample1.jpg') }}"
                            class="card-img-top-post"
                            alt="..."
                            style="max-height: 200px; object-fit: cover; width: 100%;">
                        <div class="card-body pe-0 ps-0">
                            <h5 class="card-title ps-0">{{ $post->postTitle }}</h5>
                            <p class="card-text card-text-post ps-0">{{ Str::limit(strip_tags($post->postBody), 200) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="date-post"> {{ $post->createdAt ? \Carbon\Carbon::parse($post->createdAt)->format('F j, Y') : 'No date available' }}</span>
                                <a href="{{ url('post/' . $post->postID) }}" class="btn btn-fw-yellow">
                                    Read post <i class="bi bi-arrow-right" style="color: #ffd502;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
            @endif
        </div>

    </div>

    <!-- pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $posts
    ->appends(request()->query())
    ->fragment('browse-all-posts')
    ->links() }}
    </div>
    @endsection