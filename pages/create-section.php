<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/course-helpers.php';
require_once __DIR__ . '/../includes/section-upload.php';
include "data/course-data.php"; 

$courseCode = $_POST['course_code'] ?? ($_GET['code'] ?? null);
$sectionId = $_GET['section'] ?? null;

$course = null;
$section = null;
$dbSection = null;

foreach ($courses as $c) {
    if ($c['code'] === $courseCode) {
        $course = mergeCourseWithCreated($c);
        break;
    }
}

$user = currentUser();
if (!$user || ($user['role'] ?? '') !== 'dosen' || !canAccessCourse($course)) {
    echo '<div class="alert alert-danger mt-4">Akses tidak diizinkan.</div>';
    return;
}

if ($course && $sectionId !== null) {
    $dbSection = fetchSection($courseCode, $sectionId);
    if ($dbSection) {
        $section = $dbSection;
    } else {
        foreach ($course['sections'] as $s) {
            if ((string)$s['id'] === (string)$sectionId) {
                $section = $s;
                break;
            }
        }
    }
}

// Delete assignment
if (($_GET['action'] ?? '') === 'delete-assignment' && $sectionId !== null && $dbSection) {
    $mat = null;
    if (!empty($dbSection['materials'][0])) {
        $mat = [
            'name' => $dbSection['materials'][0]['title'] ?? null,
            'path' => $dbSection['materials'][0]['url'] ?? null,
        ];
    }
    updateSection((int)$sectionId, $courseCode, $dbSection['description'], null, $mat);
    $basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '/', 3);
    $basePath = ($basePath === '/' || $basePath === '\\') ? '' : rtrim($basePath, '/');
    header('Location: ' . $basePath . '/index.php?page=course-dosen&code=' . urlencode($courseCode));
    exit;
}

// Handle submit (create or update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $desc = trim($_POST['sectionDescription'] ?? '');
    $assignmentTitle = trim($_POST['assignmentTitle'] ?? '');
    $assignmentInstructions = trim($_POST['assignmentInstructions'] ?? '');
    $dueDate = $_POST['assignmentDueDate'] ?? '';
    $dueTime = $_POST['assignmentDueTime'] ?? '';
    $existingMaterialsPath = $section['materials'][0]['url'] ?? null;
    $existingMaterialsName = $section['materials'][0]['title'] ?? null;
    $existingAssignmentFilePath = $section['assignment']['file_path'] ?? null;
    $existingAssignmentFileName = $section['assignment']['file_name'] ?? null;

    $newSection = [
        'id' => $sectionId ?: nextSectionId($course),
        'description' => $desc,
        'materials' => [],
        'assignment' => null,
    ];

    // Handle materials upload
    $materialsInfo = null;
    if (!empty($_FILES['materialsFile'])) {
        $stored = storeSectionUpload($_FILES['materialsFile']);
        if ($stored) {
            $existingMaterialsPath = $stored['path'];
            $existingMaterialsName = $stored['name'];
        }
    }
    if ($existingMaterialsPath) {
        $materialsInfo = [
            'name' => $existingMaterialsName ?: basename($existingMaterialsPath),
            'path' => $existingMaterialsPath,
        ];
        $newSection['materials'][] = [
            'title' => $materialsInfo['name'],
            'url' => $materialsInfo['path'],
        ];
    }

    if ($assignmentTitle !== '' || $assignmentInstructions !== '' || ($dueDate && $dueTime) || $existingAssignmentFilePath) {
        $dueIso = ($dueDate && $dueTime) ? date('Y-m-d H:i:s', strtotime($dueDate . ' ' . $dueTime)) : null;
        // handle assignment file
        if (!empty($_FILES['assignmentFile'])) {
            $stored = storeSectionUpload($_FILES['assignmentFile']);
            if ($stored) {
                $existingAssignmentFilePath = $stored['path'];
                $existingAssignmentFileName = $stored['name'];
            }
        }
        $newSection['assignment'] = [
            'id' => 'ASG' . str_pad($newSection['id'], 2, '0', STR_PAD_LEFT),
            'title' => $assignmentTitle ?: 'Assignment ' . $newSection['id'],
            'description' => $assignmentInstructions ?: '',
            'dueDate' => $dueIso,
            'file_path' => $existingAssignmentFilePath,
            'file_name' => $existingAssignmentFileName,
            'status' => 'not_submitted',
            'submittedFile' => null,
            'grade' => null,
        ];
    }

    if ($sectionId) {
        updateSection((int)$sectionId, $courseCode, $desc, $newSection['assignment'], $materialsInfo);
    } else {
        saveSection($courseCode, $desc, $newSection['assignment'], $materialsInfo);
    }

    $basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '/', 3);
    $basePath = ($basePath === '/' || $basePath === '\\') ? '' : rtrim($basePath, '/');
    $targetPage = 'course-dosen';
    $redirectUrl = $basePath . '/index.php?page=' . $targetPage . '&code=' . urlencode($courseCode);
    $successMessage = 'Section berhasil dibuat. Mengarahkan kembali...';
}

if ($course && $sectionId !== null) {
    foreach ($course['sections'] as $s) {
        if ($s['id'] === $sectionId) {
            $section = $s;
            break;
        }
    }
}

$isEdit = $section !== null;
$hasAssignment = $isEdit && !empty($section['assignment']);
$asg = $hasAssignment ? $section['assignment'] : null;

