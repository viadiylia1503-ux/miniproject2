<?php include 'includes/header.php'; ?>

<input id="search" class="form-control mb-3" placeholder="Search...">
<div id="result"></div>

<script>
search.onkeyup=function(){
fetch("ajax_search.php?q="+this.value)
.then(res=>res.text())
.then(data=>result.innerHTML=data);
}
</script>

<?php include 'includes/footer.php'; ?>