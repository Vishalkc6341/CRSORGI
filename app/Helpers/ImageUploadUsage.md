# Image Upload Helper Usage Guide

## Overview
The `ImageUploadHelper` provides a comprehensive solution for handling image uploads in your Laravel application. It includes features like validation, resizing, thumbnail generation, and batch operations.

## Installation Requirements

### 1. Install Intervention Image
```bash
composer require intervention/image
```

### 2. Publish Configuration (Optional)
```bash
php artisan vendor:publish --provider="Intervention\Image\ImageServiceProviderLaravelRecent"
```

## Basic Usage

### Single Image Upload

```php
use App\Helpers\ImageUploadHelper;

// Basic upload
$result = ImageUploadHelper::uploadImage($request->file('image'));

if ($result['success']) {
    echo "Image uploaded: " . $result['url'];
    // Save to database
    $model->image_path = $result['path'];
    $model->save();
} else {
    echo "Upload failed: " . $result['message'];
}
```

### Advanced Upload with Options

```php
$options = [
    'max_size' => 1024, // 1MB
    'allowed_types' => ['jpg', 'jpeg', 'png'],
    'resize' => true,
    'width' => 800,
    'height' => 600,
    'quality' => 90,
    'generate_thumbnail' => true,
    'thumbnail_width' => 150,
    'thumbnail_height' => 150,
    'prefix' => 'profile_',
    'suffix' => '_' . auth()->id()
];

$result = ImageUploadHelper::uploadImage($request->file('avatar'), 'avatars', $options);
```

### Multiple Images Upload

```php
$files = $request->file('images'); // Array of files
$result = ImageUploadHelper::uploadMultipleImages($files, 'gallery');

if ($result['success']) {
    echo "Uploaded {$result['success_count']} images successfully";
    
    foreach ($result['results'] as $index => $fileResult) {
        if ($fileResult['success']) {
            // Save each image to database
            GalleryImage::create([
                'path' => $fileResult['path'],
                'url' => $fileResult['url']
            ]);
        }
    }
}
```

## Controller Integration

### Mobile Update Controller Example

```php
use App\Helpers\ImageUploadHelper;

public function store(Request $request)
{
    $requestData = $request->except(['aadhaar_front', 'aadhaar_back', 'mobile_bill', 'other_document']);
    
    // Upload Aadhaar Front
    if ($request->hasFile('aadhaar_front')) {
        $result = ImageUploadHelper::uploadImage(
            $request->file('aadhaar_front'),
            'documents/aadhaar',
            [
                'max_size' => 2048,
                'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf'],
                'prefix' => 'aadhaar_front_'
            ]
        );
        
        if ($result['success']) {
            $requestData['aadhaar_front'] = $result['path'];
        } else {
            return back()->withErrors(['aadhaar_front' => $result['message']]);
        }
    }
    
    // Upload Aadhaar Back
    if ($request->hasFile('aadhaar_back')) {
        $result = ImageUploadHelper::uploadImage(
            $request->file('aadhaar_back'),
            'documents/aadhaar',
            [
                'max_size' => 2048,
                'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf'],
                'prefix' => 'aadhaar_back_'
            ]
        );
        
        if ($result['success']) {
            $requestData['aadhaar_back'] = $result['path'];
        } else {
            return back()->withErrors(['aadhaar_back' => $result['message']]);
        }
    }
    
    // Continue with your existing logic...
    $result = GenericServiceHelper::submitServiceData(
        serviceSlug: 'mobile-number-update',
        userId: auth()->id(),
        amount: $serviceAmount,
        requestData: $requestData,
        modelClass: MobileUpdate::class,
        additionalFields: $additionalFields,
        customReason: "Aadhar Mobile Update Service - {$request->purpose}"
    );
    
    // Handle result...
}
```

## File Management

### Delete Images

```php
// Delete single image
$result = ImageUploadHelper::deleteImage('uploads/2024/01/image.jpg');

// Delete multiple images
$paths = ['uploads/2024/01/image1.jpg', 'uploads/2024/01/image2.jpg'];
$result = ImageUploadHelper::deleteMultipleImages($paths);
```

