<?php
include "data/greetings.php";
require_once __DIR__ . '/../includes/auth.php';

$message = $greet['morning'];
$user = currentUser();
$displayName = $user['username'] ?? 'Guest';

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/course-helpers.php';
require_once __DIR__ . '/../data/course-data.php';

$user = currentUser();
$taskCount = 0;

if ($user) {
    $filteredCourses = filterCoursesForUser($courses);

    if (($user['role'] ?? '') === 'mahasiswa') {
        foreach ($filteredCourses as $course) {
            foreach ($course['sections'] as $section) {
                if (empty($section['assignment'])) continue;

                $subs = loadSubmissions($course['code'], $section['id']);
                $hasMine = false;

                foreach ($subs as $s) {
                    if (($s['user_email'] ?? '') === ($user['email'] ?? '')) {
                        $hasMine = true;
                        break;
                    }
                }

                if (!$hasMine) {
                    $taskCount++;
                }
            }
        }
    }

    if (($user['role'] ?? '') === 'dosen') {
        foreach ($filteredCourses as $course) {
            foreach ($course['sections'] as $section) {
                if (empty($section['assignment'])) continue;

                $subs = loadSubmissions($course['code'], $section['id']);
                foreach ($subs as $s) {
                    if ($s['score'] === null) {
                        $taskCount++;
                        break;
                    }
                }
            }
        }
    }
}


?>

<div class="w-100 header py-4 mt-4 px-5 d-flex flex-row justify-content-between">
    <h1 class="col-10 <?=$currentPage === 'dashboard'? 'd-block' : 'd-none'?>">Welcome, <?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h1>
    <div class="col-10 <?=$currentPage === 'dashboard'? 'd-none' : 'd-block'?>">
        <h4><?=$message?></h4>
        <h1><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <div class="btn-box d-flex flex-row justify-content-center align-items-center ps-5">
        <div class="btn-bg position-relative">
            <img src="img/icon/bell-icon.svg" alt="">
            <?php if ($taskCount > 0): ?>
                <span class="notif-badge"><?= $taskCount ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>
