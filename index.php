<?php
require_once __DIR__ . '/includes/auth.php';

startSessionOnce();
$currentPage = $_GET['page'] ?? 'landing';
$isAuthPage = str_starts_with($currentPage, 'authentication');
$user = currentUser();

// If guest and trying to access non-dashboard/non-auth pages, force landing
// if (!$user && !$isAuthPage && $currentPage !== 'dashboard' && $currentPage !== 'landing') {
//     $currentPage = 'landing';
// }

$cssPath = "styles/" . $currentPage . ".css";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/dashboard.css">
    <title><?= ucfirst($currentPage) ?></title>
</head>
<body>
<?php if ($currentPage === 'landing'): ?>
    <?php include "pages/landing.php"; ?>
<?php else: ?>
    <div class="container-fluid p-0 main-container min-vh-100 d-flex">
      <div class="row flex-grow-1 p-0 m-0">
        <div class="col-auto p-0">
          <?php include "components/sidebar.php"; ?>
        </div>
        <div class="col d-flex flex-column px-5">
          <?php include "components/header.php"; ?>
          <?php include "pages/" . $currentPage . ".php"; ?>
        </div>
      </div>
    </div>
<?php endif; ?>


</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>
