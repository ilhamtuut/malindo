@extends('layouts.app')
@section('title')
    Team <a href="/team/create" class="btn btn-primary">+ Add</a>
@endsection
@section('content')
    <div class="col-md-12">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="row">
            <div class="col-md-12">
                <select class="form-control form-control-sm" name="groups" id="groups">
                    <option value="">Select Group</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-borderless mb-3">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Group</th>
                        <th>Image</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $team)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->position }}</td>
                            <td>{{ $team->location ? $team->location->name : '-' }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $team->image) }}" alt="image" width="100">
                            </td>
                            <td class="text-center">
                                <a href="/team/{{ $team->id }}/edit" class="btn btn-sm btn-primary mb-1">Edit</a>
                                <form method="POST" action="{{ route('team.destroy', $team) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger mb-1">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No Data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $data->links('pagination::simple-bootstrap-5') }}
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var groupsSelect = document.getElementById("groups");
            if (groupsSelect) {
                groupsSelect.addEventListener("change", function() {
                    var group = this.value;
                    window.location.href = "/team?groups=" + encodeURIComponent(group);
                });
            }
        });
    </script>
@endsection
