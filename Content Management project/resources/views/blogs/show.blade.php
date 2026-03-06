@extends('layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0">Blog Details</h1>
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="h4">{{ $blog->title }}</h2>

            <p class="mb-1"><strong>Category:</strong> {{ $blog->category->name }}</p>
            <p class="mb-1"><strong>Status:</strong> {{ $blog->is_published ? 'Published' : 'Draft' }}</p>
            <p class="mb-3">
                <strong>Published At:</strong>
                {{ $blog->published_at ? $blog->published_at->format('d M Y h:i A') : 'Not published yet' }}
            </p>

            <img src="{{ asset('storage/' . $blog->feature_image) }}"
                 alt="{{ $blog->title }}"
                 class="img-fluid rounded mb-3"
                 style="max-height: 320px; object-fit: cover;">

            <div style="white-space: pre-line;">{{ $blog->content }}</div>
        </div>
    </div>
@endsection
