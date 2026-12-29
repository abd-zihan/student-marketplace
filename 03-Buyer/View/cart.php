<?php require __DIR__ . '/partials/page_start.php'; ?>
<div class="cart-summary">
    <strong>Total items: <?= $cartCount ?></strong>
    <span>Different products: <?= count($items) ?></span>
    <a href="browse.php">Continue shopping</a>
</div>
<?php if (!$canTrade) { ?>
    <p class="error">Verify your student account before checkout. <a href="verification.php">Student verification</a></p>
<?php } ?>
<?php if (!$items) { ?>
    <p>Your cart is empty. <a href="browse.php">Browse products</a></p>
<?php } else { ?>
    <div class="table-scroll">
        <table>
            <tr>
                <th>Product</th>
                <th>Unit price (BDT)</th>
                <th>Available stock</th>
                <th>Quantity</th>
                <th>Subtotal (BDT)</th>
                <th>Action</th>
            </tr>
            <?php foreach ($items as $item) { ?>
                <?php $product = $item['product']; ?>
                <tr>
                    <td><?= e($product['name'] ?? 'Unavailable product') ?>
                        <?php if ($product) { ?>
                            <br>Seller: <?= e($product['seller']) ?>
                        <?php } ?>
                    </td>
                    <td><?= e($product ? number_format($product['price'], 2) : '-') ?></td>
                    <td><?= $product ? (int)$product['quantity'] : 'Unavailable' ?></td>
                    <td>
                        <form method="post">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="action" value="quantity">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <input type="number" name="quantity" min="1" max="<?= (int)($product['quantity'] ?? 1) ?>" value="<?= (int) $item['quantity'] ?>" required>
                            <button <?= (!$product || !$canTrade) ? "disabled" : "" ?>>Update</button>
                        </form>
                    </td>
                    <td><?= $product ? number_format($product['price'] * $item['quantity'], 2) : "-" ?></td>
                    <td>
                        <form method="post">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button>Remove</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <form method="post">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="clear">
        <button>Clear cart</button>
    </form>
    <h2>Total: <?= $valid ? "BDT ".number_format($total/100,2) : "Update cart first" ?></h2>
    <?php if (!$canTrade) { ?>
        <p>Payment is unavailable until you are approved.</p>
    <?php } elseif (!$valid) { ?>
        <p class="error">Stock changed. Update or remove unavailable items before checkout.</p>
    <?php } elseif (!$numbers['bkash'] && !$numbers['nagad']) { ?>
        <p class="error">Seller has not configured a payment number yet. Do not send money.</p>
    <?php } else { ?>
        <section>
            <h2>Manual payment</h2>
            <p>Review the total and confirm the seller's number before sending money. This site does not transfer or automatically verify money.</p>
            <?php if ($numbers['bkash']) { ?>
                <p>bKash: <?= e($numbers['bkash']) ?></p>
            <?php } ?>
            <?php if ($numbers['nagad']) { ?>
                <p>Nagad: <?= e($numbers['nagad']) ?></p>
            <?php } ?>
            <form method="post" onsubmit="return confirm('Submit this payment reference for seller verification?')">
                <?php csrf_field(); ?>
                <input type="hidden" name="action" value="checkout">
                <input type="hidden" name="quote" value="<?= e($quoteToken) ?>">
                <label for="delivery_location">Delivery location or pickup point</label>
                <textarea id="delivery_location" name="delivery_location" rows="3" cols="54" maxlength="255" required placeholder="Building, road and area, or a campus gate and landmark"><?= e($location) ?></textarea>
                <label for="method">Payment method</label>
                <select id="method" name="method" required>
                    <option value="">Select</option>
                    <?php if ($numbers['bkash']) { ?>
                        <option value="bkash">bKash</option>
                    <?php } ?>
                    <?php if ($numbers['nagad']) { ?>
                        <option value="nagad">Nagad</option>
                    <?php } ?>
                </select>
                <label for="transaction">Transaction ID</label>
                <input id="transaction" name="transaction" required pattern="[A-Za-z0-9]{5,40}" maxlength="40" autocomplete="off">
                <p>Payment will remain pending until the seller checks the actual transfer.</p>
                <button>Submit payment and create invoice</button>
            </form>
        </section>
    <?php } ?>
<?php } ?>
<?php require __DIR__ . '/partials/page_end.php'; ?>
