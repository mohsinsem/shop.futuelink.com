<?php
// Server name must be localhost
$servername = "localhost";
$database = "futuelink";
$username = "root";
$password = "N=w+#4ZYF`W>pYz]";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>