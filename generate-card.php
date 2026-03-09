<?php

require "includes/database.php";
require "includes/functions.php";

/* GENERATE UNIQUE CARD CODE */
$code = generateCode();

/* GET FORM DATA */

$sender   = trim($_POST['sender_name'] ?? '');
$receiver = trim($_POST['receiver_name'] ?? '');
$message  = trim($_POST['message'] ?? '');
$music_url = trim($_POST['music_url'] ?? '');
$category = $_POST['category_id'] ?? '';

if($sender=='' || $receiver==''){
die("Sender and Receiver required");
}


/* -------------------------
   Convert YouTube Link
------------------------- */

if(strpos($music_url,"youtube.com") !== false){

parse_str(parse_url($music_url, PHP_URL_QUERY), $yt);

if(isset($yt['v'])){
$music_url = "https://www.youtube.com/embed/".$yt['v']."?autoplay=1&loop=1&playlist=".$yt['v'];
}

}


/* -------------------------
   Convert Spotify Link
------------------------- */

if(strpos($music_url,"spotify.com") !== false){

$parts = explode("track/",$music_url);

if(isset($parts[1])){

$id = explode("?",$parts[1])[0];

$music_url = "https://open.spotify.com/embed/track/".$id;

}

}


/* -------------------------
   IMAGE UPLOAD
------------------------- */

$imageName = null;

if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

$allowed = ['jpg','jpeg','png'];

$fileName = $_FILES['image']['name'];
$tmpName = $_FILES['image']['tmp_name'];

$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if(!in_array($ext,$allowed)){
die("Only JPG, JPEG, PNG allowed");
}

$imageName = time().rand(1000,9999).".".$ext;

$uploadPath = __DIR__."/uploads/".$imageName;

move_uploaded_file($tmpName,$uploadPath);

}

/* -------------------------
   INSERT INTO DATABASE
------------------------- */

$stmt=$conn->prepare("

INSERT INTO cards
(card_code,sender_name,receiver_name,message,image,music_url,category_id)

VALUES (?,?,?,?,?,?,?)

");

$stmt->execute([

$code,
$sender,
$receiver,
$message,
$imageName,
$music_url,
$category

]);


/* -------------------------
   Generate Card Link
------------------------- */

$link="http://localhost/Greeting-card/card/".$code;

?>

<!DOCTYPE html>
<html>

<head>

<title>Card Created</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="card-view">

<div class="card-box">

<h2>🎉 Card Created Successfully</h2>

<p>Share this link with your friend</p>

<br>

<input value="<?php echo $link ?>" style="width:100%;padding:10px" readonly>

<br><br>

<a class="share-btn"
target="_blank"
href="https://wa.me/?text=<?php echo urlencode($link); ?>">
Share on WhatsApp
</a>

<button onclick="copyLink()" style="padding:10px 18px;margin-top:10px">
Copy Link
</button>

<br><br>

<a href="<?php echo $link ?>" class="btn-primary">
View Your Card
</a>

</div>

</div>

<script>

function copyLink(){
navigator.clipboard.writeText("<?php echo $link ?>");
alert("Link copied!");
}
confetti({
particleCount:150,
spread:70,
origin:{y:0.6}
});

</script>

</body>
</html>