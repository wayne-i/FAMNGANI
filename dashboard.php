
<?php
require_once __DIR__.'/../config.php';
require_staff();
// Allow admin and employee accounts
if (!logged_in() || !in_array($_SESSION['role'], ['admin', 'employee'], true)) {
    header('Location: ../login.php');
    exit;
}

$employeeName = $_SESSION['name'] ?? 'Employee';

$stats = [
    'Rooms' => $pdo->query("SELECT COUNT(*) FROM booking_rooms")->fetchColumn(),

    'Facilities' => $pdo->query("SELECT COUNT(*) FROM facilities")->fetchColumn(),

    'Bookings' => $pdo->query("SELECT COUNT(*) FROM resort_bookings WHERE status NOT IN ('cancelled')")->fetchColumn(),

    'Guests' => $pdo->query("SELECT COUNT(*) FROM booking_users WHERE role='guest'")->fetchColumn(),

    'Revenue' => $pdo->query("SELECT COALESCE(SUM(amount),0) FROM booking_payments WHERE payment_status='paid'")->fetchColumn()
];

$adminTitle = 'Dashboard';
require '_layout_top.php';
?>

<div class="mb-4">
    <h4>Welcome, <?= e($employeeName) ?>!</h4>
    <p class="text-secondary">
        Welcome to Aling Mameng Resort Management System.
    </p>
</div>

<div class="row g-3 mb-4">

    <?php foreach($stats as $label => $value): ?>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span><?= e($label) ?></span>

                <h3>
                    <?= $label === 'Revenue'
                        ? money($value)
                        : number_format((int)$value) ?>
                </h3>

                <small>Current records</small>
            </div>
        </div>

    <?php endforeach; ?>

</div>

<?php if (is_admin()): ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="rooms.php" class="content-card d-block h-100 text-decoration-none">
                <h5>Room Management</h5>
                <p class="text-secondary mb-3">Add rooms, set nightly rates and capacity, and update room availability.</p>
                <span class="btn btn-dark">Manage Rooms</span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="facilities.php" class="content-card d-block h-100 text-decoration-none">
                <h5>Facility Management</h5>
                <p class="text-secondary mb-3">Add resort facilities, describe them, set opening hours, and update their status.</p>
                <span class="btn btn-dark">Manage Facilities</span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="archive.php" class="content-card d-block h-100 text-decoration-none">
                <h5>Archive</h5>
                <p class="text-secondary mb-3">View and restore archived rooms, facilities, guests, reservations, and payments.</p>
                <span class="btn btn-dark">Open Archive</span>
            </a>
        </div>
    </div>
<?php endif; ?>

<?php require '_layout_bottom.php'; ?>