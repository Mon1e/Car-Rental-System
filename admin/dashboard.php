<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$total_cars = $pdo->query("SELECT COUNT(*) AS total FROM cars")->fetch()['total'];
$total_rentals = $pdo->query("SELECT COUNT(*) AS total FROM rentals")->fetch()['total'];
$total_users = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role = 'user'")->fetch()['total'];

$page_title = 'Admin Dashboard';
require_once '../includes/header.php';
?>

<h2>Admin Dashboard</h2>
<p>Welcome, <?= clean_input($_SESSION['full_name']); ?>.</p>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm p-4">
            <h5>Total Cars</h5>
            <h2><?= $total_cars; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm p-4">
            <h5>Total Rentals</h5>
            <h2><?= $total_rentals; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm p-4">
            <h5>Total Users</h5>
            <h2><?= $total_users; ?></h2>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
