<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_user();

$error = '';
$success = '';

if (is_post_request()) {
    $car_id = filter_var($_POST['car_id'] ?? '', FILTER_VALIDATE_INT);
    $start_date = clean_input($_POST['start_date'] ?? '');
    $end_date = clean_input($_POST['end_date'] ?? '');

    if (!$car_id || !$start_date || !$end_date || $end_date < $start_date) {
        $error = 'Please select valid rental dates.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ? AND status = 'available'");
        $stmt->execute([$car_id]);
        $car = $stmt->fetch();

        if (!$car) {
            $error = 'Selected car is not available.';
        } else {
            $days = calculate_days($start_date, $end_date);
            $total_price = $days * $car['price_per_day'];

            $stmt = $pdo->prepare("
                INSERT INTO rentals (user_id, car_id, start_date, end_date, total_price, status)
                VALUES (?, ?, ?, ?, ?, 'pending')
            ");
            $stmt->execute([$_SESSION['user_id'], $car_id, $start_date, $end_date, $total_price]);

            $success = 'Rental request submitted. Please wait for admin approval.';
        }
    }
}

$cars = $pdo->query("SELECT * FROM cars WHERE status = 'available' ORDER BY created_at DESC")->fetchAll();

$page_title = 'Available Cars';
require_once '../includes/header.php';
?>

<h2>Available Cars</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error; ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success; ?></div>
<?php endif; ?>

<div class="row">
    <?php foreach ($cars as $car): ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm p-4">
                <h5><?= clean_input($car['brand'] . ' ' . $car['model']); ?></h5>
                <p>Plate Number: <?= clean_input($car['plate_number']); ?></p>
                <p class="fw-bold">₱<?= number_format($car['price_per_day'], 2); ?> / day</p>

                <form method="POST">
                    <input type="hidden" name="car_id" value="<?= $car['id']; ?>">

                    <div class="mb-2">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>

                    <button class="btn btn-dark w-100">Rent Car</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (!$cars): ?>
    <div class="alert alert-info">No cars are currently available.</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
