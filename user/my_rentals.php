<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_user();

$stmt = $pdo->prepare("
    SELECT rentals.*, cars.brand, cars.model, cars.plate_number
    FROM rentals
    JOIN cars ON rentals.car_id = cars.id
    WHERE rentals.user_id = ?
    ORDER BY rentals.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$rentals = $stmt->fetchAll();

$page_title = 'My Rentals';
require_once '../includes/header.php';
?>

<h2>My Rentals</h2>

<div class="card shadow-sm p-4">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Car</th>
                <th>Plate</th>
                <th>Rental Date</th>
                <th>Total Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rentals as $rental): ?>
                <tr>
                    <td><?= clean_input($rental['brand'] . ' ' . $rental['model']); ?></td>
                    <td><?= clean_input($rental['plate_number']); ?></td>
                    <td><?= clean_input($rental['start_date']); ?> to <?= clean_input($rental['end_date']); ?></td>
                    <td>₱<?= number_format($rental['total_price'], 2); ?></td>
                    <td><?= clean_input($rental['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (!$rentals): ?>
        <div class="alert alert-info">You have no rental records yet.</div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
