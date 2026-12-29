<?php
require_once __DIR__ . "/functions.php";
require_login("buyer");

$product = cart_product((int) ($_GET["id"] ?? 0));
if (!$product) {
    http_response_code(404);
    exit("Product unavailable.");
}
$error = "";
$notice = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reason = trim($_POST["reason"] ?? "");
    if (strlen($reason) < 5 || strlen($reason) > 255) {
        $error = "Enter a reason (5 to 255 characters).";
    } else {
        insert_report([$_SESSION["user_id"], $product["id"], $reason]);
        flash_set("report", "Report submitted.");
        header("Location: report.php?id=" . $product["id"]);
        exit();
    }
}
$notice = flash_get("report");
$title = "Report product";

require __DIR__ . "/../View/report.php";