### Get Image Information

```php
$info = ImageUploadHelper::getImageInfo('uploads/2024/01/image.jpg');

if ($info['success']) {
    echo "Width: " . $info['width'];
    echo "Height: " . $info['height'];
    echo "Size: " . $info['size'] . " bytes";
    echo "URL: " . $info['url'];
}
```

## Configuration Options

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `max_size` | int | 2048 | Maximum file size in KB |
| `allowed_types` | array | ['jpg', 'jpeg', 'png', 'gif', 'webp'] | Allowed file extensions |
| `resize` | bool | false | Whether to resize the image |
| `width` | int|null | null | Target width for resizing |
| `height` | int|null | null | Target height for resizing |
| `quality` | int | 85 | Image quality (1-100) |
| `generate_thumbnail` | bool | false | Whether to generate a thumbnail |
| `thumbnail_width` | int | 150 | Thumbnail width |
| `thumbnail_height` | int | 150 | Thumbnail height |
| `prefix` | string | '' | Filename prefix |
| `suffix` | string | '' | Filename suffix |

## Error Handling

The helper returns a consistent response format:

```php
// Success response
[
    'success' => true,
    'original_name' => 'photo.jpg',
    'filename' => 'photo_20240101_123456_abc123.jpg',
    'path' => 'uploads/2024/01/photo_20240101_123456_abc123.jpg',
    'url' => 'http://yourdomain.com/storage/uploads/2024/01/photo_20240101_123456_abc123.jpg',
    'size' => 1024000,
    'mime_type' => 'image/jpeg',
    'resized_path' => 'uploads/2024/01/photo_20240101_123456_abc123_resized.jpg', // if resized
    'thumbnail_path' => 'uploads/2024/01/photo_20240101_123456_abc123_thumb.jpg' // if thumbnail generated
]

// Error response
[
    'success' => false,
    'message' => 'File size exceeds maximum allowed size of 2048KB',
    'error' => 'Detailed error message'
]
```

## Best Practices

1. **Always validate on the frontend** before uploading
2. **Use appropriate folder structure** (e.g., `uploads/2024/01/`)
3. **Set reasonable file size limits** based on your needs
4. **Generate thumbnails** for better performance
5. **Clean up old files** periodically
6. **Use meaningful prefixes/suffixes** for better organization

## Security Considerations

1. **Validate file types** on both frontend and backend
2. **Set appropriate file size limits**
3. **Scan uploaded files** for malware (consider additional packages)
4. **Use secure file storage** (consider cloud storage for production)
5. **Implement proper access controls** for uploaded files

## Example: Complete Form Handler

```php
public function handleDocumentUpload(Request $request)
{
    $uploadedFiles = [];
    $errors = [];

    // Define document types and their configurations
    $documentConfigs = [
        'aadhaar_front' => [
            'folder' => 'documents/aadhaar',
            'prefix' => 'aadhaar_front_',
            'max_size' => 2048,
            'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf']
        ],
        'aadhaar_back' => [
            'folder' => 'documents/aadhaar',
            'prefix' => 'aadhaar_back_',
            'max_size' => 2048,
            'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf']
        ],
        'mobile_bill' => [
            'folder' => 'documents/mobile',
            'prefix' => 'mobile_bill_',
            'max_size' => 1024,
            'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf']
        ]
    ];

    foreach ($documentConfigs as $fieldName => $config) {
        if ($request->hasFile($fieldName)) {
            $result = ImageUploadHelper::uploadImage(
                $request->file($fieldName),
                $config['folder'],
                $config
            );

            if ($result['success']) {
                $uploadedFiles[$fieldName] = $result['path'];
            } else {
                $errors[$fieldName] = $result['message'];
            }
        }
    }

    if (!empty($errors)) {
        return back()->withErrors($errors);
    }

    // Continue with your business logic...
    return $uploadedFiles;
}
```
