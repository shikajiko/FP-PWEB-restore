<?php
function isActive($current, ...$names) {
    return in_array($current, $names, true)
        ? 'sidebar-active'
        : ' ';
}

function isHidden($current, ...$names) {
    return in_array($current, $names, true)
        ? 'd-block'
        : 'd-none';
}

$code = $_GET['code'] ?? null;
$course = null;
if ($code) {
    include "data/course-data.php";
    foreach ($courses as $c) {
        if ($c['code'] === $code) {
            $course = $c;
            break;
        }
    }
}
?>

<div class="sidebar pt-3 h-100 position-relative">
    <div class="d-flex flex-column h-100">
        <div class="sidebar-logo mb-5 d-flex flex-row justify-content-center align-items-center">
            <img src="img/logo.png" alt="">
        </div>

        <div class="sidebar-section flex-grow-1 overflow-auto">
            <div class="<?= isActive($currentPage, 'course', 'course-dosen') ?> <?= isHidden($currentPage, 'course', 'participants', 'course-dosen') ?> ps-4 pe-3 sidebar-item gap-3 py-3 d-flex flex-row align-items-center">
                <?php echo file_get_contents("img/icon/courses-icon.svg"); ?>
                <a href="?page=course&code=<?= $course ? urlencode($course['code']) : '' ?>"><?= $course['short'] ?? 'Course' ?></a>
            </div>

            <div class="<?= isActive('participants', $currentPage) ?> <?= isHidden($currentPage, 'course', 'participants', 'course-dosen') ?> ps-4 pe-3 sidebar-item gap-3 py-3 d-flex flex-row align-items-center">
                <?php echo file_get_contents("img/icon/participants.svg"); ?>
                <a href="<?= $course ? '?page=participants&code=' . urlencode($course['code']) : '#' ?>">Participants</a>
            </div>

            <div class="<?= isHidden('course', $currentPage) ?>">
                <?php if ($course): ?>
                    <?php foreach ($course['sections'] as $section): ?>
                        <div class="sidebar-link ps-4 pe-3 sidebar-item gap-3 py-3 d-flex flex-row align-items-center">
                            <?php echo file_get_contents("img/icon/folder-icon.svg"); ?>
                            <a href="#section<?= $section['id'] ?>" onclick="toggle(event)">Section <?= $section['id'] ?></a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="<?= isActive('dashboard', $currentPage) ?> ps-4 pe-3 sidebar-item gap-3 py-3 d-flex flex-row align-items-center">
                <?php echo file_get_contents("img/icon/dashboard-icon.svg"); ?>
                <a href="?page=dashboard">Dashboard</a>
            </div>

            <div class="<?= isActive('courses', $currentPage) ?> ps-4 pe-3 sidebar-item gap-3 py-3 d-flex flex-row align-items-center">
                <?php echo file_get_contents("img/icon/courses-icon.svg"); ?>
                <a href="?page=courses">Courses</a>
            </div>
        </div>

        <?php
        require_once __DIR__ . '/../includes/auth.php';
        $cu = currentUser();
        $firstName = '';
        if (!empty($cu['username'])) {
            $parts = preg_split('/\\s+/', trim($cu['username']));
            $firstName = $parts[0] ?? '';
        }
        ?>

        <div id="userMenuBtn" class="ps-5 pe-3 sidebar-account py-3 d-flex flex-row align-items-center" style="cursor:pointer;">
            <img src="img/profile-picture.png" class="rounded-circle" alt="profile-picture">
            <h5 class="ps-3 m-0"><?= htmlspecialchars($firstName ?: 'User', ENT_QUOTES, 'UTF-8') ?></h5>
        </div>

        <div id="logoutModal" class="position-absolute d-none" style="bottom:80px; left:20px; z-index:999;">
            <div class="d-flex" style="background-color: white; border-radius: 10px">
                <form method="post" action="logout.php">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggle(event) {
    const link = event.currentTarget;
    const href = link.getAttribute('href');
    if (!href || !href.startsWith('#')) return;
    const target = document.querySelector(href);
    if (!target) return;
    let bs = bootstrap.Collapse.getInstance(target);
    if (!bs) bs = new bootstrap.Collapse(target, { toggle: false });
    bs.toggle();
}

const userBtn = document.getElementById('userMenuBtn');
const modal = document.getElementById('logoutModal');

userBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    modal.classList.toggle('d-none');
});

document.addEventListener('click', () => {
    modal.classList.add('d-none');
});
</script>
