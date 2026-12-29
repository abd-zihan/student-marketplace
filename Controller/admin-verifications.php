<?php
require_once __DIR__ . "/functions.php";
require_login("admin");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $status = $_POST["status"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);
    $request = my_verification($id);
    if (
        $request &&
        $request["status"] === "pending" &&
        $request["document"] !== "" &&
        in_array($status, ["approved", "rejected"], true)
    ) {
        if (
            $status === "approved" &&
            !is_file(__DIR__ . "/../private_documents/" . basename($request["document"]))
        ) {
            flash_set("admin_verification", "Document not found. Cannot approve.");
        } else {
            review_verification([$status, $id]);
            flash_set("admin_verification", "Verification updated: " . $status . ".");
        }
    }
    header("Location: admin-verifications.php");
    exit();
}
$list = all_verifications();
$notice = flash_get("admin_verification");

require __DIR__ . "/../View/admin-verifications.php";
