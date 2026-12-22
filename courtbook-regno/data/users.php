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

// Three test accounts
return [
    [
        'email' => 'student1@courtbook.test',
        'password' => password_hash('Student123!', PASSWORD_DEFAULT)
    ],
    [
        'email' => 'student2@courtbook.test',
        'password' => password_hash('Student456!', PASSWORD_DEFAULT)
    ],
    [
        'email' => 'student3@courtbook.test',
        'password' => password_hash('Student789!', PASSWORD_DEFAULT)
    ]
];