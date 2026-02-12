@extends('layout/AdminLayout')

@section('title', 'Pending Post')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Pending Post</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="pendingPost" class="display nowrap" style="width:100%">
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
                        @foreach($pendingPost as $pendingPosts)
                        <tr>
                            <td>{{$pendingPosts->category}}</td>
                            <td>{{$pendingPosts->postTitle}}</td>
                            <td>{{ $pendingPosts->userCreator->firstName}} {{$pendingPosts->userCreator->lastName}}</td>
                            <td>{{ \Carbon\Carbon::parse($pendingPosts->createdAt)->format('F j, Y g:i a') }}</td>
                            <td>
                                <button class="btn custom-btn-blue viewPendingContent"
                                    type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewContentModal"
                                    data-post-id="{{$pendingPosts->postID}}"
                                    data-category="{{ $pendingPosts->category }}"
                                    data-createdby="{{ $pendingPosts->userCreator->firstName}} {{$pendingPosts->userCreator->lastName}}"
                                    data-createdat="{{ \Carbon\Carbon::parse($pendingPosts->createdAt)->format('F j, Y g:i a') }}"
                                    data-title="{{ $pendingPosts->postTitle }}"
                                    data-body="{{ $pendingPosts->postBody }}"
                                    data-images='@json($pendingPosts->attachmentPosts->pluck("attachmentLink"))'> Review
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

<!-- view content creation request modal-->
<div class="modal fade" id="viewContentModal" tabindex="-1" aria-labelledby="viewContentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 60%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="viewContentModalLabel">View Content Creation Request</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-borderless compact-table p-0">
                        <tbody>
                            <tr>
                                <td><strong>Post ID:</strong></td>
                                <td id="modalPostID"></td>
                            </tr>
                            <tr>
                                <td><strong>Category:</strong></td>
                                <td id="modalCategory"></td>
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
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" id="denyButton">Deny</button>
                <button type="button" class="btn btn-approve" id="approveRequest">Approve</button>
            </div>
        </div>
    </div>
</div>

