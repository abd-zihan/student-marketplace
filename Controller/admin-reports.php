<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    mark_report_reviewed([(int) ($_POST["id"] ?? 0)]);
    header("Location: admin-reports.php");
    exit();
}
$list = all_reports();

require __DIR__ . "/../View/admin-reports.php";
