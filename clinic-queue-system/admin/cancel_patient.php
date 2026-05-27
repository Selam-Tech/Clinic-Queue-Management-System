<?php

session_start();
include("../includes/db.php");

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit;
}

$id = $_POST["id"];

$conn->query("UPDATE patients SET status='cancelled' WHERE id=$id");

header("Location: patients.php");

?>