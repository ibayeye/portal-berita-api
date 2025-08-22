<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest\CreatePostRequest;
use App\Services\PostService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    use ApiResponse;

    protected $postService;
    /**
     * Create a new class instance.
     */
    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function create(CreatePostRequest $request)
    {
        $userId = Auth::id();
        $createpost = $this->postService->createPost($userId, $request->validated());
        return $this->success($createpost, "Post berhasil ditambahkan", 201);
    }
}
