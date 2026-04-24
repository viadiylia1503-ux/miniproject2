<?php
include 'config/db.php';
include 'includes/auth.php';

$id=$_GET['id'];
$user=$_SESSION['user'];

if($user['role']=='admin'){
$stmt=$conn->prepare("DELETE FROM services WHERE id=?");
$stmt->bind_param("i",$id);
}else{
$stmt=$conn->prepare("DELETE FROM services WHERE id=? AND user_id=?");
$stmt->bind_param("ii",$id,$user['id']);
}

$stmt->execute();
header("Location: dashboard.php");
?>