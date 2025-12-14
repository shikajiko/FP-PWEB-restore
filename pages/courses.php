<?php
require_once __DIR__ . '/../includes/auth.php';
include "data/course-data.php";

$user = currentUser();
if (!$user) {
    echo '<div class="alert alert-warning mt-4">Silakan login untuk melihat daftar mata kuliah.</div>';
    return;
}

$role = $user['role'] ?? 'mahasiswa';
$coursesFiltered = $courses;
if ($role === 'dosen') {
    $coursesFiltered = array_values(array_filter($courses, fn($c) => canAccessCourse($c)));
}
$coursesFiltered = array_map(fn($c) => mergeCourseWithCreated($c), $coursesFiltered);

// Tentukan next_course dari list yang difilter
if (!empty($coursesFiltered)) {
    $next_course = $coursesFiltered[0];
}
?>

<div class="d-flex flex-column h-100 gap-4">
    <div class="d-flex flex-row gap-3 mt-4 justify-content-between">
        <div class="course-box p-4 " style="flex: 1 1 0;">
            <p class="my-0 pb-2" style="color: grey;">Hari ini: Minggu, 30 September 2025</p>
            <h5>Pekan Perkuliahan ke-<?=$current_week?></h5>
        </div>
        <div class="course-box p-4 " style="flex: 1 1 0;">
            <p class="my-0 pb-2" style="color: grey;">Kuliah yang akan datang</p>
            <h5><?=$next_course['code'] . ' - ' . $next_course['name']?></h5>
        </div>
    </div>
    <div class="course-box p-4" style="text-align: center;">
        <h3> Daftar Kuliah Anda Semester Gasal 2025/2026</h3>
    </div>
    <div class="d-flex flex-column course-box gap-0">
        <?php
        if (empty($coursesFiltered)) {
            echo '<div class="p-4 text-center text-muted">Tidak ada mata kuliah yang dapat diakses.</div>';
        } else {
            foreach ($coursesFiltered as $c) {
                include "components/course-list.php";
            }
        }
        ?>
    </div>
</div>
