@extends('layout/AdminLayout')

@section('title', 'Edit Post')

@section('content')

<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Edit Post</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body py-0 pt-3">
            <!-- Form displayed for design purposes, no action yet -->
            <form id="editPostForm" method="POST" action="{{ route('admin-update-post', ['postID' => $post->postID]) }}" enctype="multipart/form-data">
                @csrf
                <div class="table-responsive">
                    <table class="table table-borderless compact-table p-0">
                        <tbody>
                            <tr>
                                <td><strong>Category:</strong></td>
                                <td>
                                    <div class="col-lg-5 col-sm-12">
                                        <select class="form-select form-select-sm" name="category" id="category" required>
                                            <option value="Home" {{$post->category == 'Home' ? 'selected' : '' }}>Home</option>
                                            <option value="How You Can Help" {{ $post->category == 'How You Can Help' ? 'selected' : '' }}>How You Can Help</option>
                                            <option value="Basic Needs" {{ $post->category == 'Basic Needs' ? 'selected' : '' }}>Basic Needs</option>
                                            <option value="Education and Formation" {{ $post->category == 'Education and Formation' ? 'selected' : '' }}>Education and Formation</option>
                                            <option value="Environment and Livelihood" {{ $post->category == 'Environment and Livelihood' ? 'selected' : '' }}>Environment and Livelihood</option>
                                            <option value="Relief and Rehabilitation" {{ $post->category == 'Relief and Rehabilitation' ? 'selected' : '' }}>Relief and Rehabilitation</option>
                                            <option value="Care for the Elderly" {{ $post->category == 'Care for the Elderly' ? 'selected' : '' }}>Care for the Elderly</option>
                                        </select>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Title:</strong></td>
                                <td colspan="5">
                                    <input type="text" class="form-control form-control-sm" name="postTitle" id="postTitle" value="{{ $post->postTitle }}" placeholder="Enter Content Title" required>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Body:</strong></td>
                                <td colspan="5">
                                    <div id="postBody" style="height: 200px;"></div>
                                    <input type="hidden" name="postBody" id="hiddenPostBody" value="{{ $post->postBody }}">
                                    <span id="charCount" class="optional-field pt-1" style="float: right;">0 / 5000 Character Limit</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Current Attachments:</strong></td>
                                <td>
                                    <div class="col-12">
                                        <div id="image-preview-old" class="imgPreview ">
                                            @foreach ($post->attachmentPosts as $attachment)
                                            <div class="media-container">
                                                <img src="{{ asset('/' . $attachment->attachmentLink) }}"
                                                    alt="Attachment"
                                                    class="websiteContentImage"
                                                    data-post-attachment-id="{{ $attachment->postAttachmentID }}">
                                                <button class="remove-btn" onclick="handleRemoveAttachment(this)">×</button>
                                            </div>
                                            @endforeach
                                            @if($post->attachmentPosts->isEmpty())
                                            <p>No attachments</p>
                                            @endif
                                            <input type="hidden" name="removed_attachments" id="removed_attachments" value=''>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Add Attachments:</strong></td>
                                <td>
                                    <div class="col-12">
                                        <div class="input-group">
                                            <input type="file" class="form-control form-control-sm" id="postImages" name="contentImage[]" accept="image/.jpeg, .jpg, .png, .gif, .webp, .bmp, .tiff, .tif" multiple />
                                        </div>
                                        <!-- Image preview container -->
                                        <div id="image-preview" class="imgPreview" style="margin-bottom: 10px;"></div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
        </div>
        <div class="row justify-content-center">
            <a href="{{ route('admin-published-post') }}" class="m-0 p-0" style="width: fit-content">
                <button type="button" class="btn btn-danger mx-2" id="cancel-btn">Cancel</button>
            </a>
            <button type="submit" class="btn btn-approve" id="savePost" style="width: fit-content">Update Post</button>
        </div>
        </form>
        <form action="{{ route('admin-delete-post', $post->postID) }}" method="post" id="remove-post-form">
            @csrf
            <div class="row justify-content-center my-3">
                <button class="btn custom-btn-red delete-content"
                    style="background: #990000; color: white; width: fit-content"
                    data-id="{{ $post->postID }}" id="remove-post">
                    <i class="fa-solid fa-trash"></i> Remove Post
                </button>
            </div>
        </form>
    </div>
</div>
</div>

