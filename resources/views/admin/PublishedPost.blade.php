@extends('layout/AdminLayout')

@section('title', 'Published Post')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Published Post</h3>
            <button class="btn btn-yellow" id="createContent" type="button" data-bs-toggle="modal" data-bs-target="#createContentModal">
                Create Post
            </button>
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
                            <th>Created By</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr>
                            <td>{{$post->category}}</td>
                            <td>{{ Str::limit($post->postTitle, 40) }}</td>
                            <td>{{ $post->userCreator->firstName}} {{$post->userCreator->lastName}}</td>
                            <td>{{ $post->createdAt ?  \Carbon\Carbon::parse($post->createdAt)->format('F j, Y') : 'No date available' }}</td>
                            <td>
                                <a href="{{ route('admin-edit-published-post', $post->postID) }}" class="p-0 text-decoration-none">
                                    <button class="btn custom-btn" id="editPost" type="button">
                                        <i class="fa-solid fa-file-pen" style="color: #ffffff;"></i>
                                    </button>
                                </a>
                                <button class="btn custom-btn-blue viewContentBtn"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewContentModal"
                                    data-category="{{ $post->category }}"
                                    data-status="{{ $post->postStatus }}"
                                    data-createdby="{{ $post->userCreator->firstName}} {{$post->userCreator->lastName}}"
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

<!-- ====================
 create content modal
 ==================== -->
<div class="modal fade" id="createContentModal" tabindex="-1" aria-labelledby="createContentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%;">
        <div class="modal-content" style="word-wrap: break-word;  overflow-wrap: break-word; ">
            <div class="modal-header">
                <h2 class="modal-title" id="createContentModalLabel">Create Post</h2>
            </div>
            <div class="modal-body">
                <form id="createPostForm" method="post" action="{{ route('admin-post-create') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-borderless compact-table p-0">
                            <tbody>
                                <tr>
                                    <td id="td-content"><strong>Category:</strong></td>
                                    <td>
                                        <div class="col-4">
                                            <select class="form-select form-select-sm" name="category" id="selectCategory" value="{{old('category')}}" required>
                                                <!-- <option value="" disabled selected> Select a Category</option>
                                                <option value="Home">Home</option>
                                                <option value="How You Can Help">How You Can Help</option>
                                                <option value="Basic Needs">Basic Needs</option>
                                                <option value="Education and Formation">Education and Formation</option>
                                                <option value="Environment and Livelihood">Environment and Livelihood</option>
                                                <option value="Relief and Rehabilitation">Relief and Rehabilitation</option>
                                                <option value="Care for the Elderly">Care for the Elderly</option> -->
                                                <option value="" disabled {{ !old('category') ? 'selected' : '' }}>Select a Category</option>
                                                <option value="Home" {{ old('category') == 'Home' ? 'selected' : '' }}>Home</option>
                                                <option value="How You Can Help" {{ old('category') == 'How You Can Help' ? 'selected' : '' }}>How You Can Help</option>
                                                <option value="Basic Needs" {{ old('category') == 'Basic Needs' ? 'selected' : '' }}>Basic Needs</option>
                                                <option value="Education and Formation" {{ old('category') == 'Education and Formation' ? 'selected' : '' }}>Education and Formation</option>
                                                <option value="Environment and Livelihood" {{ old('category') == 'Environment and Livelihood' ? 'selected' : '' }}>Environment and Livelihood</option>
                                                <option value="Relief and Rehabilitation" {{ old('category') == 'Relief and Rehabilitation' ? 'selected' : '' }}>Relief and Rehabilitation</option>
                                                <option value="Care for the Elderly" {{ old('category') == 'Care for the Elderly' ? 'selected' : '' }}>Care for the Elderly</option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td id="td-content"><strong>Title:</strong></td>
                                    <td colspan="5">
                                        <input type="text" class="form-control form-control-sm" name="postTitle" id="contentTitle" placeholder="Enter Content Title" value="{{ old('postTitle') }}" maxlength="128" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td id="td-content"><strong>Body:</strong></td>
                                    <td colspan="5">
                                        <div id="postBody" style="height: 200px;"></div>
                                        <input type="hidden" name="postBody" id="hiddenPostBody" value="{{ old('postBody') }}">
                                        <span id="charCount" class="optional-field pt-1" style="float: right;">0 / 5000 Character Limit</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td id="td-content"><strong>Images:</strong><span class="optional-field"> (Optional)</span></td>
                                    <td>
                                        <div class="col-12">
                                            <input type="file" class="form-control form-control-sm" name="postImages[]" accept="image/.jpeg, .jpg, .png, .gif, .webp, .bmp, .tiff, .tif" id="postImage" multiple>
                                            <span class="optional-field">File Types Accepted: jpeg, jpg, png, gif, webp, bmp, tiff, tif</span><br />
                                            <span class="optional-field">30 Image Limit, 25MB per file</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" id="cancel-btn">Cancel</button>
                        <button type="submit" class="btn btn-approve" id="createPost">Publish Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== 
 view content modal
 ==================== -->
