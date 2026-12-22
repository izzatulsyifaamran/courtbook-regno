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

require_once __DIR__ . '/config.php';

// Check if user is logged in
if (!isset($_SESSION['userEmail'])) {
    header('Location: login.php');
    exit;
}

// Session timeout after 10 minutes
$timeoutDuration = 600;

if (isset($_SESSION['lastActivity'])) {

    if (time() - $_SESSION['lastActivity'] > $timeoutDuration) {

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax'
            ]);
        }

        session_destroy();

        header('Location: login.php?status=timeout');
        exit;
    }
}

// Update last activity
$_SESSION['lastActivity'] = time();
