<?php
require_once __DIR__ . "/functions.php";
require_login("buyer");

$cart = load_cart();
$error = "";
$notice = flash_get("cart");
$buyerId = $_SESSION["user_id"];
$canTrade = can_trade($buyerId);
$location = "";

function quantity_error($cart, $id, $quantity)
{
    $product = cart_product($id);
    if (!$product || $quantity < 1 || $quantity > $product["quantity"]) {
        return "Product unavailable or quantity exceeds stock.";
    }
    if (!isset($cart[$id]) && count($cart) >= 30) {
        return "Cart limit is 30 different products.";
    }
    foreach ($cart as $productId => $amount) {
        $existing = cart_product($productId);
        if ($existing && $existing["seller_id"] != $product["seller_id"]) {
            return "Please checkout or clear your cart before buying from another seller.";
        }
    }
    return "";
}

function valid_checkout($quote, $cart, $method, $transaction, $token)
{
    if (empty($quote["valid"]) || $quote["cart"] !== $cart) {
        return false;
    }
    if (!in_array($method, ["bkash", "nagad"], true) || empty($quote["numbers"][$method])) {
        return false;
    }
    if (!preg_match('/^[A-Z0-9]{5,40}$/', $transaction)) {
        return false;
    }
    return hash_equals($quote["token"], $token);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);

    if (!$canTrade && in_array($action, ["add", "quantity", "checkout"], true)) {
        flash_set("verification", "Student verification is required before buying.");
        header("Location: verification.php");
        exit();
    }

    if ($action === "checkout") {
        $location = trim($_POST["delivery_location"] ?? "");
        $method = $_POST["method"] ?? "";
        $transaction = strtoupper(trim($_POST["transaction"] ?? ""));
        $quote = $_SESSION["payment_quote"] ?? [];
        $token = $_POST["quote"] ?? "";

        if (!valid_checkout($quote, $cart, $method, $transaction, $token)) {
            $error = "Review checkout and provide a valid payment method and transaction ID.";
        } else {
            try {
                $number = $quote["numbers"][$method];
                $orderId = create_order(
                    $buyerId,
                    $cart,
                    $method,
                    $number,
                    $transaction,
                    $quote["total"],
                    $location,
                );
                save_cart([]);
                unset($_SESSION["payment_quote"]);
                header("Location: invoice.php?id=" . $orderId);
                exit();
            } catch (mysqli_sql_exception $ex) {
                $error = "Order could not be saved. Contact seller before paying again.";
                if ($ex->getCode() === 1062) {
                    $error = "This transaction ID has already been submitted for this payment number.";
                }
            } catch (Exception $ex) {
                $error = $ex->getMessage();
            }
        }
    } else {
        if ($action === "remove") {
            unset($cart[$id]);
        } elseif ($action === "clear") {
            $cart = [];
        } elseif ($action === "add" || $action === "quantity") {
            if ($action === "add") {
                $quantity = ($cart[$id] ?? 0) + 1;
            } else {
                $quantity = filter_var($_POST["quantity"] ?? "", FILTER_VALIDATE_INT);
            }
            $error = quantity_error($cart, $id, $quantity);
            if (!$error) {
                $cart[$id] = $quantity;
            }
        }

        if (!$error) {
            save_cart($cart);
        }
        if ($action === "add") {
            flash_set("browse", $error ?: "Product added to cart.");
            if ($error) {
                flash_set("browse_error", "1");
            }
            $search = trim($_POST["search"] ?? "");
            $url = "browse.php";
            if ($search !== "") {
                $url .= "?q=" . urlencode($search);
            }
            header("Location: " . $url);
            exit();
        }
        if (!$error) {
            if ($action === "quantity") {
                flash_set("cart", "Cart updated.");
            }
            header("Location: cart.php");
            exit();
        }
    }
}

$items = [];
$total = 0;
$valid = true;
$seller = 0;
foreach ($cart as $productId => $quantity) {
    $product = cart_product($productId);
    $items[] = ["id" => $productId, "product" => $product, "quantity" => $quantity];
    if (!$product || $quantity > $product["quantity"] || ($seller && $seller != $product["seller_id"])) {
        $valid = false;
        continue;
    }
    $seller = $product["seller_id"];
    $total += item_total($product["price"], $quantity);
}
$numbers = $seller ? payment_numbers($seller) : ["bkash" => "", "nagad" => ""];
$quoteToken = bin2hex(random_bytes(16));
$_SESSION["payment_quote"] = [
    "cart" => $cart,
    "total" => $total,
    "numbers" => $numbers,
    "token" => $quoteToken,
    "valid" => $valid && $canTrade && !empty($cart),
];
$cartCount = array_sum($cart);
$title = "Cart and Checkout";

require __DIR__ . "/../View/cart.php";
