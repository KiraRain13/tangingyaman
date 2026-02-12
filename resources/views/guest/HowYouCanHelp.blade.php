@extends('layout/BayanihanPortalLayout')

@section('title', 'How You Can Help')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h2 class="supportUs" id="support-us">HOW YOU CAN HELP</h2>
</div>
<hr />
<div class="row p-2">
    <div class="col-md-12">
        @if($content)
        <div class="quill-content">
            {!! $content->contentBody !!}
        </div>
        @else
        <p>No content available.</p>
        @endif

        <div class="col-md-12 text-center">
            @if ($content->attachment->isNotEmpty())
            @foreach ($content->attachment as $attachment)
            <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" alt="QR Code"
                class="img-thumbnail me-2 zoomable-image rounded shadow-sm"
                style="width: 430px; height: auto;">
            @endforeach
            @else
            <p>No attachments available.</p>
            @endif
        </div>

    </div>
</div>
@endsection