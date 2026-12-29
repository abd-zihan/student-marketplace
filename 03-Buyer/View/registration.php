<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Student Buy & Sell Marketplace</title>
    <link rel="stylesheet" href="View/css/regi.css?v=4">
</head>

<body>

    <div id="container">

        <div id="leftBox">
            <img src="View/images/students.png" alt="Students Illustration" id="sideImage">

            <div id="leftText">
                <h1>Student Buy & Sell Marketplace</h1>
                <p>
                Create your account to buy, sell, and connect with fellow students.
                </p>
            </div>
        </div>

        <div id="rightBox">
            <div id="formBox">
                <h2>Create Your Account</h2>
                <p id="subText">Join our student marketplace today.</p>

                <form action="registration.php" method="post" onsubmit="return validateRegistration()" novalidate>
                    <?php csrf_field(); ?>

                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" value="<?= e($fullname) ?>" placeholder="Enter your full name">
                    <span class="field-error"><?= e($errors["fullname"] ?? "") ?></span>

                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" value="<?= e($email) ?>" placeholder="Enter your email address">
                    <span class="field-error"><?= e($errors["email"] ?? "") ?></span>

                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" inputmode="numeric" maxlength="11" value="<?= e($phone) ?>" placeholder="Enter your 11-digit phone number">
                    <span class="field-error"><?= e($errors["phone"] ?? "") ?></span>

                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" value="<?= e($dob) ?>">
                    <span class="field-error"><?= e($errors["dob"] ?? "") ?></span>

                    <label for="studyLevel">Current Class / Study Level</label>
                    <select id="studyLevel" name="studyLevel">
                        <option value="">Select your class / level</option>
                        <option value="Class 9" <?php if ($studyLevel == "Class 9") echo "selected"; ?>>Class 9</option>
                        <option value="Class 10" <?php if ($studyLevel == "Class 10") echo "selected"; ?>>Class 10</option>
                        <option value="Class 11" <?php if ($studyLevel == "Class 11") echo "selected"; ?>>Class 11</option>
                        <option value="Class 12" <?php if ($studyLevel == "Class 12") echo "selected"; ?>>Class 12</option>
                        <option value="BSc" <?php if ($studyLevel == "BSc") echo "selected"; ?>>BSc</option>
                        <option value="MSc" <?php if ($studyLevel == "MSc") echo "selected"; ?>>MSc</option>
                    </select>

                    <label for="password">Password</label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" placeholder="Enter your password">
                    </div>
                    <span class="field-error"><?= e($errors["password"] ?? "") ?></span>

                    <label for="confirmPassword">Confirm Password</label>
                    <div class="password-field">
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password">
                    </div>
                    <span class="field-error"><?= e($errors["confirmPassword"] ?? "") ?></span>

                    <label>Gender</label>
                    <div id="genderBox">
                        <input type="radio" id="male" name="gender" value="Male" <?php if ($gender == "Male") echo "checked"; ?>>
                        <label for="male">Male</label>

                        <input type="radio" id="female" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>>
                        <label for="female">Female</label>

                        <input type="radio" id="other" name="gender" value="Other" <?php if ($gender == "Other") echo "checked"; ?>>
                        <label for="other">Other</label>
                    </div>
                    <span class="field-error"><?= e($errors["gender"] ?? "") ?></span>

                    <label>Role</label>
                    <div id="roleBox">
                        <input type="radio" id="buyer" name="role" value="Buyer" <?php if ($role == "Buyer") echo "checked"; ?>>
                        <label for="buyer">Buyer</label>

                        <input type="radio" id="seller" name="role" value="Seller" <?php if ($role == "Seller") echo "checked"; ?>>
                        <label for="seller">Seller</label>
                    </div>
                    <span class="field-error"><?= e($errors["role"] ?? "") ?></span>

                    <div id="termsBox">
                        <input type="checkbox" id="terms" name="terms" <?php if (isset($_POST["terms"])) echo "checked"; ?>>
                        <label for="terms">I agree to the Terms and Conditions</label>
                    </div>
                    <span class="field-error"><?= e($errors["terms"] ?? "") ?></span>

                    <p id="error"></p>

                    <button type="submit">Register</button>

                    <p id="bottomText">
                    Already have an account?
                    <a href="login.php">Login Now</a>
                    </p>

                </form>
            </div>
        </div>

    </div>

    <script src="View/js/show-password.js?v=2"></script>
    <script src="View/js/regi.js?v=3"></script>
</body>

</html>
