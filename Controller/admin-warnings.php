<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

$errors = [];
$warningUser = $warningReason = $warningAction = "";

$users = warning_recipients();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $warningUser = $_POST["warningUser"] ?? "";
    $warningReason = trim($_POST["warningReason"] ?? "");
    $warningAction = $_POST["warningAction"] ?? "";

    $validIds = [];
    foreach ($users as $user) {
        $validIds[] = (string) $user["id"];
    }
    if (!in_array($warningUser, $validIds, true)) {
        $errors["warningUser"] = "Please select a valid user.";
    }
    if ($warningReason === "") {
        $errors["warningReason"] = "Please enter a reason.";
    } elseif (strlen($warningReason) < 5 || strlen($warningReason) > 255) {
        $errors["warningReason"] = "Reason must be 5 to 255 characters.";
    }
    if (!in_array($warningAction, ["warning", "suspend", "unsuspend"], true)) {
        $errors["warningAction"] = "Please select a valid action.";
    }

    if (empty($errors)) {
        insert_warning([(int) $warningUser, $warningAction, $warningReason]);
        if ($warningAction === "suspend") {
            suspend_user([(int) $warningUser]);
        } elseif ($warningAction === "unsuspend") {
            activate_user([(int) $warningUser]);
        }
        flash_set("warning", "Warning was submitted.");
        header("Location: admin-warnings.php");
        exit();
    }
}

$msg = flash_get("warning");
$history = warning_history();
$actionNames = ["warning" => "Warning", "suspend" => "Suspension", "unsuspend" => "Remove Suspension"];

require __DIR__ . "/../View/admin-warnings.php";
