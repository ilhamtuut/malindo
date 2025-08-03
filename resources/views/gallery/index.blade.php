@extends('layouts.app')
@section('title')
    Gallery <a href="/gallery/create" class="btn btn-primary">+ Add</a>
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
                        <th>Type</th>
                        <th>Image</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $gallery)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $gallery->title }}</td>
                            <td>{{ $gallery->category ? $gallery->category->name : '-' }}</td>
                            <td>{{ $gallery->type }}</td>
                            <td>
                                @if($gallery->type == 'image')
                                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="image" width="100">
                                @else
                                    @php
                                        $videoId = '';
                                        $pattern = '%(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([a-zA-Z0-9_-]{11})%i';
                                        if (preg_match($pattern, $gallery->image_path, $matches)) {
                                            $videoId = $matches[1]; // video ID
                                        }
                                    @endphp
                                    @if($videoId)
                                        <img src="https://img.youtube.com/vi/{{ $videoId }}/hqdefault.jpg" alt="image" width="100">
                                    @else
                                        -
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="/gallery/{{ $gallery->id }}/edit" class="btn btn-sm btn-primary mb-1">Edit</a>
                                @if ($gallery->type == 'image' && $gallery->is_slider == 0)
                                    <a href="/gallery/sliders/set/{{ $gallery->id }}" class="btn btn-sm btn-success mb-1">Set Sliders</a>
                                @endif
                                <form method="POST" action="{{ route('gallery.destroy', $gallery) }}">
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
