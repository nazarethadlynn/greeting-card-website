<?php
require "includes/database.php";

$slug = $_GET['slug'] ?? '';

$stmt = $conn->prepare("SELECT * FROM categories WHERE slug=?");
$stmt->execute([$slug]);

$category = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$category){
die("Category not found");
}
?>

<!DOCTYPE html>
<html>
<head>

<title><?php echo htmlspecialchars($category['name']); ?> Cards</title>

<link rel="stylesheet" href="assets/css/style.css">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* GRID */

.template-grid{

display:grid;

/* bigger cards */
grid-template-columns:repeat(auto-fit,minmax(500px,600px));

justify-content:center;

gap:40px;

width:100%;

padding:30px 15px;

}

/* CARD */

.template-card{

background:white;

border-radius:20px;

overflow:hidden;

box-shadow:0 20px 45px rgba(0,0,0,0.12);

text-align:center;

padding:22px;

transition:.3s;

/* increased card width */
max-width:600px;

width:100%;

}

.template-card:hover{

transform:translateY(-8px);

box-shadow:0 35px 70px rgba(0,0,0,0.18);

}

/* IMAGE */

.template-card img{

width:100%;

/* bigger image */
height:380px;

object-fit:cover;

border-radius:14px;

}

/* BUTTON */

.template-card a{

display:inline-block;

margin-top:20px;

background:#ff2f7a;

color:white;

padding:14px 28px;

border-radius:12px;

text-decoration:none;

font-weight:600;

font-size:16px;

transition:.25s;

}

.template-card a:hover{

background:#e81f66;

}

/* TITLE */

.category-title{

text-align:center;

margin-top:50px;

font-size:36px;

font-weight:600;

}
</style>

</head>

<body>
<?php include "includes/header.php"; ?>
<h1 style="text-align:center;margin-top:40px;">
<?php echo htmlspecialchars($category['name']); ?> Cards
</h1>

<div class="template-grid">

<div class="template-card">

<img src="assets/images/<?php echo $category['image']; ?>">

<a href="create-card.php?category=<?php echo $category['id']; ?>">
Create This Card
</a>

</div>

</div>

</body>
</html>