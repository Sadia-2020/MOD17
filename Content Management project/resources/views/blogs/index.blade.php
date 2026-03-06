@extends('layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0">Blogs</h1>
        <a href="{{ route('blogs.create') }}" class="btn btn-primary">Add New Blog</a>
    </div>

    @if ($blogs->isEmpty())
        <div class="alert alert-info">No blogs found. Create your first blog.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th width="90">Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th width="260">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($blogs as $blog)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $blog->feature_image) }}"
                                     alt="{{ $blog->title }}"
                                     class="img-thumbnail"
                                     style="width: 72px; height: 72px; object-fit: cover;">
                            </td>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->category->name }}</td>
                            <td>
                                @if ($blog->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('blogs.show', $blog) }}" class="btn btn-sm btn-info text-white">View</a>
                                    <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('blogs.toggle-publish', $blog) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $blog->is_published ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            {{ $blog->is_published ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $blogs->links() }}
    @endif
@endsection
