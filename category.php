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

.template-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
padding:40px;
max-width:1000px;
margin:auto;
}

.template-card{
background:white;
border-radius:16px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
text-align:center;
padding:20px;
}

.template-card img{
width:100%;
border-radius:12px;
margin-bottom:15px;
}

.template-card a{
display:inline-block;
margin-top:10px;
background:#ff2f7a;
color:white;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
}

</style>

</head>

<body>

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