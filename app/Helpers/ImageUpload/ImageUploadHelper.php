<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ImageUploadHelper
{
    /**
     * Upload a single image file
     *
     * @param UploadedFile $file
     * @param string $folder
     * @param array $options
     * @return array
     */
    public static function uploadImage(UploadedFile $file, string $folder = 'uploads', array $options = []): array
    {
        try {
            // Default options
            $defaultOptions = [
                'max_size' => 2048, // 2MB in KB
                'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
                'resize' => false,
                'width' => null,
                'height' => null,
                'quality' => 85,
                'generate_thumbnail' => false,
                'thumbnail_width' => 150,
                'thumbnail_height' => 150,
                'prefix' => '',
                'suffix' => '',
            ];

            $options = array_merge($defaultOptions, $options);

            // Validate file
            $validation = self::validateFile($file, $options);
            if (!$validation['success']) {
                return $validation;
            }

            // Generate unique filename
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $filename = self::generateFilename($originalName, $extension, $options['prefix'], $options['suffix']);

            // Create folder if it doesn't exist
            $fullPath = $folder . '/' . date('Y/m');
            if (!Storage::disk('public')->exists($fullPath)) {
                Storage::disk('public')->makeDirectory($fullPath, 0755, true);
            }

            // Store original file
            $filePath = $file->storeAs($fullPath, $filename, 'public');

            $result = [
                'success' => true,
                'original_name' => $file->getClientOriginalName(),
                'filename' => $filename,
                'path' => $filePath,
                'url' => Storage::disk('public')->url($filePath),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];

            // Resize image if requested
            if ($options['resize'] && ($options['width'] || $options['height'])) {
                $resizedPath = self::resizeImage($filePath, $options);
                if ($resizedPath) {
                    $result['resized_path'] = $resizedPath;
                    $result['resized_url'] = Storage::disk('public')->url($resizedPath);
                }
            }

            // Generate thumbnail if requested
            if ($options['generate_thumbnail']) {
                $thumbnailPath = self::generateThumbnail($filePath, $options);
                if ($thumbnailPath) {
                    $result['thumbnail_path'] = $thumbnailPath;
                    $result['thumbnail_url'] = Storage::disk('public')->url($thumbnailPath);
                }
            }

            return $result;

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Upload multiple images
     *
     * @param array $files
     * @param string $folder
     * @param array $options
     * @return array
     */
    public static function uploadMultipleImages(array $files, string $folder = 'uploads', array $options = []): array
    {
        $results = [];
        $successCount = 0;
        $errorCount = 0;

        foreach ($files as $index => $file) {
            if ($file instanceof UploadedFile) {
                $result = self::uploadImage($file, $folder, $options);
                $results[$index] = $result;
                
                if ($result['success']) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }
        }

        return [
            'success' => $errorCount === 0,
            'total_files' => count($files),
            'success_count' => $successCount,
            'error_count' => $errorCount,
            'results' => $results,
            'message' => "Uploaded {$successCount} of " . count($files) . " files successfully"
        ];
    }

    /**
     * Delete an image file
     *
     * @param string $path
     * @return array
     */
    public static function deleteImage(string $path): array
    {
        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                return [
                    'success' => true,
                    'message' => 'Image deleted successfully'
                ];
            }

            return [
                'success' => false,
                'message' => 'Image not found'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete multiple images
     *
     * @param array $paths
     * @return array
     */
    public static function deleteMultipleImages(array $paths): array
    {
        $results = [];
        $successCount = 0;
        $errorCount = 0;

        foreach ($paths as $path) {
            $result = self::deleteImage($path);
            $results[] = $result;
            
            if ($result['success']) {
                $successCount++;
            } else {
                $errorCount++;
            }
        }

        return [
            'success' => $errorCount === 0,
            'total_files' => count($paths),
            'success_count' => $successCount,
            'error_count' => $errorCount,
            'results' => $results,
            'message' => "Deleted {$successCount} of " . count($paths) . " files successfully"
        ];
    }

    /**
     * Validate uploaded file
     *
     * @param UploadedFile $file
     * @param array $options
     * @return array
     */
    private static function validateFile(UploadedFile $file, array $options): array
    {
        // Check if file is valid
        if (!$file->isValid()) {
            return [
                'success' => false,
                'message' => 'Invalid file upload'
            ];
        }

        // Check file size
        $fileSizeKB = $file->getSize() / 1024;
        if ($fileSizeKB > $options['max_size']) {
            return [
                'success' => false,
                'message' => 'File size exceeds maximum allowed size of ' . $options['max_size'] . 'KB'
            ];
        }

        // Check file type
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $options['allowed_types'])) {
            return [
                'success' => false,
                'message' => 'File type not allowed. Allowed types: ' . implode(', ', $options['allowed_types'])
            ];
        }

        return ['success' => true];
    }

    /**
     * Generate unique filename
     *
     * @param string $originalName
     * @param string $extension
     * @param string $prefix
     * @param string $suffix
     * @return string
     */
    private static function generateFilename(string $originalName, string $extension, string $prefix = '', string $suffix = ''): string
    {
        $sanitizedName = Str::slug($originalName);
        $timestamp = now()->format('His');
        $random = Str::random(6);
        
        $filename = $prefix . $sanitizedName . '_' . $timestamp . '_' . $random . $suffix . '.' . $extension;
        
        return $filename;
    }

    /**
     * Resize image
     *
     * @param string $filePath
     * @param array $options
     * @return string|null
     */
    private static function resizeImage(string $filePath, array $options): ?string
    {
        try {
            $fullPath = Storage::disk('public')->path($filePath);
            $resizedPath = str_replace('.', '_resized.', $filePath);
            $resizedFullPath = Storage::disk('public')->path($resizedPath);

            $image = Image::make($fullPath);
            
            if ($options['width'] && $options['height']) {
                $image->resize($options['width'], $options['height'], function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            } elseif ($options['width']) {
                $image->resize($options['width'], null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            } elseif ($options['height']) {
                $image->resize(null, $options['height'], function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            $image->save($resizedFullPath, $options['quality']);

            return $resizedPath;

        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Generate thumbnail
     *
     * @param string $filePath
     * @param array $options
     * @return string|null
     */
    private static function generateThumbnail(string $filePath, array $options): ?string
    {
        try {
            $fullPath = Storage::disk('public')->path($filePath);
            $thumbnailPath = str_replace('.', '_thumb.', $filePath);
            $thumbnailFullPath = Storage::disk('public')->path($thumbnailPath);

            $image = Image::make($fullPath);
            $image->fit($options['thumbnail_width'], $options['thumbnail_height']);
            $image->save($thumbnailFullPath, $options['quality']);

            return $thumbnailPath;

        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get image info
     *
     * @param string $path
     * @return array
     */
    public static function getImageInfo(string $path): array
    {
        try {
            if (!Storage::disk('public')->exists($path)) {
                return [
                    'success' => false,
                    'message' => 'Image not found'
                ];
            }

            $fullPath = Storage::disk('public')->path($path);
            $image = Image::make($fullPath);

            return [
                'success' => true,
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
                'width' => $image->width(),
                'height' => $image->height(),
                'size' => Storage::disk('public')->size($path),
                'mime_type' => $image->mime(),
                'created_at' => Storage::disk('public')->lastModified($path)
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error getting image info: ' . $e->getMessage()
            ];
        }
    }
}
