@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">Total News</h6>
                    <h4 class="mb-3">{{ number_format($news) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">Total Gallery</h6>
                    <h4 class="mb-3">{{ number_format($gallery) }}</h4>
                </div>
            </div>
        </div>
    </div>
@endsection
