<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Home';
require_once 'includes/header.php';
?>

<section class="hero text-center">
    <h1 class="display-5 fw-bold">Car Rental System</h1>
    <p class="lead mt-3">A secure and working car rental platform with user authentication, role-based access, and database integration.</p>
    <div class="mt-4">
        <a href="auth/register.php" class="btn btn-warning btn-lg me-2">Create Account</a>
        <a href="auth/login.php" class="btn btn-outline-light btn-lg">Login</a>
    </div>
</section>

<section class="row mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm p-4">
            <h5>Secure Login</h5>
            <p>Uses password hashing and session handling for safe authentication.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-4">
            <h5>Role-Based Access</h5>
            <p>Separate pages and functions for administrators and regular users.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-4">
            <h5>Rental Management</h5>
            <p>Users can rent cars while admins manage vehicles and rental records.</p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
