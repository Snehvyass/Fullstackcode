<?php

$mysqli = new mysqli("localhost", "2370265", "Rutika2patel", "db2370265");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

?>