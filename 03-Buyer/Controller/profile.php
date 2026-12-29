<?php
require_once __DIR__ . "/functions.php";
require_member();

$role = $_SESSION["role"];
$id = $_SESSION["user_id"];

$errors = [];
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "update") {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");

        check_fullname($name, $errors, "name");
        check_email($email, $errors);
        check_phone($phone, $errors);

        if (!isset($errors["email"]) && email_used_by_other([$email, $id])) {
            $errors["email"] = "This email is already used by another account.";
        }

        if (empty($errors)) {
            $previous = user_profile_data([$id]);
            update_user_profile([$name, $email, $phone, $id]);
            if (($_COOKIE["remember_email"] ?? "") === $previous["email"]) {
                setcookie("remember_email", $email, [
                    "expires" => time() + 86400 * 30,
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax",
                ]);
            }
            $_SESSION["user_name"] = $name;
            flash_set("profile", "Profile updated successfully.");
            header("Location: profile.php");
            exit();
        }
        $user = ["fullname" => $name, "email" => $email, "phone" => $phone, "role" => $role];
    }

    if ($action === "password") {
        $current = $_POST["current_password"] ?? "";
        $new = $_POST["new_password"] ?? "";
        $account = find_password([$id]);
        if (!password_verify($current, $account["password_hash"])) {
            $errors["password"] = "Current password is incorrect.";
        } else {
            check_password($new, $errors);
        }
        if (!$errors && $new !== ($_POST["confirm_password"] ?? "")) {
            $errors["password"] = "New passwords do not match.";
        }
        if (!$errors) {
            update_password([password_hash($new, PASSWORD_DEFAULT), $id]);
            session_regenerate_id(true);
            flash_set("profile", "Password changed.");
            header("Location: profile.php#password");
            exit();
        }
    }

    if ($action === "payment" && $role === "seller") {
        $bkash = trim($_POST["bkash"] ?? "");
        $nagad = trim($_POST["nagad"] ?? "");
        foreach ([$bkash, $nagad] as $number) {
            if ($number !== "") {
                check_phone($number, $errors, "payment");
            }
        }
        if (!$errors) {
            save_payment_numbers([$id, $bkash, $nagad]);
            flash_set("profile", "Payment numbers saved.");
            header("Location: profile.php#payment");
            exit();
        }
    }

    if ($action === "delete" && $role === "buyer") {
        if (buyer_has_orders([$id])) {
            $errors["delete"] = "Account has order history. Contact admin.";
        } else {
            delete_user([$id]);
            save_cart([]);
            setcookie("remember_email", "", time() - 3600, "/");
            session_unset();
            session_destroy();
            header("Location: logout.php");
            exit();
        }
    }
}

if (!isset($user)) {
    $user = user_profile_data([$id]);
}
$msg = flash_get("profile");
$numbers = $role === "seller" ? payment_numbers($id) : [];
$verification = my_verification($id);

require __DIR__ . "/../View/profile.php";
