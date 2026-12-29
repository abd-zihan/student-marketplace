<?php
require_once __DIR__ . "/functions.php";
require_login("seller");

$sellerId = $_SESSION["user_id"];
$canTrade = can_trade($sellerId);

$categories = ["textbooks", "calculators", "laptops", "electronics", "stationery"];
$conditions = ["new", "used"];

$err = ["add" => [], "edit" => [], "delete" => [], "stock" => [], "request" => []];
$old = [];

// $minQty is 1 for Add and 0 for Edit.
function check_product($productForm, $minQty, &$errors, $categories, $conditions)
{
    if ($productForm["product_name"] === "") {
        $errors["name"] = "Please enter the product name.";
    } elseif (strlen($productForm["product_name"]) < 3 || strlen($productForm["product_name"]) > 100) {
        $errors["name"] = "Product name must be 3 to 100 characters.";
    }
    if (!in_array($productForm["category"], $categories, true)) {
        $errors["category"] = "Please select a valid category.";
    }
    if (!in_array($productForm["condition"], $conditions, true)) {
        $errors["condition"] = "Please select the product condition.";
    }
    if ($productForm["price"] === "") {
        $errors["price"] = "Please enter the price.";
    } elseif (
        filter_var($productForm["price"], FILTER_VALIDATE_FLOAT) === false ||
        $productForm["price"] < 0 ||
        $productForm["price"] > 10000000
    ) {
        $errors["price"] = "Price must be a number from 0 to 10,000,000.";
    }
    $qtyOptions = ["options" => ["min_range" => $minQty, "max_range" => 100000]];
    if ($productForm["quantity"] === "") {
        $errors["quantity"] = "Please enter the available quantity.";
    } elseif (filter_var($productForm["quantity"], FILTER_VALIDATE_INT, $qtyOptions) === false) {
        $errors["quantity"] = "Quantity must be a whole number, at least " . $minQty . ".";
    }
    if ($productForm["description"] === "") {
        $errors["description"] = "Please enter the product description.";
    } elseif (strlen($productForm["description"]) < 10 || strlen($productForm["description"]) > 500) {
        $errors["description"] = "Description must be 10 to 500 characters.";
    }
}

