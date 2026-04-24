<?php include 'includes/auth.php'; ?>
<?php include 'config/db.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="row">

<?php
$user_id=$_SESSION['user']['id'];
$role=$_SESSION['user']['role'];

if($role=='admin'){
$sql="SELECT services.*, users.username 
FROM services JOIN users ON services.user_id=users.id";
}else{
$sql="SELECT * FROM services WHERE user_id=$user_id";
}

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){
?>

<div class="col-md-4">
<div class="card shadow mb-4">

<img src="uploads/<?= $row['image'] ?>" style="height:200px;object-fit:cover">

<div class="card-body">
<h5><?= $row['title'] ?></h5>
<p><?= $row['description'] ?></p>

<b class="text-success">RM <?= $row['price'] ?></b><br><br>

<a href="edit_service.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_service.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm delete-btn">Delete</a>

</div>
</div>
</div>

<?php } ?>

</div>

<script>
document.querySelectorAll(".delete-btn").forEach(btn=>{
btn.onclick=function(e){
e.preventDefault();
let link=this.href;

Swal.fire({
title:'Delete?',
icon:'warning',
showCancelButton:true
}).then(r=>{
if(r.isConfirmed) window.location=link;
});
}
});
</script>

<?php include 'includes/footer.php'; ?>