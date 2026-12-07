<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Services\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private readonly MediaUploader $uploader)
    {
    }

    /**
     * Blog posts table.
     */
    public function index(): View
    {
        return view('admin.modules.blog.blog_list', [
            'adminData' => ['posts' => Post::query()->latestFirst()->get()->map->toAdminArray()],
        ]);
    }

    /**
     * New post form.
     */
    public function create(): View
    {
        return view('admin.modules.blog.blog_add', [
            'adminData' => ['posts' => $this->slugsOnly(), 'item' => null],
        ]);
    }

    /**
     * Edit post form.
     */
    public function edit(Post $post): View
    {
        return view('admin.modules.blog.blog_edit', [
            'post' => $post,
            'adminData' => ['posts' => $this->slugsOnly(), 'item' => $post->toAdminArray()],
        ]);
    }

    /**
     * Save a new post.
     */
    public function store(PostRequest $request): JsonResponse
    {
        $data = $request->postData();
        $data['image'] = $this->uploader->image($request->input('image'), null, 'blog');
        $data['published_at'] = $data['status'] === Post::STATUS_PUBLISHED ? now() : null;

        $post = Post::query()->create($data);

        return response()->json(['message' => 'Post created', 'item' => $post->toAdminArray()], 201);
    }

    /**
     * Update an existing post.
     */
    public function update(PostRequest $request, Post $post): JsonResponse
    {
        $data = $request->postData();
        $data['image'] = $this->uploader->image($request->input('image'), $post->image, 'blog');

        if ($data['status'] === Post::STATUS_PUBLISHED && ! $post->published_at) {
            $data['published_at'] = now();
        }

        $post->update($data);

        return response()->json(['message' => 'Post updated', 'item' => $post->fresh()->toAdminArray()]);
    }

    /**
     * Delete a post and its uploaded cover.
     */
    public function destroy(Post $post): JsonResponse
    {
        $this->uploader->delete($post->image);
        $post->delete();

        return response()->json(['message' => 'Post deleted']);
    }

    /**
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    private function slugsOnly()
    {
        return Post::query()->select(['id', 'slug', 'kind'])->get()
            ->map(fn (Post $post) => ['id' => $post->id, 'slug' => $post->slug, 'kind' => $post->kind]);
    }
}
