@extends('layout/EmployeeLayout')

@section('title', 'Published Post')

@section('content')

<!-- hiwalay na file muna since wala pang backend for roles kung admin or employee, pang if -->
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Published Post</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="publishedPost" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Title</th>
                            <th>Created At</th>
                            <th>Post Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr>
                            <td>{{$post->category}}</td>
                            <td>{{Str::limit($post->postTitle, 25)}}</td>
                            <td>{{ \Carbon\Carbon::parse($post->createdAt)->format('F j, Y g:i a')}}</td>
                            <td>{{$post->postStatus}}</td>
                            <td>
                                <button class="btn custom-btn-blue viewContentBtn"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewContentModal"
                                    data-category="{{ $post->category }}"
                                    data-status="{{ $post->postStatus }}"
                                    data-createdat="{{ \Carbon\Carbon::parse($post->createdAt)->format('F j, Y g:i a') }}"
                                    data-title="{{ $post->postTitle }}"
                                    data-body="{{ $post->postBody }}"
                                    data-images='@json($post->attachmentPosts->pluck("attachmentLink"))'>View More
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- view content modal-->
<div class="modal fade" id="viewContentModal" tabindex="-1" aria-labelledby="viewContentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="viewContentModalLabel">View Post</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-borderless compact-table p-0">
                        <tbody>
                            <tr>
                                <td><strong>Category:</strong></td>
                                <td id="modalCategory"></td>
                            </tr>
                            <tr>
                                <td><strong>Post Status:</strong></td>
                                <td id="modalStatus"></td>
                            </tr>
                            <tr>
                                <td><strong>Created At:</strong></td>
                                <td id="modalCreatedAt"></td>
                            </tr>
                            <tr>
                                <td><strong>Title:</strong></td>
                                <td id="modalTitle"></td>
                            </tr>
                            <tr>
                                <td><strong>Body:</strong></td>
                                <td id="modalBody">
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Media:</strong></td>
                                <td>
                                    <div class="col-12">
                                        <div id="viewMedia">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- zoomed in image/video -->
