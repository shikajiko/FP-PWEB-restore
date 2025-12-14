<?php
$assignment = $assignment ?? null;
if (!$assignment) {
    return;
}

$dueRaw = $assignment['dueDate'] ?? null;
$dateString = '-';
if ($dueRaw) {
    try {
        $date = new DateTime($dueRaw);
        $dateString = $date->format("Y-m-d H:i:s");
    } catch (Throwable $e) {
        $dateString = $dueRaw;
    }
}
?>

<div class="d-flex flex-column pe-5">
    <?php $targetPage = (!empty($isDosenTask) ? 'course-dosen' : 'course'); ?>
    <a href="?page=<?= $targetPage ?>&code=<?= urlencode($course['code'])?>#section<?=$section['id']?>" 
     class="my-0" style="cursor: pointer; font-weight: 700; color: #866fd8;">
        <?= htmlspecialchars($assignment['title'] ?? 'Task', ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($course['short'] ?? $course['code'], ENT_QUOTES, 'UTF-8')?> 
    </a>
    <p class="mb-1"style="color: grey"><?= htmlspecialchars($dateString, ENT_QUOTES, 'UTF-8') ?></p>
    <p><?= htmlspecialchars($assignment['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
</div>
