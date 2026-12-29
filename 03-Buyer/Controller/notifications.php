<?php
require_once __DIR__ . "/functions.php";
require_member();

$announcements = my_announcements($_SESSION["role"]);
$warnings = my_warnings($_SESSION["user_id"]);
$title = "Notifications";

require __DIR__ . "/../View/notifications.php";
