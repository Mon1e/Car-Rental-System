<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

if (isset($_GET['approve'])) {
    $rental_id = filter_var($_GET['approve'], FILTER_VALIDATE_INT);

    if ($rental_id) {
        $stmt = $pdo->prepare("SELECT car_id FROM rentals WHERE id = ?");
        $stmt->execute([$rental_id]);
        $rental = $stmt->fetch();

        if ($rental) {
            $pdo->prepare("UPDATE rentals SET status = 'approved' WHERE id = ?")->execute([$rental_id]);
            $pdo->prepare("UPDATE cars SET status = 'rented' WHERE id = ?")->execute([$rental['car_id']]);
        }
    }

    redirect('admin/rentals.php');
}

if (isset($_GET['complete'])) {
    $rental_id = filter_var($_GET['complete'], FILTER_VALIDATE_INT);

    if ($rental_id) {
        $stmt = $pdo->prepare("SELECT car_id FROM rentals WHERE id = ?");
        $stmt->execute([$rental_id]);
        $rental = $stmt->fetch();

        if ($rental) {
            $pdo->prepare("UPDATE rentals SET status = 'completed' WHERE id = ?")->execute([$rental_id]);
            $pdo->prepare("UPDATE cars SET status = 'available' WHERE id = ?")->execute([$rental['car_id']]);
        }
    }

    redirect('admin/rentals.php');
}

$stmt = $pdo->query("
    SELECT rentals.*, users.full_name, cars.brand, cars.model, cars.plate_number
    FROM rentals
    JOIN users ON rentals.user_id = users.id
    JOIN cars ON rentals.car_id = cars.id
    ORDER BY rentals.created_at DESC
");
$rentals = $stmt->fetchAll();

$page_title = 'Rental Records';
require_once '../includes/header.php';
?>

<h2>Rental Records</h2>

<div class="card shadow-sm p-4">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>User</th>
                <th>Car</th>
                <th>Plate</th>
                <th>Dates</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rentals as $rental): ?>
                <tr>
                    <td><?= clean_input($rental['full_name']); ?></td>
                    <td><?= clean_input($rental['brand'] . ' ' . $rental['model']); ?></td>
                    <td><?= clean_input($rental['plate_number']); ?></td>
                    <td><?= clean_input($rental['start_date']); ?> to <?= clean_input($rental['end_date']); ?></td>
                    <td>₱<?= number_format($rental['total_price'], 2); ?></td>
                    <td><?= clean_input($rental['status']); ?></td>
                    <td>
                        <?php if ($rental['status'] === 'pending'): ?>
                            <a href="?approve=<?= $rental['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                        <?php endif; ?>

                        <?php if ($rental['status'] === 'approved'): ?>
                            <a href="?complete=<?= $rental['id']; ?>" class="btn btn-sm btn-primary">Complete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
