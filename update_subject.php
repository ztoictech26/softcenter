<?php
include "config/db.php";

if ($_SESSION['role'] !== 'admin') {
    exit("Access denied");
}

$id = intval($_POST['id']);
$name = trim($_POST['name']);
$desc = trim($_POST['description']);

$q = $conn->prepare(
    "UPDATE subjects SET name=?, description=? WHERE id=?"
);
$q->bind_param("ssi", $name, $desc, $id);
$q->execute();

header("Location: dashboard.php");
