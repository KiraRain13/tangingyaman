@extends('layout/EmployeeLayout')

@section('title', 'Beneficiaries Report')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0 section-title">Beneficiaries Report</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="beneficiariesReport" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Partner Name</th>
                            <th>Category</th>
                            <th>Disaster Name</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                        <tr>
                            <td>{{$report->beneficiariesReportID}}</td>
                            <td>{{$report->partner ? $report->partner->partnerName : 'N/A' }}</td>
                            <td>{{$report->disasterCategory}}</td>
                            <td>{{$report->disasterName}}</td>
                            <td>{{ \Carbon\Carbon::parse($report->reportCreatedAt)->format('F j, Y g:i a') }}</td>
                            <td class="text-center">
                                <button class="btn custom-btn-blue view-report-btn"
                                    data-id="{{ $report->beneficiariesReportID }}"
                                    data-partner="{{ $report->partner ? $report->partner->partnerName : 'N/A' }}"
                                    data-category="{{ $report->disasterCategory }}"
                                    data-name="{{ $report->disasterName }}"
                                    data-beneficiary="{{ $report->partner->user->email ?? $report->user->email ?? 'N/A' }}"
                                    data-handler="{{ $report->partner->handlerName ?? 'N/A' }}"
                                    data-date="{{ \Carbon\Carbon::parse($report->reportCreatedAt)->format('F j, Y g:i a') }}"
                                    data-content="{{ $report->reportContent }}"
                                    data-images='@json($report->images)'
                                    data-bs-toggle="modal" data-bs-target="#viewReportModal">
                                    View Report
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


<!-- view beneficiaries report modal-->
<div class="modal fade" id="viewReportModal" tabindex="-1" aria-labelledby="viewReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="viewReportExpLabel">View Beneficiaries Report</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: calc(65vh - 100px); overflow-y: auto;">
                <div class="table-responsive">
                    <table class="table table-borderless compact-table p-0">
                        <tbody>
                            <tr>
                                <td><strong>Report ID:</strong></td>
                                <td id="modalReportID"></td>
                            </tr>
                            <tr>
                                <td><strong>Partner Name:</strong></td>
                                <td id="modalPartner"></td>
                            </tr>
                            <tr>
                                <td><strong>Disaster Category:</strong></td>
                                <td id="modalCategory">N/A</td>
                            </tr>
                            <tr>
                                <td><strong>Disaster Name:</strong></td>
                                <td id="modalName"></td>
                            </tr>
                            <tr>
                                <td><strong>Beneficiary Email</strong></td>
                                <td id="modalBeneficiary"></td>
                            </tr>
                            <tr>
                                <td><strong>Handler Name</strong></td>
                                <td id="modalHandler"></td>
                            </tr>
                            <tr>
                                <td><strong>Created At:</strong></td>
                                <td id="modalDate"></td>
                            </tr>
                            <tr>
                                <td><strong>Content</strong></td>
                                <td id="modalContent"></td>
                            </tr>
                            <tr>
                                <td><strong>Media:</strong></td>
                                <td>
                                    <div class="col-8">
                                        <div id="imageGallery" class="d-flex flex-wrap gap-2">
                                            <div id="viewMedia">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Action:</strong></td>
                                <td colspan="2">
                                    <div class="d-flex justify-content-start">
                                        <form method="post" action="{{ route('employee-generate-pdf') }}">
                                            @csrf
                                            <input type="hidden" id="printReportID" name="printReportID">
                                            <button type="submit" class="btn btn-yellow">Generate PDF</button>
                                        </form>
                                        <button id="downloadAllImages" class="btn btn-yellow ms-2">Download All Media</button>
                                        <button id="downloadZip" class="btn btn-yellow ms-2">Download Media as ZIP</button>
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

