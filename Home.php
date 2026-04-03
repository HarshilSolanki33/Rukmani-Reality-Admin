<?php
session_start();
if(!isset($_SESSION['admin']) && !isset($_GET['google_login'])) {
    // Jyare Google login verify karo tyare session set karvu padse
    // Hal mate direct check rakhiye
}
?>

<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Side</title>
     <link rel="icon" type="image/png" href="../Agent_Addmin Side/Gallery/Realty_Logo-2.png">
    <link rel="stylesheet" href="./Stylesheet-folder/Home.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <!-- php include 'loader.php'; ?> -->
   <!-- Navbar -->
    <?php include 'Sidebar.php'; ?>
    <!-- Navbar ends  -->


<!-- ===== Premium Admin Header ===== -->
<div class="bg-white border border-yellow-100 rounded-2xl shadow-sm mb-8">

  <div class="max-w-7xl mx-auto px-8 py-8">

    <!-- Top Section -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-6">

      <!-- Left -->
      <div>
        <h1 class="text-3xl font-semibold text-gray-800 tracking-wide">
          Admin Dashboard
        </h1>
        <p class="text-gray-500 mt-1 text-sm">
          Real Estate Management Panel
        </p>
      </div>

      <!-- Date & Time -->
      <div class="flex items-center gap-4 bg-yellow-50 px-5 py-3 rounded-xl border border-yellow-100">
        
        <i class="fa-regular fa-clock text-yellow-600 text-lg"></i>

        <div class="text-right">
          <p id="currentDate" class="text-gray-600 text-sm"></p>
          <p id="currentTime" class="text-yellow-700 text-lg font-semibold"></p>
        </div>

      </div>

    </div>

    <!-- Divider -->
    <div class="mt-6 border-t border-yellow-100"></div>

    <!-- Quote -->
    <div class="mt-6">
      <p class="text-gray-600 text-sm italic">
        Delivering value through quality developments & trusted service.
      </p>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mt-8">

      <!-- Card 1 -->
<a href="Home.php" class="block">
  <div class="bg-white border border-gray-100 rounded-xl p-5 hover:shadow-md transition hover:scale-[1.02]">
    <div class="flex items-center justify-between">
      <h3 class="text-gray-600 text-sm">Slider</h3>
      <i class="fa-solid fa-images text-yellow-600"></i>
    </div>
    <p class="text-lg font-semibold text-gray-800 mt-3">Manage</p>
  </div>
</a>

<!-- Card 2 -->
<a href="Our_Projects.php" class="block">
  <div class="bg-white border border-gray-100 rounded-xl p-5 hover:shadow-md transition hover:scale-[1.02]">
    <div class="flex items-center justify-between">
      <h3 class="text-gray-600 text-sm">Projects</h3>
      <i class="fa-solid fa-building text-yellow-600"></i>
    </div>
    <p class="text-lg font-semibold text-gray-800 mt-3">Manage</p>
  </div>
</a>

<!-- Card 3 -->
<a href="brochure.php" class="block">
  <div class="bg-white border border-gray-100 rounded-xl p-5 hover:shadow-md transition hover:scale-[1.02]">
    <div class="flex items-center justify-between">
      <h3 class="text-gray-600 text-sm">Brochure</h3>
      <i class="fa-solid fa-file-lines text-yellow-600"></i>
    </div>
    <p class="text-lg font-semibold text-gray-800 mt-3">Manage</p>
  </div>
</a>

<!-- Card 4 -->
<a href="media.php" class="block">
  <div class="bg-white border border-gray-100 rounded-xl p-5 hover:shadow-md transition hover:scale-[1.02]">
    <div class="flex items-center justify-between">
      <h3 class="text-gray-600 text-sm">Media</h3>
      <i class="fa-solid fa-photo-film text-yellow-600"></i>
    </div>
    <p class="text-lg font-semibold text-gray-800 mt-3">Manage</p>
  </div>
</a>
    </div>

  </div>

</div>



<!-- Indexpage slider starts    -->

<?php
include 'db.php';

$query = 'SELECT * FROM "Guest_User_DB".indexpage_slider ORDER BY id DESC';
$result = pg_query($conn, $query);
if (!$result) die("Query failed: " . pg_last_error($conn));
?>

<div class="max-w-7xl mx-auto p-8">

  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">Slider Management</h2>
    <a onclick="openAddModal()"
   class="px-6 py-2 bg-yellow-600 text-white rounded-lg font-semibold cursor-pointer">
   + Add Slide
</a>
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">
    <table class="w-full text-sm">
      
      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Image</th>
          <th class="px-4 py-3 text-left">Position</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>

     <tbody class="divide-y divide-yellow-100">

