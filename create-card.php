<?php
require "includes/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Greeting Card</title>

<link rel="stylesheet" href="assets/css/style.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body>

<?php include "includes/header.php"; ?>


<section class="creator-page">

<div class="creator-card">

<h2>Create Your Greeting Card</h2>
<p class="subtitle">Send love with a personalized digital card</p>

<div class="progress-bar">
<div class="progress-fill" id="progress"></div>
</div>

<form action="generate-card.php" method="POST" enctype="multipart/form-data" id="cardForm">

<div class="form-row">

<div class="input-group">
<label>Your Name</label>
<input type="text" name="sender_name" required>
</div>

<div class="input-group">
<label>Receiver Name</label>
<input type="text" name="receiver_name" required>
</div>

</div>


<div class="input-group">

<label>Your Message</label>

<textarea name="message" rows="4" maxlength="200" id="messageBox"></textarea>

<div class="message-counter">
<span id="charCount">0</span>/200
</div>

</div>


<div class="input-group">

<label>Upload Image</label>

<div class="upload-grid" id="uploadArea">

<input type="file" name="image" id="imageUpload" hidden>

<div class="upload-content">

<p>Click or Drag Image Here</p>

</div>

</div>

<img id="previewImage" class="preview-image">

</div>


<div class="input-group">

<label>Spotify / YouTube Song</label>

<input type="text" name="music_url" placeholder="Paste music link">

</div>


<?php
$cats = $conn->query("SELECT * FROM categories");
?>

<label>Select Category</label>

<div class="category-grid">

<?php
foreach($cats as $c){
echo "<div class='category-option' data-id='".$c['id']."'>".$c['name']."</div>";
}
?>

</div>
<input type="hidden" name="category_id" id="categoryInput">

<button class="generate-btn" type="submit">
Generate Greeting Card
</button>

</form>

</div>

</section>

<script src="assets/js/script.js"></script>

</body>
</html>