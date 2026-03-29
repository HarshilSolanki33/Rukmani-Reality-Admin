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
</head>
<body>
  <!-- php include 'loader.php'; ?> -->
   <!-- Navbar -->
    <?php include 'Sidebar.php'; ?>
    <!-- Navbar ends  -->

<!-- Property cards starts here  -->
 <?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB".single_properties ORDER BY id ASC';
$result = pg_query($conn, $query);

if (!$result) {
    die("Query failed: " . pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

  <!-- Header -->
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-yellow-800">1 BHK Properties</h2>
    <a onclick="openAddModal()" 
   class="px-6 py-2 bg-yellow-600 text-white rounded-lg cursor-pointer">
   + Add Property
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
          <th class="px-4 py-3 text-left">Title</th>
          <th class="px-4 py-3 text-left">Rent</th>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-yellow-100">
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr class="hover:bg-yellow-50 transition">

          <td class="px-4 py-3 font-mono text-yellow-900">
            #<?= $row['id']; ?>
          </td>

          <td class="px-4 py-3">
            <img src="../Guest Side/<?= htmlspecialchars($row['image']); ?>" 
class="w-32 h-20 object-cover rounded-lg border border-yellow-200">
          </td>

          <td class="px-4 py-3 font-semibold text-yellow-900">
            <?= htmlspecialchars($row['title']); ?>
          </td>

          <td class="px-4 py-3 text-yellow-800">
            <?= htmlspecialchars($row['rent']); ?>
          </td>

          <td class="px-4 py-3">
            <?php if (strtoupper($row['status']) == 'RENTED'): ?>
              <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-600 rounded">
                RENTED
              </span>
            <?php else: ?>
              <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-600 rounded">
                AVAILABLE
              </span>
            <?php endif; ?>
          </td>

          <td class="px-4 py-3 text-center">
            <div class="flex justify-center gap-2">

              <a onclick='openEditModal(<?= json_encode($row); ?>)' 
   class="px-3 py-1 text-xs bg-blue-500 text-white rounded cursor-pointer">
   Edit
</a>

              <button 
class="deleteBtn px-3 py-1 text-xs font-semibold bg-red-600 text-white rounded hover:bg-red-700"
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
      🏠
    </div>
    <h3 class="text-2xl font-black text-yellow-900 mb-4">No Properties Yet</h3>
    <p class="text-yellow-700 mb-8">Start by adding your first property.</p>
    <a href="property_form.php" 
       class="inline-block px-10 py-3 bg-yellow-600 text-white font-bold rounded-xl hover:bg-yellow-700 transition">
       ➕ Add Property
    </a>
  </div>
  <?php endif; ?>

</div>
<!-- Property cards ends here   -->



<!-- Add mate nu form  -->
<div id="propertyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

  <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-xl relative overflow-y-auto max-h-[90vh]">

    <!-- Close -->
    <button onclick="closeModal()" 
      class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-xl">✖</button>

    <h2 class="text-2xl font-bold text-yellow-800 mb-4">Add / Edit Property</h2>

    <form id="propertyForm" action="1BHK_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">

      <input type="hidden" name="id" id="property_id">

      <!-- Title -->
      <input type="text" name="title" id="title" placeholder="Property Title"
        class="w-full border border-yellow-300 rounded-lg p-2">

      <!-- Description -->
      <textarea name="description" id="description" placeholder="Description"
        class="w-full border border-yellow-300 rounded-lg p-2"></textarea>

      <!-- Meta -->
      <input type="text" name="meta" id="meta" placeholder="Meta (e.g. 2BHK | 1200sqft | Parking)"
        class="w-full border border-yellow-300 rounded-lg p-2">

      <!-- Rent -->
      <input type="text" name="rent" id="rent" placeholder="Rent (₹)"
        class="w-full border border-yellow-300 rounded-lg p-2">

      <!-- Image Upload -->
      <div>
        <label class="block mb-1 font-semibold text-yellow-800">Upload Image</label>
        <input type="file" name="image" id="image"
          class="w-full border border-yellow-300 rounded-lg p-2 bg-white">
      </div>

      <!-- Preview -->
      <img id="previewImage" src="" class="w-40 h-28 object-cover rounded hidden border">

      <!-- Status -->
      <select name="status" id="status"
        class="w-full border border-yellow-300 rounded-lg p-2">
        <option value="AVAILABLE">Available</option>
        <option value="RENTED">Rented</option>
      </select>

      <!-- Submit -->
      <button type="submit" name="save"
        class="w-full bg-yellow-600 text-white py-2 rounded-lg hover:bg-yellow-700 transition">
        Save Property
      </button>

    </form>
  </div>
</div>
<!-- Add mate nu form over  -->
 <!-- Add mate ni script  -->
<script>
// Preview image before upload
document.getElementById("image").addEventListener("change", function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById("previewImage");
            preview.src = e.target.result;
            preview.classList.remove("hidden");
        };
        reader.readAsDataURL(file);
    }
});

// Open Add
function openAddModal() {
    document.getElementById("propertyForm").reset();
    document.getElementById("previewImage").classList.add("hidden");
    document.getElementById("property_id").value = "";
    document.getElementById("propertyModal").classList.remove("hidden");
    document.getElementById("propertyModal").classList.add("flex");
}

// Open Edit
function openEditModal(data) {
    document.getElementById("property_id").value = data.id;
    document.getElementById("title").value = data.title;
    document.getElementById("description").value = data.description;
    document.getElementById("meta").value = data.meta;
    document.getElementById("rent").value = data.rent;
    document.getElementById("status").value = data.status;

    // Existing image preview
    let preview = document.getElementById("previewImage");
    preview.src = "../Guest Side/" + data.image;
    preview.classList.remove("hidden");

    document.getElementById("propertyModal").classList.remove("hidden");
    document.getElementById("propertyModal").classList.add("flex");
}

// Close
function closeModal() {
    document.getElementById("propertyModal").classList.add("hidden");
}
</script>
<!-- Add mate ni script over  -->


<!-- Delete Functionality ni script  -->
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll(".deleteBtn").forEach(button => {

button.addEventListener("click", function(){

let propertyId = this.dataset.id;
let row = this.closest("tr");

Swal.fire({
title: "Delete Property?",
text: "This property will be permanently removed!",
icon: "warning",
showCancelButton: true,
confirmButtonColor: "#dc2626",
confirmButtonText: "Yes, Delete"
}).then((result)=>{

if(result.isConfirmed){

fetch("1BHK_action.php",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:"delete_id="+propertyId
})
.then(res=>res.text())
.then(data=>{

if(data=="success"){

Swal.fire({
icon:"success",
title:"Deleted!",
text:"Property removed successfully.",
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
<!-- Delete Functionality ni script over  -->


<script src="https://cdn.tailwindcss.com"></script>

</body>
</html>