<?php
require "includes/database.php";

$stmt = $conn->prepare("SELECT * FROM categories");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>

<title>GreetMoment — Create Beautiful Greeting Cards</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="description" content="Create personalized greeting cards with images, music and heartfelt messages. Share instantly with friends and family.">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
<?php include "includes/header.php"; ?>

<!-- 
<section class="hero">

<div class="hero-content">

<div class="hero-text">

<h1>
Create <span>Beautiful</span> Greeting Cards
</h1>

<p>
Send love with personalized digital greeting cards.  
Add photos, music and heartfelt messages — share instantly.
</p>

<div class="hero-buttons">

<a href="./create-card.php" class="btn-primary">
Create Card
</a>

<a href="#categories" class="btn-secondary">
Browse Cards
</a>

</div>

</div>


<div class="hero-image">

<img src="assets/images/hero-card.png">

</div>

</div>

<div class="hero-shape shape1"></div>
<div class="hero-shape shape2"></div>
<div class="hero-shape shape3"></div>

</section> -->
<section class="hero">

<div class="hero-glow"></div>

<div class="hero-container">

<div class="hero-left">

<h1>
Create <span>Magical</span><br>
Greeting Cards
</h1>

<p>
Design stunning digital greeting cards with photos, music and personal
messages. Share instantly with friends and family anywhere.
</p>

<div class="hero-buttons">

<a href="create-card.php" class="btn-primary">
✨ Create Card
</a>

<a href="#categories" class="btn-secondary">
Browse Cards
</a>

</div>

<div class="hero-stats">

<div>
<h3>10K+</h3>
<p>Cards Created</p>
</div>

<div>
<h3>50+</h3>
<p>Templates</p>
</div>

<div>
<h3>Instant</h3>
<p>Sharing</p>
</div>

</div>

</div>

<div class="hero-right">

<div class="card-preview card1">
💖 Love Card
</div>

<div class="card-preview card2">
🎂 Birthday Card
</div>

<div class="card-preview card3">
🎉 Celebration
</div>

</div>

</div>

</section>

<section class="categories" id="categories">

<h2>Browse by Category</h2>

<div class="category-grid">

<?php foreach($categories as $category){ ?>

<a href="category.php?slug=<?php echo $category['slug']; ?>" class="category-card">

<img src="assets/images/<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">

<div class="category-overlay">
<h3><?php echo $category['name']; ?></h3>
</div>

</a>

<?php } ?>

</div>

</section>


<section class="features">

<h2>Why Use Our Greeting Cards</h2>

<div class="feature-grid">

<div class="feature-card">
<h3>🎨 Custom Cards</h3>
<p>Create cards with your own images and messages.</p>
</div>

<div class="feature-card">
<h3>🎵 Add Music</h3>
<p>Add Spotify or YouTube music.</p>
</div>

<div class="feature-card">
<h3>📤 Instant Sharing</h3>
<p>Share cards instantly with a link.</p>
</div>

<div class="feature-card">
<h3>💌 Unlimited Cards</h3>
<p>Create unlimited greeting cards.</p>
</div>

</div>

</section>


<section class="cta">

<h2>Ready to spread some joy?</h2>

<p>Create your first greeting card today.</p>

<a href="create-card.php" class="btn-primary">Start Creating</a>

</section>


<footer>
<p>© 2026 GreetMoment</p>
</footer>
<script>

const menu = document.getElementById("mobile-menu");
const nav = document.getElementById("nav-links");

menu.addEventListener("click", () => {
nav.classList.toggle("active");
});

const cards = document.querySelectorAll(".category-card");

cards.forEach(card => {

card.addEventListener("mousemove",(e)=>{

const rect = card.getBoundingClientRect();

const x = e.clientX - rect.left;
const y = e.clientY - rect.top;

const centerX = rect.width/2;
const centerY = rect.height/2;

const rotateX = (y-centerY)/15;
const rotateY = (centerX-x)/15;

card.style.transform =
`rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;

});

card.addEventListener("mouseleave",()=>{

card.style.transform="rotateX(0) rotateY(0) scale(1)";

});

});


</script>
</body>
</html>