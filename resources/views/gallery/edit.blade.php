@extends('layouts.app')
@section('title', 'Edit Gallery')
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
                <form class="validate-me" id="validate-me" data-validate action="{{ route('gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Title</label>
                        <div class="col-lg-6">
                            <input class="form-control" type="text" minlength="5" maxlength="200"
                                name="title" id="text_min_max" value="{{ $gallery->title }}" required>
                            <small class="form-text text-muted">Must be between 5 and 200 characters long</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Category</label>
                        <div class="col-lg-6">
                            <select class="form-control" name="category" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @if ($gallery->category_id == $category->id) selected @endif>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Type</label>
                        <div class="col-lg-6">
                            <select class="form-control" name="type" required>
                                <option value="image" @if ($gallery->type == 'image') selected @endif>Image</option>
                                <option value="video" @if ($gallery->type == 'video') selected @endif>Video</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row @if ($gallery->type == 'video') d-none @endif" id="image-view">
                        <label class="col-lg-4 col-form-label text-lg-end">Image</label>
                        <div class="col-lg-6">
                            @if ($gallery->type == 'image')
                                <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="" class="img-fluid mb-2">
                            @endif
                            <input name="image" id="file" type="file" class="form-control" accept="image/*">
                            <small id="file-error-msg" class="form-text text-danger"></small>
                        </div>
                    </div>
                    <div class="form-group row  @if ($gallery->type == 'image') d-none @endif" id="video-view">
                        <label class="col-lg-4 col-form-label text-lg-end">Youtube Link</label>
                        <div class="col-lg-6">
                            @if ($gallery->type == 'video')
                                @php
                                    $videoId = '';
                                    $pattern = '%(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([a-zA-Z0-9_-]{11})%i';
                                    if (preg_match($pattern, $gallery->image_path, $matches)) {
                                        $videoId = $matches[1]; // video ID
                                    }
                                @endphp
                                <iframe style="width: 100%; height: 300px;"
                                    src="https://www.youtube.com/embed/{{ $videoId }}" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen>
                                </iframe>
                            @endif
                            <input class="form-control" type="text" minlength="5" maxlength="100" value="{{ $gallery->type == 'video' ? $gallery->image_path : '' }}"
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