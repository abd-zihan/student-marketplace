<?php
require_once __DIR__ . "/functions.php";
require_login("buyer");

$search = trim((string) ($_GET["q"] ?? ""));
$search = substr($search, 0, 100);
$products = available_products($search);
$cartCount = array_sum(load_cart());
$canTrade = can_trade($_SESSION["user_id"]);
$notice = flash_get("browse");
$isError = flash_get("browse_error");

require __DIR__ . "/../View/browse.php";
