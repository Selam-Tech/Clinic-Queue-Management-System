<?php

$conn = mysqli_connect("localhost","root","","clinic_queue");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$username = "admin";
$password = password_hash("1234", PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password) VALUES ('$username', '$password')";

if(mysqli_query($conn, $sql)){
    echo "✅ Admin created successfully";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}

?>