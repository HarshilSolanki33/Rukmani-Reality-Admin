
const menuBtn = document.getElementById("menuBtn")
const sidebar = document.getElementById("sidebar")
const overlay = document.getElementById("overlay")

menuBtn.onclick = () => {

sidebar.classList.toggle("-translate-x-full")
overlay.classList.toggle("hidden")

}

overlay.onclick = () => {

sidebar.classList.add("-translate-x-full")
overlay.classList.add("hidden")

}


// side bar js 

const sidebar = document.getElementById("sidebar");
const menuBtn = document.getElementById("menuBtn");
const overlay = document.getElementById("overlay");

menuBtn.addEventListener("click", () => {

sidebar.classList.toggle("-translate-x-full");
overlay.classList.toggle("hidden");

});

overlay.addEventListener("click", () => {

sidebar.classList.add("-translate-x-full");
overlay.classList.add("hidden");

});


const hamburger = document.getElementById("hamburger");
const sideMenu  = document.getElementById("sideMenu");
const overlay   = document.getElementById("overlay");
const closeBtn  = document.getElementById("closeMenu");

hamburger.addEventListener("click", () => {
  sideMenu.classList.add("show");
  overlay.classList.add("show");
});

closeBtn.addEventListener("click", () => {
  sideMenu.classList.remove("show");
  overlay.classList.remove("show");
});

overlay.addEventListener("click", () => {
  sideMenu.classList.remove("show");
  overlay.classList.remove("show");
});

