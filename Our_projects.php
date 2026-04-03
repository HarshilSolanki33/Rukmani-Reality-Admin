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
      <title>Our Projects</title>
      <link rel="stylesheet" href="./Stylesheet-folder/Home.css">
  </head>
  <body>
    <!-- php include 'loader.php'; ?> -->
    <!-- Navbar -->
      <?php include 'Sidebar.php'; ?>
      <!-- Navbar ends  -->
  <?php
  include "db.php";

  $year = isset($_GET['year']) ? $_GET['year'] : 2025;

  $table = '"Guest_User_DB".projects_'.$year;

  $query = "SELECT * FROM $table ORDER BY id ASC";
  $result = pg_query($conn, $query);
  if (!$result) die("Query failed: " . pg_last_error($conn));
  ?>

  <div class="max-w-7xl mx-auto p-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-yellow-800">Projects Admin (<?= $year ?>)</h2>

      <div class="flex gap-3">
        <a onclick="openAddModal()" 
class="px-6 py-2 bg-yellow-600 text-white rounded-lg cursor-pointer">
+ Add Project
</a>
      </div>
    </div>

    <!-- Year Filter -->
    <div class="flex gap-2 mb-6 flex-wrap">
      <?php for ($y = 2025; $y >= 2018; $y--): ?>
        <a href="?year=<?= $y ?>" 
          class="px-4 py-2 rounded-lg text-sm font-semibold 
          <?= ($y==$year)?'bg-yellow-700 text-white':'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' ?>">
          <?= $y ?>
        </a>
      <?php endfor; ?>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

      <table class="w-full text-sm">

        <thead class="bg-yellow-700 text-white">
          <tr>
            <th class="px-4 py-3 text-left">ID</th>
            <th class="px-4 py-3 text-left">Image</th>
            <th class="px-4 py-3 text-left">Title</th>
            <th class="px-4 py-3 text-left">Subtitle</th>
            <th class="px-4 py-3 text-left">Explore Link</th>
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
           <img src="../Guest Side/<?= htmlspecialchars($row['image_path'] ?? ''); ?>"  
  class="w-32 h-20 object-cover rounded-lg border border-yellow-200">
            </td>

            <td class="px-4 py-3 font-semibold">
              <?= htmlspecialchars($row['title'] ?? ''); ?>
            </td>

            <td class="px-4 py-3">
              <?= htmlspecialchars($row['subtitle'] ?? ''); ?>
            </td>

            <td class="px-4 py-3 text-blue-600 text-xs">
              <?= htmlspecialchars($row['explore'] ?? ''); ?>
            </td>

            <td class="px-4 py-3 text-center">

              <div class="flex justify-center gap-2">

                <a onclick='openEditModal(<?= json_encode($row); ?>)' 
class="px-3 py-1 text-xs bg-blue-500 text-white rounded cursor-pointer">
Edit
</a>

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


    <!-- Empty State -->
    <?php if (pg_num_rows($result) === 0): ?>

    <div class="text-center py-20 px-8">

      <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-yellow-200 to-yellow-300 rounded-3xl flex items-center justify-center shadow-xl">
        🏗️
      </div>

      <h3 class="text-2xl font-black text-yellow-900 mb-4">
        No Projects Yet
      </h3>

      <p class="text-yellow-700 mb-8 max-w-md mx-auto">
        Start by adding your first project.
      </p>

      <a href="project_form.php?year=<?= $year ?>" 
        class="inline-block px-12 py-4 bg-gradient-to-r from-amber-500 to-yellow-600 text-white font-bold text-xl rounded-2xl shadow-2xl hover:shadow-amber-400/50 hover:scale-105 transition-all duration-300">
        ➕ Add Project
      </a>

    </div>

    <?php endif; ?>



  </div>

  <div id="projectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

<div class="bg-white w-full max-w-2xl p-6 rounded-xl">

<button onclick="closeModal()" class="absolute top-3 right-3">✖</button>

<h2 class="text-xl font-bold mb-4">Add / Edit Project</h2>

<form id="projectForm" action="project_action.php?year=<?= $year ?>" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" id="project_id">

<input type="text" name="title" id="title" placeholder="Title" class="w-full border p-2 mb-2">

<input type="text" name="subtitle" id="subtitle" placeholder="Subtitle" class="w-full border p-2 mb-2">

<input type="text" name="explore" id="explore" placeholder="Explore Link" class="w-full border p-2 mb-2">

<input type="file" name="image" id="image" class="w-full border p-2 mb-2">

<img id="previewImage" class="w-32 hidden">

<button type="submit" name="save" class="w-full bg-yellow-600 text-white py-2">
Save
</button>

</form>
</div>
</div>


<script>
function openAddModal(){
document.getElementById("projectForm").reset();
document.getElementById("project_id").value="";
document.getElementById("projectModal").classList.remove("hidden");
}

function openEditModal(data){
document.getElementById("project_id").value=data.id;
document.getElementById("title").value=data.title;
document.getElementById("subtitle").value=data.subtitle;
document.getElementById("explore").value=data.explore;

let preview=document.getElementById("previewImage");
preview.src="../Guest Side/"+data.image_path;
preview.classList.remove("hidden");

document.getElementById("projectModal").classList.remove("hidden");
}

function closeModal(){
document.getElementById("projectModal").classList.add("hidden");
}

</script>


<script>
document.querySelectorAll(".deleteBtn").forEach(button => {

button.addEventListener("click", function(){

let id = this.dataset.id;
let row = this.closest("tr");

Swal.fire({
title: "Delete Project?",
text: "This project will be permanently removed!",
icon: "warning",
showCancelButton: true,
confirmButtonColor: "#dc2626",
confirmButtonText: "Yes, Delete"
}).then((result)=>{

if(result.isConfirmed){

fetch("project_action.php?year=<?= $year ?>",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:"delete_id="+id
})
.then(res=>res.text())
.then(data=>{

if(data=="success"){

Swal.fire({
icon:"success",
title:"Deleted!",
text:"Project removed successfully.",
timer:1500,
showConfirmButton:false
});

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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  </body>
  </html>