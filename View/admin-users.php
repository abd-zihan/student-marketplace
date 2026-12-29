<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/admin.css?v=6">
</head>

<body>
    <div id="layout">
        <?php require __DIR__ . '/partials/admin_menu.php'; ?>
        <main>
            <header>
                <div>
                    <h2>User Management</h2>
                </div>
                <a href="admin-profile.php" id="profileLink">Profile</a>
            </header>
            <section>
                <h3>Users by Study Level</h3>
                <?php if ($studentTotal) { ?>
                    <div class="study-summary">
                        <div class="study-pie" aria-hidden="true" style="background:conic-gradient(<?= implode(', ', $slices) ?>)"></div>
                        <div>
                            <p class="study-lead"><?= count($leaders) > 1 ? 'Tied for most users' : 'Most users' ?>
                            <strong><?= implode(', ', $leaders) ?></strong>
                            </p>
                            <p>Across all <?= $studentTotal ?> buyers and sellers with a listed study level</p>
                            <ul class="study-legend">
                                <?php foreach ($counts as $level => $count) { ?>
                                    <li>
                                        <span style="background:<?= $colors[$level] ?>"></span>
                                        <?= $level ?>
                                        <b><?= $count ?></b>
                                        <small><?= round($count * 100 / $studentTotal, 1) ?>%</small>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                <?php } else { ?>
                    <p>No student study levels recorded yet.</p>
                <?php } ?>
            </section>
            <section>
                <h3>Registered Users</h3>
                <form role="search">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by name or email" aria-label="Search users">
                    <button>Search</button>
                    <?php if ($search !== '') { ?>
                        <a href="admin-users.php">Clear</a>
                    <?php } ?>
                </form>
                <?php if (!$users) { ?>
                    <p>No users found.</p>
                <?php } ?>

                <div id="tableBox">
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Account Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($users as $u) { ?>
                                <tr>
                                    <td>U<?= (int) $u["id"] ?>
                                    </td>
                                    <td><?= e($u["fullname"]) ?></td>
                                    <td><?= e($u["email"]) ?></td>
                                    <td><?= e(ucfirst($u["role"])) ?></td>
                                    <td><?= e(ucfirst($u["status"])) ?></td>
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
