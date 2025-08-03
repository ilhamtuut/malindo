@extends('layouts.app')
@section('title')
    Groups <a href="/team/groups/create" class="btn btn-primary">+ Add</a>
@endsection
@section('content')
    <div class="col-md-12">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="table-responsive">
            <table class="table table-striped table-hover table-borderless mb-3">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $location)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $location->name }}</td>
                            <td class="text-center">
                                <a href="/team/groups/{{ $location->id }}/edit" class="btn btn-sm btn-primary">Edit</a>
                                <form method="POST" action="{{ route('team.groups.destroy', $location) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No Data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $data->links('pagination::simple-bootstrap-5') }}
        </div>
    </div>
@endsection