<div class="modal fade" id="viewContentModal" tabindex="-1" aria-labelledby="viewContentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%; max-height: 60vh">
        <div class="modal-content" style="max-height: 70vh">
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
                                <td><strong>Created By:</strong></td>
                                <td id="modalCreatedBy"></td>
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
    // prevent recursive focus chuchus
    document.getElementById("modalZoomedMediaContainer").focus();

    document.addEventListener("DOMContentLoaded", function() {
        // Prevent images bigger than 25mb from being submitted:
        document.getElementById("postImage").addEventListener("change", function(e) {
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


        const fileInput = document.getElementById("postImage");

        fileInput.addEventListener("change", function() {
            if (fileInput.files.length > 30) {
                Swal.fire({
                    title: "Image Limit!",
                    text: "Only the first 30 images are accepted",
                    icon: "warning",
                })

                const dataTransfer = new DataTransfer();

                for (let i = 0; i < 30; i++) {
                    dataTransfer.items.add(fileInput.files[i]);
                }

                fileInput.files = dataTransfer.files;
            }
        });


        const publishForm = document.getElementById("createPostForm");
        const publishButton = document.getElementById("createPost");

        publishForm.addEventListener("submit", function() {
            publishButton.style.opacity = "0.7";
            publishButton.style.pointerEvents = "none";

            setTimeout(() => {
                publishButton.style.opacity = "1";
                publishButton.style.pointerEvents = "auto";
            }, 5000);
        });

        const form = document.querySelector("#createPostForm");

        let initialFormData = new FormData(form);
        let formChanged = false;

        form.addEventListener("input", function() {
            let currentFormData = new FormData(form);
            formChanged = false;

            for (let [key, value] of currentFormData.entries()) {
                if (value !== initialFormData.get(key)) {
                    formChanged = true;
                    break;
                }
            }
        });

        document.getElementById('cancel-btn').addEventListener('click', function handler(event) {
            event.preventDefault();

            if (formChanged) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You have unsaved changes. Do you want to discard them?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, discard",
                    cancelButtonText: "No, stay",
                    confirmButtonColor: "#DC3545",
                    cancelButtonColor: "#23943d",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('createPostForm').reset();
                        document.querySelector('.ql-editor').innerHTML = '';
                        formChanged = false;
                    } else {
                        Swal.close();

                        var createContentModal = new bootstrap.Modal(document.getElementById('createContentModal'));
                        createContentModal.show();
                    }
                });
            }
        });

        // Quill Text Editor
        const quill = new Quill("#postBody", {
            theme: "snow",
            placeholder: "Enter Post Body...",
            modules: {
                toolbar: [
                    [{
                        'color': ['#ffd502', '#edc801', '#000000', '#636262', '#8a8a8a',
                            '#e8e8e8', '#fafafa', '#ffffff', '#486788', '#425f7e'
                        ]
                    }],
                    [{
                        header: [1, 2, 3, 4, false]
                    }],
                    ["bold", "italic", "underline"],
                    ["link", "blockquote", "code-block"],
                    [{
                        list: "ordered"
                    }, {
                        list: "bullet"
                    }]
                ]
            }
        });

        // post body limiter
        var charLimit = 5000;

        var charCountDisplay = document.getElementById('charCount');

        quill.on('text-change', function(delta, oldDelta, source) {
            var currentLength = quill.getText().length - 1;

            charCountDisplay.textContent = currentLength + ' / ' + charLimit + ' Character Limit';

            document.getElementById('hiddenPostBody').value = quill.root.innerHTML;

            if (currentLength > charLimit) {
                var excessLength = currentLength - charLimit;
                var indexToRemove = charLimit;
                quill.deleteText(indexToRemove, excessLength);
            }
        });
        // Initialize modals
        const zoomedImageModalElement = document.getElementById("zoomedImageModal");
        const zoomedImageModal = new bootstrap.Modal(zoomedImageModalElement, {
            focus: false
        });
        const viewContentModalElement = document.getElementById("viewContentModal");
        const viewContentModal = new bootstrap.Modal(viewContentModalElement);
        const closeButton = document.getElementById("zoomed-media-close");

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

        closeButton.addEventListener("click", function(event) {
            event.stopPropagation();
            zoomedImageModal.hide();

            if (viewContentModalElement.classList.contains("show")) {
                document.body.classList.add("modal-open");
            }
        });

        // Handle backdrop cleanup when modals are hidden
        [zoomedImageModalElement, viewContentModalElement].forEach(modal => {
            modal.addEventListener("hidden.bs.modal", function() {
                // Remove backdrop if no other modal is open
                if (!document.querySelector(".modal.show")) {
                    document.body.classList.remove("modal-open");
                    document.querySelectorAll(".modal-backdrop").forEach(el => el.remove());
                }
            });
        });

        // Handle media in the viewMedia 
        const viewMediaContainer = document.getElementById("viewMedia");
        const modalZoomedImage = document.getElementById("modalZoomedImage");
        const modalZoomedVideo = document.getElementById("modalZoomedVideo");
        const prevButton = document.getElementById("prevImage");
        const nextButton = document.getElementById("nextImage");

        let mediaItems = []; // Array to hold all media 
        let currentIndex = 0;

        viewMediaContainer.addEventListener("click", function(event) {
            if (event.target.tagName === "IMG" || event.target.tagName === "VIDEO") {
                event.preventDefault();
                mediaItems = Array.from(viewMediaContainer.querySelectorAll("img, video")).map(media => ({
                    src: media.src || media.querySelector("source").src,
                    type: media.tagName.toLowerCase()
                }));
                currentIndex = mediaItems.findIndex(item => item.src === (event.target.src || event.target.querySelector("source").src));
                updateZoomedMedia(currentIndex);

                zoomedImageModal.show();
                updateNavigationButtons();
            }
        });

        function updateMedia(index) {
            if (index >= 0 && index < mediaItems.length) {
                currentIndex = index;
                updateZoomedMedia(currentIndex);
                updateNavigationButtons();
            }
        }

        function updateZoomedMedia(index) {
            const mediaItem = mediaItems[index];
            if (mediaItem.type === "img") {
                modalZoomedImage.src = mediaItem.src;
                modalZoomedImage.style.display = "block";
                modalZoomedVideo.style.display = "none";
                modalZoomedVideo.pause(); // Pause the vid
            } else if (mediaItem.type === "video") {
                modalZoomedVideo.src = mediaItem.src;
                modalZoomedVideo.style.display = "block";
                modalZoomedImage.style.display = "none";
            }
        }

        // Function to update navigation buttons
        function updateNavigationButtons() {
            prevButton.disabled = currentIndex === 0;
            nextButton.disabled = currentIndex === mediaItems.length - 1;
        }

        // back button and forward
        prevButton.addEventListener("click", function(event) {
            event.preventDefault();
            event.stopPropagation();
            updateMedia(currentIndex - 1);
        });

        nextButton.addEventListener("click", function(event) {
            event.preventDefault();
            event.stopPropagation();
            updateMedia(currentIndex + 1);
        });
        // Add text to modal when viewContentBtn is clicked
        document.querySelectorAll(".viewContentBtn").forEach(button => {
            button.addEventListener("click", function() {
                document.getElementById("modalCategory").innerText = this.getAttribute("data-category");
                document.getElementById("modalStatus").innerText = this.getAttribute("data-status");
                document.getElementById("modalCreatedBy").innerText = this.getAttribute("data-createdby");
                document.getElementById("modalCreatedAt").innerText = this.getAttribute("data-createdat");
                document.getElementById("modalTitle").innerText = this.getAttribute("data-title");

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

        document.getElementById('viewContentModal').addEventListener('hidden.bs.modal', function() {
            let videos = this.querySelectorAll('video');
            videos.forEach(video => {
                video.pause();
                video.currentTime = 0;
            });
        });

        // Save quill content to the hidden input before submitting
        document.getElementById("createPostForm").addEventListener("submit", function() {
            document.getElementById("hiddenPostBody").value = quill.root.innerHTML;
        });


    });

    // Function to decode HTML entities
    function decodeHTMLEntities(text) {
        let textarea = document.createElement("textarea");
        textarea.innerHTML = text;
        return textarea.value;
    }
</script>

@if (session('status') === 'post-created')
<script>
    Swal.mixin({
        toast: true,
        position: 'bottom-end',
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
    }).fire({
        icon: 'success',
        title: 'Post created.'
    });
</script>
@endif
@if (session('status') === 'post-updated-success')
<script>
    Swal.mixin({
        toast: true,
        position: 'bottom-end',
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
    }).fire({
        icon: 'success',
        title: 'Post successfully edited.'
    });
</script>
@endif
@if (session('status') === 'post-delete-success')
<script>
    Swal.mixin({
        toast: true,
        position: 'bottom-end',
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
    }).fire({
        icon: 'success',
        title: 'Post successfully deleted.'
    });
</script>
@endif
@if (session('status') === 'post-delete-failed')
<script>
    Swal.mixin({
        toast: true,
        position: 'bottom-end',
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
    }).fire({
        icon: 'success',
        title: 'Post deletion failed.'
    });
</script>
@endif
@if(session('status') === 'body-empty')
<script>
    // Check for SweetAlert notification
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Post Body Cannot be Empty',
    });
</script>
@endif
@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        html: `{!! implode('<br>', $errors->all()) !!}`
    });
</script>
@endif
@endsection