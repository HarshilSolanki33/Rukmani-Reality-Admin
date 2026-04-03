<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="./Stylesheet-folder/Login.css">
<title>Responsive Navbar</title>
<style>
    .dropdown-scroll {
  scrollbar-width: none; /* Firefox */
}

.dropdown-scroll::-webkit-scrollbar {
  display: none; /* Chrome, Safari */
}
</style>
</head>

<body class="bg-white">

<nav class="flex items-center justify-between px-6 md:px-10 py-5 bg-white shadow">

<!-- Logo -->
<div class="flex items-center">
<a href="Home.php">
  <img src="./Gallery/Realty_Logo-2.png" class="h-20 md:h-28">
</a>
</div>

<!-- Search Bar (hide on mobile) -->
<div class="relative hidden md:flex flex-1 justify-end pr-10">

  <input 
    type="text"
    id="searchInput"
    placeholder="Search property..."
    class="w-[350px] lg:w-[420px] px-5 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-400">

  <!-- Search Result -->
  <div id="searchResults" 
  class="absolute top-12 w-[350px] lg:w-[420px] bg-white shadow-lg rounded-lg hidden">
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Home</a>
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Slider Management</a>
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Projects Management</a>
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Brochure Management</a>
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Timeless Showcase</a>
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Signature Process</a>
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Residence Typologies</a>
<a href="./Home.php" class="block px-4 py-2 hover:bg-gray-100">Counters Management</a>
    <a href="./Aurum_Heights.php" class="block px-4 py-2 hover:bg-gray-100">Aurum Heights</a>
    <a href="./Rukmani_Ashwariyam.php" class="block px-4 py-2 hover:bg-gray-100">Rukmani Ashwariyam</a>
    <a href="sunshine-apartment.html" class="block px-4 py-2 hover:bg-gray-100">Sunshine Apartment</a>
    <a href="royal-palace.html" class="block px-4 py-2 hover:bg-gray-100">Royal Palace</a>
    <a href="skyline-tower.html" class="block px-4 py-2 hover:bg-gray-100">Skyline Tower</a>
    <a href="./1 BHK.php" class="block px-4 py-2 hover:bg-gray-100">1 BHK</a>
    <a href="./2 BHK.php" class="block px-4 py-2 hover:bg-gray-100">2 BHK</a>
    <a href="./3 BHK.php" class="block px-4 py-2 hover:bg-gray-100">3 BHK</a>
    <a href="./Penthouse.php" class="block px-4 py-2 hover:bg-gray-100">Pent House</a>

  </div>

</div>

<!-- Right Buttons -->
<div class="flex items-center gap-3 md:gap-4">



<!-- Login (hide on mobile) -->
 <!-- USER NOT LOGGED IN → SHOW ONE GOLD BUTTON WITH DROPDOWN -->
   <div id="employeeArea">

<button class="login-btn">
<a href="./SignUp.php">Employee Login</a>
</button>

</div>


<!-- Profile Icon -->
<div id="profileBtn"
class="hidden md:flex w-10 h-10 bg-gray-200 rounded-full items-center justify-center cursor-pointer hover:bg-gray-300 transition">

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
<path stroke-linecap="round" stroke-linejoin="round"
d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/>
</svg>

</div>
<div id="profileModal"
class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

<div class="bg-white w-[420px] rounded-2xl shadow-xl p-6 relative">

<button id="closeProfile"
class="absolute top-4 right-4 text-gray-500 hover:text-black text-xl">
✕
</button>

<h2 class="text-2xl font-semibold mb-5 text-center">
Employee Profile
</h2>

<div class="flex flex-col items-center mb-5">

<img id="profilePhoto"
src="https://i.pravatar.cc/100"
class="w-24 h-24 rounded-full object-cover border">

<input type="file" id="photoInput"
class="mt-3 text-sm">

</div>

<form id="profileForm" class="space-y-3">

<input id="empName"
type="text"
placeholder="Employee Name"
class="w-full border rounded-lg px-3 py-2">

<input id="empEmail"
type="email"
placeholder="Email"
class="w-full border rounded-lg px-3 py-2">

