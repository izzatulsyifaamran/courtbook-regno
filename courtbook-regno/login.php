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

$users = require __DIR__ . '/data/users.php';

$error = '';
$email = '';

if (!isset($_SESSION['loginAttempts'])) {
    $_SESSION['loginAttempts'] = 0;
}

if (!isset($_SESSION['lockoutUntil'])) {
    $_SESSION['lockoutUntil'] = 0;
}

$remainingTime = max(0, $_SESSION['lockoutUntil'] - time());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $password = (string) filter_input(INPUT_POST, 'password');

    $remainingTime = max(0, $_SESSION['lockoutUntil'] - time());

    if ($remainingTime > 0) {

        $error = 'Too many failed login attempts. Please wait '
               . $remainingTime . ' seconds.';

    } else {

        if ($_SESSION['lockoutUntil'] > 0) {
            $_SESSION['loginAttempts'] = 0;
            $_SESSION['lockoutUntil'] = 0;
        }

        $validUser = null;

        foreach ($users as $user) {

            if ($user['email'] === $email &&
                password_verify($password, $user['password'])) {

                $validUser = $user;
                break;
            }
        }

        if ($validUser !== null) {

            session_regenerate_id(true);

            $_SESSION['userEmail'] = $validUser['email'];
            $_SESSION['lastActivity'] = time();

            $_SESSION['loginAttempts'] = 0;
            $_SESSION['lockoutUntil'] = 0;

            header('Location: index.php');
            exit;

        } else {

            $_SESSION['loginAttempts']++;

            if ($_SESSION['loginAttempts'] >= 3) {

                $_SESSION['lockoutUntil'] = time() + 300;
                $remainingTime = 300;

                $error = 'Too many failed login attempts. Please wait '
                       . $remainingTime . ' seconds.';

            } else {

                $error = 'Invalid email or password.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5" style="max-width: 500px;">

    <h2 class="mb-4">CourtBook Login</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'timeout'): ?>

        <div class="alert alert-warning">
            Your session has expired due to inactivity.
            Please log in again.
        </div>

    <?php endif; ?>

    <?php if ($remainingTime > 0 && $error === ''): ?>

        <div class="alert alert-danger">
            Too many failed login attempts.
            Please wait <?= (int) $remainingTime ?> seconds.
        </div>

    <?php elseif ($error !== ''): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?= htmlspecialchars($email) ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Log In
        </button>

    </form>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>