$existingDate = '';
$existingTime = '';

if (!empty($section['assignment']['dueDate'])) {
    $ts = strtotime($section['assignment']['dueDate']); 

    if ($ts !== false) {
        $existingDate = date('Y-m-d', $ts);
        $existingTime = date('H:i', $ts);
    }
}
?>

<div class="d-flex flex-column white-box p-5 mt-4">
    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
        <script>
            window.location.href = <?= json_encode($redirectUrl) ?>;
        </script>
    <?php endif; ?>
    <div class="d-flex justify-content-start">
        <h3 class="mt-3"><?= $isEdit ? "Edit Section" : "New Section" ?></h3>
    </div>
    <form id="createSectionForm" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="course_code" value="<?= htmlspecialchars($courseCode ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($sectionId): ?>
            <input type="hidden" name="section_id" value="<?= htmlspecialchars($sectionId, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <div class="mt-3">
            <textarea
                id="sectionDescription"
                placeholder="Add description..."
                name="sectionDescription"
                class="form-control"
                rows="4"
                style="box-shadow:none !important; outline:none !important;"
            >
            <?= $isEdit ? htmlspecialchars($section['description']) : "" ?>
            </textarea>
        </div>
        <div class="mt-2">
            <p class="py-0 mb-1 mt-3 ">
                Add Attachment
            </p>
            <input
                type="file"
                name="materialsFile"
                class="form-control mb-3"
                style="box-shadow:none !important; outline:none !important;"
                placeholder="Add attachment"
            />
            <small class="text-muted">Pilih file lalu klik “Save Changes” untuk mengunggah.</small>
            <?php if ($isEdit && !empty($section['materials'])): ?>
                <p>Attachment: <a href=<?= $section['materials'][0]['url'] ?>> <?=$section['materials'][0]['title']?></a></p>
            <?php endif; ?>
        </div>
        <div class="mt-4">
            <button type="button" id="toggleAssignmentBtn" class="attach-file-btn py-2 px-3">
                <?= $hasAssignment ? "Edit Assignment" : "Add Assignment" ?>
            </button>
            <div id="assignmentFields" class="mt-3 <?= $hasAssignment ? '' : 'd-none' ?>">
                <input
                    type="text"
                    name="assignmentTitle"
                    class="form-control mb-3"
                    placeholder="Assignment title"
                    value="<?= $hasAssignment ? htmlspecialchars($asg['title']) : '' ?>"
                    style="box-shadow:none !important; outline:none !important;"
                />

                <textarea
                    name="assignmentInstructions"
                    class="form-control mb-3"
                    rows="3"
                    placeholder="Assignment instructions..."
                    style="box-shadow:none !important; outline:none !important;"
                >
                <?= $hasAssignment ? htmlspecialchars($asg['description']) : '' ?></textarea>
                </textarea>

                <input
                    type="file"
                    name="assignmentFile"
                    class="form-control mb-3"
                    style="box-shadow:none !important; outline:none !important;"
                />
                <small class="text-muted d-block mb-2">Pilih file lalu klik “Save Changes” untuk mengunggah.</small>

                <div class="row">
                    <div class="col-md-6">
                        <label for="assignmentDueDate">Due Date</label>
                        <input
                            type="date"
                            id="assignmentDueDate"
                            name="assignmentDueDate"
                            class="form-control"
                            value="<?= $isEdit && $hasAssignment ? $existingDate : '' ?>"
                        >
                    </div>
                    <div class="col-md-6">
                        <label for="assignmentDueTime">Due Time</label>
                        <input
                            type="time"
                            id="assignmentDueTime"
                            name="assignmentDueTime"
                            class="form-control"
                            step="60"
                            value="<?= $isEdit && $hasAssignment ? $existingTime : '' ?>"
                        >
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex flex-row justify-content-end mt-4 gap-3">
            <button type="button" onclick="history.back()" class="py-2 px-3"
                style="
                    background-color:#dc3545; 
                    color:white; 
                    border:none; 
                    border-radius:5px;
                    transition:background-color .2s ease;
                "
                onmouseover="this.style.backgroundColor='#b02a37'"
                onmouseout="this.style.backgroundColor='#dc3545'"
            >
                Cancel
            </button>
            <button type="submit" class="p-1 px-3"
                style="
                    background-color:#866fd8;; 
                    color:white; 
                    border:none; 
                    border-radius:5px;
                    transition:background-color .2s ease;
                "
                onmouseover="this.style.backgroundColor='#ada3d1ff;'"
                onmouseout="this.style.backgroundColor='#b5a8e2ff;'"
            ">
                <?= $isEdit ? "Save Changes" : "Create New Section" ?>
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('toggleAssignmentBtn').addEventListener('click', () => {
    const box = document.getElementById('assignmentFields');
    box.classList.toggle('d-none');
    const disabled = box.classList.contains('d-none');
    document.getElementById('assignmentDueDate').disabled = disabled;
    document.getElementById('assignmentDueTime').disabled = disabled;
});

// Initialize disabled state on load
(function() {
    const box = document.getElementById('assignmentFields');
    const disabled = box.classList.contains('d-none');
    document.getElementById('assignmentDueDate').disabled = disabled;
    document.getElementById('assignmentDueTime').disabled = disabled;
})();
</script>
