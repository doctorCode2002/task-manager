<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Handles file upload validation and safe storage for avatar and task images.
 * All validation happens before the file is moved; rejected files are never stored.
 */
final class Upload
{
    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
    ];

    private const ALLOWED_EXTS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    private const MAX_BYTES = 2 * 1024 * 1024; // 2 MB

    /**
     * Validate and store an uploaded file.
     *
     * @param array<string,mixed> $file   One entry from $_FILES (e.g. $_FILES['avatar'])
     * @param string              $dir    Absolute destination directory (must be writable)
     * @param string              $urlBase URL prefix returned with the filename (e.g. '/uploads/avatars/')
     * @return string                     Public URL path to the stored file
     * @throws \RuntimeException          On validation failure or storage error
     */
    public static function store(array $file, string $dir, string $urlBase): string
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException(self::uploadErrorMessage($file['error'] ?? UPLOAD_ERR_NO_FILE));
        }

        if ($file['size'] > self::MAX_BYTES) {
            throw new \RuntimeException('File exceeds the 2 MB size limit.');
        }

        // Validate MIME via finfo (not the browser-supplied content-type)
        $finfo    = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, self::ALLOWED_MIMES, true)) {
            throw new \RuntimeException('Only JPEG, PNG, GIF, and WebP images are allowed.');
        }

        // Validate extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTS, true)) {
            throw new \RuntimeException('File extension not permitted.');
        }

        // Generate a collision-resistant filename
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest     = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new \RuntimeException('Failed to store the uploaded file.');
        }

        return rtrim($urlBase, '/') . '/' . $filename;
    }

    /** Delete a stored file given its URL path, silently ignoring missing files. */
    public static function delete(string $urlPath, string $publicRoot): void
    {
        $abs = rtrim($publicRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR
             . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $urlPath), DIRECTORY_SEPARATOR);

        if (is_file($abs)) {
            @unlink($abs);
        }
    }

    private static function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The uploaded file is too large.',
            UPLOAD_ERR_PARTIAL                         => 'The file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE                         => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR                      => 'Missing temporary upload directory.',
            UPLOAD_ERR_CANT_WRITE                      => 'Failed to write file to disk.',
            default                                    => 'An unknown upload error occurred.',
        };
    }
}
