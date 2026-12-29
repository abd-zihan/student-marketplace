<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?></title>
        <link rel="stylesheet" href="View/css/market.css?v=2">
    </head>
    <body class="market">
        <?php if ($_SESSION['role']==='admin') { ?>
            <nav class="market-menu">
                <a href="admin.php">Admin Dashboard</a> | <a href="admin-verifications.php">Verifications</a> | <a href="admin-reports.php">Reports</a> | <a href="logout.php">Logout</a>
            </nav>
        <?php } else { ?>
            <?php require __DIR__ . '/user_menu.php'; ?>
        <?php } ?>
        <main>
            <h1><?= e($title) ?></h1>
            <?php if (!empty($error)) { ?>
                <p class="error" role="alert"><?= e($error) ?></p>
            <?php } ?>
            <?php if (!empty($notice)) { ?>
                <p class="notice" role="status"><?= e($notice) ?></p>
            <?php } ?>
