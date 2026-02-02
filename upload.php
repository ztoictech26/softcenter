<?php
include "config/db.php";
if ($_SESSION['role'] != 'admin') exit;

$subject = $_POST['subject_id'];
$file = $_FILES['file'];

$allowed = ['pdf','docx','ppt','pptx','xls','xlsx'];
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);

if (!in_array($ext,$allowed)) exit("Invalid file");

$dir = "uploads/subject_$subject/";
if (!is_dir($dir)) mkdir($dir,0777,true);

$path = $dir . basename($file['name']);
move_uploaded_file($file['tmp_name'],$path);

$q = $conn->prepare("INSERT INTO files (subject_id,filename,filepath) VALUES (?,?,?)");
$q->bind_param("iss",$subject,$file['name'],$path);
$q->execute();

header("Location: dashboard.php");
