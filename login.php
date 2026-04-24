<?php
session_start();
include 'config/db.php';

if (isset($_POST['login'])) {

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($password,$user['password'])) {
$_SESSION['user']=$user;
header("Location: dashboard.php");
} else {
echo "<script>Swal.fire('Error','Invalid login','error')</script>";
}
}
?>

<form method="POST" class="col-md-4 mx-auto mt-5">
<h3>Login</h3>
<input class="form-control mb-2" name="email" required>
<input class="form-control mb-2" name="password" type="password" required>
<button class="btn btn-success w-100" name="login">Login</button>
</form>