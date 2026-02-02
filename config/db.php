<?php
$conn = new mysqli("localhost","root","","file_portal");
if ($conn->connect_error) {
    die("Connection failed");
}
session_start();