<div id="zoomedImageModal" class="modal fade" tabindex="-1" aria-labelledby="zoomedImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="zoomedImageModalLabel">Zoomed Media</h4>
                <button type="button" data-bs-dismiss="modal" class="btn-close" aria-label="Close" id="zoomed-media-close"></button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center" style="min-height: 60vh;">
                <!-- Container for image or video -->
                <div id="modalZoomedMediaContainer" class="text-center" tabindex="0">
                    <img id="modalZoomedImage" src="" alt="Zoomed Image" class="img-fluid" style="max-width: 100%; max-height: 80vh; object-fit: contain; display: none;">
                    <video id="modalZoomedVideo" controls class="img-fluid" style="max-width: 100%; max-height: 80vh; object-fit: contain; display: none;"></video>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button id="prevImage" class="btn custom-btn">&lt;</button>
                <button id="nextImage" class="btn custom-btn">&gt;</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize modals
        const zoomedImageModalElement = document.getElementById("zoomedImageModal");
        const zoomedImageModal = new bootstrap.Modal(zoomedImageModalElement, {
            backdrop: true,
            keyboard: false,
            focus: false
        });

        const viewContentModalElement = document.getElementById("viewContentModal");
        const viewContentModal = new bootstrap.Modal(viewContentModalElement);

        // ESC key to close both modals
        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                if (zoomedImageModalElement.classList.contains("show")) {
                    zoomedImageModal.hide();
                }
                if (viewContentModalElement.classList.contains("show")) {
                    viewContentModal.hide();
                }
            }
        });

        // Backup in case of modal backdrop issues
        // [zoomedImageModalElement, viewContentModalElement].forEach(modal => {
        //     modal.addEventListener("hidden.bs.modal", function() {
        //         if (!document.querySelector(".modal.show")) {
        //             document.body.classList.remove("modal-open");
        //             document.querySelectorAll(".modal-backdrop").forEach(el => el.remove());
        //         }
        //     });
        // });

        // Handle media in the viewMedia container
        const viewMediaContainer = document.getElementById("viewMedia");
        const modalZoomedImage = document.getElementById("modalZoomedImage");
        const modalZoomedVideo = document.getElementById("modalZoomedVideo");
        const prevButton = document.getElementById("prevImage");
        const nextButton = document.getElementById("nextImage");

        let mediaItems = [];
        let currentIndex = 0;

        viewMediaContainer.addEventListener("click", function(event) {
            if (event.target.tagName === "IMG" || event.target.tagName === "VIDEO") {
                event.preventDefault();
                const clickedSrc = event.target.src;
                mediaItems = Array.from(viewMediaContainer.querySelectorAll("img, video")).map(media => ({
                    src: media.src,
                    type: media.tagName.toLowerCase()
                }));
                currentIndex = mediaItems.findIndex(item => item.src === clickedSrc);

                if (currentIndex !== -1) {
                    updateZoomedMedia(currentIndex);
                    zoomedImageModal.show();
                    updateNavigationButtons();
                }
            }
        });

        // Navigation functions
        function updateZoomedMedia(index) {
            const mediaItem = mediaItems[index];
            if (mediaItem.type === "img") {
                modalZoomedImage.src = mediaItem.src;
                modalZoomedImage.style.display = "block";
                modalZoomedVideo.style.display = "none";
                modalZoomedVideo.pause();
            } else if (mediaItem.type === "video") {
                modalZoomedVideo.src = mediaItem.src;
                modalZoomedVideo.style.display = "block";
                modalZoomedImage.style.display = "none";
            }
        }

        function updateNavigationButtons() {
            prevButton.disabled = currentIndex <= 0;
            nextButton.disabled = currentIndex >= mediaItems.length - 1;
        }

        prevButton.addEventListener("click", () => updateMedia(currentIndex - 1));
        nextButton.addEventListener("click", () => updateMedia(currentIndex + 1));

        function updateMedia(index) {
            if (index >= 0 && index < mediaItems.length) {
                currentIndex = index;
                updateZoomedMedia(currentIndex);
                updateNavigationButtons();
            }
        }

        // Stop video when the zoomed modal is closed
        zoomedImageModalElement.addEventListener("hidden.bs.modal", function() {
            if (modalZoomedVideo.style.display === "block") {
                modalZoomedVideo.pause(); // Pause the video
                modalZoomedVideo.currentTime = 0; // Reset the video to the beginning
            }
        });

        // Handle form submission
        const publishForm = document.getElementById("createPostForm");
        const saveButton = document.getElementById("createPost");

        if (publishForm) {
            publishForm.addEventListener("submit", function() {
                // Disable the button to prevent multiple submissions
                saveButton.disabled = true;
            });
        }

        // Add event listeners for viewContentBtn buttons
        document.querySelectorAll(".viewContentBtn").forEach(button => {
            button.addEventListener("click", function() {
                // Update modal content
                document.getElementById("modalCategory").innerText = this.getAttribute("data-category");
                document.getElementById("modalStatus").innerText = this.getAttribute("data-status");
                document.getElementById("modalCreatedAt").innerText = this.getAttribute("data-createdat");
                document.getElementById("modalTitle").innerText = this.getAttribute("data-title");

                // Decode and update body
                let rawBody = this.getAttribute("data-body");
                let decodedBody = decodeHTMLEntities(rawBody);
                document.getElementById("modalBody").innerHTML = decodedBody;

                // Populate images/videos
                let images = this.getAttribute("data-images") || "";
                let viewImagesDiv = document.getElementById("viewMedia");
                viewImagesDiv.innerHTML = "";
                if (images.trim() !== "") {
                    let imageObjects = JSON.parse(images);
                    if (imageObjects.length > 0) {
                        imageObjects.forEach(item => {
                            let filePath = item.trim();
                            if (filePath.charAt(0) !== "/") {
                                filePath = "/" + filePath;
                            }
                            // Check if it's a video or image
                            if (filePath.endsWith('.mp4') || filePath.endsWith('.avi')) {
                                let videoElement = document.createElement("video");
                                videoElement.src = filePath;
                                videoElement.className = "video-thumbnail zoomable-media gallery-item me-2";
                                videoElement.style.width = "100px";
                                videoElement.style.height = "auto";
                                videoElement.controls = false;
                                viewImagesDiv.appendChild(videoElement);
                            } else {
                                let imgElement = document.createElement("img");
                                imgElement.src = filePath;
                                imgElement.alt = "Report Image";
                                imgElement.className = "img-thumbnail me-2 zoomable-media gallery-item";
                                imgElement.style.width = "100px";
                                imgElement.style.height = "auto";
                                viewImagesDiv.appendChild(imgElement);
                            }
                        });
                    } else {
                        viewImagesDiv.innerHTML = "<p>No media included</p>";
                    }
                } else {
                    viewImagesDiv.innerHTML = "<p>No media included</p>";
                }
            });
        });

        // Function to decode HTML entities
        function decodeHTMLEntities(text) {
            let textarea = document.createElement("textarea");
            textarea.innerHTML = text;
            return textarea.value;
        }
    });
</script>

@endsection