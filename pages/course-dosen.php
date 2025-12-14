<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/course-helpers.php';
$code = $_GET['code'] ?? null;

include "data/course-data.php"; 
$course = null;
foreach ($courses as $c) {
    if ($c['code'] === $code) {
        $course = mergeCourseWithCreated($c);
        break;
    }
}

$user = currentUser();
$allowedCodes = $user['matkul_codes'] ?? [];
if (!$allowedCodes && !empty($user['email'])) {
    $dosenAccounts = getDosenAccounts();
    if (isset($dosenAccounts[$user['email']]['matkul_codes'])) {
        $allowedCodes = $dosenAccounts[$user['email']]['matkul_codes'];
    }
}
if (!$user || ($user['role'] ?? '') !== 'dosen' || !$allowedCodes || !in_array($course['code'], $allowedCodes, true)) {
    echo '<div class="alert alert-danger mt-4">Akses tidak diizinkan.</div>';
    return;
}
?>

<div class="d-flex flex-column">
    <div class="d-flex flex-column white-box mt-4 py-3 gap-0">
        <div class="d-flex flex-column gap-0 pt-3 px-4 mb-0">
            <div class="d-flex flex-row gap-2 mb-0">
                <p class="mb-1"><?=$course['code']?></p>
                <p class="mb-0" style="color: #866fd8;"><?=$course['name']?></p>
            </div>
            <div class="row py-2 w-75">
                <div class="d-flex flex-row gap-2 col-2">
                    <img src="img/icon/calendar-icon.svg" alt="">
                    <p class="p-0 m-0"><?= $course['day'] ?></p>
                </div>
                <div class="d-flex flex-row gap-2 col-2">
                    <img src="img/icon/time-icon.svg" alt="">
                    <p class="p-0 m-0"><?= $course['time'] ?></p>
                </div>
                <div class="d-flex flex-row gap-2 ms-4 col-2">
                    <img src="img/icon/building-icon.svg" alt="">
                    <p class="p-0 m-0"><?= $course['room'] ?></p>
                </div>
            </div>
        </div>      
    </div>

    <div class="accordion pb-3 mb-3 mt-4" id="myAccordion">
        <?php 
        $idx = 0;
        foreach ($course['sections'] as $section): 
            $displayId = ++$idx;
            include "components/section-dosen.php";
        endforeach; ?>
    </div>

    <div class="d-flex justify-content-center">
        <a href="?page=create-section&code=<?= urlencode($course['code']) ?>" id="openModalBtn" class="d-flex flex-row w-full px-4 align-items-center gap-2 py-2 task-submit-btn create-section-btn">
            <img src="img/icon/plus-icon.svg" alt="">
            <p class="m-0 p-0">Create New Section</p>
        </a>
    </div>
</div>

<script src="script/section-create-modal.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const hash = window.location.hash;
    if (!hash) return;
    const target = document.querySelector(hash);
    if (!target) return;
    let bs = bootstrap.Collapse.getInstance(target);
    if (!bs) {
        bs = new bootstrap.Collapse(target, { toggle: false });
    }
    bs.show();
});
</script>
