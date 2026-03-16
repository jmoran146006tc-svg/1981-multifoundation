<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "p_task_manager";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>