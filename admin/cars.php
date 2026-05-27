<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$error = '';
$success = '';

if (is_post_request()) {
    $brand = clean_input($_POST['brand'] ?? '');
    $model = clean_input($_POST['model'] ?? '');
    $plate_number = clean_input($_POST['plate_number'] ?? '');
    $price_per_day = filter_var($_POST['price_per_day'] ?? '', FILTER_VALIDATE_FLOAT);
    $status = clean_input($_POST['status'] ?? 'available');

    $allowed_status = ['available', 'rented', 'maintenance'];

    if (!$brand || !$model || !$plate_number || !$price_per_day || !in_array($status, $allowed_status)) {
        $error = 'Please provide valid car details.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO cars (brand, model, plate_number, price_per_day, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$brand, $model, $plate_number, $price_per_day, $status]);
            $success = 'Car added successfully.';
        } catch (PDOException $e) {
            $error = 'Plate number already exists or invalid entry.';
        }
    }
}

$cars = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC")->fetchAll();

$page_title = 'Manage Cars';
require_once '../includes/header.php';
?>

<h2>Manage Cars</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error; ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success; ?></div>
<?php endif; ?>

<div class="card shadow-sm p-4 mb-4">
    <h5>Add New Car</h5>
    <form method="POST" class="row g-3">
        <div class="col-md-2">
            <input type="text" name="brand" class="form-control" placeholder="Brand" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="model" class="form-control" placeholder="Model" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="plate_number" class="form-control" placeholder="Plate No." required>
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" name="price_per_day" class="form-control" placeholder="Price/Day" required>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-control">
                <option value="available">Available</option>
                <option value="rented">Rented</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-dark w-100">Add</button>
        </div>
    </form>
</div>

<div class="card shadow-sm p-4">
    <h5>Car List</h5>
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>Brand</th>
                <th>Model</th>
                <th>Plate Number</th>
                <th>Price/Day</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cars as $car): ?>
                <tr>
                    <td><?= clean_input($car['brand']); ?></td>
                    <td><?= clean_input($car['model']); ?></td>
                    <td><?= clean_input($car['plate_number']); ?></td>
                    <td>₱<?= number_format($car['price_per_day'], 2); ?></td>
                    <td><?= clean_input($car['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
