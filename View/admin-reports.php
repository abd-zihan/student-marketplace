<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Reports | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/admin.css?v=5">
</head>
<body>
    <div id="layout">
        <?php require __DIR__ . '/partials/admin_menu.php'; ?>
        <main>
            <header>
                <h2>Product Reports</h2>
                <a href="admin-profile.php" id="profileLink">Profile</a>
            </header>
            <section>
                <h3>Product reports</h3>
                <div id="tableBox">
                    <table>
                        <tr>
                            <th>Buyer</th>
                            <th>Product</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        <?php foreach ($list as $report) { ?>
                            <tr>
                                <td><?= e($report['fullname'] ?? $report['buyer_id']) ?></td>
                                <td><?= e($report['name'] ?? $report['product_id']) ?></td>
                                <td><?= e($report['reason']) ?></td>
                                <td><?= e($report['status']) ?></td>
                                <td>
                                    <?php if ($report['status'] === 'pending') { ?>
                                        <form method="post">
                                            <?php csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= (int) $report['id'] ?>">
                                            <button>Mark reviewed</button>
                                        </form>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (!$list) { ?>
                            <tr>
                                <td colspan="5">No reports.</td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script src="View/js/admin.js"></script>
</body>
</html>
