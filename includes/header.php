<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar">

<div class="nav-container">

<a href="index.php" class="logo">
🎁 <span>GreetMoment</span>
</a>

<div class="menu-toggle" id="mobile-menu">
<span></span>
<span></span>
<span></span>
</div>

<ul class="nav-links" id="nav-links">

<li><a href="index.php">Home</a></li>
<li><a href="index.php#categories">Categories</a></li>

<?php if($current != "create-card.php"){ ?>
<li>
<a href="create-card.php" class="create-btn">
Create Card
</a>
</li>
<?php } ?>

</ul>

</div>

</nav>

<script>
const menu = document.getElementById("mobile-menu");
const nav = document.getElementById("nav-links");

if(menu){
menu.addEventListener("click", () => {
nav.classList.toggle("active");
});
}
</script>