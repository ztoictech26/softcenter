<?php
include "config/db.php";
if (!isset($_SESSION['role'])) header("Location: login.php");

$subjects = $conn->query("SELECT * FROM subjects");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
<h2>📘 SOFTCENTER</h2>
<a href="logout.php">Logout</a>
</header>

<div class="container">
<?php while($s = $subjects->fetch_assoc()): ?>
<div class="subject">
<h3>
<?= htmlspecialchars($s['name']) ?>

<?php if($_SESSION['role']=="admin"): ?>
<a href="edit_subject.php?id=<?= $s['id'] ?>" class="edit">✏️</a>
<?php endif; ?>
</h3>

<p class="desc">
<?= nl2br(htmlspecialchars($s['description'])) ?>
</p>


<?php
$files = $conn->query("SELECT * FROM files WHERE subject_id=".$s['id']);
while($f = $files->fetch_assoc()):
?>
<a class="file" href="download.php?id=<?= $f['id'] ?>">
📄 <?= $f['filename'] ?>
</a>
<?php endwhile; ?>

<?php if($_SESSION['role']=="admin"): ?>
<form action="upload.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="subject_id" value="<?= $s['id'] ?>">
<input type="file" name="file" required>
<button>+ Add File</button>
</form>
<?php endif; ?>

</div>
<?php endwhile; ?>
</div>

</body>
</html>
