@extends('layouts.app')
@section('title', 'Add Gallery')
@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Form Gallery</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form class="validate-me" id="validate-me" data-validate action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Title</label>
                        <div class="col-lg-6">
                            <input class="form-control" type="text" minlength="5" maxlength="200"
                                name="title" id="text_min_max" required>
                            <small class="form-text text-muted">Must be between 5 and 200 characters long</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Category</label>
                        <div class="col-lg-6">
                            <select class="form-control" name="category" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Type</label>
                        <div class="col-lg-6">
                            <select class="form-control" name="type" required>
                                <option value="image">Image</option>
                                <option value="video">Video</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row" id="image-view">
                        <label class="col-lg-4 col-form-label text-lg-end">Image</label>
                        <div class="col-lg-6">
                            <input name="image" id="file" type="file" class="form-control" accept="image/*"
                                data-bouncer-target="#file-error-msg">
                            <small id="file-error-msg" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="form-group row d-none" id="video-view">
                        <label class="col-lg-4 col-form-label text-lg-end">Youtube Link</label>
                        <div class="col-lg-6">
                            <input class="form-control" type="text" minlength="5" maxlength="100"
                                name="video" id="yt-link">
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-lg-4 col-form-label"></div>
                        <div class="col-lg-6">
                            <input type="submit" class="btn btn-primary" value="Submit">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.querySelector('select[name=type]');
            const videoView = document.getElementById('video-view');
            const imageView = document.getElementById('image-view');

            selectElement.addEventListener('change', function() {
                if (this.value === 'image') {
                    videoView.classList.add('d-none');
                    imageView.classList.remove('d-none');
                } else {
                    imageView.classList.add('d-none');
                    videoView.classList.remove('d-none');
                }
            });
        });
    </script>
@endsection
