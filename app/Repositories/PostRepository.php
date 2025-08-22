<?php

namespace App\Repositories;

use App\Models\posts;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use App\Repositories\Interfaces\PostRepositoryInterface;

class PostRepository implements PostRepositoryInterface
{
    public function create($userId, array $data)
    {
        $imageUrl = null;

        if (isset($data['image']) && $data['image']) {
            try {
                $uploadResult = Cloudinary::uploadApi()->upload(
                    $data['image']->getRealPath(),
                    ['folder' => 'portal-berita']
                );
                $imageUrl = $uploadResult['secure_url'] ?? null;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Cloudinary upload failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

                throw new \Exception('Failed to upload image: ' . $e->getMessage());
            }
        }

        return Posts::create([
            'user_id' => $userId,
            'title'   => $data['title'],
            'content' => $data['content'],
            'image'   => $imageUrl,
        ]);
    }
}
