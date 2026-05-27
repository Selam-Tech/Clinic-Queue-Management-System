<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit;
}

$today = date("Y-m-d");

$patients = $conn->query("SELECT * FROM patients WHERE visit_date='$today' ORDER BY queue_number ASC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Today's Patients</title>
<link rel="stylesheet" href="../css/style.css">

<style>

table{
width:100%;
border-collapse:collapse;
margin-top:30px;
}

th,td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

.cancel-btn{
background:#dc3545;
color:white;
padding:8px 12px;
border:none;
border-radius:5px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="container">
    <a href="dashboard.php" class="btn">← Back to Dashboard</a>

<h2>Today's Patients</h2>

<table>

<tr>
<th>Queue</th>
<th>Name</th>
<th>Phone</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($p = $patients->fetch_assoc()){ ?>

<tr>

<td><?php echo $p["queue_number"]; ?></td>
<td><?php echo $p["full_name"]; ?></td>
<td><?php echo $p["phone"]; ?></td>
<td><?php echo $p["status"]; ?></td>

<td>

<?php if($p["status"] == "pending"){ ?>

<form action="cancel_patient.php" method="POST">

<input type="hidden" name="id" value="<?php echo $p["id"]; ?>">

<button class="cancel-btn">Cancel</button>

</form>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>