<?php while ($row = pg_fetch_assoc($result)): ?>
<tr class="hover:bg-yellow-50 transition">

  <td class="px-4 py-3 font-mono text-yellow-900">
    #<?= $row['id']; ?>
  </td>

  <td class="px-4 py-3">
    <img src="../Guest Side/<?= htmlspecialchars($row['image_path']); ?>"
         class="w-32 h-20 object-cover rounded-lg border border-yellow-200">
  </td>

  <td class="px-4 py-3 text-yellow-800 font-semibold">
    <?= $row['position']; ?>
  </td>

  <td class="px-4 py-3 text-center">
    <div class="flex justify-center gap-2">

      <!-- EDIT -->
      <button onclick='openEditModal(<?= json_encode($row); ?>)'
        class="px-3 py-1 text-xs bg-blue-500 text-white rounded">
        Edit
      </button>

      <!-- DELETE -->
      <button 
        class="deleteBtn px-3 py-1 text-xs bg-red-600 text-white rounded"
        data-id="<?= $row['id']; ?>">
        Delete
      </button>

    </div>
  </td>

</tr>
<?php endwhile; ?>

</tbody>
    </table>
  </div>



  <div id="sliderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

  <div class="bg-white w-full max-w-xl p-6 rounded-xl relative">

    <button onclick="closeModal()" 
      class="absolute top-3 right-3 text-gray-500">✖</button>

    <h2 class="text-xl font-bold text-yellow-800 mb-4">Add / Edit Slide</h2>

    <form id="sliderForm" action="slider_action.php" method="POST" enctype="multipart/form-data">

      <input type="hidden" name="id" id="slider_id">

      <!-- Position -->
      <input type="number" name="position" id="position"
        placeholder="Position"
        class="w-full border p-2 mb-3 rounded">

      <!-- Image -->
      <input type="file" name="image" id="image"
        class="w-full border p-2 mb-3 rounded">

      <!-- Preview -->
      <img id="previewImage" class="w-40 h-24 hidden rounded mb-3">

      <button type="submit" name="save"
        class="w-full bg-yellow-600 text-white py-2 rounded">
        Save Slide
      </button>

    </form>

  </div>
</div>


  <!-- Empty State -->
  <?php if (pg_num_rows($result) === 0): ?>
  <div class="text-center py-20 px-8">
    <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-yellow-200 to-yellow-300 rounded-3xl flex items-center justify-center shadow-xl">
      🖼️
    </div>
    <h3 class="text-2xl font-black text-yellow-900 mb-4">No Slides Yet</h3>
    <p class="text-yellow-700 mb-8 max-w-md mx-auto">
      Start by adding your first slider image.
    </p>
    <a href="slider_form.php"
       class="inline-block px-12 py-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white font-bold text-xl rounded-2xl shadow-2xl hover:scale-105 transition-all duration-300">
      ➕ Add Slide
    </a>
  </div>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll(".deleteBtn").forEach(button => {

button.addEventListener("click", function(){

let id = this.dataset.id;
let row = this.closest("tr");

Swal.fire({
title: "Delete Slide?",
icon: "warning",
showCancelButton: true,
confirmButtonColor: "#dc2626"
}).then((result)=>{

if(result.isConfirmed){

fetch("slider_action.php",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:"delete_id="+id
})
.then(res=>res.text())
.then(data=>{

if(data=="success"){
row.remove();
Swal.fire("Deleted!", "", "success");
}else{
Swal.fire("Error!", "", "error");
}

});

}

});

});

});
</script>
<script>
// Open Add
function openAddModal() {
  document.getElementById("sliderForm").reset();
  document.getElementById("slider_id").value = "";
  document.getElementById("previewImage").classList.add("hidden");

  document.getElementById("sliderModal").classList.remove("hidden");
  document.getElementById("sliderModal").classList.add("flex");
}

// Open Edit
function openEditModal(data) {
  document.getElementById("slider_id").value = data.id;
  document.getElementById("position").value = data.position;

  let preview = document.getElementById("previewImage");
  preview.src = "../Guest Side/" + data.image_path;
  preview.classList.remove("hidden");

  document.getElementById("sliderModal").classList.remove("hidden");
  document.getElementById("sliderModal").classList.add("flex");
}

// Close Modal
function closeModal() {
  document.getElementById("sliderModal").classList.add("hidden");
}

// Image Preview
document.getElementById("image").addEventListener("change", function(e){
  let file = e.target.files[0];
  if(file){
    let reader = new FileReader();
    reader.onload = function(e){
      let preview = document.getElementById("previewImage");
      preview.src = e.target.result;
      preview.classList.remove("hidden");
    }
    reader.readAsDataURL(file);
  }
});
</script>
<!-- indexpage slider ends     -->

<!-- Ongoing Project Section Starts  -->
<?php
include "db.php";

$query = "SELECT * FROM \"Guest_User_DB\".indexpage_projects ORDER BY id ASC";
$result = pg_query($conn, $query);

