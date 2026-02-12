@extends('layout/PartnerLayout')

@section('title', 'View Submissions')

@section('content')
<h3 class="fw-bold section-title">VIEW SUBMITTED REPORTS</h3>
<hr />
<div>
    <p>This section allows you to access and review all the reports you've already submitted.</p>
    <div class="table-responsive">
        <table id="beneficiaryReportsPartner" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Disaster Category</th>
                    <th>Disaster Name</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                <tr>
                    <td>{{ $report->beneficiariesReportID }}</td>
                    <td>{{ $report->disasterCategory }}</td>
                    <td>{{ Str::limit($report->disasterName, 20) }}</td>
                    <td>{{ \Carbon\Carbon::parse($report->reportCreatedAt)->format('F j, Y g:ia') }}</td>
                    <td>
                        <button class="btn btn-yellow view-report-btn" type="button" data-bs-toggle="modal" data-bs-target="#viewSubmissionsModal"
                            data-id="{{ $report->beneficiariesReportID }}"
                            data-category="{{ $report->disasterCategory }}"
                            data-name="{{ $report->disasterName }}"
                            data-content="{{ $report->reportContent }}"
                            data-date="{{ \Carbon\Carbon::parse($report->reportCreatedAt)->format('F j, Y g:ia') }}"
                            data-images="{{ $report->images->pluck('reportAttachmentLink')->map(fn($link) => '/' . ltrim($link, '/'))->implode(',') }}">
                            View More
                        </button>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- view submissions modal-->
<div class="modal fade" id="viewSubmissionsModal" tabindex="-1" aria-labelledby="viewSubmissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%; max-height: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="viewSubmissionsModalLabel">View Submitted Report</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-borderless p-0 compact-table">
                        <tbody>
                            <tr>
                                <td class="w-25"><strong>Disaster Category:</strong></td>
                                <td id="modalDisasterCategory">N/A</td>
                            </tr>
                            <tr>
                                <td><strong>Disaster Name:</strong></td>
                                <td id="modalDisasterName">N/A</td>
                            </tr>
                            <tr>
                                <td><strong>Created At:</strong></td>
                                <td id="modalCreatedAt">N/A</td>
                            </tr>
                            <tr>
                                <td><strong>Content:</strong></td>
                                <td id="modalReportContent">N/A</td>
                            </tr>
                            <tr>
                                <td><strong>Attachment/s:</strong></td>
                                <td>
                                    <div class="col-12">
                                        <div id="viewMedia">
                                            <div id="viewMedia">
                                            </div>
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

<!-- zoomed in image -->
<div id="zoomedMediaModal" class="modal fade" tabindex="-1" aria-labelledby="zoomedMediaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 70%; overflow: auto">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="zoomedMediaModalLabel">Zoomed Media</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalZoomedImage" src="" alt="Zoomed Image" class="d-none img-fluid" style="max-width: 100%; max-height: 60vh; object-fit: contain;">
                <video id="modalZoomedVideo" class="d-none img-fluid" style="max-width: 100%; max-height: 60vh;" controls></video>
            </div>
            <div class="modal-footer justify-content-between">
                <button id="prevMedia" class="btn custom-btn">&lt; Previous</button>
                <button id="nextMedia" class="btn custom-btn">Next &gt; </button>
            </div>
        </div>
    </div>
</div>