<input id="empPhone"
type="text"
placeholder="Phone"
class="w-full border rounded-lg px-3 py-2">

<button type="submit"
class="w-full bg-amber-500 text-white py-2 rounded-lg hover:bg-amber-600">
Update Profile
</button>

<button type="button" id="logoutBtn"
class="w-full bg-gray-800 text-white py-2 rounded-lg hover:bg-black">
Logout
</button>

</form>

</div>
</div>
<script>

const profileBtn = document.getElementById("profileBtn");
const profileModal = document.getElementById("profileModal");
const closeProfile = document.getElementById("closeProfile");

const empName = document.getElementById("empName");
const empEmail = document.getElementById("empEmail");
const empPhone = document.getElementById("empPhone");

const profilePhoto = document.getElementById("profilePhoto");
const photoInput = document.getElementById("photoInput");


// OPEN PROFILE
profileBtn.addEventListener("click", () => {

profileModal.classList.remove("hidden");
profileModal.classList.add("flex");

// load saved data
empName.value = localStorage.getItem("empName") || "";
empEmail.value = localStorage.getItem("empEmail") || "";
empPhone.value = localStorage.getItem("empPhone") || "";

let photo = localStorage.getItem("empPhoto");
if(photo){
profilePhoto.src = photo;
}

});


// CLOSE
closeProfile.addEventListener("click", () => {

profileModal.classList.add("hidden");
profileModal.classList.remove("flex");

});


// UPDATE PROFILE
document.getElementById("profileForm").addEventListener("submit",(e)=>{

e.preventDefault();

localStorage.setItem("empName",empName.value);
localStorage.setItem("empEmail",empEmail.value);
localStorage.setItem("empPhone",empPhone.value);

alert("Profile Updated");

});


// PHOTO UPLOAD
photoInput.addEventListener("change",function(){

const file = this.files[0];

if(file){

const reader = new FileReader();

reader.onload = function(){

profilePhoto.src = reader.result;
localStorage.setItem("empPhoto",reader.result);

};

reader.readAsDataURL(file);

}

});


// LOGOUT
document.getElementById("logoutBtn").addEventListener("click",()=>{

localStorage.clear();
location.reload();

});

</script>

<script src="JS-folder/Search.js"></script>

<!-- Menu Button -->
<div onclick="openSidebar()" 
class="w-10 h-10 border rounded-full flex items-center justify-center cursor-pointer hover:bg-gray-200 transition hover:rotate-[360deg] duration-500">
☰
</div>

</div>

</nav>

<!-- Overlay -->
<div id="overlay"
class="fixed inset-0 bg-black/50 hidden"
onclick="closeSidebar()"></div>

<!-- Sidebar -->
<div id="sidebar"
class="fixed top-0 right-[-320px] w-[280px] md:w-[320px] h-full bg-black text-white shadow-2xl transition-all duration-500">

<div class="p-6">

<div class="flex justify-between items-center mb-8">
<h2 class="text-xl font-semibold">Menu</h2>

<button onclick="closeSidebar()" 
class="w-8 h-8 bg-white text-black rounded-full flex items-center justify-center hover:scale-110 transition">
✕
</button>
</div>

<ul class="space-y-5 text-lg md:text-xl">

<li class="transition">
  <a href="./Home.php" class="hover:text-amber-400 cursor-pointer">Home</a>
