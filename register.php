<?php include 'config/db.php'; ?>

<?php
if (isset($_POST['register'])) {

$username = htmlspecialchars($_POST['username']);
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users(username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$username,$email,$password);
$stmt->execute();

echo "<script>Swal.fire('Success','Registered!','success')</script>";
}
?>

<form method="POST" class="col-md-4 mx-auto mt-5">
<h3>Register</h3>
<input class="form-control mb-2" name="username" required placeholder="Username">
<input class="form-control mb-2" name="email" type="email" required>
<input class="form-control mb-2" name="password" type="password" required>
<button class="btn btn-primary w-100" name="register">Register</button>
</form>