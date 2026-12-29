<?php
session_start();
if (($_SESSION["role"] ?? "") === "buyer" && isset($_SESSION["user_id"], $_SESSION["cart"])) {
    $cart = $_SESSION["cart"];
    setcookie("sm_cart_" . $_SESSION["user_id"], http_build_query($cart), [
        "expires" => $cart ? time() + 86400 * 30 : time() - 3600,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}
$_SESSION = [];
setcookie(session_name(), "", time() - 3600, "/");
session_destroy();
header("Cache-Control: no-store");
header("Location: login.php?logout=1");
exit();
