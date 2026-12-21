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

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    public static function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        $courts = require __DIR__ . '/../../data/courts.php';

        if (!isset($courts[$courtId])) {
            throw new InvalidArgumentException(
                'Invalid court ID.'
            );
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException(
                'Booking must be between 1 and 4 hours.'
            );
        }

        if (!preg_match('/^([01][0-9]|2[0-3]):00$/', $startTime)) {
            throw new InvalidArgumentException(
                'Invalid start time.'
            );
        }

        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour < 8 || ($startHour + $hours) > 22) {
            throw new InvalidArgumentException(
                'Booking must be between 08:00 and 22:00.'
            );
        }

        $court = $courts[$courtId];
        $totalFee = 0.0;

        for ($i = 0; $i < $hours; $i++) {

            $currentHour = $startHour + $i;

            if ($currentHour >= 17 && $currentHour < 22) {
                $totalFee += $court['peakRate'];
            } else {
                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}