if (!$result) {
    die("Query failed: " . pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">Projects Management</h2>
    <a href="#" onclick="openModal(); return false;"
       class="px-6 py-2 bg-yellow-600 text-white rounded-lg font-semibold hover:bg-yellow-700 transition">
      + Add Project
    </a>
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

    <table class="w-full text-sm">

      <!-- Table Head -->
      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Image</th>
          <th class="px-4 py-3 text-left">Project</th>
          <th class="px-4 py-3 text-left">Type</th>
          <th class="px-4 py-3 text-left">Location</th>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-yellow-100">

        <?php while ($row = pg_fetch_assoc($result)) { ?>

        <tr class="hover:bg-yellow-50 transition">

          <!-- ID -->
          <td class="px-4 py-3 font-mono text-yellow-900">
            #<?php echo $row['id']; ?>
          </td>

          <!-- Image -->
          <td class="px-4 py-3">
            <img src="../Guest side/<?php echo htmlspecialchars($row['image_path']); ?>"
                 class="w-32 h-20 object-cover rounded-lg border border-yellow-200">
          </td>

          <!-- Project Name -->
          <td class="px-4 py-3 font-semibold text-yellow-900">
            <?php echo htmlspecialchars($row['project_name']); ?>
          </td>

          <!-- Type -->
          <td class="px-4 py-3 text-yellow-800">
            <?php echo htmlspecialchars($row['project_type']); ?>
          </td>

          <!-- Location -->
          <td class="px-4 py-3 text-yellow-800">
            <?php echo htmlspecialchars($row['location']); ?>
          </td>

          <!-- Status -->
          <td class="px-4 py-3">
            <?php if ($row['is_completed'] === 't') { ?>
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                ● Completed
              </span>
            <?php } else { ?>
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                ● Ongoing
              </span>
            <?php } ?>
          </td>

          <!-- Actions -->
          <td class="px-4 py-3 text-center">
  <div class="flex justify-center gap-2">

    <!-- EDIT -->
    <button onclick='openEditModal(<?= json_encode($row); ?>)'
      class="px-3 py-1 text-xs bg-blue-500 text-white rounded">
      Edit
    </button>

    <!-- DELETE -->
    <button 
      class="deleteBtn px-3 py-1 text-xs bg-red-600 text-white rounded"
      data-id="<?= $row['id']; ?>">
      Delete
    </button>

  </div>
</td>

        </tr>

        <?php } ?>

      </tbody>

    </table>

  </div>



  <div id="projectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

  <div class="bg-white w-full max-w-2xl p-6 rounded-xl relative">

    <button onclick="closeModal()" class="absolute top-3 right-3">✖</button>

    <h2 class="text-xl font-bold text-yellow-800 mb-4">Add / Edit Project</h2>

    <form id="projectForm" action="ongoingproject_action.php" method="POST" enctype="multipart/form-data">

      <input type="hidden" name="id" id="project_id">

      <input type="text" name="project_name" id="project_name" placeholder="Project Name"
        class="w-full border p-2 mb-2 rounded">

      <input type="text" name="project_type" id="project_type" placeholder="Project Type"
        class="w-full border p-2 mb-2 rounded">

      <input type="text" name="location" id="location" placeholder="Location"
        class="w-full border p-2 mb-2 rounded">

      <!-- Image -->
      <input type="file" name="image" id="image"
        class="w-full border p-2 mb-2 rounded">

      <!-- Preview -->
      <img id="previewImage" class="w-40 h-24 hidden rounded mb-2">

      <!-- Status -->
      <select name="is_completed" id="is_completed"
        class="w-full border p-2 mb-3 rounded">
        <option value="f">Ongoing</option>
        <option value="t">Completed</option>
      </select>

      <button type="submit" name="save"
        class="w-full bg-yellow-600 text-white py-2 rounded">
        Save Project
      </button>

    </form>

  </div>
</div>

  <!-- Empty State -->
  <?php if (pg_num_rows($result) === 0): ?>
  <div class="text-center py-20 px-8">
    <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-yellow-200 to-yellow-300 rounded-3xl flex items-center justify-center shadow-xl">
      🏗️
    </div>
    <h3 class="text-2xl font-black text-yellow-900 mb-4">No Projects Yet</h3>
    <p class="text-yellow-700 mb-8 max-w-md mx-auto">
      Start by adding your first project.
    </p>
    <a href="#" onclick="openModal(); return false;"
       class="inline-block px-12 py-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white font-bold text-xl rounded-2xl shadow-2xl hover:scale-105 transition-all duration-300">
      ➕ Add Project
    </a>
  </div>
  <?php endif; ?>

</div>
<script>
// Add
function openAddModal() {
  document.getElementById("projectForm").reset();
  document.getElementById("project_id").value = "";
  document.getElementById("previewImage").classList.add("hidden");

  document.getElementById("projectModal").classList.remove("hidden");
  document.getElementById("projectModal").classList.add("flex");
}

// Edit
function openEditModal(data) {
  document.getElementById("project_id").value = data.id;
  document.getElementById("project_name").value = data.project_name;
  document.getElementById("project_type").value = data.project_type;
  document.getElementById("location").value = data.location;
  document.getElementById("is_completed").value = data.is_completed;

  let preview = document.getElementById("previewImage");
  preview.src = "../Guest side/" + data.image_path;
  preview.classList.remove("hidden");

  document.getElementById("projectModal").classList.remove("hidden");
  document.getElementById("projectModal").classList.add("flex");
}

// Close
function closeModal() {
  document.getElementById("projectModal").classList.add("hidden");
}

// Preview
document.getElementById("image").addEventListener("change", function(e){
  let file = e.target.files[0];
  if(file){
    let reader = new FileReader();
    reader.onload = function(e){
      let preview = document.getElementById("previewImage");
      preview.src = e.target.result;
      preview.classList.remove("hidden");
    }
    reader.readAsDataURL(file);
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll(".deleteBtn").forEach(btn => {

btn.addEventListener("click", function(){

let id = this.dataset.id;
let row = this.closest("tr");

Swal.fire({
title: "Delete Project?",
icon: "warning",
showCancelButton: true
}).then((result)=>{

if(result.isConfirmed){

fetch("ongoingproject_action.php",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:"delete_id="+id
})
.then(res=>res.text())
.then(data=>{

if(data=="success"){
row.remove();
Swal.fire("Deleted!", "", "success");
}else{
Swal.fire("Error!", "", "error");
}

});

}

});

});

});
</script>
<!-- Ongoing Project Section Ends   -->



<!-- Brochure management section starts    -->
<?php
include "db.php";

// Fetch brochure data
$query = 'SELECT * FROM "Guest_User_DB".brochure_indexpage ORDER BY id ASC';
$result = pg_query($conn, $query);
if (!$result) die("Query failed: " . pg_last_error($conn));
?>

<div class="max-w-7xl mx-auto p-8">
  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">Brochure Management</h2>
    <a onclick="openBrochureModal()" 
class="px-6 py-2 bg-yellow-600 text-white rounded-lg cursor-pointer">
+ Add Brochure
</a>
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Project Name</th>
          <th class="px-4 py-3 text-left">Project Type</th>
          <th class="px-4 py-3 text-left">Location</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-yellow-100">
        <?php while ($row = pg_fetch_assoc($result)) { ?>
        <tr class="hover:bg-yellow-50 transition cursor-pointer">
          <td class="px-4 py-3 font-mono text-yellow-900">#<?php echo $row['id']; ?></td>
          <td class="px-4 py-3 font-semibold text-yellow-900"><?php echo htmlspecialchars($row['project_name']); ?></td>
          <td class="px-4 py-3 text-yellow-800"><?php echo htmlspecialchars($row['project_type']); ?></td>
          <td class="px-4 py-3 text-yellow-800"><?php echo htmlspecialchars($row['project_location']); ?></td>
          <td class="px-4 py-3 text-center">
            <div class="flex justify-center gap-2">
              <a onclick='openEditBrochure(<?= json_encode($row); ?>)' 
class="px-3 py-1 text-xs bg-blue-500 text-white rounded cursor-pointer">
Edit
</a>
              <button class="deleteBrochure px-3 py-1 text-xs bg-red-500 text-white rounded"
data-id="<?= $row['id']; ?>">
Delete
</button>
            </div>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <!-- Brochure Modal -->
<div id="brochureModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

  <div class="bg-white w-full max-w-xl p-6 rounded-xl shadow-xl relative">

    <button onclick="closeBrochureModal()" 
      class="absolute top-3 right-3 text-xl">✖</button>

    <h2 class="text-2xl font-bold text-yellow-800 mb-4">Add / Edit Brochure</h2>

    <form method="POST" action="brochure_action.php" class="space-y-4">

      <input type="hidden" name="id" id="b_id">

      <input type="text" name="project_name" id="b_name"
        placeholder="Project Name"
        class="w-full border p-2 rounded">

      <input type="text" name="project_type" id="b_type"
        placeholder="Project Type"
        class="w-full border p-2 rounded">

      <input type="text" name="project_location" id="b_location"
        placeholder="Location"
        class="w-full border p-2 rounded">

      <button type="submit" name="save"
        class="w-full bg-yellow-600 text-white py-2 rounded">
        Save
      </button>

    </form>
  </div>
</div>

  <?php if (pg_num_rows($result) === 0): ?>
  <div class="text-center py-20 px-8">
    <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-yellow-200 to-yellow-300 rounded-3xl flex items-center justify-center shadow-xl">
      📋
    </div>
    <h3 class="text-2xl font-black text-yellow-900 mb-4">No Brochures Yet</h3>
    <p class="text-yellow-700 mb-8 max-w-md mx-auto">Start by adding a new project brochure.</p>
    <a href="brochure_form.php" class="inline-block px-12 py-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white font-bold text-xl rounded-2xl shadow-2xl hover:shadow-amber-400/50 hover:scale-105 transition-all duration-300">
      ➕ Add Brochure
    </a>
  </div>
  <?php endif; ?>
</div>
<script>
// Open Add
function openBrochureModal() {
    document.getElementById("b_id").value = "";
    document.getElementById("b_name").value = "";
    document.getElementById("b_type").value = "";
    document.getElementById("b_location").value = "";

    document.getElementById("brochureModal").classList.remove("hidden");
    document.getElementById("brochureModal").classList.add("flex");
}

// Open Edit
function openEditBrochure(data) {
    document.getElementById("b_id").value = data.id;
    document.getElementById("b_name").value = data.project_name;
    document.getElementById("b_type").value = data.project_type;
    document.getElementById("b_location").value = data.project_location;

    document.getElementById("brochureModal").classList.remove("hidden");
    document.getElementById("brochureModal").classList.add("flex");
}

// Close
function closeBrochureModal() {
    document.getElementById("brochureModal").classList.add("hidden");
}
</script>
<!-- // DELETE -->
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("click", function(e){

    if(e.target.classList.contains("deleteBrochure")){

        let btn = e.target;
        let id = btn.dataset.id;
        let row = btn.closest("tr");

        Swal.fire({
            title: "Delete Brochure?",
            text: "This will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc2626",
            confirmButtonText: "Yes, Delete"
        }).then((result)=>{

            if(result.isConfirmed){

                fetch("brochure_action.php",{
                    method:"POST",
                    headers:{
                        "Content-Type":"application/x-www-form-urlencoded"
                    },
                    body:"delete_id="+id
                })
                .then(res=>res.text())
                .then(data=>{

                    if(data.trim() == "success"){

                        Swal.fire({
                            icon:"success",
                            title:"Deleted!",
                            timer:1500,
                            showConfirmButton:false
                        });

                        row.remove();

                    }else{
                        Swal.fire("Error!", data, "error");
                    }

                })
                .catch(err=>{
                    Swal.fire("Error!", err.message, "error");
                });

            }

        });

    }

});
</script>
<!-- Brochure management section ends     -->



<!-- Timeless section starts   -->
<?php
include "db.php";

// Fetch all Timeless showcase images without position column
$query = 'SELECT * FROM "Guest_User_DB".Timeless_indexpage ORDER BY id ASC';
$result = pg_query($conn, $query);
if (!$result) die("Query failed: " . pg_last_error($conn));
?>

<div class="max-w-7xl mx-auto p-8">
  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">Timeless Showcase</h2>
    <a onclick="openTimelessModal()" 
class="px-6 py-2 bg-yellow-600 text-white rounded-lg cursor-pointer">
+ Add Image
</a>
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Image</th>
          <th class="px-4 py-3 text-left">Alt Text</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-yellow-100">
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr class="hover:bg-yellow-50 transition cursor-pointer">
          <td class="px-4 py-3 font-mono text-yellow-900">#<?= $row['id']; ?></td>
          <td class="px-4 py-3">
           <img src="../Guest Side/<?= htmlspecialchars($row['image_path']); ?>" 
class="w-32 h-20 object-cover rounded-lg border border-yellow-200">
          </td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['image_alt']); ?></td>
          <td class="px-4 py-3 text-center">
            <div class="flex justify-center gap-2">
             <a onclick='openEditTimeless(<?= json_encode($row); ?>)' 
class="px-3 py-1 text-xs bg-blue-500 text-white rounded cursor-pointer">
Edit
</a>
             <button 
class="deleteTimeless px-3 py-1 text-xs bg-red-500 text-white rounded"
data-id="<?= $row['id']; ?>">
Delete
</button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>


  <div id="timelessModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

  <div class="bg-white w-full max-w-xl p-6 rounded-xl shadow-xl relative">

    <button onclick="closeTimelessModal()" class="absolute top-3 right-3 text-xl">✖</button>

    <h2 class="text-2xl font-bold text-yellow-800 mb-4">Add / Edit Image</h2>

    <form id="timelessForm" action="timeless_action.php" method="POST" enctype="multipart/form-data">

      <input type="hidden" name="id" id="t_id">

      <input type="text" name="image_alt" id="t_alt"
        placeholder="Alt Text"
        class="w-full border p-2 rounded mb-3">

      <input type="file" name="image" id="t_image"
        class="w-full border p-2 rounded mb-3">

      <img id="t_preview" class="w-40 hidden rounded border mb-3">

      <button type="submit" name="save"
        class="w-full bg-yellow-600 text-white py-2 rounded">
        Save
      </button>

    </form>
  </div>
</div>
  <!-- Empty State -->
  <?php if (pg_num_rows($result) === 0): ?>
  <div class="text-center py-20 px-8">
    <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-yellow-200 to-yellow-300 rounded-3xl flex items-center justify-center shadow-xl">
      🖼️
    </div>
    <h3 class="text-2xl font-black text-yellow-900 mb-4">No Showcase Images Yet</h3>
    <p class="text-yellow-700 mb-8 max-w-md mx-auto">Start by adding your first Timeless showcase image.</p>
    <a href="timeless_form.php" 
       class="inline-block px-12 py-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white font-bold text-xl rounded-2xl shadow-2xl hover:shadow-amber-400/50 hover:scale-105 transition-all duration-300">
       ➕ Add Image
    </a>
  </div>
  <?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Preview
document.getElementById("t_image").addEventListener("change", function(e){
    let file = e.target.files[0];
    if(file){
        let reader = new FileReader();
        reader.onload = function(e){
            let img = document.getElementById("t_preview");
            img.src = e.target.result;
            img.classList.remove("hidden");
        }
        reader.readAsDataURL(file);
    }
});

// Open Add
function openTimelessModal(){
    document.getElementById("timelessForm").reset();
    document.getElementById("t_id").value = "";
    document.getElementById("t_preview").classList.add("hidden");

    document.getElementById("timelessModal").classList.remove("hidden");
    document.getElementById("timelessModal").classList.add("flex");
}

// Open Edit
function openEditTimeless(data){
    document.getElementById("t_id").value = data.id;
    document.getElementById("t_alt").value = data.image_alt;

    let img = document.getElementById("t_preview");
    img.src = "../Guest Side/" + data.image_path;
    img.classList.remove("hidden");

    document.getElementById("timelessModal").classList.remove("hidden");
    document.getElementById("timelessModal").classList.add("flex");
}

// Close
function closeTimelessModal(){
    document.getElementById("timelessModal").classList.add("hidden");
}

// DELETE
document.addEventListener("click", function(e){

    if(e.target.classList.contains("deleteTimeless")){

        let id = e.target.dataset.id;
        let row = e.target.closest("tr");

        Swal.fire({
            title: "Delete Image?",
            icon: "warning",
            showCancelButton: true
        }).then((result)=>{

            if(result.isConfirmed){

                fetch("timeless_action.php",{
                    method:"POST",
                    headers:{
                        "Content-Type":"application/x-www-form-urlencoded"
                    },
                    body:"delete_id="+id
                })
                .then(res=>res.text())
                .then(data=>{

                    if(data.trim() == "success"){
                        row.remove();
                        Swal.fire("Deleted!", "", "success");
                    }else{
                        Swal.fire("Error!", data, "error");
                    }

                });

            }

        });

    }

});
</script>


<!-- timeline section starts  -->
 <?php
include "db.php";

// Fetch all timeline steps
$query = 'SELECT * FROM "Guest_User_DB".Timeline_indexpage ORDER BY step_number ASC';
$result = pg_query($conn, $query);
if (!$result) die("Query failed: " . pg_last_error($conn));
?>

<div class="max-w-7xl mx-auto p-8">
  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">Signature Process</h2>
    <a onclick="openTimelineModal()" 
class="px-6 py-2 bg-yellow-600 text-white rounded-lg cursor-pointer">
+ Add Step
</a>
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3 text-left">Step #</th>
          <th class="px-4 py-3 text-left">Title</th>
          <th class="px-4 py-3 text-left">Description</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-yellow-100">
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr class="hover:bg-yellow-50 transition cursor-pointer">
          <td class="px-4 py-3 font-mono text-yellow-900"><?= $row['step_number']; ?></td>
          <td class="px-4 py-3 font-semibold"><?= htmlspecialchars($row['title']); ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['description']); ?></td>
          <td class="px-4 py-3 text-center">
            <div class="flex justify-center gap-2">
              <a onclick='openEditTimeline(<?= json_encode($row); ?>)' 
class="px-3 py-1 text-xs bg-blue-500 text-white rounded cursor-pointer">
Edit
</a>
              <button 
class="deleteTimeline px-3 py-1 text-xs bg-red-500 text-white rounded"
data-id="<?= $row['id']; ?>">
Delete
</button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>


  <div id="timelineModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

  <div class="bg-white w-full max-w-xl p-6 rounded-xl shadow-xl relative">

    <button onclick="closeTimelineModal()" class="absolute top-3 right-3 text-xl">✖</button>

    <h2 class="text-2xl font-bold text-yellow-800 mb-4">Add / Edit Step</h2>

    <form id="timelineForm" action="timeline_action.php" method="POST" class="space-y-4">

      <input type="hidden" name="id" id="tl_id">

      <input type="number" name="step_number" id="tl_step"
        placeholder="Step Number"
        class="w-full border p-2 rounded">

      <input type="text" name="title" id="tl_title"
        placeholder="Title"
        class="w-full border p-2 rounded">

      <textarea name="description" id="tl_desc"
        placeholder="Description"
        class="w-full border p-2 rounded"></textarea>

      <button type="submit" name="save"
        class="w-full bg-yellow-600 text-white py-2 rounded">
        Save
      </button>

    </form>
  </div>
</div>
  <!-- Empty State -->
  <?php if (pg_num_rows($result) === 0): ?>
  <div class="text-center py-20 px-8">
    <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-yellow-200 to-yellow-300 rounded-3xl flex items-center justify-center shadow-xl">
      🔄
    </div>
    <h3 class="text-2xl font-black text-yellow-900 mb-4">No Steps Added Yet</h3>
    <p class="text-yellow-700 mb-8 max-w-md mx-auto">Start by adding your first process step.</p>
    <a href="timeline_form.php" 
       class="inline-block px-12 py-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white font-bold text-xl rounded-2xl shadow-2xl hover:shadow-amber-400/50 hover:scale-105 transition-all duration-300">
       ➕ Add Step
    </a>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Open Add
function openTimelineModal(){
    document.getElementById("timelineForm").reset();
    document.getElementById("tl_id").value = "";

    document.getElementById("timelineModal").classList.remove("hidden");
    document.getElementById("timelineModal").classList.add("flex");
}

// Open Edit
function openEditTimeline(data){
    document.getElementById("tl_id").value = data.id;
    document.getElementById("tl_step").value = data.step_number;
    document.getElementById("tl_title").value = data.title;
    document.getElementById("tl_desc").value = data.description;

    document.getElementById("timelineModal").classList.remove("hidden");
    document.getElementById("timelineModal").classList.add("flex");
}

// Close
function closeTimelineModal(){
    document.getElementById("timelineModal").classList.add("hidden");
}

// DELETE (AJAX + SweetAlert)
document.addEventListener("click", function(e){

    if(e.target.classList.contains("deleteTimeline")){

        let id = e.target.dataset.id;
        let row = e.target.closest("tr");

        Swal.fire({
            title: "Delete Step?",
            text: "This step will be permanently removed!",
            icon: "warning",
            showCancelButton: true
        }).then((result)=>{

            if(result.isConfirmed){

                fetch("timeline_action.php",{
                    method:"POST",
                    headers:{
                        "Content-Type":"application/x-www-form-urlencoded"
                    },
                    body:"delete_id="+id
                })
                .then(res=>res.text())
                .then(data=>{

                    if(data.trim() == "success"){
                        row.remove();
                        Swal.fire("Deleted!", "", "success");
                    }else{
                        Swal.fire("Error!", data, "error");
                    }

                });

            }

        });

    }

});
</script>

<!-- timeline section ends  -->




<!-- Residence typologies section starts    -->
<?php
include "db.php";

// Fetch all residence typologies
$query = 'SELECT * FROM "Guest_User_DB".residence_typologies ORDER BY id ASC';
$result = pg_query($conn, $query);
if (!$result) die("Query failed: " . pg_last_error($conn));
?>

<div class="max-w-7xl mx-auto p-8">
  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">Residence Typologies</h2>
    <a onclick="openResidenceModal()" 
class="px-6 py-2 bg-yellow-600 text-white rounded-lg cursor-pointer">
+ Add Typology
</a>
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Image</th>
          <th class="px-4 py-3 text-left">Alt Text</th>
          <th class="px-4 py-3 text-left">Overlay Title</th>
          <th class="px-4 py-3 text-left">Overlay Description</th>
          <th class="px-4 py-3 text-left">Unit Type</th>
          <th class="px-4 py-3 text-left">Unit Features</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-yellow-100">
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr class="hover:bg-yellow-50 transition cursor-pointer">
          <td class="px-4 py-3 font-mono text-yellow-900">#<?= $row['id']; ?></td>
          <td class="px-4 py-3">
            <img src="../Guest Side/<?= htmlspecialchars($row['image_path']); ?>" 
class="w-32 h-20 object-cover rounded-lg border border-yellow-200">
          </td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['image_alt']); ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['overlay_title']); ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['overlay_desc']); ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['unit_type']); ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['unit_features']); ?></td>
          <td class="px-4 py-3 text-center">
            <div class="flex justify-center gap-2">
              <a onclick='openEditResidence(<?= json_encode($row); ?>)' 
