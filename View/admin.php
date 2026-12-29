<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/admin.css?v=7">
</head>
<body>
    <div id="layout">
        <?php require __DIR__ . '/partials/admin_menu.php'; ?>
        <main>
            <div class="toolbar">
                <details>
                    <summary aria-label="Pending reviews">
                    <svg aria-hidden="true"><use href="#icon-Alerts"/></svg>
                    <?php if ($pending + $reports) { ?>
                        <b><?= $pending + $reports ?></b>
                    <?php } ?>
                    </summary>
                    <div class="alerts">
                        <a href="admin-verifications.php">Pending verifications (<?= $pending ?>)</a>
                        <a href="admin-reports.php">Pending reports (<?= $reports ?>)</a>
                    </div>
                </details>
                <a href="admin-profile.php" aria-label="Admin profile"><svg aria-hidden="true"><use href="#icon-Profile"/></svg><span>Admin</span></a>
            </div>
            <header>
                <div>
                    <h2>Dashboard</h2>
                    <p>Student Marketplace overview</p>
                </div>
                <time><svg aria-hidden="true"><use href="#icon-Calendar"/></svg><?= $today->format('M j, Y') ?></time>
            </header>
            <div id="stats">
                <a href="admin-users.php">
                <svg aria-hidden="true"><use href="#icon-Users"/></svg>
                <strong><?= number_format($totalUsers) ?></strong>Total Users
                </a>
                <div>
                    <svg aria-hidden="true"><use href="#icon-Products"/></svg>
                    <strong><?= number_format($totalProducts) ?></strong>Total Products
                </div>
                <a href="admin-verifications.php">
                <svg aria-hidden="true"><use href="#icon-Verifications"/></svg>
                <strong><?= number_format($pending) ?></strong>Pending Verifications
                </a>
                <a href="admin-reports.php">
                <svg aria-hidden="true"><use href="#icon-Warnings"/></svg>
                <strong><?= number_format($reports) ?></strong>Reported Items
                </a>
            </div>
            <div id="dashboardBottom">
                <section>
                    <h3>User Registrations <small>Last 7 days</small></h3>
                    <svg class="chart" viewBox="0 0 540 186" role="img" aria-label="Daily registrations for the last seven days">
                        <defs>
                            <linearGradient id="shade" x2="0" y2="1">
                                <stop stop-color="#9b78ff" stop-opacity=".45"/>
                                <stop offset="1" stop-color="#9b78ff" stop-opacity=".08"/>
                            </linearGradient>
                        </defs>
                        <path d="M30 35H510 M30 72H510 M30 109H510 M30 145H510" stroke="#e7e5f5"/>
                        <polygon points="30,145 <?= implode(' ', $points) ?> 510,145" fill="url(#shade)"/>
                        <polyline points="<?= implode(' ', $points) ?>" fill="none" stroke="#7745dc" stroke-width="3"/>
                        <?php foreach ($labels as $label) { ?>
                            <circle cx="<?= $label['x'] ?>" cy="<?= $label['y'] ?>" r="5" fill="white" stroke="#7745dc" stroke-width="3"/>
                            <text x="<?= $label['x'] ?>" y="<?= $label['y'] - 13 ?>"><?= $label['count'] ?></text>
                            <text x="<?= $label['x'] ?>" y="175"><?= e($label['date']) ?></text>
                        <?php } ?>
                    </svg>
                    <div class="breakdown"><span>Buyers <b><?= $buyers ?></b></span><span>Sellers <b><?= $sellers ?></b></span></div>
                </section>
                <section>
                    <h3>Quick Actions</h3>
                <?php
                $quickActions = [
                    'Verifications' => 'Verify Student ID',
                    'Users' => 'Manage Users',
                    'Reports' => 'View Reports',
                    'Announcements' => 'Create Announcement'
                ];
                ?>
                    <?php foreach ($quickActions as $icon => $label) { ?>
                        <a class="quick-link" href="admin-<?= strtolower($icon) ?>.php">
                        <svg aria-hidden="true"><use href="#icon-<?= $icon ?>"/></svg><?= $label ?>
                        </a>
                    <?php } ?>
                </section>
            </div>
            <div class="breakdown orders">
                <span>Total Orders <b><?= number_format($totalOrders) ?></b></span>
                <span>Pending Payments <b><?= number_format($pendingPayments) ?></b></span>
            </div>
        </main>
    </div>
</body>
</html>
