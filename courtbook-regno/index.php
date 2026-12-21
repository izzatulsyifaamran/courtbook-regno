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

$courts = require __DIR__ . '/data/courts.php';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5">

    <h2 class="text-center mb-4">CourtBook</h2>

    <h4>Available Courts</h4>

    <div class="row">

        <?php foreach ($courts as $court): ?>

            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($court['name']) ?>
                        </h5>

                        <p>
                            Type:
                            <?= htmlspecialchars($court['type']) ?>
                        </p>

                        <p>
                            Normal Rate:
                            RM<?= number_format($court['normalRate'], 2) ?>
                        </p>

                        <p>
                            Peak Rate:
                            RM<?= number_format($court['peakRate'], 2) ?>
                        </p>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>