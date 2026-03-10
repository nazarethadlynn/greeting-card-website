<?php

require "includes/database.php";
require "includes/functions.php";

$code = generateCode();

$sender   = trim($_POST['sender_name'] ?? '');
$receiver = trim($_POST['receiver_name'] ?? '');
$message  = trim($_POST['message'] ?? '');
$music_url = trim($_POST['music_url'] ?? '');
$category = $_POST['category_id'] ?? '';

if($sender=='' || $receiver==''){
die("Sender and Receiver required");
}

/* Convert YouTube */

if(strpos($music_url,"youtube.com") !== false){

parse_str(parse_url($music_url, PHP_URL_QUERY), $yt);

if(isset($yt['v'])){
$music_url = "https://www.youtube.com/embed/".$yt['v']."?autoplay=1&loop=1&playlist=".$yt['v'];
}

}

/* Convert Spotify */

if(strpos($music_url,"spotify.com") !== false){

$parts = explode("track/",$music_url);

if(isset($parts[1])){

$id = explode("?",$parts[1])[0];

$music_url = "https://open.spotify.com/embed/track/".$id;

}

}

/* IMAGE UPLOAD */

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

/* INSERT */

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

$link="http://localhost/Greeting-card/card/".$code;

?>

<!DOCTYPE html>
<html>

<head>

<title>Card Created</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="assets/css/style.css">

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>

.success-wrapper{
display:flex;
justify-content:center;
align-items:center;
min-height:90vh;
padding:40px;
}

.success-card{

background:rgba(255,255,255,0.85);
backdrop-filter:blur(14px);

border-radius:24px;

padding:45px;

width:480px;

text-align:center;

box-shadow:
0 25px 70px rgba(0,0,0,0.15);

animation:cardPop .6s ease;
}

@keyframes cardPop{
0%{transform:scale(.85);opacity:0}
100%{transform:scale(1);opacity:1}
}

.success-icon{
font-size:40px;
margin-bottom:10px;
}

.success-card h2{
font-size:26px;
margin-bottom:6px;
}

.success-card p{
color:#666;
margin-bottom:20px;
}

.link-box{

display:flex;
gap:10px;
margin-bottom:20px;

}

.link-box input{

flex:1;

padding:12px;

border-radius:8px;

border:1px solid #ddd;

font-size:14px;

}

.copy-btn{

background:#eee;

border:none;

padding:12px 16px;

border-radius:8px;

cursor:pointer;

font-weight:500;

}

.copy-btn:hover{
background:#ddd;
}

.whatsapp-btn{

display:inline-block;

background:linear-gradient(135deg,#25D366,#16b554);

color:white;

padding:12px 24px;

border-radius:10px;

text-decoration:none;

font-weight:600;

margin-right:10px;

}

.view-btn{

display:block;

margin-top:20px;

background:#ff2f7a;

color:white;

padding:14px;

border-radius:12px;

text-decoration:none;

font-weight:600;

transition:.3s;
}

.view-btn:hover{
transform:translateY(-3px);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="success-wrapper">

<div class="success-card">

<div class="success-icon">🎉</div>

<h2>Card Created Successfully</h2>

<p>Share this special moment with your friend</p>

<div class="link-box">

<input id="cardLink" value="<?php echo $link ?>" readonly>

<button class="copy-btn" onclick="copyLink()">Copy</button>

</div>

<a class="whatsapp-btn"
target="_blank"
href="https://wa.me/?text=<?php echo urlencode($link); ?>">
Share on WhatsApp
</a>

<a href="<?php echo $link ?>" class="view-btn">
View Your Card →
</a>

</div>

</div>

<script>

function copyLink(){

let link=document.getElementById("cardLink");

link.select();
navigator.clipboard.writeText(link.value);

alert("Link copied!");

}

/* Confetti */

confetti({
particleCount:180,
spread:90,
origin:{y:0.6}
});

</script>

</body>
</html>