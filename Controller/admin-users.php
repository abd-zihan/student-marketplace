<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

$search = trim($_GET["q"] ?? "");
$users = all_users($search);

$colors = [
    "Class 9" => "#3275df",
    "Class 10" => "#0c9885",
    "Class 11" => "#ed657e",
    "Class 12" => "#f3ab32",
    "BSc" => "#7044dc",
    "MSc" => "#394269",
];
$counts = [];
foreach ($colors as $level => $color) {
    $counts[$level] = 0;
}
foreach (users_by_study_level() as $row) {
    $level = $row["study_level"];
    if (isset($counts[$level])) {
        $counts[$level] = (int) $row["total"];
    }
}

$studentTotal = array_sum($counts);
$leaders = array_keys($counts, max($counts));
$slices = [];
$running = 0;
foreach ($counts as $level => $count) {
    if (!$count) {
        continue;
    }
    $start = ($running * 100) / $studentTotal;
    $running += $count;
    $end = ($running * 100) / $studentTotal;
    $slices[] = "$colors[$level] $start% $end%";
}

require __DIR__ . "/../View/admin-users.php";
