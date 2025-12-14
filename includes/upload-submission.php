<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/course-helpers.php';

$user = currentUser();
if (!$user) {
    http_response_code(401);
    echo "Unauthorized";
    exit;
}

$courseCode = $_POST['course_code'] ?? ($_GET['course_code'] ?? '');
$sectionId = $_POST['section_id'] ?? ($_GET['section_id'] ?? '');

// Fallback: parse from Referer query if missing
if ((!$courseCode || !$sectionId) && !empty($_SERVER['HTTP_REFERER'])) {
    $ref = parse_url($_SERVER['HTTP_REFERER']);
    if (!empty($ref['query'])) {
        parse_str($ref['query'], $q);
        if (!$courseCode && !empty($q['code'])) {
            $courseCode = $q['code'];
        }
        if (!$sectionId && !empty($q['section'])) {
            $sectionId = $q['section'];
        }
    }
}

if (!$courseCode || !$sectionId) {
    http_response_code(400);
    echo "Missing course or section";
    exit;
}

$filePath = null;
$fileError = $_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE;
if ($fileError === UPLOAD_ERR_OK && !empty($_FILES['file']['tmp_name'])) {
    $docRoot = realpath(__DIR__ . '/..');
    $preferredDir = $docRoot ? $docRoot . '/data/uploads' : (__DIR__ . '/../data/uploads');
    $fallbackDir = sys_get_temp_dir() . '/fp-pweb-uploads';

    foreach ([$preferredDir, $fallbackDir] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        if (is_dir($dir) && is_writable($dir)) {
            $uploadDir = $dir;
            break;
        }
    }

    if (empty($uploadDir)) {
        $filePath = '[upload_permission_error]';
    } else {
        $safeName = basename($_FILES['file']['name']);
        $target = rtrim($uploadDir, '/') . '/' . time() . '-' . $safeName;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            $filePath = $target; // store absolute path; served via download.php
        } else {
            $filePath = '[upload_move_failed] ' . $safeName;
        }
    }
} elseif ($fileError !== UPLOAD_ERR_NO_FILE) {
    $filePath = '[upload_error_' . $fileError . ']';
}

$pdo = getDb();
saveOrUpdateSubmission($courseCode, $sectionId, $user['email'] ?? 'unknown', $filePath);

$basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '/', 3);
$basePath = ($basePath === '/' || $basePath === '\\') ? '' : rtrim($basePath, '/');
header('Location: ' . $basePath . '/index.php?page=course&code=' . urlencode($courseCode) . '#section' . urlencode($sectionId));
exit;
