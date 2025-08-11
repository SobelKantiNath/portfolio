@extends('admin.admin_master')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style type="text/css">
    .bootstrap-tagsinput .tag{
        margin-right: 2px;
        color: #b70000;
        font-weight: 700px;
    }
</style>

    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Edit Blogs Page</h4>
                            <hr>
                           <form method="post" action="{{ route('update.blogs', ['id' => $blogs->id]) }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $blogs->id }}">
                                <div class="row mb-3">
                                    <label for="example-text-input" class="col-sm-2 col-form-label">Blogs Category Name: </label>
                                    <div class="col-sm-10">
                                        <select class="form-select" name="blog_category_id" aria-label="Default select example">
                                            <option selected="">Open this select menu</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}{{ $cat->id == $blogs->blog_category_id ? 'selected' : ''}}">{{ $cat->blog_category }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="row mb-3">
                                    <label for="example-text-input" class="col-sm-2 col-form-label">Blogs Title: </label>
                                    <div class="col-sm-10">
                                        <input name="blog_title" value="{{ $blogs->blog_title }}" class="form-control" type="text" id="example-text-input">
                                    </div>
                                </div>
                                <!-- end row -->

                                 <div class="row mb-3">
                                    <label for="example-text-input" class="col-sm-2 col-form-label">Blogs Tags: </label>
                                    <div class="col-sm-10">
                                        <input name="blog_tags" value="{{ $blogs->blog_tags }}" class="form-control" type="text" data-role="tagsinput">
                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="row mb-3">
                                    <label for="example-text-input" class="col-sm-2 col-form-label">Blogs Description: </label>
                                    <div class="col-sm-10">
                                        <textarea id="elm1" name="blog_description">{{ $blogs->blog_description }}</textarea>
                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="row mb-3">
                                    <label for="example-text-input" class="col-sm-2 col-form-label">Blogs Image: </label>
                                    <div class="col-sm-10">
                                        <input name="blog_image" class="form-control" type="file" id="image">
                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="row mb-3">
                                    <label for="example-text-input" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                        <img id="showImage" class="rounded avatar-lg" src="{{ asset($blogs->blog_image) }}" alt="Card image cap">
                                    </div>
                                </div>
                                <!-- end row -->

                                <center><input class="btn btn-info" type="submit" value="Update Blogs Data"></center>

                            </form>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
    </div>

    //Script code for show image when select image in folder

    <script type="text/javascript">
    $(document).ready(function () {
        $('#image').change(function (e) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#showImage').attr('src', e.target.result); // Corrected 'src'
            };
            reader.readAsDataURL(e.target.files[0]); // Corrected 'files'
        });
    });
</script>

@endsection
