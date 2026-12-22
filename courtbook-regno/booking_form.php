<?php
/*
 * Full Name: Nur Izzatul Syifa Binti Amran
 * Student Reg. Number: [Your Registration Number]
 * Class: [Your Class]
 * Track & Group: [Your Track & Group]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';
require_once __DIR__ . '/includes/auth.php';

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';

$errors = [];
$totalFee = null;

$courtId = isset($_COOKIE['preferred_court'])
    && isset($courts[$_COOKIE['preferred_court']])
    ? $_COOKIE['preferred_court']
    : '';
$bookingDate = '';
$startTime = '';
$hours = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = trim((string) filter_input(INPUT_POST, 'courtId'));
    $bookingDate = trim((string) filter_input(INPUT_POST, 'bookingDate'));
    $startTime = trim((string) filter_input(INPUT_POST, 'startTime'));
    $hours = trim((string) filter_input(INPUT_POST, 'hours'));

    // Validate court
    if (!isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }

    // Validate date
    $date = DateTime::createFromFormat('!Y-m-d', $bookingDate);

    if (!$date || $date->format('Y-m-d') !== $bookingDate) {
        $errors[] = 'Please enter a valid booking date.';
    } elseif ($bookingDate < date('Y-m-d')) {
        $errors[] = 'Booking date cannot be in the past.';
    }

    // Validate start time
    if (!preg_match('/^([01][0-9]|2[0-3]):00$/', $startTime)) {
        $errors[] = 'Please select a valid full-hour start time.';
    }

    // Validate hours
    $validHours = filter_var(
        $hours,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 4]]
    );

    if ($validHours === false) {
        $errors[] = 'Booking duration must be between 1 and 4 hours.';
    }

    // Calculate booking fee
    if (empty($errors)) {

        try {
            $totalFee = FeeCalculator::calculateBookingFee(
                $courtId,
                $startTime,
                (int) $validHours
            );

            // Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add booking to cart
if (isset($_POST['addToCart'])) {

    $_SESSION['cart'][] = [
        'courtId' => $courtId,
        'courtName' => $courts[$courtId]['name'],
        'date' => $bookingDate,
        'startTime' => $startTime,
        'hours' => (int) $validHours,
        'fee' => $totalFee
    ];

    // Save preferred court cookie for 30 days
    setcookie('preferred_court', $courtId, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    header('Location: cart.php');
    exit;
}

        } catch (InvalidArgumentException $e) {

            $errors[] = 'Invalid booking details. Please try again.';

            error_log(
                date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5">

    <h2 class="mb-4">Court Booking Form</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <!-- Select Court -->
        <div class="mb-3">
            <label class="form-label">Select Court</label>

            <select name="courtId" class="form-select">
                <option value="">-- Select Court --</option>

                <?php foreach ($courts as $court): ?>
                    <option
                        value="<?= htmlspecialchars($court['id']) ?>"
                        <?= $courtId === $court['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($court['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Booking Date -->
        <div class="mb-3">
            <label class="form-label">Booking Date</label>

            <input
                type="date"
                name="bookingDate"
                class="form-control"
                value="<?= htmlspecialchars($bookingDate) ?>">
        </div>

        <!-- Start Time -->
        <div class="mb-3">
            <label class="form-label">Start Time</label>

            <input
                type="time"
                name="startTime"
                class="form-control"
                min="08:00"
                max="21:00"
                step="3600"
                value="<?= htmlspecialchars($startTime) ?>">
        </div>

        <!-- Number of Hours -->
        <div class="mb-3">
            <label class="form-label">Number of Hours</label>

            <input
                type="number"
                name="hours"
                class="form-control"
                min="1"
                max="4"
                step="1"
                value="<?= htmlspecialchars($hours) ?>">
        </div>

        <!-- Calculate Button -->
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">
                Calculate Fee
            </button>

            <button type="submit"
        name="addToCart"
        value="1"
        class="btn btn-success">
    Add to Cart
</button>
        </div>

    </form>

    <!-- Display Total Fee -->
    <?php if ($totalFee !== null): ?>

        <div class="alert alert-success mt-4">
            <strong>Total Booking Fee:</strong>
            RM<?= number_format($totalFee, 2) ?>
        </div>

    <?php endif; ?>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>