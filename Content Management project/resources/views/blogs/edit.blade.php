@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Update Blog</h1>

    <form action="{{ route('blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('blogs._form', ['submitLabel' => 'Update Blog'])
    </form>
@endsection
