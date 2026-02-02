<?php
include "config/db.php";

if ($_SESSION['role'] !== 'admin') {
    exit("Access denied");
}

$id = intval($_GET['id']);

$q = $conn->prepare("SELECT name FROM subjects WHERE id=?");
$q->bind_param("i",$id);
$q->execute();
$result = $q->get_result();

if ($result->num_rows !== 1) {
    exit("Subject not found");
}

$subject = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login">

<form method="POST" action="update_subject.php">
<h2>Edit Subject</h2>

<input type="hidden" name="id" value="<?= $id ?>">

<label>Subject Name</label>
<input name="name" value="<?= htmlspecialchars($subject['name']) ?>" required>

<label>Description</label>
<textarea name="description" rows="4" required><?= htmlspecialchars($subject['description']) ?></textarea>

<button>Save</button>
<a href="dashboard.php">Cancel</a>
</form>

</body>
</html>
