<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/course-helpers.php';
include "data/course-data.php";

$user = currentUser();
$filteredCourses = filterCoursesForUser($courses);

// Guest: show landing page content
if (!$user) {
    include __DIR__ . "/landing.php";
    return;
}
?>

    <div class="d-flex flex-row gap-5 w-100 vh-100"> 
        <div class="d-flex flex-column gap-5" style="flex: 2 1 0;">
            <div class="mt-5">
                <?php include "components/carousel.php"; ?>
            </div>
            <div class="courses-container d-flex flex-column px-4 pt-3 gap-3 pb-4 mb-2">
                <div class="d-flex flex-row justify-content-between align-items-center">
                    <h2>My Courses</h2>
                    <a href="?page=courses">view all</a>
                </div>

                <div class="courses-grid">
                    <?php 
                        foreach ($filteredCourses as $course) { 
                            include "components/course-card.php";
                        }
                    ?>
                </div>
            </div>
        </div>

        <div class="d-flex flex-column home-right-panel py-3 mt-5" style="flex: 1 1 0;">
            <div class="task-container d-flex flex-column px-4 py-2 gap-3 overflow-auto">
                <?php $isDosen = ($user['role'] ?? '') === 'dosen'; ?>
                <h5 style="font-weight: 600"><?= $isDosen ? 'Upcoming Graded' : 'Upcoming Tasks' ?></h5>
                <?php 
                    if (($user['role'] ?? '') === 'mahasiswa') {
                        foreach ($filteredCourses as $course) {
                            foreach($course['sections'] as $section){
                                if (!isset($section['assignment']) || $section['assignment'] === null) {
                                    continue;
                                }
                                $subs = loadSubmissions($course['code'], $section['id']);
                                $hasMine = false;
                                foreach ($subs as $s) {
                                    if (($user['email'] ?? '') === ($s['user_email'] ?? '')) {
                                        $hasMine = true;
                                        break;
                                    }
                                }
                                if ($hasMine) {
                                    continue; // already attempted, skip upcoming
                                }
                                $assignment = $section['assignment'];
                                $isDosenTask = false;
                                include "components/task-card.php";
                            }
                        } 
                    } elseif (($user['role'] ?? '') === 'dosen') {
                        foreach ($filteredCourses as $course) {
                            foreach ($course['sections'] as $section) {
                                if (!isset($section['assignment']) || $section['assignment'] === null) {
                                    continue;
                                }
                                $subs = loadSubmissions($course['code'], $section['id']);
                                $hasUngraded = false;
                                foreach ($subs as $s) {
                                    if ($s['score'] === null) {
                                        $hasUngraded = true;
                                        break;
                                    }
                                }
                                if (!$hasUngraded) {
                                    continue; // nothing to grade
                                }
                                $assignment = $section['assignment'];
                                $isDosenTask = true;
                                include "components/task-card.php";
                            }
                        }
                    }
                ?>
            </div>
        </div>
    </div>                 
