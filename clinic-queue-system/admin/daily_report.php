<?php

session_start();
include("../includes/db.php");

if(!isset($_SESSION["admin"])){
header("Location: login.php");
exit;
}

$today = date("Y-m-d");

$total = $conn->query("SELECT COUNT(*) as total FROM patients WHERE visit_date='$today'")->fetch_assoc()["total"];

$served = $conn->query("SELECT COUNT(*) as served FROM patients WHERE visit_date='$today' AND status='served'")->fetch_assoc()["served"];

$cancelled = $conn->query("SELECT COUNT(*) as cancelled FROM patients WHERE visit_date='$today' AND status='cancelled'")->fetch_assoc()["cancelled"];

?>

<!DOCTYPE html>
<html>

<head>

<title>Daily Report</title>

<link rel="stylesheet" href="../css/style.css">

<style>

.report-grid{
display:flex;
gap:20px;
margin-top:30px;
flex-wrap:wrap;
}

.report-card{

background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);

flex:1;
min-width:200px;

text-align:center;
font-size:20px;

}

.report-card strong{

display:block;
font-size:35px;
margin-top:10px;
color:#2C7BE5;

}

</style>

</head>

<body>

<div class="container">

<a href="dashboard.php" class="btn">← Back to Dashboard</a>

<h2>Daily Clinic Report</h2>

<div class="report-grid">

<div class="report-card">

Total Patients Today

<strong><?php echo $total; ?></strong>

</div>


<div class="report-card">

Served Patients

<strong><?php echo $served; ?></strong>

</div>


<div class="report-card">

Cancelled Patients

<strong><?php echo $cancelled; ?></strong>

</div>

</div>

</div>

</body>

</html>