<?php
// Copy to Model/db.php only in your own test environment.
$DB_HOST = "localhost";
$DB_USER = "YOUR_TEST_DB_USER";
$DB_PASS = "";
$DB_NAME = "student_marketplace_test";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $ex) {
    die(
        "Database connection failed. Start MySQL in XAMPP and check your isolated test database."
    );
}

function run($sql, $types = "", $params = [])
{
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function fetch_all($sql, $types = "", $params = [])
{
    return run($sql, $types, $params)
        ->get_result()
        ->fetch_all(MYSQLI_ASSOC);
}

function fetch_one($sql, $types = "", $params = [])
{
    $result = run($sql, $types, $params)->get_result();
    return $result->fetch_assoc();
}
