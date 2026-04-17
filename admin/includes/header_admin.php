<link rel="stylesheet" href="includes/admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="header">

<div class="menu-toggle" onclick="toggleMenu()">
<i class="fa fa-bars"></i>
</div>

<div>

<a href="../blog.php" target="_blank" class="btn btn-blue">
🌐 Ver Blog
</a>

<a href="logout.php" class="btn btn-red">
Sair
</a>

</div>

</div>

<script>

function toggleMenu(){

let sidebar=document.querySelector(".sidebar");
let main=document.querySelector(".main");

sidebar.classList.toggle("collapsed");
main.classList.toggle("expand");

}

</script>