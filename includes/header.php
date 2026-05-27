<?php
if (!isset($page_title)) {
    $page_title = APP_NAME;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= clean_input($page_title); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= BASE_URL; ?>assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL; ?>">Car Rental</a>
        <div class="navbar-nav ms-auto">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a class="nav-link" href="<?= BASE_URL; ?>admin/dashboard.php">Admin Dashboard</a>
                    <a class="nav-link" href="<?= BASE_URL; ?>admin/cars.php">Cars</a>
                    <a class="nav-link" href="<?= BASE_URL; ?>admin/rentals.php">Rentals</a>
                <?php else: ?>
                    <a class="nav-link" href="<?= BASE_URL; ?>user/dashboard.php">Dashboard</a>
                    <a class="nav-link" href="<?= BASE_URL; ?>user/cars.php">Available Cars</a>
                    <a class="nav-link" href="<?= BASE_URL; ?>user/my_rentals.php">My Rentals</a>
                <?php endif; ?>
                <a class="nav-link text-warning" href="<?= BASE_URL; ?>auth/logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="<?= BASE_URL; ?>auth/login.php">Login</a>
                <a class="nav-link" href="<?= BASE_URL; ?>auth/register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
