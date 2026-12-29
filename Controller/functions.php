<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/market_model.php";
require_once __DIR__ . "/../Model/page_model.php";

if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.use_strict_mode", "1");
    session_set_cookie_params([
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
}

header("Cache-Control: no-store, max-age=0");
header("X-Content-Type-Options: nosniff");

// Forms in this application only accept single text values.
foreach ([$_GET, $_POST] as $fields) {
    foreach ($fields as $value) {
        if (!is_string($value) || str_contains($value, "\0")) {
            http_response_code(400);
            exit("Invalid form input.");
        }
    }
}

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    !hash_equals($_SESSION["csrf"], (string) ($_POST["csrf"] ?? ""))
) {
    http_response_code(403);
    exit("Invalid form token. Reload the page and try again.");
}

function csrf_field()
{
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION["csrf"]) . '">';
}

function require_member()
{
    require_login();
    if (!in_array($_SESSION["role"], ["buyer", "seller"], true)) {
        header("Location: admin.php");
        exit();
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function order_status_label($status)
{
    if ($status === "pending") {
        return "Pending Verification";
    }
    return ucfirst($status);
}

function home_for($role)
{
    if ($role === "admin") {
        return "admin.php";
    }
    if ($role === "seller") {
        return "seller.php";
    }
    return "browse.php";
}

function require_login($role = null)
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
    }
    $account = account_status($_SESSION["user_id"]);
    if (!$account || $account["status"] === "suspended") {
        header("Location: logout.php");
        exit();
    }
    $_SESSION["role"] = $account["role"];
    if ($role !== null && $_SESSION["role"] !== $role) {
        header("Location: " . home_for($_SESSION["role"]));
        exit();
    }
}

// Always validate quantities and current prices against MySQL at checkout.
function load_cart()
{
    if (isset($_SESSION["cart"])) {
        return $_SESSION["cart"];
    }
    $saved = [];
    $cookie = $_COOKIE["sm_cart_" . $_SESSION["user_id"]] ?? "";
    if (is_string($cookie)) {
        parse_str($cookie, $saved);
    }
    $cart = [];
    foreach ($saved as $id => $qty) {
        if (count($cart) >= 30) {
            break;
        }
        if (
            is_numeric($id) &&
            (int) $id > 0 &&
            is_string($qty) &&
            ctype_digit($qty) &&
            (int) $qty >= 1 &&
            (int) $qty <= 100000
        ) {
            $cart[(int) $id] = (int) $qty;
        }
    }
    $_SESSION["cart"] = $cart;
    return $cart;
}

function save_cart($cart)
{
    $_SESSION["cart"] = $cart;
    setcookie("sm_cart_" . $_SESSION["user_id"], http_build_query($cart), [
        "expires" => $cart ? time() + 86400 * 30 : time() - 3600,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function flash_set($key, $message)
{
    $_SESSION["flash"][$key] = $message;
}

function flash_get($key)
{
    $msg = $_SESSION["flash"][$key] ?? "";
    unset($_SESSION["flash"][$key]);
    return $msg;
}

function check_fullname($name, &$errors, $key = "fullname")
{
    if ($name === "") {
        $errors[$key] = "Full name is required.";
    } elseif (strlen($name) < 3 || strlen($name) > 50) {
        $errors[$key] = "Name must be 3 to 50 characters.";
    } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $name)) {
        $errors[$key] = "Only letters, spaces, dot, apostrophe and hyphen are allowed.";
    }
}

function check_email($email, &$errors, $key = "email")
{
    if ($email === "") {
        $errors[$key] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[$key] = "Invalid email format.";
    }
}

function check_password($password, &$errors)
{
    if (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters.";
    } elseif (strlen($password) > 72) {
        $errors["password"] = "Password cannot exceed 72 bytes.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $errors["password"] = "Password needs at least one capital letter.";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $errors["password"] = "Password needs at least one small letter.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Password needs at least one number.";
    } elseif (!preg_match("/[^A-Za-z0-9]/", $password)) {
        $errors["password"] = "Password needs at least one special character.";
    }
}

function check_phone($phone, &$errors, $key = "phone")
{
    if ($phone === "") {
        $errors[$key] = "Phone number is required.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors[$key] = "Phone must be 11 digits and start with 013 to 019.";
    }
}

// Accepts "P101" or "101" and returns the number (or 0 if invalid).
function parse_id($text, $prefix)
{
    if (preg_match("/^" . $prefix . "?([0-9]+)$/i", trim($text), $m)) {
        return (int) $m[1];
    }
    return 0;
}

function check_image($file, &$errors, $key)
{
    if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return;
    }
    if (!is_string($file["name"]) || !is_string($file["tmp_name"])) {
        $errors[$key] = "Please select one image.";
        return;
    }
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if ($file["error"] !== UPLOAD_ERR_OK) {
        $errors[$key] = "Image upload failed. Please try again.";
    } elseif ($file["size"] > 2 * 1024 * 1024) {
        $errors[$key] = "Image must be 2 MB or smaller.";
    } elseif (!in_array($ext, ["jpg", "jpeg", "png"], true)) {
        $errors[$key] = "Only JPG and PNG images are allowed.";
    } elseif (!in_array(mime_content_type($file["tmp_name"]), ["image/jpeg", "image/png"], true)) {
        $errors[$key] = "The file is not a real image.";
    }
}

function has_product_image($path)
{
    return $path && str_starts_with($path, "uploads/") && is_file(__DIR__ . "/../" . $path);
}

function move_image($file)
{
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $newName = "product_" . bin2hex(random_bytes(16)) . "." . $ext;
    if (!move_uploaded_file($file["tmp_name"], __DIR__ . "/../uploads/" . $newName)) {
        throw new RuntimeException("Image could not be saved. Check uploads folder.");
    }
    return "uploads/" . $newName;
}
