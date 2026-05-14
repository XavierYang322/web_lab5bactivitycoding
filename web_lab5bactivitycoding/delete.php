<?php
session_start();

if(!isset($_SESSION['matric']))
{
    header("Location: login.php");
}

include("db.php");

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id='$id'";

if($conn->query($sql) === TRUE)
{
    header("Location: display.php");
}
?>