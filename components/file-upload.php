<?php
$courseParam = $_GET['course'] ?? '';
$sectionParam = $_GET['section'] ?? '';
?>
<form class="modal-content position-relative p-4" method="POST" action="includes/upload-submission.php" enctype="multipart/form-data">
    <button type="button" id="closeModalBtn" class="btn-close position-absolute top-0 end-0 m-2" aria-label="Close"></button>
    <h3 class="mt-3">Upload a file</h3>
    <input type="hidden" name="course_code" id="modalCourseCode" value="<?= htmlspecialchars($courseParam, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="section_id" id="modalSectionId" value="<?= htmlspecialchars($sectionParam, ENT_QUOTES, 'UTF-8') ?>">
    <div class="mt-3">
        <input id="uploadFileInput" class="form-control" type="file" name="file">
    </div>
    <div class="d-flex justify-content-end mt-3 gap-2">
        <button id="uploadBtn" class="file-submit-btn p-1 px-3" type="submit">
            Upload
        </button>
    </div>
</form>
