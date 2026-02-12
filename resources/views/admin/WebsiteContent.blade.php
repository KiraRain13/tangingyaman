@extends('layout.AdminLayout')

@section('title', 'Website Content')

@section('content')
<link rel="stylesheet" href="{{ URL::asset('css/admin-style.css'); }}" type="text/css">

<div class="container-fluid card-container m-0 p-0">
    <!-- header -->
    <div class="card header-card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Website Content</h3>
        </div>
    </div>

    <!-- content -->
    <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="webContent" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Content ID</th>
                            <th>Category</th>
                            <th>Subcategory</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($content as $item)
                        <tr>
                            <td>{{$item->contentID}}</td>
                            <td>{{$item->category}}</td>
                            <td>{{$item->subcategory}}</td>
                            <td>{{\Carbon\Carbon::parse($item->createdAt)->format('F j, Y g:i a')}}</td>
                            <td>{{ $item->editedAt ? \Carbon\Carbon::parse($item->editedAt)->format('F j, Y g:i a') : 'N/A' }}</td>
                            <td>
                                <a href="{{ url('admin/edit-website-content/' . $item->contentID) }}" class="p-0 text-decoration-none">
                                    <button class="btn custom-btn p-1" id="editWebContent" type="button">
                                        <i class="fa-solid fa-file-pen" style="color: #ffffff;"></i>
                                    </button>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- <div class="card content-card mt-4 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <h2>
                    Website Images
                </h2>
                <table id="webContentImages" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Content ID</th>
                            <th>Category</th>
                            <th>Subcategory</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($content as $item)
                        <tr>
                            <td>{{$item->contentID}}</td>
                            <td>{{$item->category}}</td>
                            <td>{{$item->subcategory}}</td>
                            <td>{{$item->createdAt}}</td>
                            <td>{{$item->editedAt}}</td>
                            <td>
                                <a href="{{ url('admin/edit-website-content/' . $item->contentID) }}" class="p-0 text-decoration-none">
                                    <button class="btn custom-btn p-1" id="editWebContent" type="button">
                                        <i class="fa-solid fa-user-pen" style="color: #ffffff;"></i>
                                    </button>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div> -->
</div>

@if (session('status') === 'content-updated')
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
        title: 'Content Updated Successfully'
    });
</script>
@endif

@endsection