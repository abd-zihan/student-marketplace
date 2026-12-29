<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

$errors = [];
$title = $message = $audience = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["announcementTitle"] ?? "");
    $message = trim($_POST["announcementText"] ?? "");
    $audience = $_POST["announcementAudience"] ?? "";

    if ($title === "") {
        $errors["title"] = "Please enter a title.";
    } elseif (strlen($title) < 3 || strlen($title) > 100) {
        $errors["title"] = "Title must be 3 to 100 characters.";
    }
    if ($message === "") {
        $errors["message"] = "Please enter a message.";
    } elseif (strlen($message) < 10 || strlen($message) > 500) {
        $errors["message"] = "Message must be 10 to 500 characters.";
    }
    if (!in_array($audience, ["all", "buyer", "seller"], true)) {
        $errors["audience"] = "Please select an audience.";
    }

    if (empty($errors)) {
        publish_announcement([$title, $message, $audience]);
        flash_set("announcement", "New announcement was published.");
        header("Location: admin-announcements.php");
        exit();
    }
}

$msg = flash_get("announcement");
$list = published_announcements();
$audienceNames = ["all" => "All Users", "buyer" => "Buyers Only", "seller" => "Sellers Only"];

require __DIR__ . "/../View/admin-announcements.php";
