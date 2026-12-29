<?php
require_once __DIR__ . "/functions.php";
header("Content-Type: application/json");

$account = isset($_SESSION["user_id"]) ? account_status($_SESSION["user_id"]) : null;
if (!$account || $account["role"] !== "buyer" || $account["status"] !== "active") {
    echo json_encode(["error" => "Please log in first"]);
    exit();
}

$id = (int) ($_GET["id"] ?? 0);

$product = find_product_details([$id]);

if ($product) {
    echo json_encode($product);
} else {
    echo json_encode(["error" => "Product not found"]);
}
