@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Create Blog</h1>

    @if ($categories->isEmpty())
        <div class="alert alert-warning">
            No categories found. Add categories in seeder/migration and run database seeding before creating blogs.
        </div>
    @endif

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
        @include('blogs._form', ['submitLabel' => 'Create Blog'])
    </form>
@endsection
