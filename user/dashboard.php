<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_user();

$page_title = 'User Dashboard';
require_once '../includes/header.php';
?>

<h2>User Dashboard</h2>
<p>Welcome, <?= clean_input($_SESSION['full_name']); ?>.</p>

<div class="card shadow-sm p-4 mt-4">
    <h5>Start Renting a Car</h5>
    <p>Browse available cars and submit a rental request.</p>
    <a href="cars.php" class="btn btn-dark">View Available Cars</a>
</div>

<?php require_once '../includes/footer.php'; ?>