<script>
    // For bigger image modal chuchu
    document.addEventListener("DOMContentLoaded", function() {
        let currentMediaIndex = 0;
        let mediaList = [];

        const prevButton = document.getElementById("prevMedia");
        const nextButton = document.getElementById("nextMedia");

        document.getElementById("viewMedia").addEventListener("click", function(event) {
            let target = event.target.closest(".zoomable-media");
            if (!target) return;

            let mediaSrc = target.getAttribute("src");
            let mediaType = target.tagName.toLowerCase() === "img" ? "image" : "video";

            mediaList = Array.from(document.querySelectorAll("#viewMedia .zoomable-media")).map(media => ({
                src: media.getAttribute("src"),
                type: media.tagName.toLowerCase() === "img" ? "image" : "video"
            }));

            currentMediaIndex = mediaList.findIndex(media => media.src === mediaSrc);
            showMedia(mediaType, mediaSrc);
            toggleNavigationButtons();

            let zoomModal = bootstrap.Modal.getOrCreateInstance(document.getElementById("zoomedMediaModal"));
            zoomModal.show();
        });


        function showMedia(type, src) {
            let imageElement = document.getElementById("modalZoomedImage");
            let videoElement = document.getElementById("modalZoomedVideo");

            if (type === "image") {
                imageElement.src = src;
                imageElement.classList.remove("d-none");
                videoElement.classList.add("d-none");
                videoElement.src = "";
            } else if (type === "video") {
                videoElement.classList.add("d-none"); // Hide first to prevent flickering
                videoElement.src = ""; // Clear previous src

                setTimeout(() => {
                    videoElement.src = src;
                    videoElement.classList.remove("d-none");
                    videoElement.controls = true;
                    videoElement.play().catch(error => console.log("Autoplay blocked", error));
                }, 200); // Short delay to prevent race condition

                imageElement.classList.add("d-none");
                imageElement.src = "";
            }
            toggleNavigationButtons();
        }

        function toggleNavigationButtons() {
            if (mediaList.length <= 1) {
                // Disable and hide buttons if only one media item
                prevButton.style.display = "none";
                nextButton.style.display = "none";
            } else {
                // Show buttons if multiple media items
                prevButton.style.display = "inline-block";
                nextButton.style.display = "inline-block";
            }
        }

        document.getElementById("prevMedia").addEventListener("click", function() {
            if (mediaList.length > 0) {
                currentMediaIndex = (currentMediaIndex - 1 + mediaList.length) % mediaList.length;
                showMedia(mediaList[currentMediaIndex].type, mediaList[currentMediaIndex].src);
            }
        });

        document.getElementById("nextMedia").addEventListener("click", function() {
            if (mediaList.length > 0) {
                currentMediaIndex = (currentMediaIndex + 1) % mediaList.length;
                showMedia(mediaList[currentMediaIndex].type, mediaList[currentMediaIndex].src);
            }
        });

        // Pause video when Zoomed Modal is closed
        document.getElementById("zoomedMediaModal").addEventListener("hidden.bs.modal", function() {
            let videoElement = document.getElementById("modalZoomedVideo");
            videoElement.pause();
            videoElement.src = "";
            videoElement.controls = false;
        });

        // Prevent video from playing in the #viewSubmissionsModal
        document.getElementById("viewSubmissionsModal").addEventListener("shown.bs.modal", function() {
            let videos = document.querySelectorAll("#viewMedia video");
            videos.forEach(video => {
                video.controls = false;
                video.pause(); // Ensure the video does not play
            });
        });

        document.getElementById("viewSubmissionsModal").addEventListener("hidden.bs.modal", function() {
            let videos = document.querySelectorAll("#viewMedia video");
            videos.forEach(video => {
                video.pause();
                video.src = "";
            });
        });

        // View More button logic
        document.querySelectorAll(".view-report-btn").forEach(button => {
            button.addEventListener("click", function() {
                let category = this.getAttribute("data-category") || "N/A";
                let name = this.getAttribute("data-name") || "N/A";
                let date = this.getAttribute("data-date") || "N/A";
                let content = this.getAttribute("data-content") || "No content available.";
                let images = this.getAttribute("data-images") || "";

                document.getElementById("modalDisasterCategory").innerText = category;
                document.getElementById("modalDisasterName").innerText = name;
                document.getElementById("modalCreatedAt").innerText = date;
                document.getElementById("modalReportContent").innerText = content;

                let viewImagesDiv = document.getElementById("viewMedia");
                viewImagesDiv.innerHTML = "";

                if (images.trim() !== "") {
                    let imagePaths = images.split(',');
                    imagePaths.forEach(imgPath => {
                        imgPath = imgPath.trim();

                        if (imgPath.endsWith('.mp4') || imgPath.endsWith('.avi')) {
                            let videoElement = document.createElement("video");
                            videoElement.src = imgPath;
                            videoElement.className = "zoomable-media";
                            videoElement.style.width = "100px";
                            videoElement.style.height = "auto";
                            videoElement.controls = false; // Disable controls

                            viewImagesDiv.appendChild(videoElement);
                        } else {
                            let imgElement = document.createElement("img");
                            imgElement.src = imgPath;
                            imgElement.alt = "Report Image";
                            imgElement.className = "img-thumbnail me-2 zoomable-media";
                            imgElement.style.width = "100px";
                            imgElement.style.height = "auto";
                            viewImagesDiv.appendChild(imgElement);
                        }
                    });
                } else {
                    viewImagesDiv.innerHTML = "<p>No media available.</p>";
                }
                toggleNavigationButtons();
            });
        });
    });

    //     // opening zoomed modal pauses the otehr one
    //     document.getElementById("zoomedMediaModal").addEventListener("hidden.bs.modal", function () {
    //     let videoElement = document.getElementById("modalZoomedVideo");
    //     videoElement.pause(); // Pause video
    //     videoElement.src = ""; // Reset source to stop loading
    // });
</script>
@endsection