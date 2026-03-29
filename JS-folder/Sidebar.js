// Sildebar toggle thava mate ni script 
function openSidebar(){
document.getElementById("sidebar").style.right = "0";
document.getElementById("overlay").classList.remove("hidden");
}

function closeSidebar(){
document.getElementById("sidebar").style.right = "-320px";
document.getElementById("overlay").classList.add("hidden");
}



// sidebar mate ni script
function openSidebar(){
document.getElementById("sidebar").style.right = "0px";
document.getElementById("overlay").classList.remove("hidden");
}

function closeSidebar(){
document.getElementById("sidebar").style.right = "-320px";
document.getElementById("overlay").classList.add("hidden");
}



// profile mate nu js 
const employeeArea = document.getElementById("employeeArea");

if(localStorage.getItem("employeeLoggedIn") === "true"){

let name = localStorage.getItem("employeeName");

employeeArea.innerHTML = `

<div style="display:flex;align-items:center;gap:10px">

<img src="https://i.pravatar.cc/40" 
style="width:35px;height:35px;border-radius:50%">

<span>${name}</span>

<button onclick="logout()" class="login-btn">
Employee Logout
</button>

</div>

`;

}

function logout(){

localStorage.removeItem("employeeLoggedIn");
localStorage.removeItem("employeeName");

location.reload();

}