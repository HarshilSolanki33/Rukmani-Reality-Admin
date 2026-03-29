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

<!-- Aurum Heights bg remove section starts  -->
<?php
include "db.php";

$query = "SELECT * FROM \"Guest_User_DB\".aurum_bgremove ORDER BY id ASC";
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between mb-6">
<h2 class="text-3xl font-bold text-yellow-800">Background Image Section</h2>

<button onclick="openAddModal()" 
class="px-6 py-2 bg-yellow-600 text-white rounded-lg">
+ Add Content
</button>
</div>

<table class="w-full text-sm bg-white shadow rounded-xl">

<thead class="bg-yellow-700 text-white">
<tr>
<th>ID</th>
<th>Title</th>
<th>Image</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while ($row = pg_fetch_assoc($result)): ?>
<tr class="border-b">

<td><?= $row['id']; ?></td>
<td><?= htmlspecialchars($row['title']); ?></td>

<td>
<img src="../Guest Side/Gallery/<?= $row['image']; ?>" class="w-24">
</td>

<td class="flex gap-2">

<button onclick='openEditModal(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)' 
class="bg-blue-500 text-white px-3 py-1 rounded">
Edit
</button>

<button onclick="deleteData(<?= $row['id']; ?>)"
class="bg-red-500 text-white px-3 py-1 rounded">
Delete
</button>

</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>
<!-- Aurum Heights bg remove section ends   -->



<!-- Perspective section starts  -->
<?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB"."aurum_perspective" ORDER BY id ASC';
$perspectives = pg_query($conn, $query);

if (!$perspectives) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-3xl font-bold text-yellow-800">
Perspective Admin
</h2>

<a href="aurum_perspective_form.php"
class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
+ Add Perspective
</a>

</div>

<div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-yellow-700 text-white">

<tr>
<th class="px-4 py-3 text-left">ID</th>
<th class="px-4 py-3 text-left">Image</th>
<th class="px-4 py-3 text-left">Label</th>
<th class="px-4 py-3 text-center">Actions</th>
</tr>

</thead>

<tbody class="divide-y divide-yellow-100">

