<?php
require_once __DIR__ . "/functions.php";

if (isset($_SESSION["user_id"])) {
    header("Location: " . home_for($_SESSION["role"]));
    exit();
}

$fullname = $email = $phone = $dob = $studyLevel = $gender = $role = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $studyLevel = $_POST["studyLevel"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirmPassword"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $role = $_POST["role"] ?? "";

    check_fullname($fullname, $errors);
    check_email($email, $errors);
    check_phone($phone, $errors);

    $date = DateTime::createFromFormat("Y-m-d", $dob);
    if (!$date || $date->format("Y-m-d") !== $dob) {
        $errors["dob"] = "Please enter a valid date of birth.";
    } elseif ($date > new DateTime()) {
        $errors["dob"] = "Date of birth cannot be in the future.";
    }

    $levels = ["Class 9", "Class 10", "Class 11", "Class 12", "BSc", "MSc"];
    if (!in_array($studyLevel, $levels, true)) {
        $errors["studyLevel"] = "Please select your class or study level.";
    }

    check_password($password, $errors);
    if ($password !== $confirm) {
        $errors["confirmPassword"] = "Password and Confirm Password do not match.";
    }

    if (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors["gender"] = "Please select your gender.";
    }
    if (!in_array($role, ["Buyer", "Seller"], true)) {
        $errors["role"] = "Please select your role.";
    }
    if (!isset($_POST["terms"])) {
        $errors["terms"] = "Please agree to the Terms and Conditions.";
    }

    if (!isset($errors["email"]) && email_exists([$email])) {
        $errors["email"] = "This email is already registered.";
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        insert_user([$fullname, $email, $phone, $dob, $studyLevel, $gender, strtolower($role), $hash]);
        flash_set(
            "login",
            "Registration successful! Log in and complete student verification before trading.",
        );
        header("Location: login.php");
        exit();
    }
}

require __DIR__ . "/../View/registration.php";
