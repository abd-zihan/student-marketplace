<nav class="market-menu">
    <?php if ($_SESSION['role']==='buyer') { ?>
        <a href="browse.php">Browse</a> | <a href="cart.php">Cart (<?= array_sum(load_cart()) ?>)</a> |
    <?php } else { ?>
        <a href="seller.php">Seller Dashboard</a> |
    <?php } ?>
    <a href="orders.php">My Orders</a> | <a href="profile.php">My Profile</a> |
    <a href="profile.php#password">Change Password</a> | <a href="verification.php">Verification</a> |
    <a href="notifications.php">Notifications</a> | <a href="logout.php">Logout</a>
</nav>
