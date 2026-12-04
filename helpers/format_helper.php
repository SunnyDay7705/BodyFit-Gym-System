<?php
/**
 * Format Helpers
 */

function formatDate(string $date): string
{
    return date('M d, Y', strtotime($date));
}

function formatDateTime(string $datetime): string
{
    return date('M d, Y h:i A', strtotime($datetime));
}

function formatDuration(string $checkin, ?string $checkout): string
{
    if (!$checkout) {
        return '—';
    }
    $secs = max(0, strtotime($checkout) - strtotime($checkin));
    return floor($secs / 3600) . 'h ' . floor(($secs % 3600) / 60) . 'm';
}

function formatMoney(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

function statusBadge(string $status): string
{
    $map = [
        'active'    => 'badge-success',
        'expired'   => 'badge-danger',
        'suspended' => 'badge-warning',
        'paid'      => 'badge-success',
        'pending'   => 'badge-warning',
        'failed'    => 'badge-danger',
    ];
    $class = $map[$status] ?? 'badge-secondary';
    return '<span class="badge ' . $class . '">' . ucfirst($status) . '</span>';
}

function daysUntilExpiry(string $expiryDate): int
{
    $now = new DateTime();
    $expiry = new DateTime($expiryDate);
    $diff = $now->diff($expiry);
    return $diff->invert ? -$diff->days : $diff->days;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}