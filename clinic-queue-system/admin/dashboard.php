<?php
session_start();
include("../includes/db.php");

/* LOGIN CHECK */
if(isset($_POST["username"])){
    $username = $_POST["username"];
    $password = $_POST["password"];

    if($username == "admin" && $password == "1234"){
        $_SESSION["admin"] = true;
    }else{
        echo "Invalid Login";
        exit;
    }
}

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit;
}

/* GET TODAY PATIENTS */
$today = date("Y-m-d");

$q = $conn->query("SELECT COUNT(*) AS total FROM patients WHERE visit_date='$today'");
$data = $q->fetch_assoc();
$total_patients = $data["total"];

/* GET CURRENT QUEUE */
$q2 = $conn->query("SELECT * FROM queue_status WHERE id=1");
$status = $q2->fetch_assoc();
$current_number = $status["current_number"];
$queue_started = $status["queue_started"];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../css/style.css">
<style>
/* Card layout */
.container {
    width: 90%;
    max-width: 900px;
    margin: 40px auto;
}

h2 {
    text-align: center;
    color: #28A745;
    margin-bottom: 30px;
}

/* Stat cards */
.stat-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    text-align: center;
    font-size: 18px;
    transition: transform 0.2s;
}
.stat-card:hover {
    transform: translateY(-5px);
}

/* Buttons */
.btn {
    display: inline-block;
    padding: 12px 20px;
    background-color: #28A745;
    color: white;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.3s;
}
.btn:hover {
    background-color: #28A745;
}

/* Flex for buttons */
.button-group {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
    padding: 15px 25px;
    min-width: 180px;
    align-items: stretch;

}


</style>
</head>
<body>

<div class="container">

<h2>Clinic Queue Dashboard</h2>

<div class="stat-card">
    Total Patients Today: <strong><?php echo $total_patients; ?></strong>
</div>

<div class="stat-card">
    Current Serving Number: <strong><?php echo $current_number; ?></strong>
</div>

<div class="button-group">
    <form action="next_patient.php" method="POST">
        <button class="btn">Next Patient</button>
    </form>

    
<a class="btn" href="patients.php">Manage Patients</a>

<a class="btn" href="daily_report.php">Daily Report</a>

<a href="logout.php" class="btn">Logout</a>

<form action="end_day.php" method="POST" style="margin-top:20px;">
    <button class="btn" type="submit" style="background:#dc3545;">End Today's Queue</button>
</form>
</div>

</div>
<?php if(isset($_GET['reset']) && $_GET['reset'] == 'success'){ ?>
    <p style="color:green;">Queue has been successfully reset for a new day.</p>
<?php } ?>

</body>
</html>