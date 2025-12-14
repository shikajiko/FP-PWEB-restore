<?php

require_once __DIR__ . '/../data/course-data.php';

/**
 * Build hardcoded lecturer accounts (max 5) from course-data.
 * Email format: nama_lengkap_tanpa_gelar@its.ac.id (lowercase, no spaces/punct).
 * Password (shared): dosenits
 */
function getDosenAccounts(): array
{
    // Load course data locally
    require __DIR__ . '/../data/course-data.php';
    $accounts = [];

    // Manual hardcoded dosen accounts (ensures they always exist)
    $manual = [
        'fajarbaskoro@its.ac.id' => [
            'username' => 'Fajar Baskoro',
            'email' => 'fajarbaskoro@its.ac.id',
            'password' => 'dosenits',
            'role' => 'dosen',
            'matkul' => ['Pemrograman Web (B)'],
            'matkul_codes' => ['EF234301'],
        ],
        'arymazharuddinshiddiqi@its.ac.id' => [
            'username' => 'Ary Mazharuddin Shiddiqi',
            'email' => 'arymazharuddinshiddiqi@its.ac.id',
            'password' => 'dosenits',
            'role' => 'dosen',
            'matkul' => ['Sistem Operasi (B)'],
            'matkul_codes' => ['EF300110'],
        ],
        'dwisunaryono@its.ac.id' => [
            'username' => 'Dwi Sunaryono',
            'email' => 'dwisunaryono@its.ac.id',
            'password' => 'dosenits',
            'role' => 'dosen',
            'matkul' => ['Struktur Data (A)'],
            'matkul_codes' => ['EF221102'],
        ],
        'hudanstudiawan@its.ac.id' => [
            'username' => 'Hudan Studiawan',
            'email' => 'hudanstudiawan@its.ac.id',
            'password' => 'dosenits',
            'role' => 'dosen',
            'matkul' => ['Jaringan Komputer (A)'],
            'matkul_codes' => ['EF340501'],
        ],
        'adhatussolichahahmadiyah@its.ac.id' => [
            'username' => 'Adhatus Solichah Ahmadiyah',
            'email' => 'adhatussolichahahmadiyah@its.ac.id',
            'password' => 'dosenits',
            'role' => 'dosen',
            'matkul' => ['Sistem Basis Data (C)'],
            'matkul_codes' => ['EF210203'],
        ],
    ];

    foreach ($courses as $course) {
        if (empty($course['lecturer'])) {
            continue;
        }

        $lecturerRaw = $course['lecturer'];
        // Remove gelar (strip after first comma), trim spaces.
        $baseName = trim(explode(',', $lecturerRaw)[0]);
        if ($baseName === '') {
            continue;
        }

        $emailLocal = strtolower(preg_replace('/[^a-z0-9]/', '', $baseName));
        $email = $emailLocal . '@its.ac.id';

        if (!isset($accounts[$email])) {
            $accounts[$email] = [
                'username' => $baseName,
                'email' => $email,
                'password' => 'dosenits',
                'role' => 'dosen',
                'matkul' => [],
                'matkul_codes' => [],
            ];
        }

        // Track matkul yang diajar
        if (!empty($course['name'])) {
            $accounts[$email]['matkul'][] = $course['name'];
        } elseif (!empty($course['short'])) {
            $accounts[$email]['matkul'][] = $course['short'];
        }
        if (!empty($course['code'])) {
            $accounts[$email]['matkul_codes'][] = $course['code'];
        }

        // Stop after 5 dosen accounts
        if (count($accounts) >= 5) {
            break;
        }
    }

    // Merge manual accounts (manual entries override generated if collision)
    foreach ($manual as $email => $data) {
        if (!isset($accounts[$email])) {
            $accounts[$email] = $data;
        } else {
            // keep generated matkul but ensure password/role present
            $accounts[$email]['password'] = $data['password'];
            $accounts[$email]['role'] = $data['role'];
            $accounts[$email]['username'] = $data['username'];
            $accounts[$email]['email'] = $data['email'];
        }
    }

    return $accounts;
}
