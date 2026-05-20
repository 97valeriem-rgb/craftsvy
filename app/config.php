<?php

session_start();

$conn = new mysqli("localhost", "root", "", "craftsvy");

if ($conn->connect_error) {
    die("Connection failed");
}
?>