<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display a listing of blogs.
     */
    public function index(): View
    {
        $blogs = Blog::with('category')->latest()->paginate(10);

        return view('blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new blog.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('blogs.create', compact('categories'));
    }

    /**
     * Store a newly created blog.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'feature_image' => ['required', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $request->file('feature_image')->store('blogs', 'public');
        $isPublished = $request->boolean('is_published');

        Blog::create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'category_id' => $validated['category_id'],
            'content' => $validated['content'],
            'feature_image' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? Carbon::now() : null,
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    /**
     * Display the specified blog.
     */
    public function show(Blog $blog): View
    {
        $blog->load('category');

        return view('blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified blog.
     */
    public function edit(Blog $blog): View
    {
        $categories = Category::orderBy('name')->get();

        return view('blogs.edit', compact('blog', 'categories'));
    }

    /**
     * Update the specified blog.
     */
    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'feature_image' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data = [
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'content' => $validated['content'],
            'is_published' => $request->boolean('is_published'),
            'published_at' => $request->boolean('is_published')
                ? ($blog->published_at ?? Carbon::now())
                : null,
        ];

        if ($validated['title'] !== $blog->title) {
            $data['slug'] = $this->generateUniqueSlug($validated['title'], $blog->id);
        }

        if ($request->hasFile('feature_image')) {
            if ($blog->feature_image && Storage::disk('public')->exists($blog->feature_image)) {
                Storage::disk('public')->delete($blog->feature_image);
            }

            $data['feature_image'] = $request->file('feature_image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    /**
     * Toggle publish status for the given blog.
     */
    public function togglePublish(Blog $blog): RedirectResponse
    {
        $shouldPublish = ! $blog->is_published;

        $blog->update([
            'is_published' => $shouldPublish,
            'published_at' => $shouldPublish ? Carbon::now() : null,
        ]);

        return redirect()->route('blogs.index')->with(
            'success',
            $shouldPublish ? 'Blog published successfully.' : 'Blog unpublished successfully.'
        );
    }

    /**
     * Create a unique slug for blogs.
     */
    private function generateUniqueSlug(string $title, ?int $exceptBlogId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (Blog::where('slug', $slug)
            ->when($exceptBlogId, fn ($query) => $query->where('id', '!=', $exceptBlogId))
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
