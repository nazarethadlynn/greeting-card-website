<?php
require "includes/database.php";

$code = $_GET['code'] ?? '';

$stmt = $conn->prepare("
SELECT cards.*, categories.slug
FROM cards
JOIN categories ON cards.category_id = categories.id
WHERE card_code = ?
");

$stmt->execute([$code]);
$card = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$card){
die("Card not found");
}

/* UPDATE VIEW COUNT */
$conn->prepare("UPDATE cards SET views = views + 1 WHERE card_code=?")
->execute([$code]);

$url = "http://localhost/greeting-card/card/".$card['card_code'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Greeting Card</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="../assets/css/style.css">

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>

<style>

body{
background:#f4f5f8;
font-family:'Poppins',sans-serif;
margin:0;
}

/* CENTER WRAPPER */

.card-wrapper{

display:flex;
justify-content:center;
align-items:center;

min-height:100vh;

/* IMPORTANT: small padding so mobile can expand */
padding:15px;

}

/* CARD */

.card{

/* Desktop size */
width:520px;

/* Prevent overflow */
max-width:100%;

padding:40px;

border-radius:22px;

background:linear-gradient(135deg,#1c1c1c,#2f2f2f);

text-align:center;

color:white;

box-shadow:0 25px 60px rgba(0,0,0,.35);

}

/* TEXT */

.card h2{
font-size:30px;
margin-bottom:10px;
}

.card p{
margin-bottom:10px;
font-size:15px;
}

/* IMAGE */

.card img{
width:100%;
border-radius:14px;
margin:20px 0;
}

/* SHARE BUTTONS */

.share-buttons{

display:flex;
flex-wrap:wrap;
gap:10px;
justify-content:center;

margin-top:20px;

}

.btn{

padding:10px 16px;
border-radius:8px;
text-decoration:none;
color:white;
font-weight:500;

cursor:pointer;
border:none;

font-size:14px;

}

.whatsapp{background:#25D366;}
.facebook{background:#1877f2;}
.telegram{background:#0088cc;}
.copy{background:#444;}

.download{
margin-top:20px;
background:#ff4f8b;
}

/* VIEW COUNT */

.views{
margin-top:10px;
font-size:13px;
opacity:.8;
}

/* =========================
   MOBILE RESPONSIVE FIX
========================= */

@media (max-width:768px){

.card-wrapper{

/* remove centering compression */
align-items:flex-start;

padding:10px;

}

/* BIG MOBILE CARD */

.card{

width:100%;

/* make it almost full screen */
min-height:90vh;

padding:30px 22px;

border-radius:18px;

/* nicer mobile layout */
display:flex;
flex-direction:column;
justify-content:center;

}

/* title */

.card h2{
font-size:24px;
}

/* buttons bigger for touch */

.btn{

font-size:15px;
padding:12px 16px;

}

.share-buttons{

gap:8px;

}

}

/* SMALL PHONES */

@media (max-width:420px){

.card{
padding:24px 18px;
}

.card h2{
font-size:22px;
}

}

</style>

</head>

<body>

<div class="card-wrapper">

<div class="card" id="captureCard">

<h2>Hello <?php echo htmlspecialchars($card['receiver_name']); ?> 💌</h2>

<p><strong>From:</strong> <?php echo htmlspecialchars($card['sender_name']); ?></p>

<p><?php echo nl2br(htmlspecialchars($card['message'])); ?></p>

<?php if(!empty($card['image'])){ ?>

<img src="../uploads/<?php echo htmlspecialchars($card['image']); ?>" alt="Card Image">

<?php } ?>

<?php if(!empty($card['music_url'])){ ?>

<iframe
src="<?php echo htmlspecialchars($card['music_url']); ?>"
allow="autoplay"
style="
position:absolute;
width:1px;
height:1px;
border:0;
opacity:0;
pointer-events:none;
">
</iframe>

<?php } ?>

<div class="share-buttons">

<a class="btn whatsapp"
href="https://wa.me/?text=<?php echo urlencode($url); ?>"
target="_blank">WhatsApp</a>

<a class="btn facebook"
href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($url); ?>"
target="_blank">Facebook</a>

<a class="btn telegram"
href="https://t.me/share/url?url=<?php echo urlencode($url); ?>"
target="_blank">Telegram</a>

<button class="btn copy" onclick="copyLink()">Copy Link</button>

</div>

<div class="views">
Viewed <?php echo $card['views'] + 1; ?> times
</div>

<button class="btn download" onclick="downloadCard()">
Download Card
</button>

</div>

</div>

<script>

function copyLink(){
navigator.clipboard.writeText(window.location.href);
alert("Link copied!");
}

function downloadCard(){

const card = document.getElementById("captureCard");

const clone = card.cloneNode(true);
clone.style.position="absolute";
clone.style.left="-9999px";
document.body.appendChild(clone);

html2canvas(clone,{
backgroundColor:null,
scale:2
}).then(canvas=>{

let link=document.createElement("a")
link.download="greetmoment-card.png"
link.href=canvas.toDataURL("image/png")
link.click()

clone.remove()

});

}

confetti({
particleCount:150,
spread:70,
origin:{y:0.6}
});

window.addEventListener("click",function(){

const iframe=document.querySelector("iframe");

if(iframe){
iframe.src=iframe.src;
}

},{once:true})

</script>

</body>
</html>