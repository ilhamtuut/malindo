@extends('layouts.app')
@section('title', 'Edit Gallery Category')
@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Form Gallery Category</h5>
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
                <form class="validate-me" id="validate-me" data-validate action="{{ route('gallery.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Name</label>
                        <div class="col-lg-6">
                            <input class="form-control" type="text" minlength="3" maxlength="100"
                                name="name" id="text_min_max" value="{{ $category->name }}" required>
                            <small class="form-text text-muted">Must be between 3 and 100 characters long</small>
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