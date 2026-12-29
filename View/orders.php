<?php require __DIR__ . '/partials/page_start.php'; ?>
<?php if (!$orders) { ?>
    <p>No orders yet.</p>
<?php } ?>
<?php foreach ($orders as $order) { ?>
    <section>
        <h2>Order #<?= (int) $order['id'] ?></h2>
        <p>BDT <?= number_format($order['total'], 2) ?> | <?= e(ucfirst($order['method'])) ?> | <?= e($order['created_at']) ?></p>
        <p>Payment reference: <?= e($order['transaction_id']) ?> | Status: <?= e(order_status_label($order['status'])) ?></p>
        <p style="overflow-wrap:anywhere">
            <strong>Delivery location:</strong> <?= nl2br(e($order['delivery_location'] ?? 'Not provided')) ?>
        </p>
        <a href="invoice.php?id=<?= (int) $order['id'] ?>">View invoice</a>
        <?php if ($role === 'seller' && in_array($order['status'], ['pending', 'verified'], true)) { ?>
            <form method="post">
                <?php csrf_field(); ?>
                <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                <?php if ($order['status'] === 'pending') { ?>
                    <p>Check the actual payment in your wallet before confirming.</p>
                    <button name="status" value="verified" onclick="return confirm('Have you checked the actual incoming payment?')">Verify payment</button>
                    <button name="status" value="rejected" onclick="return confirm('Reject payment and return stock?')">Reject payment</button>
                <?php } else { ?>
                    <button name="status" value="completed">Mark order completed</button>
                <?php } ?>
            </form>
        <?php } ?>
    </section>
<?php } ?>
<?php require __DIR__ . '/partials/page_end.php'; ?>
