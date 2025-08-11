@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <!-- Start Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Blogs Management</h4>
                </div>
            </div>
        </div>
        <!-- End Page Title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">All Blogs</h4>
                        <hr><br>

                        <!-- Data Table -->

                        <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Serial No</th>
                                    <th>Blog Category</th>
                                    <th>Blog Title</th>
                                    <th>Blog Tags</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1; @endphp

                                @foreach ($blogs as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $item->category?->blog_category ?? 'No Category' }}</td>
                                        <td>{{ $item->blog_title }}</td>
                                        <td>{{ $item->blog_tags }}</td>
                                        <td>
                                            <img src="{{ asset($item->blog_image) }}" style="width: 60px; height: 70px;" alt="Blog Image">
                                        </td>
                                        <td>
                                        {{-- <a href="{{ route('edit.blogs', $item->id) }}" class="btn btn-info sm" title="Edit Data">
                                            <i class="fas fa-edit"></i>
                                        </a> --}}

                                        <a href="{{ route('edit.blogs', ['id' => $item->id]) }}" class="btn btn-info sm" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="{{ route('delete.blogs', $item->id) }}" class="btn btn-danger sm" title="Delete Data" id="delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div> <!-- End Col -->
        </div> <!-- End Row -->
    </div> <!-- End Container-Fluid -->
</div> <!-- End Page-Content -->

@endsection
