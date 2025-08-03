@extends('layouts.app')
@section('title')
    News <a href="/news/create" class="btn btn-primary">+ Add</a>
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
                        <th>Title</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $news)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $news->title }}</td>
                            <td>{{ $news->category ? $news->category->name : '-' }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $news->image_path) }}" alt="image" width="100">
                            </td>
                            <td>
                                <span class="badge bg-{{ $news->is_published ? 'success' : 'danger' }}">{{ $news->is_published ? 'Published' : 'Unpublished' }}</span>
                            </td>
                            <td class="text-center">
                                <a href="/news/{{ $news->id }}/edit" class="btn btn-sm btn-primary">Edit</a>
                                <form method="POST" action="{{ route('news.destroy', $news) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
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
