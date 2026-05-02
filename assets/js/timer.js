let time = 60;

let timer = setInterval(function(){

document.getElementById("timer").innerHTML =
"Time left: " + time;

time--;

if(time < 0){

clearInterval(timer);

alert("Time finished!");

document.forms[0].submit();

}

},1000);