<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

$verification = my_verification((int) ($_GET["id"] ?? 0));
$file = $verification ? __DIR__ . "/../private_documents/" . basename($verification["document"]) : "";
if (!$file || !is_file($file)) {
    http_response_code(404);
    exit("Document not found.");
}
header("Content-Type: " . mime_content_type($file));
header("Content-Disposition: inline");
readfile($file);
