const tips = [

"Start assignments early to avoid deadline stress.",

"Break big projects into smaller tasks.",

"Always test your code before submission.",

"Use online documentation when stuck.",

"Practice coding daily to improve skills."

];

function showTip(){

const randomTip = tips[Math.floor(Math.random()*tips.length)];

const tipBox = document.getElementById("tip");

if(tipBox){

tipBox.innerText = randomTip;

}

}

window.onload = showTip;