class="px-3 py-1 text-xs bg-blue-500 text-white rounded cursor-pointer">
Edit
</a>

<button class="deleteResidence px-3 py-1 text-xs bg-red-500 text-white rounded"
data-id="<?= $row['id']; ?>">
Delete
</button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <div id="residenceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

  <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-xl relative">

    <button onclick="closeResidenceModal()" class="absolute top-3 right-3 text-xl">✖</button>

    <h2 class="text-2xl font-bold text-yellow-800 mb-4">Add / Edit Typology</h2>

    <form method="POST" action="residence_action.php" enctype="multipart/form-data" class="space-y-4">

      <input type="hidden" name="id" id="r_id">

      <input type="text" name="image_alt" id="r_alt" placeholder="Alt Text" class="w-full border p-2 rounded">

      <input type="text" name="overlay_title" id="r_title" placeholder="Overlay Title" class="w-full border p-2 rounded">

      <textarea name="overlay_desc" id="r_desc" placeholder="Overlay Description" class="w-full border p-2 rounded"></textarea>

      <input type="text" name="unit_type" id="r_type" placeholder="Unit Type" class="w-full border p-2 rounded">

      <input type="text" name="unit_features" id="r_features" placeholder="Unit Features" class="w-full border p-2 rounded">

      <input type="file" name="image">

      <button type="submit" name="save" class="w-full bg-yellow-600 text-white py-2 rounded">
        Save
      </button>

    </form>

  </div>