<!-- image (or media) viewer modal-->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Media Viewer</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="openViewReportModal()"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Selected Image" class="d-none" style="max-width: 100%; min-height: 65vh;">
                <video id="modalVideo" class="d-none" style="max-width: 100%; max-height: 60vh;" controls autoplay></video>
            </div>
            <div class="modal-footer justify-content-between">
                <button id="prevImage" class="btn custom-btn">&lt;</button>
                <a id="downloadImage" href="#" download class="btn custom-btn-blue">Download Media</a>
                <button id="nextImage" class="btn custom-btn">&gt;</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Close when you press esc
    document.addEventListener('DOMContentLoaded', function() {
        let imageModal = document.getElementById('imageModal');
        let mainModal = document.getElementById('viewReportModal');

        imageModal.addEventListener('hidden.bs.modal', function() {
            let modalVideo = document.getElementById('modalVideo');
            if (!modalVideo.classList.contains('d-none')) {
                modalVideo.pause();
                modalVideo.currentTime = 0;
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                if (imageModal.classList.contains('show')) {
                    bootstrap.Modal.getInstance(imageModal)?.hide();
                }
                setTimeout(() => {
                    if (mainModal.classList.contains('show')) {
                        bootstrap.Modal.getInstance(mainModal)?.hide();
                    }
                }, 50);
            }
        });

        // download media in zipped
        const zipBtn = document.getElementById("downloadZip");

        zipBtn.addEventListener("click", async function() {
            const zip = new JSZip();
            const galleryItems = document.querySelectorAll(".gallery-item");

            const promises = [];

            galleryItems.forEach((item, index) => {
                const url = item.src;
                const filename = item.tagName.toLowerCase() === "video" ?
                    `Video-${index + 1}.mp4` :
                    `Image-${index + 1}.jpg`;

                // fetch then convert to blob
                const promise = fetch(url)
                    .then(res => res.blob())
                    .then(blob => {
                        zip.file(filename, blob);
                    });

                promises.push(promise);
            });

            Promise.all(promises).then(() => {
                zip.generateAsync({
                    type: "blob"
                }).then(content => {
                    saveAs(content, "Beneficiaries_Report_Media.zip");
                });
            }).catch(err => {
                console.error("ZIP creation failed", err);
                alert("Failed to zip media files.");
            });
        });

        let viewImagesDiv = document.getElementById("viewMedia");

        // get data for modal dynamically
        document.querySelectorAll(".view-report-btn").forEach(button => {
            button.addEventListener("click", function() {
                // Populate text fields
                document.getElementById("modalReportID").innerText = this.dataset.id;
                document.getElementById("modalPartner").innerText = this.dataset.partner;
                document.getElementById("modalCategory").innerText = this.dataset.category;
                document.getElementById("modalName").innerText = this.dataset.name;
                document.getElementById("modalBeneficiary").innerText = this.dataset.beneficiary;
                document.getElementById("modalHandler").innerText = this.dataset.handler;
                document.getElementById("modalDate").innerText = this.dataset.date;
                document.getElementById("modalContent").innerText = this.dataset.content;
                document.getElementById("printReportID").value = this.dataset.id;

                // Populate images / videos
                let images = this.getAttribute("data-images") || "";
                viewImagesDiv.innerHTML = "";

                let imageObjects = JSON.parse(images);

                imageObjects.forEach(item => {
                    let filePath = item.reportAttachmentLink.trim();
                    // Ensure there's a leading slash
                    if (!filePath.startsWith("/")) {
                        filePath = "/" + filePath;
                    }

                    // video or image
                    if (filePath.endsWith('.mp4') || filePath.endsWith('.avi')) {
                        let videoElement = document.createElement("video");
                        videoElement.src = filePath;
                        videoElement.className = "video-thumbnail zoomable-media gallery-item me-2 ";
                        videoElement.style.width = "100px";
                        videoElement.style.height = "auto";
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
            });
        });

        /* -----------------------------
       2. IMAGE + VIDEO VIEWER LOGIC
       ----------------------------- */
        const modalImage = document.getElementById("modalImage");
        const modalVideo = document.getElementById("modalVideo");
        const downloadImage = document.getElementById("downloadImage");
        const prevImage = document.getElementById("prevImage");
        const nextImage = document.getElementById("nextImage");
        const downloadAllImages = document.getElementById("downloadAllImages");

        let currentIndex = 0;

        document.getElementById("imageGallery").addEventListener("click", function(e) {
            let target = e.target.closest(".gallery-item");
            if (!target) return;

            let gallery = Array.from(document.querySelectorAll(".gallery-item"));
            currentIndex = gallery.indexOf(target);
            updateModal(gallery);

            let imageModal = bootstrap.Modal.getOrCreateInstance(document.getElementById("imageModal"));
            imageModal.show();
        });

        function updateModal(gallery) {
            modalImage.classList.add("d-none");
            modalVideo.classList.add("d-none");
            modalVideo.pause();
            modalVideo.src = "";

            const currentItem = gallery[currentIndex];
            const src = currentItem.src;
            const isVideo = currentItem.tagName.toLowerCase() === "video";

            if (isVideo) {
                modalVideo.classList.remove("d-none");
                modalVideo.src = src;
                modalVideo.play().catch(err => console.log("Autoplay blocked", err));

                downloadImage.href = src;
                downloadImage.download = "video-file.mp4";
            } else {
                modalImage.classList.remove("d-none");
                modalImage.src = src;

                downloadImage.href = src;
                downloadImage.download = currentItem.alt || `Image-${currentIndex + 1}`;
            }
        }

        prevImage.addEventListener("click", function() {
            let gallery = Array.from(document.querySelectorAll(".gallery-item"));
            if (gallery.length === 0) return;
            currentIndex = (currentIndex - 1 + gallery.length) % gallery.length;
            updateModal(gallery);
        });

        nextImage.addEventListener("click", function() {
            let gallery = Array.from(document.querySelectorAll(".gallery-item"));
            if (gallery.length === 0) return;
            currentIndex = (currentIndex + 1) % gallery.length;
            updateModal(gallery);
        });

        downloadAllImages.addEventListener("click", function() {
            let gallery = Array.from(document.querySelectorAll(".gallery-item"));
            gallery.forEach((item, index) => {
                const link = document.createElement("a");
                link.href = item.src;
                link.download = item.alt || (item.tagName.toLowerCase() === "video" ?
                    `Video-${index + 1}.mp4` :
                    `Image-${index + 1}.jpg`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
        });

        // show/hide download all attachment btn based on img availabiloty
        document.querySelectorAll(".view-report-btn").forEach(button => {
            button.addEventListener("click", function() {
                let images = this.getAttribute("data-images") || "";

                // Check if there are any images
                if (images.trim() !== "" && JSON.parse(images).length > 0) {
                    downloadAllImages.style.display = "inline-block";
                    zipBtn.style.display = "block";
                } else {
                    downloadAllImages.style.display = "none";
                    zipBtn.style.display = "none";
                    viewImagesDiv.innerHTML = "<p class='text-muted'>No media available.</p>";
                }
            });
        });
    });
</script>

@endsection