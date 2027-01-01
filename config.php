<?php
mysqli_report(MYSQLI_REPORT_OFF);

// XAMPP's MySQL runs on port 3308 because MySQL 8.4 already uses 3306.
$con = new mysqli("127.0.0.1", "root", "", "shop_api", 3308);

if ($con->connect_error) {
    die(json_encode([
        "status" => false,
        "message" => "Database connection failed: " . $con->connect_error
    ]));
}
?>