</div>
  <!-- Empty State -->
  <?php if (pg_num_rows($result) === 0): ?>
  <div class="text-center py-20 px-8">
    <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-yellow-200 to-yellow-300 rounded-3xl flex items-center justify-center shadow-xl">
      🏠
    </div>
    <h3 class="text-2xl font-black text-yellow-900 mb-4">No Residence Typologies Yet</h3>
    <p class="text-yellow-700 mb-8 max-w-md mx-auto">Start by adding your first residence typology.</p>
    <a href="residence_form.php" 
       class="inline-block px-12 py-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white font-bold text-xl rounded-2xl shadow-2xl hover:shadow-amber-400/50 hover:scale-105 transition-all duration-300">
       ➕ Add Typology
    </a>
  </div>
  <?php endif; ?>
</div>
<script>
// Open Add
function openResidenceModal(){
    document.getElementById("r_id").value = "";
    document.getElementById("r_alt").value = "";
    document.getElementById("r_title").value = "";
    document.getElementById("r_desc").value = "";
    document.getElementById("r_type").value = "";
    document.getElementById("r_features").value = "";

    document.getElementById("residenceModal").classList.remove("hidden");
    document.getElementById("residenceModal").classList.add("flex");
}

// Open Edit
function openEditResidence(data){
    document.getElementById("r_id").value = data.id;
    document.getElementById("r_alt").value = data.image_alt;
    document.getElementById("r_title").value = data.overlay_title;
    document.getElementById("r_desc").value = data.overlay_desc;
    document.getElementById("r_type").value = data.unit_type;
    document.getElementById("r_features").value = data.unit_features;

    document.getElementById("residenceModal").classList.remove("hidden");
    document.getElementById("residenceModal").classList.add("flex");
}

