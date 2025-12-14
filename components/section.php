<div class="accordion-item mt-4 py-3">
    <h2 class="accordion-header" id="heading<?= $section['id'] ?>">
        <button class="accordion-button collapsed" type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#section<?= $section['id'] ?>" 
                aria-expanded="false" 
                aria-controls="section<?= $section['id'] ?>"
                 style="font-size: 1.5rem; font-weight: 600;"
                 >
                
            Section <?= isset($displayId) ? $displayId : $section['id'] ?>
        </button>
    </h2>
    <div id="section<?= $section['id']?>" class="accordion-collapse collapse" 
         aria-labelledby="heading<?= $section['id']?>" 
         data-bs-parent="#myAccordion">
        <div class="accordion-body file-upload-container d-flex flex-column gap-3">
            <div class="py-2">
                <p style="font-size: 1.2rem;"><?= $section['description'] ?></p>
                <?php if (!empty($section['materials'])): ?>
                    <div class="mt-2">
                        <strong>Materials:</strong>
                        <ul class="mt-1 mb-0">
                            <?php foreach ($section['materials'] as $mat): ?>
                                <?php
                                    $matUrl = $mat['url'] ?? '';
                                    $isHttp = preg_match('#^https?://#i', $matUrl);
                                    $downloadUrl = $isHttp ? $matUrl : "includes/download.php?section_id=" . (int)$section['id'] . "&kind=material";
                                ?>
                                <li>
                                    <a href="<?= htmlspecialchars($downloadUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank">
                                        <?= htmlspecialchars($mat['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
<?php if (isset($section['assignment']) && $section['assignment'] != null): ?>
    <?php
        require_once __DIR__ . '/../includes/auth.php';
        $subs = loadSubmissions($course['code'], $section['id']);
        $current = currentUser();
        $mySub = null;
        foreach ($subs as $s) {
            if (($current['email'] ?? '') === ($s['user_email'] ?? '')) {
                $mySub = $s;
                break;
            }
        }
        $dueRaw = $section['assignment']['dueDate'] ?? null;
        $dueDisplay = '-';
        $timeRemaining = '-';
                    if ($dueRaw) {
                        $dueDt = new DateTime($dueRaw);
                        $dueDisplay = $dueDt->format('l, j F Y, H:i');
                        $nowDt = new DateTime();
                        if ($dueDt > $nowDt) {
                            $diff = $nowDt->diff($dueDt);
                            $timeRemaining = sprintf('%d days %d hours', $diff->d + ($diff->m * 30) + ($diff->y * 365), $diff->h);
                        } else {
                            $timeRemaining = 'Expired';
                        }
                    }
                ?>
                <div class="border-top d-flex flex-column pt-4 gap-3">
                    <div class="d-flex flex-row gap-2">
                        <h4>Assignment</h4>
                        <h4> - </h4>
                        <h4><?=$section['assignment']['title']?></h4>
                    </div>
                    <p style="font-size: 1.2rem;"><?= $section['assignment']['description']?></p>
                    <?php if (!empty($section['assignment']['file_path'])): ?>
                        <?php
                            $aPath = $section['assignment']['file_path'];
                            $isHttp = preg_match('#^https?://#i', $aPath);
                            $aUrl = $isHttp
                                ? $aPath
                                : "includes/download.php?section_id=" . (int)$section['id'] . "&kind=assignment";
                            $aName = $section['assignment']['file_name'] ?? basename($section['assignment']['file_path']);
                        ?>
                        <div class="small">
                            <strong>Assignment file:</strong>
                            <a href="<?= htmlspecialchars($aUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank">
                                <?= htmlspecialchars($aName, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php if (!empty($section['assignment']['updated_at'])): ?>
                                <span class="text-muted">(<?= htmlspecialchars($section['assignment']['updated_at'], ENT_QUOTES, 'UTF-8') ?>)</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <div class="p-0 m-0" style="font-size: 1.2rem;">
                        <table class="table table-bordered w-100">
                            <tbody>
                                <tr>
                                <th class="py-3" scope="row">Submission status</th>
                                <td class="py-3"><?= $mySub ? 'Attempted' : 'No attempt' ?></td>
                                </tr>
                                <tr>
                                <th class="py-3" scope="row">Grading status</th>
                                <td class="py-3">
                                    <?php
                                        if ($mySub && $mySub['score'] !== null) {
                                            echo htmlspecialchars($mySub['score'] . '/100', ENT_QUOTES, 'UTF-8');
                                        } else {
                                            echo 'Not graded';
                                        }
                                    ?>
                                </td>
                                </tr>
                                <tr>
                                <th class="py-3" scope="row">Due date</th>
                                <td class="py-3"><?= htmlspecialchars($dueDisplay, ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                                <tr>
                                <th class="py-3" scope="row">Time remaining</th>
                                <td class="py-3"><?= htmlspecialchars($timeRemaining, ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                                <tr>
                                <th class="py-3" scope="row">Last modified</th>
                                <td class="py-3">
                                    <?php
                                        $lastModified = '-';
                                        if ($mySub) {
                                            $lastModified = $mySub['updated_at'] ?? ($mySub['created_at'] ?? '-');
                                        }
                                        echo htmlspecialchars($lastModified, ENT_QUOTES, 'UTF-8');
                                    ?>
                                </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center">
                        <button id="openModalBtn"
                            data-course="<?= htmlspecialchars($course['code'], ENT_QUOTES, 'UTF-8') ?>"
                            data-section="<?= htmlspecialchars($section['id'], ENT_QUOTES, 'UTF-8') ?>"
                            class="task-submit-btn py-3 px-4 file-upload-btn">
                            Add Submission
                        </button>
                    </div>
                    <?php if ($subs): ?>
                        <div class="mt-3">
                            <h6>Submissions (<?= count($subs) ?>)</h6>
                            <ul class="list-unstyled small">
                                <?php foreach ($subs as $sub): ?>
                                    <li>
                                        <strong><?= htmlspecialchars($sub['user_email'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <?php if (!empty($sub['file_path']) && $sub['file_path'][0] !== '['): ?>
                                            - <a href="includes/download.php?id=<?= (int)$sub['id'] ?>" target="_blank">
                                                <?= htmlspecialchars(basename($sub['file_path']), ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        <?php endif; ?>
                                        <span class="text-muted"> (<?= htmlspecialchars($sub['updated_at'] ?? $sub['created_at'], ENT_QUOTES, 'UTF-8') ?>)</span>
                                        <?php if ($sub['score'] !== null): ?>
                                            <span class="ms-1 badge bg-secondary"><?= htmlspecialchars($sub['score'], ENT_QUOTES, 'UTF-8') ?>/100</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <div id="modalContainer"></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="script/file-upload-modal.js"></script>
