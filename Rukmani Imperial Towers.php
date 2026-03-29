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
    <title>Rukmani Imperial Towers</title>
    <link rel="stylesheet" href="./Stylesheet-folder/Home.css">
</head>
<body>
  <!-- php include 'loader.php'; ?> -->
   <!-- Navbar -->
    <?php include 'Sidebar.php'; ?>
    <!-- Navbar ends  -->

    <!-- Rukmani Imperial Towers bg remove section starts here -->
<?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB".Rukmani_Imperial_Towers_bgremove ORDER BY id ASC';
$result = pg_query($conn, $query);

if (!$result) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

  <div class="flex justify-between items-center mb-6">

    <h2 class="text-3xl font-bold text-yellow-800">
      Rukmani Imperial Towers Admin
    </h2>

    <a href="imperial_towers_form.php"
      class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
      + Add Content
    </a>

  </div>

  <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-x-auto">

    <table class="w-full text-sm">

      <thead class="bg-yellow-700 text-white">
        <tr>
          <th class="px-4 py-3">ID</th>
          <th class="px-4 py-3">Title</th>
          <th class="px-4 py-3">Image</th>
          <th class="px-4 py-3">Brochure</th>
          <th class="px-4 py-3 text-center">Actions</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-yellow-100">

        <?php while ($row = pg_fetch_assoc($result)) { ?>

        <tr class="hover:bg-yellow-50">

          <td class="px-4 py-3 font-mono">
            #<?= $row['id']; ?>
          </td>

          <td class="px-4 py-3 font-semibold">
            <?= htmlspecialchars($row['title'] ?? ''); ?>
          </td>

          <!-- IMAGE -->
          <td class="px-4 py-3">
            <img src="../Guest side/Gallery/<?= $row['image'] ?? ''; ?>" 
                 class="w-20 h-12 object-cover rounded-md border">
          </td>

          <!-- BROCHURE -->
          <td class="px-4 py-3">
            <a href="../Guest side/<?= $row['brochure'] ?? ''; ?>" 
               target="_blank"
               class="text-blue-600 underline">
               View PDF
            </a>
          </td>

          <!-- ACTIONS -->
          <td class="px-4 py-3 text-center">

            <div class="flex justify-center gap-2">

              <a href="imperial_towers_form.php?id=<?= $row['id']; ?>"
                 class="px-3 py-1 bg-blue-500 text-white rounded">
                Edit
              </a>

              <a href="imperial_towers_action.php?action=delete&id=<?= $row['id']; ?>"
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
<!-- Rukmani Imperial Towers bg remove section ends here -->

<!-- Rukmani Imperial Towers Perspective section starts -->
<?php
include "db.php";

$query = 'SELECT * FROM "Guest_User_DB".Rukmani_Imperial_Towers_perspective ORDER BY id ASC';
$perspectives = pg_query($conn, $query);

if (!$perspectives) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8">

<div class="flex justify-between items-center mb-6">

<h2 class="text-3xl font-bold text-yellow-800">
Rukmani Imperial Towers Perspective Admin
</h2>

<a href="imperial_perspective_form.php"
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

<a href="imperial_perspective_form.php?id=<?= $row['id']; ?>"
class="px-3 py-1 bg-blue-500 text-white rounded">
Edit
</a>

<a href="imperial_perspective_action.php?action=delete&id=<?= $row['id']; ?>"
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
<!-- Rukmani Imperial Towers Perspective section ends -->

    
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



<script src="https://cdn.tailwindcss.com"></script>
</body>
</html>