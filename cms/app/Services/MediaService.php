<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Upload a file and create a media record.
     */
    public function upload(UploadedFile $file, ?string $altText = null): Media
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $mimeType = $file->getMimeType();
        $size = $file->getSize();

        // Generate unique filename
        $filename = Str::slug($originalName) . '-' . uniqid();

        // Get image dimensions if it's an image
        $width = null;
        $height = null;
        $isImage = str_starts_with($mimeType, 'image/');

        if ($isImage) {
            $imageInfo = getimagesize($file->getPathname());
            if ($imageInfo) {
                $width = $imageInfo[0];
                $height = $imageInfo[1];
            }
        }

        // Convert to WebP if it's a supported image format
        $path = $this->processAndStore($file, $filename, $isImage);

        // Update mime type if converted to WebP
        if ($isImage && pathinfo($path, PATHINFO_EXTENSION) === 'webp') {
            $mimeType = 'image/webp';
        }

        // Generate thumbnail for images
        if ($isImage) {
            $this->generateThumbnail($path);
        }

        // Create media record
        return Media::create([
            'filename' => basename($path),
            'path' => $path,
            'disk' => 'public',
            'mime_type' => $mimeType,
            'width' => $width,
            'height' => $height,
            'size' => $size,
            'alt_text' => $altText ?? $originalName,
            'sort_order' => 0,
        ]);
    }

    /**
     * Process and store the file (with WebP conversion for images).
     */
    protected function processAndStore(UploadedFile $file, string $filename, bool $isImage): string
    {
        $directory = 'uploads/' . date('Y/m');

        if ($isImage && function_exists('imagecreatefromstring')) {
            return $this->convertAndStore($file, $filename, $directory);
        }

        // Store original file if not an image or GD not available
        $extension = $file->getClientOriginalExtension();
        $path = $directory . '/' . $filename . '.' . $extension;
        Storage::disk('public')->put($path, file_get_contents($file->getPathname()));

        return $path;
    }

    /**
     * Convert image to WebP and store.
     */
    protected function convertAndStore(UploadedFile $file, string $filename, string $directory): string
    {
        $sourceImage = imagecreatefromstring(file_get_contents($file->getPathname()));

        if (!$sourceImage) {
            // Fallback to original if can't create image
            $extension = $file->getClientOriginalExtension();
            $path = $directory . '/' . $filename . '.' . $extension;
            Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
            return $path;
        }

        // Preserve transparency for PNG/GIF
        imagepalettetotruecolor($sourceImage);
        imagealphablending($sourceImage, true);
        imagesavealpha($sourceImage, true);

        // Convert to WebP
        $path = $directory . '/' . $filename . '.webp';
        $fullPath = storage_path('app/public/' . $path);

        // Ensure directory exists
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Save as WebP with 85% quality
        imagewebp($sourceImage, $fullPath, 85);
        imagedestroy($sourceImage);

        return $path;
    }

    /**
     * Generate a thumbnail for an image.
     */
    protected function generateThumbnail(string $path, int $maxWidth = 300, int $maxHeight = 300): void
    {
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists($fullPath)) {
            return;
        }

        $sourceImage = imagecreatefromstring(file_get_contents($fullPath));
        if (!$sourceImage) {
            return;
        }

        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);

        // Calculate new dimensions maintaining aspect ratio
        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        $newWidth = (int) ($originalWidth * $ratio);
        $newHeight = (int) ($originalHeight * $ratio);

        // Create thumbnail
        $thumbnail = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency
        imagepalettetotruecolor($thumbnail);
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
        $transparent = imagecolorallocatealpha($thumbnail, 0, 0, 0, 127);
        imagefill($thumbnail, 0, 0, $transparent);

        // Resize
        imagecopyresampled(
            $thumbnail,
            $sourceImage,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            $originalWidth,
            $originalHeight
        );

        // Save thumbnail
        $pathInfo = pathinfo($path);
        $thumbPath = storage_path('app/public/' . $pathInfo['dirname'] . '/thumb_' . $pathInfo['basename']);

        imagewebp($thumbnail, $thumbPath, 85);

        imagedestroy($sourceImage);
        imagedestroy($thumbnail);
    }

    /**
     * Delete media files from storage.
     */
    public function deleteFiles(Media $media): void
    {
        // Delete main file
        if (Storage::disk('public')->exists($media->path)) {
            Storage::disk('public')->delete($media->path);
        }

        // Delete thumbnail
        $pathInfo = pathinfo($media->path);
        $thumbPath = $pathInfo['dirname'] . '/thumb_' . $pathInfo['basename'];

        if (Storage::disk('public')->exists($thumbPath)) {
            Storage::disk('public')->delete($thumbPath);
        }
    }

    /**
     * Update alt text for a media item.
     */
    public function updateAltText(Media $media, string $altText): Media
    {
        $media->update(['alt_text' => $altText]);
        return $media;
    }
}
