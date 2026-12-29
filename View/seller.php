<?php
function show_errors($list) {
    echo implode("<br>", array_map("e", $list));
}
function show_flash($key) {
    $m = flash_get($key);
    if ($m !== "") {
        echo '<p class="success">' . e($m) . '</p>';
    }
}
function old($form, $key) {
    global $old;
    return e($old[$form][$key] ?? "");
}
function sel($form, $key, $value) {
    global $old;
    return (($old[$form][$key] ?? "") === $value) ? "selected" : "";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Seller Dashboard - Student Marketplace</title>

    <link rel="stylesheet" href="View/css/style.css?v=2">
</head>

<body>

    <header id="top">
        <h1>Student Marketplace Management System</h1>
        <h2>Seller Dashboard</h2>

        <nav>
            <a href="#add-product">Add Product</a> |
            <a href="#manage-products">Manage Products</a> |
            <a href="#inventory">Sales and Inventory</a> |
            <a href="#buyer-requests">Buyer Requests</a> |
            <a href="orders.php">Orders / Payments</a> | <a href="profile.php">My Profile</a> | <a href="verification.php">Verification</a> | <a href="notifications.php">Notifications</a> | <a href="logout.php">Logout (<?= e($_SESSION["user_name"]) ?>)</a>
        </nav>
    </header>

    <hr>

    <main>

        <?php if (!$canTrade) { ?>
            <p class="verify-notice">Student verification required. <a href="verification.php">Submit your document or check status</a>.</p>
        <?php } ?>
        <div class="seller-summary">
            <div><small>My Listings</small><strong><?= count($myProducts) ?></strong></div>
            <div><small>Available Units</small><strong><?= array_sum(array_column($myProducts, 'quantity')) ?></strong></div>
            <div><small>Completed Units Sold</small><strong><?= array_sum(array_column($sales, 'sold')) ?></strong></div>
        </div>

        <section id="add-product" class="section">
            <h2>Add Product</h2>
            <?php if (!$canTrade) { ?>
                <p>Product publishing is locked until admin approves your document.</p><?php } else { ?>

                <form action="seller.php#add-product" method="post"
                    enctype="multipart/form-data"
                    onsubmit="return validateAddProduct()"
                    onreset="clearError('add-error')" novalidate>
                    <?php csrf_field(); ?>

                    <input type="hidden" name="form" value="add">

                    <fieldset>
                        <legend>Product Information</legend>

                        <?php show_flash("add"); ?>
                        <p id="add-error" class="error" aria-live="polite"><?php show_errors($err["add"]); ?></p>

                        <label for="product-name">Product Name:</label><br>
                        <input type="text" id="product-name"
                            name="product_name" value="<?= old("add", "product_name") ?>"><br><br>

                        <label for="category">Category:</label><br>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="textbooks" <?= sel("add", "category", "textbooks") ?>>Textbooks</option>
                            <option value="calculators" <?= sel("add", "category", "calculators") ?>>Calculators</option>
                            <option value="laptops" <?= sel("add", "category", "laptops") ?>>Laptops</option>
                            <option value="electronics" <?= sel("add", "category", "electronics") ?>>Electronics</option>
                            <option value="stationery" <?= sel("add", "category", "stationery") ?>>Stationery</option>
                        </select><br><br>

                        <label for="condition">Condition:</label><br>
                        <select id="condition" name="condition" required>
                            <option value="">Select Condition</option>
                            <option value="new" <?= sel("add", "condition", "new") ?>>New</option>
                            <option value="used" <?= sel("add", "condition", "used") ?>>Used</option>
                        </select><br><br>

                        <label for="price">Price in BDT:</label><br>
                        <input type="number" id="price" name="price"
                            min="0" step="0.01" value="<?= old("add", "price") ?>"><br><br>

                        <label for="quantity">Available Quantity:</label><br>
                        <input type="number" id="quantity" name="quantity"
                            min="1" step="1" value="<?= old("add", "quantity") ?>"><br><br>

                        <label for="description">Description:</label><br>
                        <textarea id="description" name="description"
                        rows="4" cols="40"><?= old("add", "description") ?></textarea>
                        <br><br>

                        <label for="product-image">Product Image:</label><br>
                        <input type="file" id="product-image"
                            name="product_image" accept="image/jpeg,image/png" required>
                        <br><br>

                        <input type="submit" value="Add Product">
                        <input type="reset" value="Reset">
                    </fieldset>

                </form>
            <?php } ?>
        </section>

        <hr>

        <section id="manage-products" class="section">
            <h2>Manage Product Listings</h2>

            <table>
                <caption>My Product Listings</caption>

                <tr>
                    <th>Product ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Condition</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Listing Status</th>
                </tr>

                <?php foreach ($myProducts as $product) { ?>
                    <tr>
                        <td>P<?= (int) $product["id"] ?>
                        </td>
                        <td>
                            <?php if (has_product_image($product['image'] ?? '')) { ?>
                                <img class="listing-image" src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
                            <?php } else { ?>
                                No image
                            <?php } ?>
                        </td>
                        <td><?= e($product["name"]) ?></td>
                        <td><?= e(ucfirst($product["condition_type"])) ?></td>
                        <td>BDT <?= e(number_format($product["price"])) ?>
                        </td>
                        <td><?= (int) $product["quantity"] ?></td>
                        <td><?= $product["status"] === "approved" ? "Published" : "Not published" ?></td>
                    </tr>
                <?php } ?>
            </table>

            <h3>Edit Product</h3>

            <form action="seller.php#manage-products" method="post"
                enctype="multipart/form-data"
                onsubmit="return validateEditProduct()"
                onreset="clearError('edit-error')" novalidate>
                <?php csrf_field(); ?>

                <input type="hidden" name="form" value="edit">

                <fieldset>
                    <legend>Update Product Information</legend>

                    <?php show_flash("edit"); ?>
                    <p id="edit-error" class="error" aria-live="polite"><?php show_errors($err["edit"]); ?></p>

                    <label for="edit-id">Product ID:</label><br>
                    <input type="text" id="edit-id"
                        name="product_id" value="<?= old("edit", "product_id") ?>"><br><br>

                    <label for="edit-name">Product Name:</label><br>
                    <input type="text" id="edit-name"
                        name="product_name" value="<?= old("edit", "product_name") ?>"><br><br>

                    <label for="edit-category">Category:</label><br>
                    <select id="edit-category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="textbooks" <?= sel("edit", "category", "textbooks") ?>>Textbooks</option>
                        <option value="calculators" <?= sel("edit", "category", "calculators") ?>>Calculators</option>
                        <option value="laptops" <?= sel("edit", "category", "laptops") ?>>Laptops</option>
                        <option value="electronics" <?= sel("edit", "category", "electronics") ?>>Electronics</option>
                        <option value="stationery" <?= sel("edit", "category", "stationery") ?>>Stationery</option>
                    </select><br><br>

                    <label for="edit-condition">Condition:</label><br>
                    <select id="edit-condition" name="condition" required>
                        <option value="new" <?= sel("edit", "condition", "new") ?>>New</option>
                        <option value="used" <?= sel("edit", "condition", "used") ?>>Used</option>
                    </select><br><br>

                    <label for="edit-price">Price in BDT:</label><br>
                    <input type="number" id="edit-price" name="price"
                        min="0" step="0.01" value="<?= old("edit", "price") ?>"><br><br>

                    <label for="edit-quantity">Available Quantity:</label><br>
                    <input type="number" id="edit-quantity"
                        name="quantity" min="0" step="1"
                        value="<?= old("edit", "quantity") ?>"><br><br>

                    <label for="edit-description">Description:</label><br>
                    <textarea id="edit-description" name="description"
                    rows="4" cols="40"><?= old("edit", "description") ?></textarea>
                    <br><br>

                    <label for="edit-image">Replace Product Image:</label><br>
                    <input type="file" id="edit-image"
                        name="product_image" accept="image/*">
                    <br><br>

                    <input type="submit" value="Update Product" <?= $canTrade ? "" : "disabled" ?>>
                    <input type="reset" value="Reset">
                </fieldset>

            </form>

            <h3>Delete Product</h3>

            <form action="seller.php#manage-products" method="post"
                onsubmit="return validateDeleteProduct()" novalidate>
                <?php csrf_field(); ?>

                <input type="hidden" name="form" value="delete">

                <?php show_flash("delete"); ?>
                <p id="delete-error" class="error" aria-live="polite"><?php show_errors($err["delete"]); ?></p>

                <label for="delete-id">Product ID:</label><br>
                <input type="text" id="delete-id"
                    name="product_id" value="<?= old("delete", "product_id") ?>"><br><br>

                <input type="checkbox" id="confirm-delete"
                    name="confirm_delete" value="yes">
                <label for="confirm-delete">
                I want to delete this product.
                </label><br><br>

                <input type="submit" value="Delete Product">

            </form>
        </section>

        <hr>

        <section id="inventory" class="section">
            <h2>Sales and Inventory Management</h2>

            <table>
                <caption>Sales and Stock Summary</caption>

                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Units Sold</th>
                    <th>Remaining Stock</th>
                    <th>Total Sales</th>
                </tr>

                <?php foreach ($sales as $row) { ?>
                    <tr>
                        <td>P<?= (int) $row["id"] ?>
                        </td>
                        <td><?= e($row["name"]) ?></td>
                        <td><?= (int) $row["sold"] ?></td>
                        <td><?= (int) $row["quantity"] ?></td>
                        <td>BDT <?= e(number_format($row["revenue"],2)) ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <h3>Update Stock</h3>

            <form action="seller.php#inventory" method="post"
                onsubmit="return validateStock()" novalidate>
                <?php csrf_field(); ?>

                <input type="hidden" name="form" value="stock">

                <?php show_flash("stock"); ?>
                <p id="stock-error" class="error" aria-live="polite"><?php show_errors($err["stock"]); ?></p>

                <label for="stock-product">Product ID:</label><br>
                <input type="text" id="stock-product"
                    name="product_id" value="<?= old("stock", "product_id") ?>"><br><br>

                <label for="stock-quantity">
                New Available Quantity:
                </label><br>
                <input type="number" id="stock-quantity"
                    name="quantity" min="0" step="1"
                    value="<?= old("stock", "quantity") ?>"><br><br>

                <input type="submit" value="Update Stock" <?= $canTrade ? "" : "disabled" ?>>

            </form>
        </section>

        <hr>

        <section id="buyer-requests" class="section">
            <h2>Buyer Request Management</h2><p><a href="orders.php">New checkout orders and payment verification</a></p>

            <table>
                <caption>Buyer Requests</caption>

                <tr>
                    <th>Request ID</th>
                    <th>Buyer Name</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Message</th>
                    <th>Status</th>
                </tr>

                <?php foreach ($requests as $row) { ?>
                    <tr>
                        <td>R<?= (int) $row["id"] ?>
                        </td>
                        <td><?= e($row["fullname"]) ?></td>
                        <td><?= e($row["name"]) ?></td>
                        <td><?= (int) $row["quantity"] ?></td>
                        <td><?= e($row["message"]) ?></td>
                        <td><?= e(ucfirst($row["status"])) ?></td>
                    </tr>
                <?php } ?>
            </table>

            <h3>Update Request Status</h3>

            <form action="seller.php#buyer-requests" method="post"
                onsubmit="return validateRequest()"
                onreset="clearError('request-error')" novalidate>
                <?php csrf_field(); ?>

                <input type="hidden" name="form" value="request">

                <?php show_flash("request"); ?>
                <p id="request-error" class="error" aria-live="polite"><?php show_errors($err["request"]); ?></p>

                <label for="request-id">Request ID:</label><br>
                <input type="text" id="request-id"
                    name="request_id" value="<?= old("request", "request_id") ?>"><br><br>

                <label for="request-status">Status:</label><br>
                <select id="request-status" name="status" required>
                    <option value="">Select Status</option>
                    <option value="accepted" <?= sel("request", "status", "accepted") ?>>Accepted</option>
                    <option value="rejected" <?= sel("request", "status", "rejected") ?>>Rejected</option>
                    <option value="completed" <?= sel("request", "status", "completed") ?>>Completed</option>
                </select><br><br>

                <label for="seller-message">Reply to Buyer:</label><br>
                <textarea id="seller-message" name="seller_message"
                rows="3" cols="40"><?= old("request", "seller_message") ?></textarea><br><br>

                <input type="submit" value="Update Request">
                <input type="reset" value="Reset">

            </form>
        </section>

    </main>

    <hr>

    <footer>
        <p>Student Marketplace Management System</p>
        <a href="#top">Back to Top</a>
    </footer>

    <script src="View/js/seller.js"></script>

</body>

</html>
