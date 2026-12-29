<?php
require_once __DIR__ . "/functions.php";

if (isset($_SESSION["user_id"])) {
    header("Location: " . home_for($_SESSION["role"]));
    exit();
}

$error = "";
$notice = flash_get("login");
if (isset($_GET["deleted"])) {
    $notice = "Your account was deleted.";
}

$email = $_COOKIE["remember_email"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "") {
        $error = "Please enter your email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif ($password === "") {
        $error = "Please enter your password.";
    } else {
        $user = find_login_user([$email]);

        if (!$user || !password_verify($password, $user["password_hash"])) {
            $error = "Invalid email or password.";
        } elseif ($user["status"] === "suspended") {
            $error = "Your account is suspended. Please contact the admin.";
        } else {
            session_regenerate_id(true);
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
            $_SESSION["user_id"] = (int) $user["id"];
            $_SESSION["user_name"] = $user["fullname"];
            $_SESSION["role"] = $user["role"];

            if (isset($_POST["remember"])) {
                setcookie("remember_email", $email, [
                    "expires" => time() + 86400 * 30,
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax",
                ]);
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            header("Location: " . home_for($user["role"]));
            exit();
        }
    }
}

require __DIR__ . "/../View/login.php";
