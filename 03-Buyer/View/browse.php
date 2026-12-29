<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Browse Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="View/css/browse.css?v=2">
</head>

<body>
    <div class="navbar">
        <div>
            <span class="logo">Student Marketplace</span>
            <span class="sub">Buyer Dashboard</span>
        </div>
        <div>
            <span class="user"><?= e($_SESSION["user_name"]) ?></span>
            <button class="btn-light" onclick="logout()">Logout</button>
        </div>
    </div>

    <div class="layout">
        <div class="sidebar">
            <p class="menu-title">BUYER MENU</p>
            <a href="./browse.php" class="active">Browse Products</a>
            <a href="./profile.php">My Profile</a>
            <a href="profile.php#password">Change Password</a>
            <a href="cart.php">Cart (<?= $cartCount ?>) / Checkout</a>
            <a href="orders.php">My Orders</a>
            <a href="verification.php">Verification</a>
            <a href="notifications.php">Notifications</a>
            <a href="./logout.php">Logout</a>
        </div>

        <div class="content">
            <div class="browse-heading">
                <div>
                    <h1>Browse Products</h1>
                    <p class="subtitle">Find useful items from student sellers.</p>
                </div>
                <a class="btn-dark" href="cart.php">Cart (<?= $cartCount ?>)</a>
            </div>
            <form class="search-form" method="get" action="browse.php">
                <label for="search">Search products</label>
                <div class="search-row">
                    <input id="search" name="q" type="search" placeholder="Product name or category" maxlength="100" value="<?= e($search) ?>">
                    <button class="btn-dark">Search</button>
                    <a href="browse.php">Clear</a>
                </div>
            </form>
            <p class="count"><?= count($products) ?> products available<?= $search !== '' ? ' matching your search' : '' ?></p>
            <?php if ($notice) { ?>
                <p class="<?= $isError ? 'error-notice' : 'success-notice' ?>" role="status"><?= e($notice) ?></p>
            <?php } ?>
            <?php if (!$canTrade) { ?>
                <p class="error-notice">Verify your student account before buying. <a href="verification.php">Student verification</a></p>
            <?php } ?>

            <div class="products">
                <?php foreach ($products as $product) { ?>
                    <?php
                    $img = $product["image"] ?? "";
                    $price = number_format($product["price"],2);
                    $cond = ucfirst($product["condition_type"]);
                    ?>
                    <div class="product">
                        <?php if (has_product_image($img)) { ?>
                            <img src="<?= e($img) ?>" class="image" alt="<?= e($product["name"]) ?>">
                        <?php } else { ?>
                            <div class="image no-image">No uploaded image</div>
                        <?php } ?>
                        <h3><?= e($product["name"]) ?></h3>
                        <p class="price">৳<?= e($price) ?></p>
                        <p class="condition">Condition: <?= e($cond) ?> · <?= e(ucfirst($product['category'])) ?></p>
                        <p class="stock">In stock: <?= (int) $product['quantity'] ?></p>
                        <button class="btn-dark small" onclick="viewDetails(<?= (int) $product["id"] ?>)">View Details</button>
                        <form action="cart.php" method="post">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                            <input type="hidden" name="search" value="<?= e($search) ?>">
                            <button class="btn-light small" <?= $canTrade ? "" : "disabled" ?>>Add to Cart</button>
                        </form>
                        <p class="product-details" id="details-<?= (int) $product['id'] ?>" role="status" hidden></p>
                        <a class="report-link" href="report.php?id=<?= (int) $product['id'] ?>">Report product</a>
                    </div>
                <?php } ?>
                <?php if (count($products) == 0) { ?>
                    <p>No products available right now.</p>
                <?php } ?>
            </div>

            <p><a href="cart.php">View Cart / Checkout</a></p>
        </div>
    </div>

    <script src="View/js/browse.js?v=3"></script>
</body>

</html>
