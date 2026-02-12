@extends('layout.AdminLayout')

@section('title', 'Edit Website Content')

@section('content')
<script src="https://cdn.quilljs.com/1.3.6/quill.core.js"></script>
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="https://cdn.quilljs.com/1.3.6/quill.clipboard.min.js"></script>

<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<style>
    .custom-form-number {
        display: block;
        padding: .375rem .75rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: var(--bs-body-color);
        background-color: var(--bs-body-bg);
        background-clip: padding-box;
        border: var(--bs-border-width) solid var(--bs-border-color);
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        border-radius: var(--bs-border-radius);
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        background-color: #e9ecef;
    }
</style>
<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Edit Website Content</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <!-- Form displayed for design purposes, no action yet -->
            <form id="editWebsiteContentForm" action="{{ route('admin-update-website-content', ['contentID' => $content->contentID]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')
                <div class="table-responsive">
                    <table class="table table-borderless compact-table p-0">
                        <tbody>
                            <tr>
                                <td> <label for="categoryID" class="form-label mb-0"><strong>Category ID:</strong></label></td>
                                <td>
                                    <p class="mb-0">{{ $content->contentID }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="category" class="form-label mb-0"><strong>Category:</strong></label></td>
                                <td>
                                    <p class="mb-0">{{ $content->category }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="subcategory" class="form-label mb-0"><strong>Subcategory:</strong></label></td>
                                <td>
                                    <p class="mb-0">{{ $content->subcategory }}</p>
                                </td>
                            </tr>
                            <!-- Banner -->
                            @if($content->contentID === 14)
                            <tr>
                                <td><label for="content" class="form-label" style="display: none;"><strong>Content</strong></label></td>
                                <td>
                                    <input type="hidden" name="content" id="hidden-content" value="Banner" required>
                                </td>
                            </tr>
                            <!-- Telephone Number -->
                            @elseif(in_array($content->contentID, [16, 17]))
                            <tr>
                                <td><label for="content" class="form-label"><strong>Content</strong></label></td>
                                <td>
                                    <input type="text" class="form-control" id="hidden-content" name="content"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="9" value="{!! $content->contentBody ?? '' !!}" required>
                                </td>
                            </tr>
                            <!-- Viber/Mobile Number -->
                            @elseif($content->contentID === 18)
                            <tr>
                                <td><label for="content" class="form-label"><strong>Content</strong></label></td>
                                <td>
                                    <div style="display: flex; gap: 10px;">
                                        <input type="text" class="custom-form-number w-25" value="{{ substr($content->contentBody, 0, 4) }}" style="pointer-events: none;" readonly>
                                        <input type="text" class="form-control" id="hidden-content"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="9" value="{{ substr($content->contentBody, 4) ?? '' }}" style="flex: 0.4;" required>
                                        <input type="hidden" name="content" id="full-phone">
                                    </div>
                                </td>
                            </tr>
                            <!-- Footer About us -->
                            @elseif($content->contentID === 19)
                            <tr>
                                <td><label for="content" class="form-label"><strong>Content</strong></label></td>
                                <td>
                                    <div class="form-control ql-editor" id="contentInputBody" name="content" rows="7" maxlength="300">
                                        {!! $content->contentBody ?? '' !!}
                                    </div>
                                    <input type="hidden" name="content" id="hidden-content">
                                </td>
                            </tr>

                            @else
                            <tr>
                                <td><label for="content" class="form-label"><strong>Content</strong></label></td>
                                <td>
                                    <div class="form-control ql-editor" id="contentInputBody" name="content" rows="7" required>
                                        {!! $content->contentBody ?? '' !!}
                                    </div>
                                    <input type="hidden" name="content" id="hidden-content">
                                </td>
                            </tr>
                            @endif
                            <!-- ------------------------------------------------------------------------------------------ UPLOAD IMAGES ------------------------------------------------------------------------------------------ -->
                            <!-- Upload 2 images -->
                            @if($content->contentID === 1)
                            <tr>
                                <td><label for="content" class="form-label"><strong>Attachments</strong></label></td>
                                <td>
                                    <div class="image-container">
                                        @foreach($content->attachment as $attachment)
                                        <img src="{{ asset('storage/' . $attachment->attachmentLink) }}?v={{ time() }}" alt="Attachment" class="websiteContentImage">
                                        @endforeach
                                    </div>
                                    <input type="file" class="form-control" id="images" name="images[]" accept="image/jpeg, image/jpg, image/png, image/gif, image/webp, image/bmp, image/tiff" multiple onchange="limitFiles(this)">
                                    <small class="form-text text-muted">You can upload up to 2 images.</small>
                                </td>
                            </tr>
                            <!-- Stuff 1 image -->
                            @elseif(in_array($content->contentID, [2, 3, 9, 10, 11]))
                            <tr>
                                <td><label for="content" class="form-label"><strong>Attachments</strong></label></td>
                                <td>
                                    <div class="image-container">
                                        @foreach($content->attachment as $attachment)
                                        <img src="{{ asset('storage/' . $attachment->attachmentLink) }}?v={{ time() }}" alt="Attachment" class="websiteContentImage">
                                        @endforeach
                                    </div>
                                    <input type="file" class="form-control" id="images" name="images[]" accept="image/jpeg, image/jpg, image/png, image/gif, image/webp, image/bmp, image/tiff" multiple onchange="limitSingleFile(this)">
                                    <small class="form-text text-muted">You can upload a single image.</small>
                                </td>
                            </tr>
                            <!-- Banner 3 Images -->
                            @elseif($content->contentID === 14)
                            <tr>
                                <td><label for="content" class="form-label"><strong>Attachments</strong></label></td>
                                <td>
                                    <div class="image-container">
                                        @foreach($content->attachment as $attachment)
                                        <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" alt="Attachment" class="websiteContentImage">
                                        @endforeach
                                    </div>
                                    <input type="file" class="form-control" id="images" name="images[]" accept="image/jpeg, image/jpg, image/png, image/gif, image/webp, image/bmp, image/tiff" multiple onchange="limitThreeFiles(this)">
                                    <small class="form-text text-muted">You can upload up to 3 images.</small>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
        </div>
        <div class="ms-3 mb-3 d-flex justify-content-center align-items-center">
            <a href="{{ route('admin-website-content') }}" class="p-0" id="cancel-btn"><button type="button" class="btn btn-danger me-2">Cancel</button></a>
            <a href="" class="p-0"><button type="submit" class="btn btn-approve">Update Content</button></a>
        </div>
        </form>
    </div>
</div>
</div>

<!-- Viber Number -->
@if($content->contentID === 18)
<script>
    document.getElementById('editWebsiteContentForm').addEventListener('submit', function(event) {
        var hiddenContent = document.getElementById('hidden-content');
        var fullPhone = document.getElementById('full-phone');

        if (hiddenContent.value.length !== 9) {
            event.preventDefault();
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Please enter the required amount of characters!",
            });
            return;
        }
        fullPhone.value = '+639' + hiddenContent.value;
    });
