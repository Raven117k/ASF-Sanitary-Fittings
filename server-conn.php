<?php
$servername = "localhost";
$username   = "u850330154_ASF_DB";
$password   = "ASFSanitary11"; //
$database   = "u850330154_asf_sanitary";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
