<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';

function mergeCourseWithCreated(array $course): array
{
    $code = $course['code'] ?? '';
    $createdForCourse = loadCreatedSections($code);

    if ($createdForCourse) {
        $baseSections = $course['sections'] ?? [];
        $mergedMap = [];

        foreach ($baseSections as $s) {
            $mergedMap[(string)($s['id'] ?? '')] = $s;
        }
        foreach ($createdForCourse as $s) {
            $mergedMap[(string)($s['id'] ?? '')] = $s; // replace or add
        }
        // sort by id ASC
        ksort($mergedMap, SORT_NATURAL);
        $course['sections'] = array_values($mergedMap);
    }

    return $course;
}

function nextSectionId(array $course): int
{
    $existing = $course['sections'] ?? [];
    $maxId = 0;
    foreach ($existing as $s) {
        $idVal = intval($s['id'] ?? 0);
        if ($idVal > $maxId) {
            $maxId = $idVal;
        }
    }
    // include created sections in DB
    $code = $course['code'] ?? '';
    foreach (loadCreatedSections($code) as $s) {
        $idVal = intval($s['id'] ?? 0);
        if ($idVal > $maxId) {
            $maxId = $idVal;
        }
    }
    return $maxId + 1;
}

function loadCreatedSections(string $courseCode): array
{
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT * FROM sections WHERE course_code = :code ORDER BY id ASC');
    $stmt->execute(['code' => $courseCode]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $sections = [];
    foreach ($rows as $row) {
        $sections[] = mapSectionRow($row);
    }
    return $sections;
}

function mapSectionRow(array $row): array
{
    $assignment = null;
    if (!empty($row['assignment_title']) || !empty($row['assignment_description']) || !empty($row['assignment_due']) || !empty($row['assignment_file_path'])) {
        $assignment = [
            'id' => $row['assignment_id'] ?: ('ASG' . str_pad($row['id'], 2, '0', STR_PAD_LEFT)),
            'title' => $row['assignment_title'] ?? 'Assignment ' . $row['id'],
            'description' => $row['assignment_description'] ?? '',
            'dueDate' => $row['assignment_due'] ?? null,
            'file_path' => $row['assignment_file_path'] ?? null,
            'file_name' => $row['assignment_file_name'] ?? null,
            'updated_at' => $row['updated_at'] ?? null,
            'status' => 'not_submitted',
            'submittedFile' => null,
            'grade' => null,
        ];
    }

    $materials = [];
    if (!empty($row['materials_path'])) {
        $materials[] = [
            'title' => $row['materials_name'] ?: basename($row['materials_path']),
            'url' => $row['materials_path'],
        ];
    }

    return [
        'id' => (string)$row['id'],
        'description' => $row['description'] ?? '',
        'materials' => $materials,
        'assignment' => $assignment,
    ];
}

function loadSubmissions(string $courseCode, string $sectionId): array
{
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT * FROM submissions WHERE course_code = :course_code AND section_id = :section_id ORDER BY created_at DESC');
    $stmt->execute([
        'course_code' => $courseCode,
        'section_id' => $sectionId,
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fetchSubmissionById(int $id): ?array
{
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT * FROM submissions WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function saveOrUpdateSubmission(string $courseCode, string $sectionId, string $userEmail, ?string $filePath): void
{
    $pdo = getDb();
    $now = dbNow();

    // Keep the previous file path if user re-submits without a new file
    $select = $pdo->prepare(
        'SELECT id, file_path FROM submissions WHERE course_code = :course_code AND section_id = :section_id AND user_email = :user_email LIMIT 1'
    );
    $select->execute([
        'course_code' => $courseCode,
        'section_id' => $sectionId,
        'user_email' => $userEmail,
    ]);
    $existing = $select->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $pathToSave = $filePath !== null ? $filePath : ($existing['file_path'] ?? null);
        $stmt = $pdo->prepare(
            'UPDATE submissions
             SET file_path = :file_path, updated_at = :updated_at
             WHERE id = :id'
        );
        $stmt->execute([
            'file_path' => $pathToSave,
            'updated_at' => $now,
            'id' => $existing['id'],
        ]);
        return;
    }

    $stmtInsert = $pdo->prepare(
        'INSERT INTO submissions (course_code, section_id, user_email, file_path, score, created_at, updated_at)
         VALUES (:course_code, :section_id, :user_email, :file_path, NULL, :created_at, :updated_at)'
    );
    $stmtInsert->execute([
        'course_code' => $courseCode,
        'section_id' => $sectionId,
        'user_email' => $userEmail,
        'file_path' => $filePath,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

function updateSubmissionScore(int $id, int $score): void
{
    $pdo = getDb();
    $score = max(0, min(100, $score));
    $stmt = $pdo->prepare('UPDATE submissions SET score = :score, updated_at = :updated_at WHERE id = :id');
    $stmt->execute([
        'score' => $score,
        'updated_at' => dbNow(),
        'id' => $id,
    ]);
}

function fetchSection(string $courseCode, $sectionId): ?array
{
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT * FROM sections WHERE course_code = :code AND id = :id LIMIT 1');
    $stmt->execute(['code' => $courseCode, 'id' => $sectionId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return null;
    }
    return mapSectionRow($row);
}

function saveSection(string $courseCode, string $description, ?array $assignment, ?array $materials = null): void
{
    $pdo = getDb();
    $now = dbNow();
    $stmt = $pdo->prepare(
        'INSERT INTO sections (course_code, description, assignment_id, assignment_title, assignment_description, assignment_due, materials_path, materials_name, assignment_file_path, assignment_file_name, created_at, updated_at)
         VALUES (:course_code, :description, :assignment_id, :assignment_title, :assignment_description, :assignment_due, :materials_path, :materials_name, :assignment_file_path, :assignment_file_name, :created_at, :updated_at)'
    );

    $stmt->execute([
        'course_code' => $courseCode,
        'description' => $description,
        'assignment_id' => $assignment['id'] ?? null,
        'assignment_title' => $assignment['title'] ?? null,
        'assignment_description' => $assignment['description'] ?? null,
        'assignment_due' => $assignment['dueDate'] ?? null,
        'materials_path' => $materials['path'] ?? null,
        'materials_name' => $materials['name'] ?? null,
        'assignment_file_path' => $assignment['file_path'] ?? null,
        'assignment_file_name' => $assignment['file_name'] ?? null,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

function updateSection(int $id, string $courseCode, string $description, ?array $assignment, ?array $materials = null): void
{
    $pdo = getDb();
    $now = dbNow();
    $assignment = $assignment ?? [];
    $materials = $materials ?? [];

    // Upsert logic: try update first
    $stmt = $pdo->prepare(
        'UPDATE sections SET
            description = :description,
            assignment_id = :assignment_id,
            assignment_title = :assignment_title,
            assignment_description = :assignment_description,
            assignment_due = :assignment_due,
            materials_path = :materials_path,
            materials_name = :materials_name,
            assignment_file_path = :assignment_file_path,
            assignment_file_name = :assignment_file_name,
            updated_at = :updated_at
         WHERE id = :id AND course_code = :course_code'
    );

    $stmt->execute([
        'description' => $description,
        'assignment_id' => $assignment['id'] ?? null,
        'assignment_title' => $assignment['title'] ?? null,
        'assignment_description' => $assignment['description'] ?? null,
        'assignment_due' => $assignment['dueDate'] ?? null,
        'materials_path' => $materials['path'] ?? null,
        'materials_name' => $materials['name'] ?? null,
        'assignment_file_path' => $assignment['file_path'] ?? null,
        'assignment_file_name' => $assignment['file_name'] ?? null,
        'updated_at' => $now,
        'id' => $id,
        'course_code' => $courseCode,
    ]);

    if ($stmt->rowCount() === 0) {
        // Check if an entry already exists (possibly for another course) and reuse it.
        $exists = $pdo->prepare('SELECT course_code FROM sections WHERE id = :id LIMIT 1');
        $exists->execute(['id' => $id]);
        $foundCourse = $exists->fetchColumn();

        if ($foundCourse !== false) {
            // Reuse the same row id; update regardless of course_code to avoid PK collisions.
            $stmtUpdate = $pdo->prepare(
                'UPDATE sections SET
                    course_code = :course_code,
                    description = :description,
                    assignment_id = :assignment_id,
                    assignment_title = :assignment_title,
                    assignment_description = :assignment_description,
                    assignment_due = :assignment_due,
                    materials_path = :materials_path,
                    materials_name = :materials_name,
                    assignment_file_path = :assignment_file_path,
                    assignment_file_name = :assignment_file_name,
                    updated_at = :updated_at
                 WHERE id = :id'
            );
            $stmtUpdate->execute([
                'course_code' => $courseCode,
                'description' => $description,
                'assignment_id' => $assignment['id'] ?? null,
                'assignment_title' => $assignment['title'] ?? null,
                'assignment_description' => $assignment['description'] ?? null,
                'assignment_due' => $assignment['dueDate'] ?? null,
                'materials_path' => $materials['path'] ?? null,
                'materials_name' => $materials['name'] ?? null,
                'assignment_file_path' => $assignment['file_path'] ?? null,
                'assignment_file_name' => $assignment['file_name'] ?? null,
                'updated_at' => $now,
                'id' => $id,
            ]);
            return;
        }

        $stmtInsert = $pdo->prepare(
            'INSERT INTO sections (id, course_code, description, assignment_id, assignment_title, assignment_description, assignment_due, materials_path, materials_name, assignment_file_path, assignment_file_name, created_at, updated_at)
             VALUES (:id, :course_code, :description, :assignment_id, :assignment_title, :assignment_description, :assignment_due, :materials_path, :materials_name, :assignment_file_path, :assignment_file_name, :created_at, :updated_at)'
        );
        $stmtInsert->execute([
            'id' => $id,
            'course_code' => $courseCode,
            'description' => $description,
            'assignment_id' => $assignment['id'] ?? null,
            'assignment_title' => $assignment['title'] ?? null,
            'assignment_description' => $assignment['description'] ?? null,
            'assignment_due' => $assignment['dueDate'] ?? null,
            'materials_path' => $materials['path'] ?? null,
            'materials_name' => $materials['name'] ?? null,
            'assignment_file_path' => $assignment['file_path'] ?? null,
            'assignment_file_name' => $assignment['file_name'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
