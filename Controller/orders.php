<?php
require_once __DIR__ . "/functions.php";
require_member();

$id = $_SESSION["user_id"];
$role = $_SESSION["role"];
$error = "";
$notice = flash_get("orders");
if ($_SERVER["REQUEST_METHOD"] === "POST" && $role === "seller") {
    try {
        change_order_status((int) ($_POST["id"] ?? 0), $id, $_POST["status"] ?? "");
        flash_set("orders", "Order status updated.");
        header("Location: orders.php");
        exit();
    } catch (mysqli_sql_exception $ex) {
        $error = "Could not update order.";
    } catch (Exception $ex) {
        $error = $ex->getMessage();
    }
}
$orders = my_orders($role, $id);
$title = $role === "seller" ? "Orders and Payment Verification" : "My Orders";

require __DIR__ . "/../View/orders.php";
