<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/admin.css?v=5">
</head>

<body>
    <div id="layout">
        <?php require __DIR__ . '/partials/admin_menu.php'; ?>
        <main>
            <header>
                <div>
                    <h2>Admin Profile</h2>
                </div>
                <a href="admin-profile.php" id="profileLink">Profile</a>
            </header>

            <section>
                <h3>Profile Information</h3>

                <p>
                <strong>Account Role:</strong> Administrator
                </p>

                <p>
                <strong>Name:</strong> <?= e($_SESSION["user_name"]) ?>
                </p>

                <p>
                <strong>Email:</strong> <?= e($admin["email"]) ?>
                </p>
            </section>

            <section>
                <h3>Edit Profile Form</h3>

                <form id="profileForm" action="admin-profile.php" method="post" onsubmit="return validateProfile()" novalidate>
                    <?php csrf_field(); ?>

                    <label for="profileName">Full Name</label>
                    <input type="text" id="profileName" name="profileName" value="<?= e($admin["fullname"]) ?>">
                    <span class="field-error"><?= e($errors["name"] ?? "") ?></span>

                    <label for="profileEmail">Email</label>
                    <input type="email" id="profileEmail" name="profileEmail" value="<?= e($admin["email"]) ?>">
                    <span class="field-error"><?= e($errors["email"] ?? "") ?></span>

                    <label for="profilePhone">Phone Number</label>
                    <input type="tel" id="profilePhone" name="profilePhone" value="<?= e($admin["phone"]) ?>">
                    <span class="field-error"><?= e($errors["phone"] ?? "") ?></span>

                    <p id="profileError" role="status" class="success"><?= e($msg) ?></p>

                    <button type="submit">Submit change</button>

                </form>
            </section>
        </main>
    </div>
    <script src="View/js/admin.js"></script>
</body>

</html>
