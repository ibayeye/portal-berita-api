<?php

namespace App\Repositories\Interfaces;

interface PostRepositoryInterface
{
    public function create($userId, array $data);
}