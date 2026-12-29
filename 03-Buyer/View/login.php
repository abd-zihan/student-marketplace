<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student Marketplace</title>
    <link rel="stylesheet" href="View/css/login.css?v=4">

</head>

<body>
    <header>
        <h1>Student Buy & Sell Marketplace</h1>
    </header>

    <main>
        <section id="illustration">
            <img src="View/images/students.png" alt="Students with a laptop and study items">
            <h2>Buy, Sell & Connect</h2>
            <p>A marketplace for students to find and sell useful items.</p>
        </section>

        <section id="loginBox">
            <h2>Welcome Back!</h2>
            <p>Login to your student marketplace account.</p>

            <form action="login.php" method="post" autocomplete="off" onsubmit="return validateLogin()" novalidate>
                <?php csrf_field(); ?>
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" autocomplete="off" value="<?= e($email) ?>" placeholder="Enter your email">

                <label for="password">Password</label>
                <div class="password-field">
                    <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Enter your password">
                </div>

                <label id="rememberBox">
                <input type="checkbox" name="remember" <?php if (isset($_COOKIE["remember_email"]) || isset($_POST["remember"])) echo "checked"; ?>> Remember my email</label>

                <?php if ($notice !== "") { ?>
                    <p class="notice"><?= e($notice) ?></p>
                <?php } ?>

                <p id="error" role="status"><?= e($error) ?></p>
                <button type="submit">Login</button>
            </form>

            <p id="registerText">Don't have an account? <a href="registration.php">Register Now</a></p>
        </section>
    </main>

    <script src="View/js/show-password.js?v=2"></script>
    <script src="View/js/login.js?v=2"></script>
</body>

</html>
