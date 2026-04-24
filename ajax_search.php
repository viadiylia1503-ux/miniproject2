<?php
include 'config/db.php';

$q=$_GET['q'];

$res=$conn->query("SELECT * FROM services WHERE title LIKE '%$q%'");

while($row=$res->fetch_assoc()){
echo "
<div class='card mb-2'>
<div class='card-body'>
<b>{$row['title']}</b><br>
RM {$row['price']}
</div>
</div>";
}
?>