</li>
<li class="relative group">

  <!-- Main Menu -->
  <a href="./Our_projects.php"
     class="flex items-center gap-1 hover:text-amber-400 transition">

    Our Projects

    <!-- Arrow -->
    <span class="text-xs transition-transform duration-300 group-hover:rotate-90">
      ▼
    </span>

  </a>

  <!-- Dropdown -->
  <ul class="dropdown-scroll overflow-hidden max-h-0 opacity-0
             group-hover:max-h-48 group-hover:opacity-100
             transition-all duration-500 ease-in-out
             overflow-y-auto">

    <li><a href="./Aurum_Heights.php" class="block py-2 hover:text-amber-400">Aurum Heights</a></li>
    <li><a href="./Rukmani_Ashwariyam.php" class="block py-2 hover:text-amber-400">Rukmani Ashwariyam</a></li>
    <li><a href="./Belleza Gardens.php" class="block py-2 hover:text-amber-400">Belleza Gardens</a></li>
    <li><a href="./Grand Horizon.php" class="block py-2 hover:text-amber-400">Grand Horizon</a></li>
    <li><a href="./Rukmani Imperial Towers.php" class="block py-2 hover:text-amber-400">Rukmani Imperial Towers</a></li>
    <li><a href="./project6.php" class="block py-2 hover:text-amber-400">Project 6</a></li>
    <li><a href="./project7.php" class="block py-2 hover:text-amber-400">Project 7</a></li>
    <li><a href="./project8.php" class="block py-2 hover:text-amber-400">Project 8</a></li>

  </ul>

</li>
<li class="relative group">

  <!-- Main Menu -->
  <a href="./Our_projects.php"
     class="flex items-center gap-1 hover:text-amber-400 transition">

    Residential Properties

    <!-- Arrow -->
    <span class="text-xs transition-transform duration-300 group-hover:rotate-90">
      ▼
    </span>

  </a>

  <!-- Dropdown -->
  <ul class="dropdown-scroll overflow-hidden max-h-0 opacity-0
             group-hover:max-h-48 group-hover:opacity-100
             transition-all duration-500 ease-in-out
             overflow-y-auto">

    <li><a href="./1 BHK.php" class="block py-2 hover:text-amber-400">1 BHK</a></li>
    <li><a href="./2 BHK.php" class="block py-2 hover:text-amber-400">2 BHK</a></li>
    <li><a href="./3 BHK.php" class="block py-2 hover:text-amber-400">3 BHK</a></li>
    <li><a href="./Penthouse.php" class="block py-2 hover:text-amber-400">Penthouse</a></li>
  </ul>

</li>
<li class="relative group">

  <!-- Main Menu -->
  <a href="./Our_projects.php"
     class="flex items-center gap-1 hover:text-amber-400 transition">

    Commercial Properties

    <!-- Arrow -->
    <span class="text-xs transition-transform duration-300 group-hover:rotate-90">
      ▼
    </span>

  </a>

  <!-- Dropdown -->
  <ul class="dropdown-scroll overflow-hidden max-h-0 opacity-0
             group-hover:max-h-48 group-hover:opacity-100
             transition-all duration-500 ease-in-out
             overflow-y-auto">

    <li><a href="./Showrooms.php" class="block py-2 hover:text-amber-400">Showrooms</a></li>
    <li><a href="./Office.php" class="block py-2 hover:text-amber-400">Corporate Office</a></li>
    <li><a href="./Retailshops.php" class="block py-2 hover:text-amber-400">Retail Shops</a></li>
  </ul>

</li>
<li class="transition">
  <a href="./logout.php" class="hover:text-amber-400 cursor-pointer">Log Out</a>
</li>
<li class="transition">
  <a href="./SignUp.php" class="hover:text-amber-400 cursor-pointer">Sign Up</a>
</li>
<li class="transition">
  <a href="./inquiry.php" class="hover:text-amber-400 cursor-pointer">Inquiry</a>
</li>
<li class="transition">
  <a href="contact.php" class="hover:text-amber-400 cursor-pointer">Contact</a>
</li>
<li class="transition">
  <a href="./manage_users.php" class="hover:text-amber-400 cursor-pointer">Manage Users</a>
</li>
<li class="transition">
  <a href="favorites.php" class="hover:text-amber-400 cursor-pointer">Favorites</a>
</li>



</ul>

</div>
</div>

<script>

function openSidebar(){
document.getElementById("sidebar").style.right = "0";
document.getElementById("overlay").classList.remove("hidden");
}

function closeSidebar(){
document.getElementById("sidebar").style.right = "-320px";
document.getElementById("overlay").classList.add("hidden");
}

</script>
<script src="JS-folder/Profile.js"></script>
<script src="JS-folder/Search.js"></script>
</body>
</html>