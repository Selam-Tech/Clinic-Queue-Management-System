<?php
include("../includes/db.php");

// Get today's date
$today = date("Y-m-d");

// Get current queue status
$q = $conn->query("SELECT * FROM queue_status WHERE id=1 LIMIT 1");
$data = $q->fetch_assoc();

$current_number = $data["current_number"];

// If queue not started yet, start from 1
if($current_number == 0){
    $next_number = 1;
} else {

    // Mark current patient as served
    $stmt = $conn->prepare("
        UPDATE patients 
        SET status='served' 
        WHERE queue_number=? AND visit_date=?
    ");
    $stmt->bind_param("is", $current_number, $today);
    $stmt->execute();

    // Find next patient (skip cancelled)
    $stmt2 = $conn->prepare("
        SELECT queue_number 
        FROM patients 
        WHERE queue_number > ? 
        AND visit_date=? 
        AND (status IS NULL OR status != 'cancelled')
        ORDER BY queue_number ASC 
        LIMIT 1
    ");
    $stmt2->bind_param("is", $current_number, $today);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if($result2->num_rows > 0){
        $row = $result2->fetch_assoc();
        $next_number = $row["queue_number"];
    } else {
        // No more patients → stay at current
        $next_number = $current_number;
    }
}

// 🔥 FINAL UPDATE (THIS FIXES YOUR PROBLEM)
$stmt3 = $conn->prepare("
    UPDATE queue_status 
    SET current_number=?, queue_started=1 
    WHERE id=1
");
$stmt3->bind_param("i", $next_number);
$stmt3->execute();

// Redirect back
header("Location: dashboard.php");
exit;
?>