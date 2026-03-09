/* =========================
IMAGE PREVIEW
========================= */

const uploadArea = document.getElementById("uploadArea")
const imageUpload = document.getElementById("imageUpload")
const preview = document.getElementById("previewImage")

uploadArea.onclick = () => imageUpload.click()

imageUpload.onchange = e => {

const file = e.target.files[0]

if(file){

preview.src = URL.createObjectURL(file)
preview.style.display = "block"

updateProgress()

}

}


/* =========================
DRAG DROP IMAGE
========================= */

uploadArea.addEventListener("dragover",e=>{
e.preventDefault()
})

uploadArea.addEventListener("drop",e=>{

e.preventDefault()

const file = e.dataTransfer.files[0]
imageUpload.files = e.dataTransfer.files

preview.src = URL.createObjectURL(file)
preview.style.display="block"

updateProgress()

})


/* =========================
MESSAGE COUNTER
========================= */

const messageBox = document.getElementById("messageBox")
const charCount = document.getElementById("charCount")

messageBox.addEventListener("input",()=>{

charCount.textContent = messageBox.value.length
updateProgress()

})


/* =========================
CATEGORY SELECT
========================= */

const categories = document.querySelectorAll(".category-option")
const categoryInput = document.getElementById("categoryInput")

categories.forEach(cat => {

cat.addEventListener("click", () => {

categories.forEach(c => c.classList.remove("active"))

cat.classList.add("active")

categoryInput.value = cat.dataset.id

updateProgress()

})

})


/* =========================
FORM PROGRESS BAR
========================= */

const progress = document.getElementById("progress")

const senderInput = document.querySelector("input[name='sender_name']")
const receiverInput = document.querySelector("input[name='receiver_name']")
const musicInput = document.querySelector("input[name='music_url']")

senderInput.addEventListener("input", updateProgress)
receiverInput.addEventListener("input", updateProgress)
musicInput.addEventListener("input", updateProgress)

function updateProgress(){

let filled = 0
let total = 6

if(senderInput.value.trim() !== "") filled++
if(receiverInput.value.trim() !== "") filled++
if(messageBox.value.trim() !== "") filled++
if(imageUpload.files.length > 0) filled++
if(musicInput.value.trim() !== "") filled++
if(categoryInput.value !== "") filled++

let percent = (filled / total) * 100

progress.style.width = percent + "%"

}

updateProgress()