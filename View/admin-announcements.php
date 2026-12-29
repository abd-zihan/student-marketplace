<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/admin.css?v=5">
</head>

<body>
    <div id="layout">
        <?php require __DIR__ . '/partials/admin_menu.php'; ?>
        <main>
            <header>
                <div>
                    <h2>Announcements</h2>
                </div>
                <a href="admin-profile.php" id="profileLink">Profile</a>
            </header>
            <section>
                <h3>Announcement Form</h3>
                <form id="announcementForm" action="admin-announcements.php" method="post" onsubmit="return validateAnnouncement()" novalidate>
                    <?php csrf_field(); ?>
                    <label for="announcementTitle">Announcement Title</label>
                    <input id="announcementTitle" name="announcementTitle" type="text" value="<?= e($title) ?>" placeholder="Title">
                    <span class="field-error"><?= e($errors["title"] ?? "") ?></span>
                    <label for="announcementText">Announcement Message</label>
                    <textarea id="announcementText" name="announcementText" rows="4" placeholder="Message"><?= e($message) ?></textarea>
                    <span class="field-error"><?= e($errors["message"] ?? "") ?></span>
                    <label for="announcementAudience">Target Audience</label>
                    <select id="announcementAudience" name="announcementAudience">
                        <option value="">Select audience</option>
                        <option value="all" <?php if ($audience == "all") echo "selected"; ?>>All Users</option>
                        <option value="buyer" <?php if ($audience == "buyer") echo "selected"; ?>>Buyers Only</option>
                        <option value="seller" <?php if ($audience == "seller") echo "selected"; ?>>Sellers Only</option>
                    </select>
                    <span class="field-error"><?= e($errors["audience"] ?? "") ?></span>
                    <p id="announcementError" role="status" class="success"><?= e($msg) ?></p>
                    <button type="submit">Create Announcement</button>
                </form>
            </section>
            <section>
                <h3>Published Announcements</h3>
                <div id="tableBox">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Audience</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($list as $n) { ?>
                                <tr>
                                    <td><?= e($n["title"]) ?></td>
                                    <td><?= e($audienceNames[$n["audience"]]) ?></td>
                                    <td><?= e(date("d M Y", strtotime($n["created_at"]))) ?></td>
                                    <td>Published</td>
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
