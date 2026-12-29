<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

$id = $_SESSION["user_id"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["profileName"] ?? "");
    $email = trim($_POST["profileEmail"] ?? "");
    $phone = trim($_POST["profilePhone"] ?? "");

    check_fullname($name, $errors, "name");
    check_email($email, $errors);
    check_phone($phone, $errors);

    if (!isset($errors["email"]) && email_used_by_other([$email, $id])) {
        $errors["email"] = "This email is already used by another account.";
    }

    if (empty($errors)) {
        update_user_profile([$name, $email, $phone, $id]);
        $_SESSION["user_name"] = $name;
        flash_set("adminprofile", "Profile was updated.");
        header("Location: admin-profile.php");
        exit();
    }
    $admin = ["fullname" => $name, "email" => $email, "phone" => $phone];
} else {
    $admin = admin_profile_data([$id]);
}
$msg = flash_get("adminprofile");

require __DIR__ . "/../View/admin-profile.php";
