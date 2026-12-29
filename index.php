<?php
require_once __DIR__ . "/Controller/functions.php";
header("Location: " . (isset($_SESSION["user_id"]) ? home_for($_SESSION["role"]) : "login.php"));
exit();
