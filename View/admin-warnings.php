<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warnings & Suspension | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/admin.css?v=5">
</head>

<body>
    <div id="layout">
        <?php require __DIR__ . '/partials/admin_menu.php'; ?>
        <main>
            <header>
                <div>
                    <h2>Warnings & Suspension</h2>
                </div>
                <a href="admin-profile.php" id="profileLink">Profile</a>
            </header>

            <section>
                <h3>Warning / Suspension Form</h3>

                <form id="warningForm" action="admin-warnings.php" method="post" onsubmit="return validateWarning()" novalidate>
                    <?php csrf_field(); ?>

                    <label for="userSearch">Search Users</label>
                    <input type="search" id="userSearch" placeholder="Enter a name or user ID" autocomplete="off" aria-controls="warningUser">

                    <label for="warningUser">Select User</label>
                    <select id="warningUser" name="warningUser">
                        <option value="">Select a user</option>
                        <?php foreach ($users as $u) { ?>
                            <option value="<?= (int) $u["id"] ?>" <?php if ($warningUser == $u["id"]) echo "selected"; ?>>U<?= (int) $u["id"] ?> -- <?= e($u["fullname"]) ?></option>
                        <?php } ?>
                    </select>
                    <span class="field-error"><?= e($errors["warningUser"] ?? "") ?></span>

                    <label for="warningReason">Reason</label>
                    <textarea id="warningReason" name="warningReason" rows="4" placeholder="Write a reason"><?= e($warningReason) ?></textarea>
                    <span class="field-error"><?= e($errors["warningReason"] ?? "") ?></span>

                    <label for="warningAction">Select Action</label>
                    <select id="warningAction" name="warningAction">
                        <option value="">Select action</option>
                        <option value="warning" <?php if ($warningAction == "warning") echo "selected"; ?>>Warning</option>
                        <option value="suspend" <?php if ($warningAction == "suspend") echo "selected"; ?>>Suspension</option>
                        <option value="unsuspend" <?php if ($warningAction == "unsuspend") echo "selected"; ?>>Remove Suspension</option>
                    </select>
                    <span class="field-error"><?= e($errors["warningAction"] ?? "") ?></span>

                    <p id="warningError" role="status" class="success"><?= e($msg) ?></p>

                    <button type="submit">Submit Warning</button>

                </form>
            </section>

            <section>
                <h3>Warning History</h3>

                <div id="tableBox">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($history as $h) { ?>
                                <tr>
                                    <td>U<?= (int) $h["user_id"] ?>
                                    </td>
                                    <td><?= e($actionNames[$h["action"]]) ?></td>
                                    <td><?= e($h["reason"]) ?></td>
                                    <td>Recorded</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
    <script src="View/js/admin.js?v=2"></script>
</body>

</html>
