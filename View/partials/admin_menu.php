<?php
$menu = [
    'admin.php' => 'Dashboard',
    'admin-verifications.php' => 'Verifications',
    'admin-users.php' => 'Users',
    'admin-reports.php' => 'Reports',
    'admin-warnings.php' => 'Warnings',
    'admin-announcements.php' => 'Announcements',
    'logout.php' => 'Logout'
];
$icons = [
    'Dashboard' => 'M3 10L12 3L21 10V21H15V14H9V21H3Z',
    'Verifications' => 'M20 12V20H4V4H15 M8 11L12 15L21 5',
    'Users' => 'M16 8A4 4 0 1 1 8 8A4 4 0 1 1 16 8 M4 21C4 12 20 12 20 21 M18 5Q23 8 18 11 M20 15Q23 16 23 20',
    'Reports' => 'M5 22V3Q9 1 13 4T21 4V15Q17 17 13 14T5 14',
    'Warnings' => 'M12 3L22 21H2Z M12 10V14 M12 17V17.2',
    'Announcements' => 'M3 9H8L21 4V19L8 14H3Z M6 14L8 21H12L10 15',
    'Logout' => 'M10 4H4V20H10 M10 12H22 M17 7L22 12L17 17',
    'Products' => 'M3 3H13L22 12L12 22L3 13Z M8 8H8.2',
    'Profile' => 'M16 8A4 4 0 1 1 8 8A4 4 0 1 1 16 8 M4 21C4 12 20 12 20 21',
    'Alerts' => 'M5 16V10A7 7 0 0 1 19 10V16L21 18H3Z M10 21H14',
    'Calendar' => 'M3 5H21V21H3Z M7 3V8 M17 3V8 M3 11H21 M8 16H10 M14 16H16'
];
?>
<svg width="0" height="0" aria-hidden="true" style="position:absolute">
    <?php foreach ($icons as $name => $path) { ?>
        <symbol id="icon-<?= $name ?>" viewBox="0 0 24 24"><path d="<?= $path ?>"/></symbol>
    <?php } ?>
</svg>
<aside id="sidebar">
    <div class="brand">
        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M1 12L16 5L31 12L16 19Z M7 17V23Q16 29 25 23V17 M30 13V21"/></svg>
        <h1>Student <br>Marketplace<small>Admin Panel</small></h1>
    </div>
    <nav aria-label="Admin navigation">
        <?php foreach ($menu as $url => $name) { ?>
            <a href="<?= $url ?>" <?= basename($_SERVER['SCRIPT_NAME']) === $url ? 'aria-current="page"' : '' ?>>
                <svg aria-hidden="true"><use href="#icon-<?= $name ?>"/></svg><?= $name ?>
            </a>
        <?php } ?>
    </nav>
</aside>
