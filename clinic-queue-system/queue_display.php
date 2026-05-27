<?php include("includes/db.php"); ?>

<!DOCTYPE html>
<html>

<head>

<title>Clinic Queue Display</title>

<style>

body{
background:#0f172a;
color:white;
font-family:Arial;
text-align:center;
margin:0;
}

/* Title */

h1{
font-size:50px;
margin-top:40px;
}

/* Current Number */

.now{
font-size:120px;
margin-top:30px;
color:#38bdf8;
}

/* Number animation */

#currentNumber{
display:inline-block;
transition: transform 0.4s ease, opacity 0.4s;
}

.flip{
transform:translateY(-30px);
opacity:0;
}

/* Next numbers */

.next{
margin-top:40px;
}

.next span{
display:block;
font-size:60px;
margin:10px;
}

/* Voice button */

#voiceBtn{
position:absolute;
top:20px;
right:20px;
padding:10px 20px;
font-size:16px;
}
#currentNumber {
    text-shadow: 0 0 10px #38bdf8, 0 0 20px #38bdf8, 0 0 30px #0ea5e9;
    font-weight: bold;
    color: #0ea5e9;
    font-size: 140px; /* make it huge */
    letter-spacing: 5px;
    transition: transform 0.4s ease, opacity 0.4s;
}
</style>

</head>

<body>

<button id="voiceBtn" onclick="enableVoice()">Enable Voice</button>

<h1>Addiss Clinic Queue Board</h1>

<h2>NOW SERVING</h2>

<div class="now">
<span id="currentNumber">0</span>
</div>

<div class="next">

<h2>NEXT</h2>

<span id="next1">-</span>
<span id="next2">-</span>
<span id="next3">-</span>

</div>

<script>

let lastNumber = null;
let voiceEnabled = false;

/* enable voice */

function enableVoice(){

voiceEnabled = true;

document.getElementById("voiceBtn").style.display = "none";

alert("Voice announcements enabled");

}

/* speak queue number */

function speakNumber(num){

if(!voiceEnabled) return;

let message = new SpeechSynthesisUtterance(
"Number " + num + ", please go to the doctor"
);

speechSynthesis.speak(message);

}

/* load queue from server */

function loadQueue(){

fetch("fetch_queue.php")

.then(res => res.json())

.then(data => {

let numElement = document.getElementById("currentNumber");

/* animation */

if(data.current != lastNumber){

numElement.classList.add("flip");

setTimeout(()=>{

numElement.innerText = data.current;

numElement.classList.remove("flip");

},200);

/* voice announcement */

if(lastNumber !== null){
speakNumber(data.current);
}

}

lastNumber = data.current;

/* update next numbers */

document.getElementById("next1").innerText = data.next[0] ?? "-";
document.getElementById("next2").innerText = data.next[1] ?? "-";
document.getElementById("next3").innerText = data.next[2] ?? "-";

});

}

/* refresh every 5 seconds */

setInterval(loadQueue,5000);

loadQueue();

</script>

</body>

</html>