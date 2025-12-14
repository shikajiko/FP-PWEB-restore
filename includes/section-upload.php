<?php
/**
 * Store an uploaded file (single) into data/uploads and return an associative array with path/name.
 */
function storeSectionUpload(array $file): ?array
{
    if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $docRoot = realpath(__DIR__ . '/..');
    $preferred = $docRoot ? $docRoot . '/data/uploads' : (__DIR__ . '/../data/uploads');
    $fallback = sys_get_temp_dir() . '/fp-pweb-uploads';
    $dirs = [$preferred, $fallback];
    $uploadDir = null;
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        if (is_dir($dir) && is_writable($dir)) {
            $uploadDir = $dir;
            break;
        }
    }
    if (!$uploadDir) {
        return null;
    }

    $safeName = basename($file['name']);
    $target = rtrim($uploadDir, '/') . '/' . time() . '-' . $safeName;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }

    $relative = str_starts_with($target, $preferred)
        ? ('/data/uploads/' . basename($target))
        : $target; // absolute fallback
    return [
        'path' => $relative,
        'name' => $safeName,
    ];
}