// Close
function closeResidenceModal(){
    document.getElementById("residenceModal").classList.add("hidden");
}
</script>
<script>
document.querySelectorAll(".deleteResidence").forEach(btn => {

    btn.addEventListener("click", function(){

        let id = this.dataset.id;
        let row = this.closest("tr");

        Swal.fire({
            title: "Delete Typology?",
            icon: "warning",
            showCancelButton: true
        }).then((result)=>{

            if(result.isConfirmed){

                fetch("residence_action.php",{
                    method:"POST",
                    headers:{
                        "Content-Type":"application/x-www-form-urlencoded"
                    },
                    body:"delete_id="+id
                })
                .then(res=>res.text())
                .then(data=>{
                    if(data=="success"){
                        row.remove();
                    }else{
                        Swal.fire("Error!", "Delete failed!", "error");
                    }
                });

            }

        });

    });

});
</script>






<!-- Count down section start  -->
<?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB".Counter_indexpage ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8">

  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">Counters Management</h2>

    <a onclick="openCounterModal()" 
       class="px-6 py-2 bg-yellow-600 text-white rounded-lg cursor-pointer">
       + Add Counter
    </a>
  </div>

  <!-- Table -->
  <div class="bg-white shadow-lg rounded-xl border overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3">ID</th>
          <th class="px-4 py-3">Value</th>
          <th class="px-4 py-3">Label</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
          <td class="px-4 py-3"><?= $row['id']; ?></td>
          <td class="px-4 py-3"><?= $row['count_value']; ?></td>
          <td class="px-4 py-3"><?= $row['label_text']; ?></td>

          <td class="px-4 py-3 text-center">
            <button onclick='editCounter(<?= json_encode($row); ?>)' 
              class="bg-blue-500 text-white px-3 py-1 rounded">
              Edit
            </button>

            <button class="deleteCounter bg-red-500 text-white px-3 py-1 rounded"
              data-id="<?= $row['id']; ?>">
              Delete
            </button>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</div>

