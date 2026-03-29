function updateDateTime() {
  let now = new Date();

  let date = now.toLocaleDateString("en-IN", {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric"
  });

  let time = now.toLocaleTimeString("en-IN");

  document.getElementById("currentDate").innerText = date;
  document.getElementById("currentTime").innerText = time;
}

setInterval(updateDateTime, 1000);
updateDateTime();