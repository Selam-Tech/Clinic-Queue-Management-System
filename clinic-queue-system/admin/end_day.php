<?php
session_start();
include("../includes/db.php");

// LOGIN CHECK
if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit;
}

// RESET queue_status
$conn->query("UPDATE queue_status SET current_number=0, queue_started=0 WHERE id=1");

// Optionally: you can clear today’s temporary patient tracking if needed, but usually patients remain in DB for record
// Example: $conn->query("DELETE FROM patients WHERE visit_date='".date('Y-m-d')."'"); // optional

header("Location: dashboard.php?reset=success");
exit;
?>