<?php
require_once __DIR__ . '/../includes/auth.php';
$user = currentUser();
$targetPage = ($user && ($user['role'] ?? '') === 'dosen') ? 'course-dosen' : 'course';
?>
<a class="course-card text-decoration-none" href="?page=<?= $targetPage ?>&code=<?= urlencode($course['code']) ?>" style="color: inherit;">
  <div class="image-wrap">
      <img src="img/course-bg-1.jpg" alt="">
  </div>
  <div class="course-title py-3">
      <p class="m-0 p-0">Semester Gasal 2025/2026</p>
      <h5 class="m-0 p-0"><?= htmlspecialchars($course['name'], ENT_QUOTES, 'UTF-8') ?></h5>
  </div>
</a>
