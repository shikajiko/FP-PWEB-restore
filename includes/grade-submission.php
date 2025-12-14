<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/course-helpers.php';

$user = currentUser();
if (!$user || ($user['role'] ?? '') !== 'dosen') {
    http_response_code(401);
    echo "Unauthorized";
    exit;
}

$id = (int)($_POST['submission_id'] ?? 0);
$score = (int)($_POST['score'] ?? -1);
$courseCode = $_POST['course_code'] ?? '';

if ($id <= 0 || $score < 0 || $score > 100 || !$courseCode) {
    http_response_code(400);
    echo "Invalid payload";
    exit;
}

updateSubmissionScore($id, $score);

$basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '/', 3);
$basePath = ($basePath === '/' || $basePath === '\\') ? '' : rtrim($basePath, '/');
header('Location: ' . $basePath . '/index.php?page=course-dosen&code=' . urlencode($courseCode) . '#section' . urlencode($_POST['section_id'] ?? ''));
exit;
