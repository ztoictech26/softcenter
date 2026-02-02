<?php
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['username'];
    $p = hash('sha256', $_POST['password']);

    $q = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $q->bind_param("ss",$u,$p);
    $q->execute();
    $res = $q->get_result();

    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login">
<form method="POST">
<h2>File Portal</h2>
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
<?php if(isset($error)) echo "<p>$error</p>"; ?>
</form>
</body>
</html>