</script>
@endif
<!-- Telephone Number -->
@if(in_array($content->contentID, [16, 17]))
<script>
    document.getElementById('editWebsiteContentForm').addEventListener('submit', function(event) {
        var hiddenContent = document.getElementById('hidden-content');

        if (hiddenContent.value.length !== 9) {
            event.preventDefault();
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Please enter the required amount of characters!",
            });
        }
    });
</script>
@endif
@if(!in_array($content->contentID, [14,16,17,18]))
<script>
    var quill = new Quill('#contentInputBody', {
        theme: 'snow',
        placeholder: 'Write something...',
        modules: {
            toolbar: [
                [{
                    'color': ['#ffd502', '#edc801', '#000000', '#636262', '#8a8a8a', '#e8e8e8', '#fafafa', '#ffffff', '#486788', '#425f7e']
                }],
                [{
                    'header': [1, 2, 3, 4, false]
                }],
                ['bold', 'italic', 'underline'],
                [{
                    'list': 'ordered'
                }, {
                    'list': 'bullet'
                }],
                ['link'],
                ['clean']
            ],
        }
    });
    var htmlContent = `{!! $content->contentBody ?? '' !!}`;
    var delta = quill.clipboard.convert(htmlContent);

    quill.setContents(delta);

    quill.on('text-change', function() {
        document.getElementById('hidden-content').value = quill.root.innerHTML;
    });
</script>
@endif
<script>
    function limitSingleFile(input) {
        if (input.files.length != 1) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "You can only add 1 image!",
            });
            input.value = "";
        }
    }

    function limitThreeFiles(input) {
        if (input.files.length > 3) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "You can only add 3 images!",
            });
            input.value = "";
        }
    }

    function limitFiles(input) {
        if (input.files.length > 2) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "You can only add 2 images!",
            });
            input.value = ""; // Reset  if more than 2 files 
        }
    }


    document.getElementById('editWebsiteContentForm')?.addEventListener('submit', function(event) {
        if (typeof quill !== 'undefined' && quill.getText().trim().length === 0) {
            event.preventDefault();
            Swal.fire({
                icon: 'error',
                text: 'Content cannot be empty!'
            });
        }
    });

    let formChanged = false;

    document.getElementById("editWebsiteContentForm").addEventListener("change", () => {
        formChanged = true;
    });

    quill.on('text-change', function() {
        formChanged = true;
    });

    document.getElementById('cancel-btn').addEventListener('click', function(event) {
        event.preventDefault();

        if (formChanged) {
            Swal.fire({
                title: "Are you sure?",
                text: "You have unsaved changes. Do you want to discard them?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, discard",
                cancelButtonText: "No, stay",
                confirmButtonColor: "#23943d",
                cancelButtonColor: "#DC3545",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('admin-website-content') }}";
                    Swal.close();
                }
            });
        } else {
            window.location.href = "{{ route('admin-website-content') }}";
        }
    });
</script>
@endsection