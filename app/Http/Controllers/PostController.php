<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with(['user', 'likes', 'comments'])
            ->active()
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|min:5',
            'body' => 'required|string|min:10',
            'image' => 'nullable|image|max:2048',
        ], [
            'title.required' => 'Please enter a blog title.',
            'title.min' => 'Blog title must be at least 5 characters long.',
            'title.max' => 'Blog title cannot exceed 255 characters.',
            'body.required' => 'Please enter blog content.',
            'body.min' => 'Blog content must be at least 10 characters long.',
            'image.image' => 'Featured image must be an image file.',
            'image.max' => 'Featured image size cannot exceed 2MB.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            try {
                $file = $request->file('image');

                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Store the file
                $imagePath = $file->storeAs('posts', $filename, 'public');

                // Debug: Log the image path
                Log::info('Image uploaded successfully', [
                    'original_name' => $file->getClientOriginalName(),
                    'stored_path' => $imagePath,
                    'file_size' => $file->getSize()
                ]);

                // Verify the file was actually stored
                if (!Storage::disk('public')->exists($imagePath)) {
                    Log::error('Image file not found after upload', ['path' => $imagePath]);
                    $imagePath = null;
                } else {
                    // Set proper permissions on the uploaded file
                    Storage::disk('public')->setVisibility($imagePath, 'public');

                    // Verify the file is accessible via public URL
                    $publicUrl = asset('storage/' . $imagePath);
                    Log::info('Image accessible at public URL', ['url' => $publicUrl]);
                }
            } catch (\Exception $e) {
                Log::error('Image upload failed', [
                    'error' => $e->getMessage(),
                    'file' => $request->file('image')->getClientOriginalName()
                ]);
                $imagePath = null;
            }
        }

        $post = Post::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => Post::generateSlug($validated['title']),
            'body' => $validated['body'],
            'image_path' => $imagePath,
            'status' => 1, // Active by default
        ]);

        return redirect()->route('posts.show', $post)->with('status', 'Blog post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // Only show active posts to public
        if ($post->status != 1) {
            abort(404, 'Post not found');
        }

        $post->load(['user', 'comments.user', 'likes']);
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'status' => 'nullable|in:0,1',
        ]);
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('posts', 'public');
        }
        unset($validated['image']);
        $post->update($validated);
        return redirect()->route('posts.show', $post)->with('status', 'Post updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('home')->with('status', 'Post deleted');
    }

    /**
     * Toggle the status of a post (active/inactive)
     */
    public function toggleStatus(Post $post)
    {
        $this->authorize('update', $post);

        $post->status = $post->status == 1 ? 0 : 1;
        $post->save();

        $statusText = $post->status == 1 ? 'activated' : 'deactivated';
        return redirect()->back()->with('status', "Post {$statusText} successfully!");
    }
}
