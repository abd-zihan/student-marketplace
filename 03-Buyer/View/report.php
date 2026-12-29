<?php require __DIR__ . '/partials/page_start.php'; ?>
<p><?= e($product['name']) ?></p>
<form method="post">
    <?php csrf_field(); ?>
    <label for="reason">Reason</label>
    <textarea id="reason" name="reason" required minlength="5" maxlength="255"></textarea>
    <button>Submit report</button>
</form>
<?php require __DIR__ . '/partials/page_end.php'; ?>