function read_product_form()
{
    return [
        "product_name" => trim($_POST["product_name"] ?? ""),
        "category" => $_POST["category"] ?? "",
        "condition" => $_POST["condition"] ?? "",
        "price" => trim($_POST["price"] ?? ""),
        "quantity" => trim($_POST["quantity"] ?? ""),
        "description" => trim($_POST["description"] ?? ""),
    ];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $form = $_POST["form"] ?? "";
    if (!$canTrade && in_array($form, ["add", "edit", "stock"], true)) {
        flash_set(
            "verification",
            "Complete student verification before publishing or updating products.",
        );
        header("Location: verification.php");
        exit();
    }

    if ($form === "add") {
        $old["add"] = read_product_form();
        check_product($old["add"], 1, $err["add"], $categories, $conditions);
        $file = $_FILES["product_image"] ?? null;
        check_image($file, $err["add"], "image");
        if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) {
            $err["add"]["image"] = "Please upload a product image.";
        }

        if (empty($err["add"])) {
            $path = $file && $file["error"] === UPLOAD_ERR_OK ? move_image($file) : null;
            $productForm = $old["add"];
            insert_product([
                $sellerId,
                $productForm["product_name"],
                $productForm["category"],
                $productForm["condition"],
                (float) $productForm["price"],
                (int) $productForm["quantity"],
                $productForm["description"],
                $path,
            ]);
            flash_set("add", "Product added and published to buyers.");
            header("Location: seller.php#add-product");
            exit();
        }
    }

    if ($form === "edit") {
        $old["edit"] = read_product_form();
        $old["edit"]["product_id"] = trim($_POST["product_id"] ?? "");
        $productId = parse_id($old["edit"]["product_id"], "P");

        if ($old["edit"]["product_id"] === "") {
            $err["edit"]["id"] = "Please enter the product ID.";
        } elseif ($productId == 0 || !owned_product([$productId, $sellerId])) {
            $err["edit"]["id"] = "Product ID not found in your listings.";
        }
        check_product($old["edit"], 0, $err["edit"], $categories, $conditions);
        $file = $_FILES["product_image"] ?? null;
        check_image($file, $err["edit"], "image");

        if (empty($err["edit"])) {
            $productForm = $old["edit"];
            update_product([
                $productForm["product_name"],
                $productForm["category"],
                $productForm["condition"],
                (float) $productForm["price"],
                (int) $productForm["quantity"],
                $productForm["description"],
                $productId,
                $sellerId,
            ]);
            if ($file && $file["error"] === UPLOAD_ERR_OK) {
                update_product_image([move_image($file), $productId, $sellerId]);
            }
            flash_set("edit", "Product P" . $productId . " was updated.");
            header("Location: seller.php#manage-products");
            exit();
        }
    }

    if ($form === "delete") {
        $old["delete"]["product_id"] = trim($_POST["product_id"] ?? "");
        $productId = parse_id($old["delete"]["product_id"], "P");

        if ($old["delete"]["product_id"] === "") {
            $err["delete"]["id"] = "Please enter the product ID.";
        } elseif ($productId == 0 || !owned_product([$productId, $sellerId])) {
            $err["delete"]["id"] = "Product ID not found in your listings.";
        }
        if (!isset($_POST["confirm_delete"])) {
            $err["delete"]["confirm"] = "Please tick the delete confirmation checkbox.";
        }

        if ($productId && product_has_orders([$productId])) {
            $err["delete"]["id"] = "Product has order history. Set stock to zero instead.";
        }
        if (empty($err["delete"])) {
            delete_product([$productId, $sellerId]);
            flash_set("delete", "Product P" . $productId . " was deleted.");
            header("Location: seller.php#manage-products");
            exit();
        }
    }

    if ($form === "stock") {
        $old["stock"]["product_id"] = trim($_POST["product_id"] ?? "");
        $old["stock"]["quantity"] = trim($_POST["quantity"] ?? "");
        $productId = parse_id($old["stock"]["product_id"], "P");

        if ($old["stock"]["product_id"] === "") {
            $err["stock"]["id"] = "Please enter the product ID.";
        } elseif ($productId == 0 || !owned_product([$productId, $sellerId])) {
            $err["stock"]["id"] = "Product ID not found in your listings.";
        }
        $qtyOptions = ["options" => ["min_range" => 0, "max_range" => 100000]];
        if ($old["stock"]["quantity"] === "") {
            $err["stock"]["quantity"] = "Please enter the new stock quantity.";
        } elseif (filter_var($old["stock"]["quantity"], FILTER_VALIDATE_INT, $qtyOptions) === false) {
            $err["stock"]["quantity"] = "Stock must be a whole number, zero or greater.";
        }

        if (empty($err["stock"])) {
            update_stock([(int) $old["stock"]["quantity"], $productId, $sellerId]);
            flash_set("stock", "Stock of P" . $productId . " was updated.");
            header("Location: seller.php#inventory");
            exit();
        }
    }

    if ($form === "request") {
        $old["request"]["request_id"] = trim($_POST["request_id"] ?? "");
        $old["request"]["status"] = $_POST["status"] ?? "";
        $old["request"]["seller_message"] = trim($_POST["seller_message"] ?? "");
        $requestId = parse_id($old["request"]["request_id"], "R");

        if ($old["request"]["request_id"] === "") {
            $err["request"]["id"] = "Please enter the request ID.";
        } elseif ($requestId == 0 || !owned_request([$requestId, $sellerId])) {
            $err["request"]["id"] = "Request ID not found for your products.";
        }
        if (!in_array($old["request"]["status"], ["accepted", "rejected", "completed"], true)) {
            $err["request"]["status"] = "Please select a request status.";
        }
        if (strlen($old["request"]["seller_message"]) > 255) {
            $err["request"]["message"] = "Reply must not exceed 255 characters.";
        }

        if (empty($err["request"])) {
            update_request([$old["request"]["status"], $old["request"]["seller_message"], $requestId]);
            flash_set("request", "Request R" . $requestId . " was updated.");
            header("Location: seller.php#buyer-requests");
            exit();
        }
    }
}

$myProducts = seller_products([$sellerId]);
$sales = seller_sales([$sellerId]);
$requests = seller_requests([$sellerId]);

require __DIR__ . "/../View/seller.php";
