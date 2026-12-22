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
require_once __DIR__ . '/includes/auth.php';

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove one booking
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['removeIndex'])) {

    $removeIndex = filter_input(
        INPUT_POST,
        'removeIndex',
        FILTER_VALIDATE_INT
    );

    if ($removeIndex !== false && $removeIndex !== null
        && isset($_SESSION['cart'][$removeIndex])) {

        unset($_SESSION['cart'][$removeIndex]);

        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}

// Calculate total fee
$totalFee = 0.0;

foreach ($_SESSION['cart'] as $booking) {
    $totalFee += (float) $booking['fee'];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5">

    <h2 class="mb-4">Booking Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>

        <div class="alert alert-info">
            Your booking cart is empty.
        </div>

        <a href="booking_form.php" class="btn btn-primary">
            Make a Booking
        </a>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Court</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>Hours</th>
                        <th>Fee (RM)</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($_SESSION['cart'] as $index => $booking): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($booking['courtName']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($booking['date']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($booking['startTime']) ?>
                            </td>

                            <td>
                                <?= (int) $booking['hours'] ?>
                            </td>

                            <td>
                                <?= number_format($booking['fee'], 2) ?>
                            </td>

                            <td>
                                <form method="POST">
                                    <input type="hidden"
                                           name="removeIndex"
                                           value="<?= $index ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">
                            Total Fee:
                        </th>

                        <th colspan="2">
                            RM<?= number_format($totalFee, 2) ?>
                        </th>
                    </tr>
                </tfoot>

            </table>
        </div>

        <a href="booking_form.php" class="btn btn-primary">
            Add Another Booking
        </a>

    <?php endif; ?>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>