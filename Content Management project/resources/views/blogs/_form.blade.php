@csrf

<div class="mb-3">
    <label for="title" class="form-label">Blog Title</label>
    <input type="text" name="title" id="title" class="form-control"
           value="{{ old('title', $blog->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">Category</label>
    <select name="category_id" id="category_id" class="form-select" required>
        <option value="">Select Category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected((string) old('category_id', $blog->category_id ?? '') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="content" class="form-label">Blog Content</label>
    <textarea name="content" id="content" rows="8" class="form-control" required>{{ old('content', $blog->content ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="feature_image" class="form-label">Feature Image {{ isset($blog) ? '(Optional for update)' : '' }}</label>
    <input type="file" name="feature_image" id="feature_image" class="form-control" {{ isset($blog) ? '' : 'required' }}>
    @isset($blog)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $blog->feature_image) }}"
                 alt="{{ $blog->title }}"
                 class="img-thumbnail"
                 style="max-height: 140px; object-fit: cover;">
        </div>
    @endisset
</div>

<div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" value="1" id="is_published" name="is_published"
           @checked(old('is_published', $blog->is_published ?? false))>
    <label class="form-check-label" for="is_published">
        Publish Now
    </label>
</div>

<button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
<a href="{{ route('blogs.index') }}" class="btn btn-secondary">Cancel</a>
