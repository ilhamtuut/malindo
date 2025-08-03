@extends('layouts.app')
@section('title', 'Edit Team')
@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Form Team</h5>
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
                <form class="validate-me" id="validate-me" data-validate action="{{ route('team.update', $team) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Group</label>
                        <div class="col-lg-6">
                            <select class="form-control" name="groups" required>
                                <option value="">Select Group</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}" @if ($team->location_id == $group->id)
                                        selected
                                    @endif>{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Name</label>
                        <div class="col-lg-6">
                            <input class="form-control" type="text" minlength="5" maxlength="200"
                                name="name" id="text_min_max" value="{{ $team->name }}" required>
                            <small class="form-text text-muted">Must be between 5 and 200 characters long</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Position</label>
                        <div class="col-lg-6">
                            <input class="form-control" type="text" minlength="5" maxlength="200"
                                name="position" id="position" value="{{ $team->position }}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-4 col-form-label text-lg-end">Image</label>
                        <div class="col-lg-6">
                            <img src="{{ asset('storage/' . $team->image) }}" alt="" class="img-fluid mb-2">
                            <input name="image" id="file" type="file" class="form-control" accept="image/*">
                            <small id="file-error-msg" class="form-text text-danger"></small>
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
