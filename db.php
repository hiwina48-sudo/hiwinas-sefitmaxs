<?php
$host = "localhost";
$user = "root";     
$password = "";      
$dbname = "hiwinas_sefitmax";
$conn = new mysqli($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>