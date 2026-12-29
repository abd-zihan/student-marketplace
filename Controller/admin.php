<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

$summary = count_users();
$totalUsers = $summary["c"];
$totalProducts = count_products()["c"];
$pending = count_pending_verifications()["c"];
$reports = count_pending_reports()["c"];
$buyers = (int) count_users_by_role("buyer")["c"];
$sellers = (int) count_users_by_role("seller")["c"];
$totalOrders = count_orders()["c"];
$pendingPayments = count_pending_payments()["c"];

$today = new DateTimeImmutable($summary["today"]);
$week = array_fill(0, 7, 0);
foreach (weekly_registrations() as $row) {
    $week[6 - $row["days_ago"]] = (int) $row["total"];
}
$peak = max(1, max($week));
$points = [];
$labels = [];
foreach ($week as $day => $count) {
    $x = 30 + $day * 80;
    $y = 145 - round((110 * $count) / $peak);
    $points[] = "$x,$y";
    $daysBack = 6 - $day;
    $labels[] = [
        "x" => $x,
        "y" => $y,
        "count" => $count,
        "date" => $today->modify("-$daysBack days")->format("M j"),
    ];
}

require __DIR__ . "/../View/admin.php";
