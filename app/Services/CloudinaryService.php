<?php

namespace App\Services;

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use Exception;

class CloudinaryService
{
    private $uploadApi;

    public function __construct()
    {
        // Konfigurasi Cloudinary
        Configuration::instance([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key' => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
            ],
            'url' => [
                'secure' => true
            ]
        ]);

        $this->uploadApi = new UploadApi();
    }

    public function uploadImage($filePath, $options = [])
    {
        try {
            $result = $this->uploadApi->upload($filePath, $options);
            return $result;
        } catch (Exception $e) {
            throw new Exception('Cloudinary upload failed: ' . $e->getMessage());
        }
    }
}