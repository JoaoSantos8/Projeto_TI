
// LED toggle
let ledOn = false;

function toggleLED(){
  ledOn = !ledOn;

  let status = document.getElementById("ledStatus");
  let btn = document.getElementById("ledBtn");

  if(ledOn){
    status.innerText = "Ligado";
    btn.classList.remove("led-off");
    btn.classList.add("led-on");
    btn.innerText = "Desligar";
  } else {
    status.innerText = "Desligado";
    btn.classList.remove("led-on");
    btn.classList.add("led-off");
    btn.innerText = "Ligar";
  }
}

// Simular sensores
function updateSensors(){
  let temp = (Math.random()*10 + 20).toFixed(1);
  let hum = (Math.random()*40 + 40).toFixed(0);

  document.getElementById("temp").innerText = temp + " °C";
  document.getElementById("hum").innerText = hum + " %";
}

// atualizar a cada 2s
setInterval(updateSensors, 2000);
updateSensors();