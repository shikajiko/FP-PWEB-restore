<?php

require_once __DIR__ . '/config.php';

/**
 * Provide a shared PDO connection and ensure schema exists.
 */
function getDb(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = strtolower(env('DB_DRIVER', 'mysql'));

    if ($driver === 'sqlite') {
        $defaultPath = __DIR__ . '/../data/app.db';
        $dbPath = env('APP_DB_PATH', $defaultPath);
        $dbDir = dirname($dbPath);

        if (!is_dir($dbDir)) {
            mkdir($dbDir, 0777, true);
        }
        if (!is_writable($dbDir)) {
            $tmpDir = sys_get_temp_dir() . '/fp-pweb';
            if (!is_dir($tmpDir)) {
                mkdir($tmpDir, 0777, true);
            }
            $dbPath = $tmpDir . '/app.db';
            $dbDir = $tmpDir;
        }

        $pdo = new PDO('sqlite:' . $dbPath);
    } else {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $dbName = env('DB_NAME', 'fp_pweb');
        $user = env('DB_USER', 'root');
        $pass = env('DB_PASS', '');

        // Create database if not exists
        $pdoBootstrap = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $pdoBootstrap->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbName;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $createUsersSql = <<<SQL
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    verification_token TEXT,
    verified_at TEXT,
    role TEXT NOT NULL DEFAULT 'mahasiswa',
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL
)
SQL;
    // Adjust syntax for MySQL
    if ($driver !== 'sqlite') {
        $createUsersSql = <<<SQL
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    verification_token TEXT,
    verified_at DATETIME NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'mahasiswa',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;
    }
    $pdo->exec($createUsersSql);

    $createSectionsSql = <<<SQL
CREATE TABLE IF NOT EXISTS sections (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    course_code TEXT NOT NULL,
    description TEXT,
    assignment_id TEXT,
    assignment_title TEXT,
    assignment_description TEXT,
    assignment_due TEXT,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL
)
SQL;
    if ($driver !== 'sqlite') {
        $createSectionsSql = <<<SQL
CREATE TABLE IF NOT EXISTS sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(50) NOT NULL,
    description TEXT,
    assignment_id VARCHAR(50),
    assignment_title TEXT,
    assignment_description TEXT,
    assignment_due DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_course_code (course_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;
    }
    $pdo->exec($createSectionsSql);

    $createSubmissionsSql = <<<SQL
CREATE TABLE IF NOT EXISTS submissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    course_code TEXT NOT NULL,
    section_id INTEGER NOT NULL,
    user_email TEXT NOT NULL,
    file_path TEXT,
    score INTEGER,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL
)
SQL;
    if ($driver !== 'sqlite') {
        $createSubmissionsSql = <<<SQL
CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(50) NOT NULL,
    section_id INT NOT NULL,
    user_email VARCHAR(255) NOT NULL,
    file_path TEXT,
    score INT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_submission (course_code, section_id, user_email),
    INDEX idx_course_section (course_code, section_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;
    }
    $pdo->exec($createSubmissionsSql);

    ensureSectionColumns($pdo, $driver, $dbName ?? null);
    ensureSubmissionColumns($pdo, $driver, $dbName ?? null);

    // Ensure role column exists for older databases (SQLite only)
    if ($driver === 'sqlite') {
        $columnsStmt = $pdo->query("PRAGMA table_info(users)");
        $hasRole = false;
        foreach ($columnsStmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
            if (isset($col['name']) && $col['name'] === 'role') {
                $hasRole = true;
                break;
            }
        }
        if (!$hasRole) {
            $pdo->exec("ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'mahasiswa'");
            $pdo->exec("UPDATE users SET role = 'mahasiswa' WHERE role IS NULL OR role = ''");
        }
    }

    return $pdo;
}

function dbNow(): string
{
    return date('Y-m-d H:i:s');
}

function ensureSectionColumns(PDO $pdo, string $driver, ?string $dbName = null): void
{
    $needed = ['materials_path', 'materials_name', 'assignment_file_path', 'assignment_file_name'];

    if ($driver === 'sqlite') {
        $cols = $pdo->query("PRAGMA table_info(sections)")->fetchAll(PDO::FETCH_ASSOC);
        $have = [];
        foreach ($cols as $c) {
            $have[$c['name']] = true;
        }
        foreach ($needed as $col) {
            if (!isset($have[$col])) {
                $pdo->exec("ALTER TABLE sections ADD COLUMN {$col} TEXT");
            }
        }
        return;
    }

    $schema = $dbName ?: $pdo->query('SELECT DATABASE()')->fetchColumn();
    $placeholders = implode(',', array_fill(0, count($needed), '?'));
    $stmt = $pdo->prepare("
        SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'sections' AND COLUMN_NAME IN ($placeholders)
    ");
    $stmt->execute(array_merge([$schema], $needed));
    $existing = array_map('strtolower', array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'COLUMN_NAME'));

    foreach ($needed as $col) {
        if (in_array(strtolower($col), $existing, true)) {
            continue;
        }
        $pdo->exec("ALTER TABLE sections ADD COLUMN {$col} TEXT NULL");
    }
}

function ensureSubmissionColumns(PDO $pdo, string $driver, ?string $dbName = null): void
{
    $required = ['file_path', 'score', 'created_at', 'updated_at'];

    if ($driver === 'sqlite') {
        $cols = $pdo->query("PRAGMA table_info(submissions)")->fetchAll(PDO::FETCH_ASSOC);
        $have = [];
        foreach ($cols as $c) {
            $have[$c['name']] = true;
        }
        foreach ($required as $col) {
            if (!isset($have[$col])) {
                $type = $col === 'score' ? 'INTEGER' : 'TEXT';
                $pdo->exec("ALTER TABLE submissions ADD COLUMN {$col} {$type}");
            }
        }
        return;
    }

    // MySQL / MariaDB
    $schema = $dbName ?: $pdo->query('SELECT DATABASE()')->fetchColumn();
    $placeholders = implode(',', array_fill(0, count($required), '?'));
    $stmt = $pdo->prepare("
        SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'submissions' AND COLUMN_NAME IN ($placeholders)
    ");
    $stmt->execute(array_merge([$schema], $required));
    $existing = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'COLUMN_NAME');
    $existing = array_map('strtolower', $existing);

    foreach ($required as $col) {
        if (in_array(strtolower($col), $existing, true)) {
            continue;
        }
        switch ($col) {
            case 'score':
                $pdo->exec("ALTER TABLE submissions ADD COLUMN score INT NULL AFTER file_path");
                break;
            case 'created_at':
                $pdo->exec("ALTER TABLE submissions ADD COLUMN created_at DATETIME NULL AFTER score");
                $pdo->exec("UPDATE submissions SET created_at = NOW() WHERE created_at IS NULL");
                break;
            case 'updated_at':
                $pdo->exec("ALTER TABLE submissions ADD COLUMN updated_at DATETIME NULL AFTER created_at");
                $pdo->exec("UPDATE submissions SET updated_at = NOW() WHERE updated_at IS NULL");
                break;
            case 'file_path':
                $pdo->exec("ALTER TABLE submissions ADD COLUMN file_path TEXT NULL AFTER user_email");
                break;
        }
    }
}
