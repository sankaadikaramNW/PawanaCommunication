<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Uploader
{
    public static function uploadImage(array $file, string $subFolder = 'general'): string
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new RuntimeException('Invalid file upload parameters.');
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new RuntimeException('Uploaded image exceeds the maximum allowed file size.');
            case UPLOAD_ERR_NO_FILE:
                throw new RuntimeException('No file was uploaded.');
            default:
                throw new RuntimeException('File upload failed with error code ' . (int) $file['error']);
        }

        $config = app_config()['uploads'];
        $maxBytes = (int) ($config['max_bytes'] ?? 5242880);
        if ((int) $file['size'] <= 0 || (int) $file['size'] > $maxBytes) {
            $mb = round($maxBytes / 1048576, 1);
            throw new RuntimeException("Image size must be greater than 0 and up to {$mb}MB.");
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Invalid upload source.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = $config['allowed_mimes'] ?? [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!is_string($mime) || !array_key_exists($mime, $allowed)) {
            throw new RuntimeException('Only JPG, PNG, and WebP images are permitted.');
        }

        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            throw new RuntimeException('The uploaded file is not a valid image.');
        }

        $safeFolder = preg_replace('/[^a-z0-9_-]/i', '', $subFolder) ?: 'general';
        $targetDir = dirname(__DIR__, 2) . '/public/assets/uploads/' . $safeFolder;
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new RuntimeException('Unable to prepare upload destination directory.');
        }

        $ext = $allowed[$mime];
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $destPath = $targetDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            throw new RuntimeException('Failed to store uploaded image.');
        }

        @chmod($destPath, 0644);

        return 'assets/uploads/' . $safeFolder . '/' . $filename;
    }

    public static function deleteUploadedFile(?string $relativePath): void
    {
        if (!$relativePath || !str_starts_with($relativePath, 'assets/uploads/')) {
            return;
        }
        $uploadsRoot = realpath(dirname(__DIR__, 2) . '/public/assets/uploads');
        $fullPath = realpath(dirname(__DIR__, 2) . '/public/' . $relativePath);
        if ($uploadsRoot && $fullPath && str_starts_with($fullPath, $uploadsRoot) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
