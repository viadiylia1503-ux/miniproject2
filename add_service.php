<?php include 'includes/auth.php'; ?>
<?php include 'config/db.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
if(isset($_POST['submit'])){

$title=htmlspecialchars($_POST['title']);
$desc=$_POST['description'];
$price=$_POST['price'];

$file=$_FILES['image'];
$name=$file['name'];
$tmp=$file['tmp_name'];
$size=$file['size'];

if($size>2000000){
echo "<script>alert('Max 2MB')</script>";
}else{

move_uploaded_file($tmp,"uploads/".$name);

$stmt=$conn->prepare("INSERT INTO services(user_id,title,description,price,image) VALUES (?,?,?,?,?)");
$stmt->bind_param("issds",$_SESSION['user']['id'],$title,$desc,$price,$name);
$stmt->execute();

echo "<script>Swal.fire('Added!','','success')</script>";
}
}
?>

<form method="POST" enctype="multipart/form-data">

<input class="form-control mb-2" name="title" required>
<textarea class="form-control mb-2" name="description"></textarea>
<input class="form-control mb-2" name="price" type="number">

<input class="form-control mb-2" type="file" name="image" id="image" required>
<img id="preview" style="width:120px;display:none">

<button class="btn btn-primary">Add</button>

</form>

<script>
document.getElementById("image").onchange=e=>{
let file=e.target.files[0];

if(file.size>2000000){
alert("Max 2MB");
e.target.value="";
return;
}

let reader=new FileReader();
reader.onload=x=>{
preview.src=x.target.result;
preview.style.display="block";
}
reader.readAsDataURL(file);
}
</script>

<?php include 'includes/footer.php'; ?>