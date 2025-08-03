@extends('layouts.app')
@section('title', 'Add News')
@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Form News</h5>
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
                <form class="validate-me" id="validate-me" data-validate action="{{ route('news.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="col-form-label text-lg-end">Title</label>
                        <input class="form-control" type="text" minlength="5" maxlength="200" name="title"
                            id="text_min_max" required>
                        <small class="form-text text-muted">Must be between 5 and 200 characters long</small>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label text-lg-end">Category</label>
                        <select class="form-control" name="category" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label text-lg-end">Image</label>
                        <input name="image" id="file" type="file" class="form-control" accept="image/*"
                            data-bouncer-target="#file-error-msg" required>
                        <small id="file-error-msg" class="form-text text-danger"></small>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label text-lg-end">Status</label>
                        <select class="form-control" name="published" required>
                            <option value="1">Published</option>
                            <option value="0">Unpublished</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label text-lg-end">Content</label>
                        <div id="pc-quil-1" style="height: 325px"></div>
                        <input type="hidden" name="content" id="content-input">
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-lg-12">
                            <input type="submit" class="btn btn-primary w-100" value="Submit">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('style')
    <link href="//cdnjs.cloudflare.com/ajax/libs/highlight.js/9.12.0/styles/monokai-sublime.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/quill.core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/quill.snow.css') }}">
    <style>
        svg {
            vertical-align: unset;
        }
        .ql-editor .ql-video {
            width: 100% !important;
            height: 450px !important;
        }
    </style>
@endsection
@section('script')
    <script src="{{ asset('assets/js/plugins/quill.min.js') }}"></script>
    <script>
        (function() {
            const toolbarOptions = [
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'list': 'check' }],
                [{ 'align': [] }, { 'indent': '-1'}, { 'indent': '+1' }],          // outdent/indent
                ['link', 'image', 'video'],              // custom button values
            ];

            var quill = new Quill('#pc-quil-1', {
                modules: {
                    toolbar: toolbarOptions
                },
                placeholder: 'Type your text here...',
                theme: 'snow'
            });

            document.querySelector('form').addEventListener('submit', function (e) {
                let html = quill.root.innerHTML;
                document.querySelector('#content-input').value = html;
            });
        })();
    </script>
@endsection
