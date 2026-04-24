<?php include 'includes/auth.php'; ?>
<?php include 'config/db.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
$id=$_GET['id'];
$data=$conn->query("SELECT * FROM services WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
$title=$_POST['title'];
$desc=$_POST['description'];
$price=$_POST['price'];

$stmt=$conn->prepare("UPDATE services SET title=?,description=?,price=? WHERE id=?");
$stmt->bind_param("ssdi",$title,$desc,$price,$id);
$stmt->execute();

echo "<script>Swal.fire('Updated','','success')</script>";
}
?>

<form method="POST">

<input class="form-control mb-2" name="title" value="<?= $data['title'] ?>">
<textarea class="form-control mb-2" name="description"><?= $data['description'] ?></textarea>
<input class="form-control mb-2" name="price" value="<?= $data['price'] ?>">

<button class="btn btn-warning">Update</button>

</form>

<?php include 'includes/footer.php'; ?>