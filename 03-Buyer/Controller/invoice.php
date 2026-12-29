<?php
require_once __DIR__ . "/functions.php";
require_member();

$order = find_order([(int) ($_GET["id"] ?? 0)]);
$userId = $_SESSION["user_id"];
$isBuyer = $order && $order["buyer_id"] == $userId;
$isSeller = $order && $order["seller_id"] == $userId;
if (!$isBuyer && !$isSeller) {
    http_response_code(404);
    exit("Order not found.");
}
$items = order_items($order["id"]);
$title = "Invoice #" . $order["id"];

require __DIR__ . "/../View/invoice.php";
