<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="View/css/profile.css?v=2">
</head>

<body>
    <div class="navbar">
        <div>
            <span class="logo">Student Marketplace</span>
            <span class="sub"><?= e(ucfirst($role)) ?> Dashboard</span>
        </div>
        <div>
            <span class="user"><?= e($_SESSION["user_name"]) ?></span>
            <button class="btn-light" onclick="logout()">Logout</button>
        </div>
    </div>

    <div class="layout">
        <div class="sidebar">
            <p class="menu-title"><?= e(strtoupper($role)) ?> MENU</p>
            <a href="<?= e(home_for($role)) ?>">Dashboard</a>
            <a href="./profile.php" class="active">My Profile</a>
            <?php if ($role === 'buyer') { ?>
                <a href="cart.php">Cart (<?= array_sum(load_cart()) ?>)</a>
            <?php } ?>
            <a href="#password">Change Password</a>
            <a href="orders.php">My Orders</a>
            <a href="verification.php">Verification</a>
            <a href="notifications.php">Notifications</a>
            <a href="./logout.php">Logout</a>
        </div>

        <div class="content">
            <h1>My Profile</h1>
            <p class="subtitle">View and update your account information.</p>
            <p class="verification-note">Student verification: <strong><?= e(!$verification || $verification['document'] === '' ? 'Not submitted' : ucfirst($verification['status'])) ?></strong> · <a href="verification.php">View verification</a></p>

            <div class="box">
                <h2>Personal information</h2>

                <form action="profile.php" method="post" onsubmit="return saveProfile()" novalidate>
                    <?php csrf_field(); ?>
                    <input type="hidden" name="action" value="update">
                    <table class="form-table">
                        <tr>
                            <td>
                                <label>Full Name</label>
                                <input type="text" id="name" name="name" value="<?= e($user["fullname"]) ?>" <?php if (empty($errors)) echo "readonly"; ?>>
                                <span class="field-error"><?= e($errors["name"] ?? "") ?></span>
                            </td>
                            <td>
                                <label>Email</label>
                                <input type="text" id="email" name="email" value="<?= e($user["email"]) ?>" <?php if (empty($errors)) echo "readonly"; ?>>
                                <span class="field-error"><?= e($errors["email"] ?? "") ?></span>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label>Phone Number</label>
                                <input type="text" id="phone" name="phone" value="<?= e($user["phone"]) ?>" <?php if (empty($errors)) echo "readonly"; ?>>
                                <span class="field-error"><?= e($errors["phone"] ?? "") ?></span>
                            </td>
                            <td>
                                <label>Account Role</label>
                                <input type="text" id="role" value="<?= e(ucfirst($user["role"])) ?>" disabled>
                            </td>
                        </tr>
                    </table>

                    <?php if ($msg !== "") { ?>
                        <p class="message success" id="message"><?= e($msg) ?></p>
                    <?php } elseif (!empty($errors)) { ?>
                        <p class="message error" id="message">Please fix the errors below and save again.</p>
                    <?php } else { ?>
                        <p class="message" id="message">Enter a valid email and phone number before saving.</p>
                    <?php } ?>

                    <button type="button" class="btn-light big" onclick="editProfile()">Edit Profile</button>
                    <button type="submit" class="btn-dark">Save Changes</button>
                </form>
            </div>

            <div class="box" id="password"><h2>Change Password</h2>
                <p class="field-error"><?= e($errors['password'] ?? '') ?></p>
                <form method="post" onsubmit="return validatePassword()">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="action" value="password">
                    <label for="current_password">Current password</label>
                    <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
                    <label for="new_password">New password</label>
                    <input id="new_password" type="password" name="new_password" autocomplete="new-password" minlength="6" maxlength="72" required>
                    <label for="confirm_password">Confirm new password</label>
                    <input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" required>
                    <p id="password-error" class="field-error"></p>
                    <button class="btn-dark">Change Password</button>
                </form>
            </div>
            <?php if ($role === 'seller') { ?>
                <div class="box" id="payment">
                    <h2>Payment Numbers</h2>
                    <p>Set numbers you own and can check for incoming payments. Leave blank to disable a method.</p>
                    <p class="field-error"><?= e($errors['payment'] ?? '') ?></p>
                    <form method="post">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="action" value="payment">
                        <label for="bkash">bKash</label>
                        <input id="bkash" name="bkash" pattern="01[3-9][0-9]{8}" value="<?= e($numbers['bkash']) ?>">
                        <label for="nagad">Nagad</label>
                        <input id="nagad" name="nagad" pattern="01[3-9][0-9]{8}" value="<?= e($numbers['nagad']) ?>">
                        <button class="btn-dark">Save payment numbers</button>
                    </form>
                </div>
            <?php } ?>
            <?php if ($role === 'buyer') { ?>
                <div class="box">
                    <h2>Delete account</h2><p class="field-error"><?= e($errors['delete'] ?? '') ?></p>
                    <p class="text">Deleting your account is permanent. A confirmation is required before the account is
                    deleted.</p>
                    <form action="profile.php" method="post" onsubmit="return deleteAccount()">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="btn-red">Delete Account</button>
                    </form>
                </div>
            <?php } ?>
        </div>
    </div>

    <script src="View/js/profile.js?v=3"></script>
</body>

</html>