<!-- zoomed pending image -->
<div id="zoomedImageModal" class="modal fade" tabindex="-1" data-bs-backdrop="static" aria-labelledby="zoomedImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="zoomedImageModalLabel">Zoomed Image</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalZoomedImage" src="" alt="Zoomed Image" class="img-fluid" style="max-width: 100%; max-height: 80vh; object-fit: contain;">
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
        // Close Zoomed pic
        const modal = document.getElementById("zoomedImageModal");

        modal.addEventListener("click", function(event) {
            if (event.target === modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        });

        // Zoomed pic
        const viewMedia = document.getElementById("viewMedia");
        const modalZoomedImage = document.getElementById("modalZoomedImage");
        const zoomedImageModal = new bootstrap.Modal(document.getElementById("zoomedImageModal"));
        const prevImageBtn = document.getElementById("prevImage");
        const nextImageBtn = document.getElementById("nextImage");

        let images = [];
        let currentIndex = 0;

        if (viewMedia) {
            viewMedia.addEventListener("click", function(event) {
                const clickedImg = event.target.closest("img");
                if (!clickedImg) return;

                images = Array.from(viewMedia.querySelectorAll("img")).map(img => img.src);
                currentIndex = images.indexOf(clickedImg.src);

                if (currentIndex !== -1) {
                    openImageModal(currentIndex);
                }
            });
        }

        function openImageModal(index) {
            modalZoomedImage.src = images[index];
            zoomedImageModal.show();
            updateNavigation();
        }

        function updateNavigation() {
            prevImageBtn.style.visibility = currentIndex > 0 ? "visible" : "hidden";
            nextImageBtn.style.visibility = currentIndex < images.length - 1 ? "visible" : "hidden";
        }

        prevImageBtn.addEventListener("click", function() {
            if (currentIndex > 0) {
                openImageModal(--currentIndex);
            }
        });

        nextImageBtn.addEventListener("click", function() {
            if (currentIndex < images.length - 1) {
                openImageModal(++currentIndex);
            }
        });

        // Decoder
        function decodeHTMLEntities(text) {
            let textarea = document.createElement("textarea");
            textarea.innerHTML = text;
            return textarea.value;
        }

        // Review button 
        document.querySelectorAll(".viewPendingContent").forEach((button) => {
            button.addEventListener("click", function() {
                document.getElementById("modalPostID").innerText = this.getAttribute("data-post-id");
                document.getElementById("modalCategory").innerText = this.getAttribute("data-category");
                document.getElementById("modalCreatedBy").innerText = this.getAttribute("data-createdby");
                document.getElementById("modalCreatedAt").innerText = this.getAttribute("data-createdat");
                document.getElementById("modalTitle").innerText = this.getAttribute("data-title");

                let rawBody = this.getAttribute("data-body");
                let decodedBody = decodeHTMLEntities(rawBody);
                document.getElementById("modalBody").innerHTML = decodedBody;

                let images = this.getAttribute("data-images") || "[]";
                let viewImagesDiv = document.getElementById("viewMedia");
                viewImagesDiv.innerHTML = "";

                try {
                    let imageObjects = JSON.parse(images);

                    if (imageObjects.length > 0) {
                        imageObjects.forEach((item) => {
                            let filePath = item.trim();

                            // Prepend a "/" to the filePath (since it always starts with "storage/")
                            filePath = "/" + filePath;

                            console.log("Generated file path:", filePath); // Debugging

                            if (filePath.endsWith(".mp4") || filePath.endsWith(".avi")) {
                                let videoElement = document.createElement("video");
                                videoElement.src = filePath;
                                videoElement.className = "video-thumbnail zoomable-media gallery-item me-2";
                                videoElement.style.width = "100px";
                                videoElement.style.height = "auto";
                                videoElement.controls = true;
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
                        viewImagesDiv.innerHTML = "<p><strong>No media included</strong></p>";
                    }
                } catch (error) {
                    console.error("Error parsing images JSON:", error);
                    viewImagesDiv.innerHTML = "<p><strong>Could not load media</strong></p>";
                }
            });
        });
    });


    // document.addEventListener("DOMContentLoaded", function() {
    //     // Function to decode HTML entities (if your data-body is encoded)
    //     function decodeHTMLEntities(text) {
    //         let textarea = document.createElement("textarea");
    //         textarea.innerHTML = text;
    //         return textarea.value;
    //     }

    //     // Attach event listeners to all buttons with the class "viewPendingContent"
    //     document.querySelectorAll(".viewPendingContent").forEach(button => {
    //         button.addEventListener("click", function() {
    //             // Populate modal text fields from the button's data attributes
    //             document.getElementById("modalPostID").innerText = this.getAttribute("data-post-id");
    //             document.getElementById("modalCategory").innerText = this.getAttribute("data-category");
    //             document.getElementById("modalCreatedBy").innerText = this.getAttribute("data-createdby");
    //             document.getElementById("modalCreatedAt").innerText = this.getAttribute("data-createdat");
    //             document.getElementById("modalTitle").innerText = this.getAttribute("data-title");

    //             // Decode the body if needed and insert it
    //             let rawBody = this.getAttribute("data-body");
    //             let decodedBody = decodeHTMLEntities(rawBody);
    //             document.getElementById("modalBody").innerHTML = decodedBody;

    //             // Populate images/videos in the modal
    //             let images = this.getAttribute("data-images") || "";
    //             let viewImagesDiv = document.getElementById("viewMedia");
    //             viewImagesDiv.innerHTML = ""; 

    //             if (images.trim() !== "") {
    //                 let imageObjects = JSON.parse(images);
    //                 if (imageObjects.length > 0) {
    //                     imageObjects.forEach(item => {
    //                         let filePath = item.trim();
    //                         // Ensure the file path starts with a slash if needed
    //                         if (filePath.charAt(0) !== "/") {
    //                             filePath = "/" + filePath;
    //                         }
    //                         // Create an element depending on file type
    //                         if (filePath.endsWith('.mp4') || filePath.endsWith('.avi')) {
    //                             let videoElement = document.createElement("video");
    //                             videoElement.src = filePath;
    //                             videoElement.className = "video-thumbnail zoomable-media gallery-item me-2";
    //                             videoElement.style.width = "100px";
    //                             videoElement.style.height = "auto";
    //                             videoElement.controls = false;
    //                             viewImagesDiv.appendChild(videoElement);
    //                         } else {
    //                             let imgElement = document.createElement("img");
    //                             imgElement.src = filePath;
    //                             imgElement.alt = "Report Image";
    //                             imgElement.className = "img-thumbnail me-2 zoomable-media gallery-item";
    //                             imgElement.style.width = "100px";
    //                             imgElement.style.height = "auto";
    //                             viewImagesDiv.appendChild(imgElement);
    //                         }
    //                     });
    //                 } else {
    //                     viewImagesDiv.innerHTML = "<p><strong>No media included</strong></p>";
    //                 }
    //             } else {
    //                 viewImagesDiv.innerHTML = "<p><strong>No media included</strong></p>";
    //             }
    //         });
    //     });
    // });

    document.getElementById('viewContentModal').addEventListener('hidden.bs.modal', function() {
        let videos = this.querySelectorAll('video');
        videos.forEach(video => {
            video.pause();
            video.currentTime = 0;
        });
    });
    // =========================================================== Approve
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".viewPendingContent").forEach(button => {
            button.addEventListener("click", function() {
                const approveButton = document.getElementById("approveRequest");
                approveButton.setAttribute("data-post-id", this.getAttribute("data-post-id"));
            });
        });

        document.getElementById("approveRequest").addEventListener("click", async function() {
            // Get the post ID from the button
            const postId = this.getAttribute("data-post-id");

            if (!postId) {
                console.error("No post ID found.");
                return;
            }

            try {
                const response = await fetch("{{ route('admin-approve-post') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    },
                    body: JSON.stringify({
                        postID: postId
                    })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const result = await response.json();

                if (result.status === 'success') {
                    // Hide modal after 
                    const bootstrapModal = document.getElementById("viewContentModal");
                    const modalInstance = bootstrap.Modal.getInstance(bootstrapModal);
                    modalInstance.hide();

                    location.reload();

                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                console.error("Error approving post:", error);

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
                    icon: 'error',
                    title: error.message || 'An error occurred while approving the post.'
                });
            }
        });
    });

    // =========================================================== Deny
    document.addEventListener("DOMContentLoaded", function() {
        // Add event listener to all "Review" buttons
        document.querySelectorAll(".viewPendingContent").forEach(button => {
            button.addEventListener("click", function() {
                // Set the post ID to the "Deny" button
                const denyButton = document.getElementById("denyButton");
                denyButton.setAttribute("data-post-id", this.getAttribute("data-post-id"));
            });
        });

        // Add event listener to the "Deny" button
        document.getElementById("denyButton").addEventListener("click", async function() {
            // Get the post ID from the "Deny" button
            const postId = this.getAttribute("data-post-id");

            let bootstrapModal = document.getElementById("viewContentModal");
            let modalInstance = bootstrap.Modal.getInstance(bootstrapModal);
            modalInstance.hide();

            setTimeout(async () => {
                const {
                    value: text
                } = await Swal.fire({
                    input: "textarea",
                    title: "Reason for Denial",
                    inputLabel: "Please provide a reason:",
                    inputPlaceholder: "Type your message here...",
                    inputAttributes: {
                        "aria-label": "Type your message here",
                        "required": true
                    },
                    showCancelButton: true,
                    reverseButtons: true,
                    confirmButtonText: "Submit",
                    cancelButtonText: "Return",
                    confirmButtonColor: "#28a745"
                });

                if (text) {
                    fetch("{{ route('admin-deny-post') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                postID: postId,
                                adminReply: text
                            })
                        })
                        .then(response => response.json())
                        .then(data => {

                            location.reload();
                        })
                        .catch(error => {
                            console.error("Error:", error);
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Something went wrong!"
                            });
                        });
                }

                let newModalInstance = new bootstrap.Modal(bootstrapModal);
                newModalInstance.show();
            }, 5);
        });
    });
</script>

@if (session('status') === 'approve-post')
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
        title: 'Post approved successfully.'
    });
</script>
@endif

@if (session('status') === 'deny-post')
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
        title: 'Post denied successfully.'
    });
</script>
@endif


@endsection