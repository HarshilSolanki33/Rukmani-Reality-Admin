
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiry</title>
    <link rel="stylesheet" href="./Stylesheet-folder/Home.css">
</head>
<body>
  <!-- php include 'loader.php'; ?> -->
   <!-- Navbar -->
    <?php include 'Sidebar.php'; ?>
    <!-- Navbar ends  -->

<?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB".inquiries ORDER BY id DESC';
$result = pg_query($conn,$query);

if(!$result){
die("Query failed: ".pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between items-center mb-6">
<h2 class="text-3xl font-bold text-yellow-800">
Inquiry Admin
</h2>
</div>

<div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-yellow-700 text-white">

<tr>
<th class="px-4 py-3 text-left">ID</th>
<th class="px-4 py-3 text-left">Name</th>
<th class="px-4 py-3 text-left">Email</th>
<th class="px-4 py-3 text-left">Phone</th>
<th class="px-4 py-3 text-left">Date</th>
<th class="px-4 py-3 text-center">Action</th>
</tr>

</thead>

<tbody class="divide-y divide-yellow-100">

<?php while ($row = pg_fetch_assoc($result)): ?>

<tr class="hover:bg-yellow-50 transition">

<td class="px-4 py-3 font-mono text-yellow-900">
#<?= $row['id']; ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['name']); ?>
</td>

<td class="px-4 py-3">
<?= htmlspecialchars($row['email']); ?>
</td>

<td class="px-4 py-3 font-semibold">
<?= htmlspecialchars($row['phone']); ?>
</td>

<td class="px-4 py-3">
<?= $row['created_at']; ?>
</td>

<td class="px-4 py-3 text-center">

<button 
class="completeBtn px-3 py-1 text-xs font-semibold bg-green-600 text-white rounded hover:bg-green-700"
data-id="<?= $row['id']; ?>">
Complete
</button>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>
<script src="JS-folder/Complete_inquiry.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="./complete_inquiry.php">
<script src="https://cdn.tailwindcss.com"></script>
<script src="JS-folder/Home.js"></script>
</body>
</html>