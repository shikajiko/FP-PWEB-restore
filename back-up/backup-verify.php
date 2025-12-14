<?php
require_once __DIR__ . '/../../includes/database.php';

$errors = [];
$infoMessage = '';

$token = $_GET['token'] ?? '';
$email = $_GET['email'] ?? '';

if (!$token || !$email) {
    $errors[] = 'Token atau email tidak ditemukan.';
} else {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id, verified_at FROM users WHERE email = :email AND verification_token = :token LIMIT 1');
    $stmt->execute([
        'email' => $email,
        'token' => $token,
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        $errors[] = 'Token tidak valid atau sudah digunakan.';
    } elseif ($user['verified_at']) {
        $infoMessage = 'Email sudah terverifikasi. Silakan login.';
    } else {
        $now = dbNow();
        $update = $pdo->prepare('UPDATE users SET verified_at = :verified_at, verification_token = NULL, updated_at = :updated_at WHERE id = :id');
        $update->execute([
            'verified_at' => $now,
            'updated_at' => $now,
            'id' => $user['id'],
        ]);
        $infoMessage = 'Email berhasil diverifikasi. Silakan login.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../../styles/login.css">
</head>
<body>
    <div class="min-vh-100 w-100 d-flex justify-content-center align-items-center">
        <div class="login-box d-flex flex-column gap-4 justify-content-center align-items-center p-5">
            <img class="logo" src="../../img/icon/logo.svg" alt="">
            <div class="mt-3 w-75">
                <div class="d-flex flex-column align-items-center gap-0 mb-4">
                    <?php if ($infoMessage): ?>
                        <h2 style="font-weight: 700;">Success</h2>
                        <h6 class="p-0 mt-5" style="text-align: center; font-weight: 500;">
                            <?= htmlspecialchars($infoMessage, ENT_QUOTES, 'UTF-8') ?>
                        </h6>
                        <h5 style="font-weight: 500;">
                            <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
                        </h5>
                    <?php endif; ?>

                    <?php if ($errors): ?>
                        <h2 style="font-weight: 700;">Verification Failed</h2>
                        <?php foreach ($errors as $error): ?>
                            <h6 class="p-0 mt-5" style="text-align: center; font-weight: 500;">
                                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                            </h6>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="d-flex flex-column align-items-center mt-3">
                    <?php $authDir = dirname($_SERVER['PHP_SELF']); ?>
                    <a href="<?= $authDir ?>/login.php" class="btn-resend w-50 py-2 text-center">Go to login</a>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>