<div id="counterModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">

  <div class="bg-white p-6 rounded w-full max-w-md relative">

    <button onclick="closeCounterModal()" class="absolute top-2 right-3">✖</button>

    <h2 class="text-xl font-bold mb-4">Add / Edit Counter</h2>

    <form id="counterForm">
      <input type="hidden" id="c_id">

      <input type="number" id="c_value" placeholder="Count Value"
        class="w-full border p-2 mb-3">

      <input type="text" id="c_label" placeholder="Label Text"
        class="w-full border p-2 mb-3">

      <button type="submit"
        class="w-full bg-yellow-600 text-white py-2 rounded">
        Save
      </button>
    </form>

  </div>
</div>
<script>
function openCounterModal(){
  document.getElementById("counterForm").reset();
  document.getElementById("c_id").value = "";

  document.getElementById("counterModal").classList.remove("hidden");
  document.getElementById("counterModal").classList.add("flex");
}

function closeCounterModal(){
  document.getElementById("counterModal").classList.add("hidden");
}

function editCounter(data){
  document.getElementById("c_id").value = data.id;
  document.getElementById("c_value").value = data.count_value;
  document.getElementById("c_label").value = data.label_text;

  document.getElementById("counterModal").classList.remove("hidden");
  document.getElementById("counterModal").classList.add("flex");
}
</script>
<script>
document.getElementById("counterForm").addEventListener("submit", function(e){
  e.preventDefault();

  let id = document.getElementById("c_id").value;
  let value = document.getElementById("c_value").value;
  let label = document.getElementById("c_label").value;

  fetch("counter_action.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `id=${id}&value=${value}&label=${label}`
  })
  .then(res => res.text())
  .then(data => {
    if(data.trim() == "success"){
      location.reload();
    } else {
      alert(data);
    }
  });
});</script>
<script>
  document.addEventListener("click", function(e){

  if(e.target.classList.contains("deleteCounter")){

    let id = e.target.dataset.id;

    Swal.fire({
      title: "Delete?",
      icon: "warning",
      showCancelButton: true
    }).then((result)=>{

      if(result.isConfirmed){

        fetch("counter_action.php",{
          method:"POST",
          headers:{
            "Content-Type":"application/x-www-form-urlencoded"
          },
          body:"delete_id="+id
        })
        .then(res=>res.text())
        .then(data=>{
          if(data.trim()=="success"){
            location.reload();
          }
        });

      }

    });

  }

});
</script>

<script src="JS-folder/Date.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<script src="JS-folder/Home.js"></script>
</body>
</html>