<script>
    // V3 upload + remove + reupload 
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector("#editPostForm");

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

        let removeButton = document.querySelector('.remove-btn');

        if (removeButton) {
            removeButton.addEventListener('click', function() {
                formChanged = true;
            });
        }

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
                        window.location.href = "{{ route('admin-published-post') }}";
                    }
                });
            } else {
                window.location.href = "{{ route('admin-published-post') }}";
            }
        });

        document.getElementById('remove-post').addEventListener('click', function handler(event) {
            event.preventDefault();

            Swal.fire({
                title: "Are you sure?",
                text: "This post will be deleted.",
                icon: "warning",
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonColor: "#DC3545",
                cancelButtonColor: "#23943d",
                confirmButtonText: "Yes, delete",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('remove-post-form').submit();
                }
            });
        });

        const fileInput = document.getElementById("postImages");
        const imagePreview = document.getElementById("image-preview");
        const removedAttachments = new Set();
        let selectedFiles = [];

        window.handleRemoveAttachment = function(button) {
            const container = button.closest(".media-container");
            const attachmentId = container.querySelector("img")?.getAttribute("data-post-attachment-id");

            if (attachmentId) {
                removedAttachments.add(attachmentId);
            }

            document.getElementById("removed_attachments").value = JSON.stringify(Array.from(removedAttachments));

            container.remove();

            const index = container.getAttribute("data-index");
            if (index !== null) {
                selectedFiles[index] = null;
            }

            updateFileInput();
        };

        fileInput.addEventListener("change", function(event) {
            imagePreview.innerHTML = "";

            selectedFiles = Array.from(event.target.files);
            let newFileList = new DataTransfer();

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const container = document.createElement("div");
                    container.className = "media-container";
                    container.setAttribute("data-index", index);

                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.className = "websiteContentImage";

                    const removeBtn = document.createElement("button");
                    removeBtn.className = "remove-btn";
                    removeBtn.innerHTML = "×";
                    removeBtn.onclick = function() {
                        handleRemoveAttachment(removeBtn);
                    };

                    container.appendChild(img);
                    container.appendChild(removeBtn);
                    imagePreview.appendChild(container);
                };
                reader.readAsDataURL(file);
            });

            selectedFiles.forEach(file => {
                if (file) {
                    newFileList.items.add(file);
                }
            });

            fileInput.files = newFileList.files;
        });

        function updateFileInput() {
            let newFileList = new DataTransfer();

            selectedFiles.forEach(file => {
                if (file) {
                    newFileList.items.add(file);
                }
            });

            fileInput.files = newFileList.files;

            if (newFileList.files.length === 0) {
                fileInput.value = "";
            }
        }

        document.querySelector("form").addEventListener("submit", function() {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "removed_attachments";
            input.value = JSON.stringify(Array.from(removedAttachments));

            this.appendChild(input);
        });

    });

    // ==========================================
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Quill
        const quill = new Quill("#postBody", {
            theme: "snow",
            placeholder: "Enter Post Body...",
            formats: [
                'background', 'bold', 'color', 'font', 'code', 'italic', 'link',
                'size', 'strike', 'script', 'underline', 'blockquote', 'header',
                'indent', 'list', 'align', 'direction', 'code-block', 'formula'
            ],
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

        quill.root.addEventListener("dragover", function(event) {
            event.preventDefault();
            event.dataTransfer.dropEffect = "none";
        });

        quill.root.addEventListener("drop", function(event) {
            event.preventDefault();
            event.stopPropagation();

            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Images and videos aren't allowed in the textbox!",
            });
        });

        quill.root.addEventListener("paste", function(event) {
            let clipboardData = event.clipboardData || window.clipboardData;
            if (clipboardData && clipboardData.items) {
                for (let item of clipboardData.items) {
                    if (item.type.startsWith("image/")) {
                        event.preventDefault();
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Images and videos aren't allowed in the textbox!",
                        });
                        break;
                    }
                }
            }
        });

        quill.clipboard.addMatcher(Node.ELEMENT_NODE, function(node, delta) {
            delta.ops = delta.ops.filter(op => !op.insert || typeof op.insert !== "object");
            return delta;
        });

        quill.on("text-change", function() {
            let hasImage = quill.root.querySelector("img");
            if (hasImage) {
                hasImage.remove();
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Images and videos aren't allowed in the textbox!",
                });
            }
        });

        quill.root.innerHTML = document.getElementById("hiddenPostBody").value;

        document.getElementById("editPostForm").addEventListener("submit", function(event) {
            const htmlContent = quill.root.innerHTML;
            const textContent = htmlContent.replace(/<[^>]*>/g, "").trim();

            if (!textContent) {
                Swal.fire("Error", "Post body cannot be empty!", "error");
                event.preventDefault();
            } else {
                document.getElementById("hiddenPostBody").value = htmlContent;
            }
        });
    });
</script>

@endsection