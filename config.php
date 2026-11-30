<?php
// ============================================================
//   📦 ROYAL RITUALS - Database Configuration (AWS RDS)
// ============================================================

// RDS credentials ko load karen (sirf usi file mein changes karen)
require_once __DIR__ . '/rds_credentials.php';

// MySQL connection with RDS endpoint + port
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int)DB_PORT);

// Character set set karen
$conn->set_charset(DB_CHARSET);

// Connection check
if ($conn->connect_error) {
    // Production mein detailed error mat dikhao — log karo
    error_log("RDS Connection Failed: " . $conn->connect_error);
    die(json_encode([
        "status"  => "error",
        "message" => "Database connection failed. Please check RDS settings."
    ]));
}
?>
