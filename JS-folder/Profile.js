const profileBtn = document.getElementById("profileBtn");
const profileModal = document.getElementById("profileModal");
const closeProfile = document.getElementById("closeProfile");

profileBtn.addEventListener("click", () => {

profileModal.classList.remove("hidden");
profileModal.classList.add("flex");

});

closeProfile.addEventListener("click", () => {

profileModal.classList.add("hidden");
profileModal.classList.remove("flex");

});
