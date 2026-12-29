<?php require __DIR__ . '/partials/page_start.php'; ?>
<p>Date: <?= e($order['created_at']) ?></p>
<p>Buyer ID: <?= (int) $order['buyer_id'] ?> | Seller ID: <?= (int) $order['seller_id'] ?></p>
<p style="overflow-wrap:anywhere">
    <strong>Delivery location:</strong> <?= nl2br(e($order['delivery_location'] ?? 'Not provided')) ?>
</p>
<div class="table-scroll">
    <table>
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Unit price</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($items as $item) { ?>
            <tr>
                <td><?= e($item['name']) ?></td>
                <td><?= (int) $item['quantity'] ?></td>
                <td><?= number_format($item['price'], 2) ?></td>
                <td><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<h2>Total: BDT <?= number_format($order['total'], 2) ?></h2>
<p>Method: <?= e($order['method']) ?> | Number: <?= e($order['payment_number']) ?> | Transaction ID: <?= e($order['transaction_id']) ?></p>
<p>Status: <?= e(order_status_label($order['status'])) ?></p>
<?php if (in_array($order['status'], ['pending', 'rejected'], true)) { ?>
    <p>This invoice is not proof of a successful payment.</p>
<?php } ?>
<button class="no-print" onclick="window.print()">Print invoice</button>
<?php require __DIR__ . '/partials/page_end.php'; ?>
