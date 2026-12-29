<?php
require_once __DIR__ . "/functions.php";
require_member();

$directory = __DIR__ . "/../private_documents/";
$id = $_SESSION["user_id"];
$verification = my_verification($id);
$error = "";
$notice = flash_get("verification");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $institution = trim($_POST["institution"] ?? "");
    $studentId = trim($_POST["student_id"] ?? "");
    $file = $_FILES["document"] ?? null;
    $errors = [];
    check_image($file, $errors, "document");
    if ($verification && $verification["document"] !== "" && $verification["status"] !== "rejected") {
        $error = "Your verification is already submitted.";
    } elseif (
        strlen($institution) < 2 ||
        strlen($institution) > 150 ||
        !$studentId ||
        strlen($studentId) > 80
    ) {
        $error = "Enter a valid institution and student ID.";
    } elseif (!$file || $file["error"] !== UPLOAD_ERR_OK || $errors) {
        $error = $errors["document"] ?? "Upload a JPG or PNG student document.";
    } else {
        $name =
            bin2hex(random_bytes(16)) .
            (mime_content_type($file["tmp_name"]) === "image/png" ? ".png" : ".jpg");
        if (!move_uploaded_file($file["tmp_name"], $directory . $name)) {
            $error = "Could not save document.";
        } else {
            try {
                save_verification([$id, $institution, $studentId, $name]);
            } catch (Throwable $ex) {
                unlink($directory . $name);
                throw $ex;
            }
            $previousFile = $directory . basename($verification["document"] ?? "");
            if (is_file($previousFile)) {
                unlink($previousFile);
            }
            flash_set("verification", "Submitted. Awaiting admin review.");
            header("Location: verification.php");
            exit();
        }
    }
}
$title = "Student Verification";

require __DIR__ . "/../View/verification.php";
