<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/dosen-accounts.php';
require_once __DIR__ . '/course-helpers.php';

function startSessionOnce(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function setUserSession(array $data): void
{
    startSessionOnce();
    $_SESSION['user'] = $data;
    // reset cached courses on login
    unset($_SESSION['course_cache']);
}

function currentUser(): ?array
{
    startSessionOnce();
    return $_SESSION['user'] ?? null;
}

function cacheKeyForUser(?array $user): string
{
    if (!$user) {
        return 'guest';
    }
    $email = $user['email'] ?? '';
    $role = $user['role'] ?? 'guest';
    return $role . '|' . $email;
}

function filterCoursesForUser(array $courses): array
{
    startSessionOnce();
    $user = currentUser();
    $cacheKey = cacheKeyForUser($user);

    if (isset($_SESSION['course_cache'][$cacheKey])) {
        return $_SESSION['course_cache'][$cacheKey];
    }

    if (!$user) {
        $_SESSION['course_cache'][$cacheKey] = [];
        return [];
    }

    $role = $user['role'] ?? 'guest';

    if ($role === 'dosen') {
        $allowedCodes = $user['matkul_codes'] ?? [];
        if (!$allowedCodes && !empty($user['email'])) {
            $dosenAccounts = getDosenAccounts();
            if (isset($dosenAccounts[$user['email']]['matkul_codes'])) {
                $allowedCodes = $dosenAccounts[$user['email']]['matkul_codes'];
            }
        }
        $filtered = [];
        foreach ($courses as $course) {
            $course = mergeCourseWithCreated($course);
            if ($allowedCodes && in_array($course['code'], $allowedCodes, true)) {
                $filtered[] = $course;
                break; // hanya 1 course
            }
        }
        $_SESSION['course_cache'][$cacheKey] = $filtered;
        return $filtered;
    }

    // mahasiswa / default: limit to 5
    $merged = [];
    foreach ($courses as $course) {
        $merged[] = mergeCourseWithCreated($course);
    }
    $filtered = array_slice($merged, 0, 5);
    $_SESSION['course_cache'][$cacheKey] = $filtered;
    return $filtered;
}

function canAccessCourse(?array $course): bool
{
    $user = currentUser();
    if (!$user || !$course) {
        return false;
    }
    $role = $user['role'] ?? 'guest';
    if ($role === 'dosen') {
        $allowed = $user['matkul_codes'] ?? [];
        if (!$allowed && !empty($user['email'])) {
            $dosenAccounts = getDosenAccounts();
            if (isset($dosenAccounts[$user['email']]['matkul_codes'])) {
                $allowed = $dosenAccounts[$user['email']]['matkul_codes'];
            }
        }
        if (!$allowed) {
            return false;
        }
        return in_array($course['code'] ?? null, $allowed, true);
    }
    return true; // mahasiswa/admin
}

function logoutUser(): void
{
    startSessionOnce();
    unset($_SESSION['user'], $_SESSION['course_cache']);
}
