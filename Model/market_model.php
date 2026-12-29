<?php
function available_products($search = "")
{
    $like = "%" . $search . "%";
    return fetch_all(
        "SELECT p.* FROM products p JOIN users u ON u.id=p.seller_id
        LEFT JOIN sm_verifications v ON v.user_id=u.id
        WHERE p.status='approved' AND p.quantity>0 AND u.status='active'
        AND (v.user_id IS NULL OR v.status='approved')
        AND (p.image IS NULL OR p.image NOT LIKE 'images/%')
        AND (p.name LIKE ? OR p.category LIKE ?) ORDER BY p.id DESC",
        "ss",
        [$like, $like],
    );
}

function cart_product($id)
{
    return fetch_one(
        "SELECT p.*, u.fullname AS seller
        FROM products p
        JOIN users u ON u.id = p.seller_id
        LEFT JOIN sm_verifications v ON v.user_id = u.id
        WHERE (v.user_id IS NULL OR v.status = 'approved')
        AND p.id = ? AND p.status = 'approved' AND p.quantity > 0 AND u.status = 'active'
        AND (p.image IS NULL OR p.image NOT LIKE 'images/%')",
        "i",
        [$id],
    );
}

function payment_numbers($id)
{
    return fetch_one("SELECT * FROM sm_payment_numbers WHERE seller_id=?", "i", [$id]) ?? [
        "bkash" => "",
        "nagad" => "",
    ];
}

function my_orders($role, $id)
{
    if ($role === "seller") {
        return fetch_all("SELECT * FROM sm_orders WHERE seller_id=? ORDER BY id DESC", "i", [$id]);
    }
    return fetch_all("SELECT * FROM sm_orders WHERE buyer_id=? ORDER BY id DESC", "i", [$id]);
}

function order_items($id)
{
    return fetch_all("SELECT * FROM sm_order_items WHERE order_id=?", "i", [$id]);
}

function my_verification($id)
{
    return fetch_one("SELECT * FROM sm_verifications WHERE user_id=?", "i", [$id]);
}

function can_trade($id)
{
    $v = my_verification($id);
    return !$v || $v["status"] === "approved";
}

function my_announcements($role)
{
    return fetch_all(
        "SELECT title,message,created_at FROM announcements WHERE audience='all' OR audience=? ORDER BY id DESC",
        "s",
        [$role],
    );
}

function my_warnings($id)
{
    return fetch_all("SELECT action,reason FROM warnings WHERE user_id=? ORDER BY id DESC", "i", [$id]);
}
// Calculate in paisa so the cart and invoice use the same rounding.
function item_total($price, $quantity)
{
    return (int) round($price * 100) * $quantity;
}

// Keep the stock locked until the entire order is saved or rolled back.
function locked_product($productId, $quantity)
{
    $product = fetch_one(
        "SELECT p.*, u.status AS seller_status
        FROM products p JOIN users u ON u.id = p.seller_id
        WHERE p.id = ? FOR UPDATE",
        "i",
        [$productId],
    );

    if (!$product || $product["status"] !== "approved") {
        throw new Exception("Product unavailable. Please review your cart.");
    }
    if ($product["seller_status"] !== "active" || !can_trade($product["seller_id"])) {
        throw new Exception("Seller unavailable. Please review your cart.");
    }
    if ($quantity < 1 || $quantity > $product["quantity"]) {
        throw new Exception("Stock changed. Please review your cart.");
    }
    return $product;
}

function create_order($buyer, $cart, $method, $number, $transaction, $expectedTotal, $location)
{
    global $conn;
    if (!preg_match("/[\p{L}\p{N}]/u", $location) || mb_strlen($location, "UTF-8") > 255) {
        throw new Exception("Enter a delivery address or pickup point (up to 255 characters).");
    }
    if (!can_trade($buyer)) {
        throw new Exception("Student verification required before checkout.");
    }

    $conn->begin_transaction();
    try {
        $products = [];
        $total = 0;
        $seller = 0;
        ksort($cart);
        foreach ($cart as $productId => $quantity) {
            $product = locked_product($productId, $quantity);
            if ($seller && $seller != $product["seller_id"]) {
                throw new Exception("Checkout one seller at a time.");
            }
            $seller = $product["seller_id"];
            $total += item_total($product["price"], $quantity);
            $products[$productId] = $product;
        }

        if (!$products || $total !== $expectedTotal) {
            throw new Exception("Cart price changed. Review before sending payment.");
        }
        $numbers = payment_numbers($seller);
        if (!$number || ($numbers[$method] ?? "") !== $number) {
            throw new Exception("Payment number changed. Contact seller before paying.");
        }

        $sql = "INSERT INTO sm_orders
            (buyer_id, seller_id, total, method, payment_number, transaction_id, delivery_location)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
        run($sql, "iidssss", [$buyer, $seller, $total / 100, $method, $number, $transaction, $location]);
        $orderId = $conn->insert_id;

        foreach ($products as $productId => $product) {
            $quantity = $cart[$productId];
            $sql = "INSERT INTO sm_order_items (order_id, product_id, name, price, quantity)
                    VALUES (?, ?, ?, ?, ?)";
            run($sql, "iisdi", [$orderId, $productId, $product["name"], $product["price"], $quantity]);
            run("UPDATE products SET quantity = quantity - ? WHERE id = ?", "ii", [
                $quantity,
                $productId,
            ]);
        }
        $conn->commit();
        return $orderId;
    } catch (Throwable $ex) {
        $conn->rollback();
        throw $ex;
    }
}

function change_order_status($id, $seller, $action)
{
    global $conn;
    $conn->begin_transaction();
    try {
        $order = fetch_one(
            "SELECT status FROM sm_orders WHERE id = ? AND seller_id = ? FOR UPDATE",
            "ii",
            [$id, $seller],
        );
        $status = $order["status"] ?? "";
        $canReview = $status === "pending" && in_array($action, ["verified", "rejected"], true);
        $canComplete = $status === "verified" && $action === "completed";
        if (!$canReview && !$canComplete) {
            throw new Exception("Invalid order action.");
        }

        if ($action === "rejected") {
            foreach (order_items($id) as $item) {
                $sql = "UPDATE products SET quantity = quantity + ? WHERE id = ? AND seller_id = ?";
                run($sql, "iii", [$item["quantity"], $item["product_id"], $seller]);
            }
        }
        run("UPDATE sm_orders SET status = ? WHERE id = ? AND seller_id = ?", "sii", [
            $action,
            $id,
            $seller,
        ]);
        $conn->commit();
    } catch (Throwable $ex) {
        $conn->rollback();
        throw $ex;
    }
}
