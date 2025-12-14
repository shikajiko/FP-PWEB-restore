<?php 
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/dosen-accounts.php';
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

if (!$course) {
    echo '<div class="white-box p-4 mt-5"><h3>Participants</h3><p>Course not found.</p></div>';
    return;
}

$participantsMap = [];
$hardcodedMahasiswa = [
    [
        'username' => 'speed',
        'role' => 'Mahasiswa',
    ],
];

$addParticipant = function($name, $role) use (&$participantsMap) {
    $key = strtolower($name . '|' . $role);
    if (!isset($participantsMap[$key])) {
        $participantsMap[$key] = [
            'name' => $name,
            'role' => ucfirst($role),
        ];
    }
};

// Dosen yang mengajar matkul ini (from hardcoded)
$dosenAccounts = getDosenAccounts();
foreach ($dosenAccounts as $dosen) {
    $matkulCodes = $dosen['matkul_codes'] ?? [];
    if (in_array($code, $matkulCodes, true)) {
        $addParticipant($dosen['username'], 'Dosen');
    }
}

// Mahasiswa (semua users role mahasiswa)
$pdo = getDb();
$stmt = $pdo->prepare("SELECT username, role FROM users WHERE role = 'mahasiswa'");
$stmt->execute();
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $u) {
    $addParticipant($u['username'], 'Mahasiswa');
}
// Hardcoded mahasiswa
foreach ($hardcodedMahasiswa as $m) {
    $addParticipant($m['username'], 'Mahasiswa');
}

$participants = array_values($participantsMap);
?>

<?php if (empty($participants)): ?>
    <div class="white-box p-4 mt-5">
        <h3>Participants</h3>
        <p>No participants available.</p>
    </div>
<?php else: ?>

<div class="d-flex flex-column gap-3 mt-5">
    <div class="white-box p-4 d-flex flex-column gap-2">
        <h3>Participants</h3>
        <p>Number of participants: <?=count($participants) ?></p>
    </div>
    <div class="white-box p-4 d-flex flex-column gap-0">
        <div class="row mb-3">
            <div class="d-flex justify-content-center col-6">
                <h4>Name</h4>
            </div>
            <div class="d-flex justify-content-center col-6">
                <h4>Role</h4>
            </div>
        </div>
        <?php foreach($participants as $participant): ?>
        <?php include "components/participant-card.php"; ?>
        <?php endforeach; ?>
    </div>
</div>

<?php endif; ?>
