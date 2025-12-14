<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/course-helpers.php';

$user = currentUser();
if (!$user) {
    http_response_code(401);
    exit('Unauthorized');
}

$submissionId = (int)($_GET['id'] ?? 0);
$sectionId = (int)($_GET['section_id'] ?? 0);
$kind = $_GET['kind'] ?? 'material'; // material | assignment
$path = '';
$filename = '';

if ($submissionId > 0) {
    $submission = fetchSubmissionById($submissionId);
    if (!$submission) {
        http_response_code(404);
        exit('File not found');
    }
    $path = $submission['file_path'] ?? '';
    $filename = basename($path ?: '');

    // Access control: owner or dosen allowed
    $isOwner = isset($user['email']) && $user['email'] === ($submission['user_email'] ?? '');
    $isDosen = ($user['role'] ?? '') === 'dosen';
    if (!$isOwner && !$isDosen) {
        http_response_code(403);
        exit('Forbidden');
    }
} elseif ($sectionId > 0) {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT * FROM sections WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $sectionId]);
    $section = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$section) {
        http_response_code(404);
        exit('File not found');
    }
    if ($kind === 'assignment') {
        $path = $section['assignment_file_path'] ?? '';
        $filename = $section['assignment_file_name'] ?? basename($path ?: '');
    } else {
        $path = $section['materials_path'] ?? '';
        $filename = $section['materials_name'] ?? basename($path ?: '');
    }
    if (!$path || str_starts_with($path, '[')) {
        http_response_code(404);
        exit('File not found');
    }
    // Basic access control: only logged-in users
} else {
    http_response_code(400);
    exit('Missing identifier');
}

if (!$path || str_starts_with($path, '[')) {
    http_response_code(404);
    exit('File not found');
}

// Resolve path
if ($path[0] === '/') {
    $fullPath = realpath(__DIR__ . '/..' . $path);
    if (!$fullPath && is_file($path)) {
        $fullPath = $path; // absolute given
    }
} else {
    $fullPath = realpath(__DIR__ . '/../' . ltrim($path, '/'));
}
if (!$fullPath || !is_file($fullPath)) {
    http_response_code(404);
    exit('File not found');
}

$filename = $filename ?: basename($fullPath);
header('Content-Type: application/octet-stream');
header('Content-Length: ' . filesize($fullPath));
header('Content-Disposition: inline; filename="' . $filename . '"');
readfile($fullPath);
exit;
