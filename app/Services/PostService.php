<?php

namespace App\Services;

use App\Repositories\Interfaces\PostRepositoryInterface;

class PostService
{

    protected $postRepository;
    /**
     * Create a new class instance.
     */
    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function createPost($userId, array $data)
    {
        return $this->postRepository->create($userId, $data);
    }
}
