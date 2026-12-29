<?php require __DIR__ . '/partials/page_start.php'; ?>
<h2>Announcements</h2>
<?php if (!$announcements) { ?>
    <p>No announcements.</p>
<?php } ?>
<?php foreach ($announcements as $announcement) { ?>
    <section>
        <h3><?= e($announcement['title']) ?></h3>
        <p><?= e($announcement['message']) ?></p>
        <small><?= e($announcement['created_at']) ?></small>
    </section>
<?php } ?>
<h2>Warnings for your account</h2>
<?php if (!$warnings) { ?>
    <p>No warnings.</p>
<?php } ?>
<?php foreach ($warnings as $warning) { ?>
    <section>
        <strong><?= e(ucfirst($warning['action'])) ?></strong>
        <p><?= e($warning['reason']) ?></p>
    </section>
<?php } ?>
<?php require __DIR__ . '/partials/page_end.php'; ?>
