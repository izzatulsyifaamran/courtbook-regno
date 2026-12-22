<?php
/*
 * Full Name: Nur Izzatul Syifa Binti Amran
 * Student Reg. Number: [18DIT25F1153]
 * Class: [DIT4C]
 * Track & Group: [SW4_G2]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

// Set timezone
date_default_timezone_set('Asia/Kuala_Lumpur');

// Session cookie security
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}