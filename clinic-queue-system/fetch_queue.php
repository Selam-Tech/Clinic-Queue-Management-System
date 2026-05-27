<?php

include("includes/db.php");

$today = date("Y-m-d");

/* get current number */

$status = $conn->query("SELECT current_number FROM queue_status WHERE id=1")->fetch_assoc();

$current = $status["current_number"];

/* get next 3 patients */

$next = $conn->query("
SELECT queue_number 
FROM patients
WHERE queue_number > $current
AND visit_date='$today'
AND status!='cancelled'
ORDER BY queue_number ASC
LIMIT 3
");

$next_numbers = [];

while($row = $next->fetch_assoc()){

$next_numbers[] = $row["queue_number"];

}

echo json_encode([
"current"=>$current,
"next"=>$next_numbers
]);

?>