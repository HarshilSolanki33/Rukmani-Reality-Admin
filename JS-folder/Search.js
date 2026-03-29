
const searchInput = document.getElementById("searchInput");
const results = document.getElementById("searchResults");
const items = results.querySelectorAll("a");

searchInput.addEventListener("keyup", function(){

let value = this.value.toLowerCase();
let visible = false;

items.forEach(function(item){

let text = item.textContent.toLowerCase();

if(text.startsWith(value)){
    item.style.display = "block";
    visible = true;
}
else{
    item.style.display = "none";
}

});

if(visible && value !== ""){
results.classList.remove("hidden");
}
else{
results.classList.add("hidden");
}

});