<?php while ($row = pg_fetch_assoc($perspectives)) { ?>

<tr class="hover:bg-yellow-50">

<td class="px-4 py-3 font-mono">
#<?= $row['id']; ?>
</td>

<td class="px-4 py-3">
<img src="../Guest side/Gallery/<?= $row['image'] ?? ''; ?>" width="80" alt="image">
</td>

<td class="px-4 py-3 font-semibold">
<?= htmlspecialchars($row['label'] ?? ''); ?>
</td>

<td class="px-4 py-3 text-center">

<div class="flex justify-center gap-2">

<a href="aurum_form.php?id=<?= $row['id']; ?>"
class="px-3 py-1 bg-blue-500 text-white rounded">
Edit
</a>

<a href="aurum_action.php?action=delete&id=<?= $row['id']; ?>"
onclick="return confirm('Delete this record?')"
class="px-3 py-1 bg-red-500 text-white rounded">
Delete
</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
<!-- Perspective section ends  -->


<!-- Product topology section starts  -->
 <?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB"."aurum_product_typology" ORDER BY id ASC';
$typology = pg_query($conn, $query);

if (!$typology) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-3xl font-bold text-yellow-800">
Product Typology Admin
</h2>

<a href="aurum_product_typology_form.php"
class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
+ Add Typology
</a>

</div>

<div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-yellow-700 text-white">

<tr>
<th class="px-4 py-3 text-left">ID</th>
<th class="px-4 py-3 text-left">Icon</th>
<th class="px-4 py-3 text-left">Title</th>
<th class="px-4 py-3 text-left">Description</th>
<th class="px-4 py-3 text-center">Actions</th>
</tr>

</thead>

<tbody class="divide-y divide-yellow-100">

<?php while ($row = pg_fetch_assoc($typology)) { ?>

<tr class="hover:bg-yellow-50">

<td class="px-4 py-3 font-mono">
#<?= $row['id']; ?>
</td>

<td class="px-4 py-3">
<img src="../Guest side/Gallery/<?= $row['icon_image'] ?? ''; ?>" width="50">
</td>

<td class="px-4 py-3 font-semibold">
<?= htmlspecialchars($row['title'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['description'] ?? ''); ?>
</td>

<td class="px-4 py-3 text-center">

<div class="flex justify-center gap-2">

<a href="aurum_form.php?id=<?= $row['id']; ?>"
class="px-3 py-1 bg-blue-500 text-white rounded">
Edit
</a>

<a href="aurum_action.php?action=delete&id=<?= $row['id']; ?>"
onclick="return confirm('Delete this record?')"
class="px-3 py-1 bg-red-500 text-white rounded">
Delete
</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
<!-- Product topology section ends   -->

<!-- Signature Residences section starts  -->
 <?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB"."aurum_signature" ORDER BY id ASC';
$units = pg_query($conn, $query);

if (!$units) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-3xl font-bold text-yellow-800">
Signature Residences Admin
</h2>

<a href="aurum_signature_form.php"
class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
+ Add Residence
</a>

</div>

<div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-yellow-700 text-white">

<tr>
<th class="px-4 py-3">ID</th>
<th class="px-4 py-3">Image</th>
<th class="px-4 py-3">Title</th>
<th class="px-4 py-3">Tag</th>
<th class="px-4 py-3">Price</th>
<th class="px-4 py-3">Features</th>
<th class="px-4 py-3 text-center">Actions</th>
</tr>

</thead>

<tbody class="divide-y divide-yellow-100">

<?php while ($row = pg_fetch_assoc($units)) { ?>

<tr class="hover:bg-yellow-50">

<td class="px-4 py-3 font-mono">
#<?= $row['id']; ?>
</td>

<td class="px-4 py-3">
<img src="../Guest side/Gallery/<?= $row['image'] ?? ''; ?>" width="80">
</td>

<td class="px-4 py-3 font-semibold">
<?= htmlspecialchars($row['title'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['tag'] ?? ''); ?>
</td>

<td class="px-4 py-3 font-bold text-green-700">
<?= htmlspecialchars($row['price'] ?? ''); ?>
</td>

<td class="px-4 py-3 text-xs">
<?= htmlspecialchars($row['feature1'] ?? ''); ?><br>
<?= htmlspecialchars($row['feature2'] ?? ''); ?><br>
<?= htmlspecialchars($row['feature3'] ?? ''); ?>
</td>

<td class="px-4 py-3 text-center">

<div class="flex justify-center gap-2">

<a href="aurum_form.php?id=<?= $row['id']; ?>"
class="px-3 py-1 bg-blue-500 text-white rounded">
Edit
</a>

<a href="aurum_action.php?action=delete&id=<?= $row['id']; ?>"
onclick="return confirm('Delete this record?')"
class="px-3 py-1 bg-red-500 text-white rounded">
Delete
</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
<!-- Signature Residences section ends   -->

<!-- Floor section starts  -->
 <?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB"."aurum_floorplan" ORDER BY id ASC';
$plans = pg_query($conn, $query);

if (!$plans) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-3xl font-bold text-yellow-800">
Floor Plan Admin
</h2>

<a href="aurum_floorplan_form.php"
class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
+ Add Floor Plan
</a>

</div>

<div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-yellow-700 text-white">
<tr>
<th class="px-4 py-3">ID</th>
<th class="px-4 py-3">Tab Name</th>
<th class="px-4 py-3">Title</th>
<th class="px-4 py-3">Unit</th>
<th class="px-4 py-3">Suite</th>
<th class="px-4 py-3">Balcony</th>
<th class="px-4 py-3">Total</th>
<th class="px-4 py-3">Image</th>
<th class="px-4 py-3 text-center">Actions</th>
</tr>
</thead>

<tbody class="divide-y divide-yellow-100">

<?php while ($row = pg_fetch_assoc($plans)) { ?>

<tr class="hover:bg-yellow-50">

<td class="px-4 py-3 font-mono">
#<?= $row['id']; ?>
</td>

<td class="px-4 py-3 font-semibold">
<?= htmlspecialchars($row['tab_name'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['title'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['unit'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['suite'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['balcony'] ?? ''); ?>
</td>

<td class="px-4 py-3 font-bold text-green-700">
<?= htmlspecialchars($row['total'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<img src="../Guest side/Gallery/<?= $row['image'] ?? ''; ?>" width="80">
</td>

<td class="px-4 py-3 text-center">

<div class="flex justify-center gap-2">

<a href="aurum_form.php?id=<?= $row['id']; ?>"
class="px-3 py-1 bg-blue-500 text-white rounded">
Edit
</a>

<a href="aurum_action.php?action=delete&id=<?= $row['id']; ?>"
onclick="return confirm('Delete this record?')"
class="px-3 py-1 bg-red-500 text-white rounded">
Delete
</a>

</div>

</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
<!-- Floor section ends  -->


<!-- Aminities section starts  -->
 <?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB"."aurum_amenities" ORDER BY id ASC';
$amenities = pg_query($conn, $query);

if (!$amenities) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-3xl font-bold text-yellow-800">
Amenities Admin
</h2>

<a href="aurum_amenities_form.php"
class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
+ Add Amenity
</a>

</div>

<div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-yellow-700 text-white">

<tr>
<th class="px-4 py-3">ID</th>
<th class="px-4 py-3">Icon</th>
<th class="px-4 py-3">Title</th>
<th class="px-4 py-3">Description</th>
<th class="px-4 py-3 text-center">Actions</th>
</tr>

</thead>

<tbody class="divide-y divide-yellow-100">

<?php while ($row = pg_fetch_assoc($amenities)) { ?>

<tr class="hover:bg-yellow-50">

<td class="px-4 py-3 font-mono">
#<?= $row['id']; ?>
</td>

<td class="px-4 py-3">
<div class="text-xl">
<?= $row['icon_svg'] ?? ''; ?>
</div>
</td>

<td class="px-4 py-3 font-semibold">
<?= htmlspecialchars($row['title'] ?? ''); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['description'] ?? ''); ?>
</td>

<td class="px-4 py-3 text-center">

<div class="flex justify-center gap-2">

<a href="aurum_form.php?id=<?= $row['id']; ?>"
class="px-3 py-1 bg-blue-500 text-white rounded">
Edit
</a>

<a href="aurum_action.php?action=delete&id=<?= $row['id']; ?>"
onclick="return confirm('Delete this record?')"
class="px-3 py-1 bg-red-500 text-white rounded">
Delete
</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
<!-- Aminities section ends  -->


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll(".deleteBtn").forEach(button => {

button.addEventListener("click", function(){

let id = this.dataset.id;
let row = this.closest("tr");

Swal.fire({
title: "Delete Record?",
text: "This will be permanently deleted!",
icon: "warning",
showCancelButton: true,
confirmButtonColor: "#dc2626",
confirmButtonText: "Yes, Delete"
}).then((result)=>{

if(result.isConfirmed){

fetch("aurum_action.php",{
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

<script src="https://cdn.tailwindcss.com"></script>
</body>
</html>