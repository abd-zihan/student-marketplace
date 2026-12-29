<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Verifications | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/admin.css?v=5">
</head>
<body>
    <div id="layout">
        <?php require __DIR__ . '/partials/admin_menu.php'; ?>
        <main>
            <header>
                <div>
                    <h2>Student Verifications</h2>
                </div>
                <a href="admin-profile.php" id="profileLink">Profile</a>
            </header>
            <section>
                <h3>Student verification requests</h3>
                <?php if ($notice) { ?>
                    <p role="status"><?= e($notice) ?></p>
                <?php } ?>
                <div id="tableBox">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Institution</th>
                                <th>Student ID</th>
                                <th>Document</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($list as $verification) { ?>
                                <tr>
                                    <td><?= e($verification['fullname']) ?> (<?= e($verification['role']) ?>)</td>
                                    <td><?= e($verification['institution']) ?></td>
                                    <td><?= e($verification['student_id']) ?></td>
                                    <td>
                                        <a href="verification_document.php?id=<?= (int) $verification['user_id'] ?>" target="_blank" rel="noopener">View document</a></td>
                                    <td><?= e(ucfirst($verification['status'])) ?></td>
                                    <td>
                                        <?php if ($verification['status'] === 'pending') { ?>
                                            <form method="post">
                                                <?php csrf_field(); ?>
                                                <input type="hidden" name="id" value="<?= (int) $verification['user_id'] ?>">
                                                <button name="status" value="approved">Approve</button>
                                                <button name="status" value="rejected">Reject</button>
                                            </form>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if (!$list) { ?>
                                <tr>
                                    <td colspan="6">No verification requests.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script src="View/js/admin.js"></script>
</body>
</html>
