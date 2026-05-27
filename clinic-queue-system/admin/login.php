<?php

session_start();
include("../includes/db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

$username = $_POST["username"];
$password = $_POST["password"];

$stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

$user = $result->fetch_assoc();

if(password_verify($password,$user["password"])){

$_SESSION["admin"] = true;

header("Location: dashboard.php");
exit;

}else{

$error = "Invalid password";

}

}else{

$error = "Invalid username";

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>
<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

<h2>Clinic Admin Login</h2>

<?php if(isset($error)){ ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<br><br>

<input type="password" name="password" placeholder="Password" required>

<br><br>

<button class="btn">Login</button>

</form>

</div>

</body>

</html>