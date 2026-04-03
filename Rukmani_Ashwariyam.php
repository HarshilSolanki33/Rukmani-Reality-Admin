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
    <title>Rukmani Ashwariyam</title>
    <link rel="stylesheet" href="./Stylesheet-folder/Home.css">
</head>
<body>
  <!-- php include 'loader.php'; ?> -->
   <!-- Navbar -->
    <?php include 'Sidebar.php'; ?>
    <!-- Navbar ends  -->

<!-- Ashwariyam bg remove section starts here   -->
<?php
include "db.php";
// ટેબલનું નામ: ashwariyam_bgremove
$query = 'SELECT * FROM "Guest_User_DB".ashwariyam_bgremove ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Rukmani Ashwariyam Admin</h2>
        <button onclick="openAshModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
            + Add Content
        </button>
    </div>

    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-yellow-700 text-white">
                <tr>
                    <th class="px-6 py-4 text-left">ID</th>
                    <th class="px-6 py-4 text-left">Title</th>
                    <th class="px-6 py-4 text-left">Image</th>
                    <th class="px-6 py-4 text-left">Brochure</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-6 py-4 font-mono">#<?= $row['id']; ?></td>
                    <td class="px-6 py-4 font-semibold text-yellow-900"><?= htmlspecialchars($row['title']); ?></td>
                    <td class="px-6 py-4">
                        <img src="../Guest side/Gallery/<?= $row['image']; ?>" class="w-24 h-14 object-cover rounded-md border border-yellow-200">
                    </td>
                    <td class="px-6 py-4">
                        <a href="../Guest side/<?= $row['brochure_path']; ?>" target="_blank" class="text-blue-600 font-bold hover:underline">View PDF</a>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openAshEditModal(<?= json_encode($row); ?>)' class="px-4 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deleteAshData(<?= $row['id']; ?>, this)" class="px-4 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="ashModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[90vh]">
        <button onclick="closeAshModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="ashModalTitle">Add / Edit Content</h2>
        
        <form id="ashForm" action="Rukmani_ashwariyam_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="ash_id">
            
            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Title</label>
                <input type="text" name="title" id="ash_title" required class="w-full border border-yellow-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Background Image</label>
                    <input type="file" name="image" id="ash_imageInput" accept="image/*" class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                    <img id="ash_previewImg" class="mt-3 w-full h-32 object-cover rounded hidden border border-yellow-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Brochure PDF</label>
                    <input type="file" name="brochure" accept="application/pdf" class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                    <p id="ash_pdfLabel" class="text-xs text-blue-600 mt-2 hidden">Existing PDF attached</p>
                </div>
            </div>

            <button type="submit" name="save_ashwariyam" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition shadow-lg">
                Save Content
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const ash_modal = document.getElementById('ashModal');
    const ash_form = document.getElementById('ashForm');
    const ash_preview = document.getElementById('ash_previewImg');

    function openAshModal() {
        ash_form.reset();
        document.getElementById('ash_id').value = "";
        document.getElementById('ashModalTitle').innerText = "Add Ashwariyam Content";
        ash_preview.classList.add('hidden');
        document.getElementById('ash_pdfLabel').classList.add('hidden');
        ash_modal.classList.remove('hidden');
        ash_modal.classList.add('flex');
    }

    function openAshEditModal(data) {
        document.getElementById('ash_id').value = data.id;
        document.getElementById('ash_title').value = data.title;
        document.getElementById('ashModalTitle').innerText = "Edit Ashwariyam Content";
        
        // Image Preview
        ash_preview.src = "../Guest side/Gallery/" + data.image;
        ash_preview.classList.remove('hidden');
        
        // PDF Status
        if(data.brochure_path) {
            document.getElementById('ash_pdfLabel').classList.remove('hidden');
        }

        ash_modal.classList.remove('hidden');
        ash_modal.classList.add('flex');
    }

    function closeAshModal() {
        ash_modal.classList.replace('flex', 'hidden');
    }

    // Image Preview logic
    document.getElementById('ash_imageInput').onchange = e => {
        const [file] = e.target.files;
        if (file) {
            ash_preview.src = URL.createObjectURL(file);
            ash_preview.classList.remove('hidden');
        }
    };

    function deleteAshData(id, btn) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This record will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('Rukmani_ashwariyam_action.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'delete_id=' + id
                })
                .then(res => res.text())
                .then(data => {
                    if(data.trim() === "success") {
                        btn.closest('tr').remove();
                        Swal.fire('Deleted!', 'Record removed.', 'success');
                    } else {
                        Swal.fire('Error!', 'Failed to delete.', 'error');
                    }
                });
            }
        });
    }
</script>
<!-- Ashwariyam bg remove section ends here    -->


<!-- Rukmani Perspective section starts  -->
<?php
include "db.php";
// ટેબલનું નામ: ashwariyam_perspective
$query = 'SELECT * FROM "Guest_User_DB".ashwariyam_perspective ORDER BY id ASC';
$result = pg_query($conn, $query);

if (!$result) {
    die(pg_last_error($conn));
}
?>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Ashwariyam Perspective Admin</h2>
        <button onclick="openAshPerspectiveAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition shadow-md">
            + Add Perspective
        </button>
    </div>

    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-yellow-700 text-white">
                <tr>
                    <th class="px-6 py-4 text-left">ID</th>
                    <th class="px-6 py-4 text-left">Image</th>
                    <th class="px-6 py-4 text-left">Label</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-6 py-4 font-mono">#<?= $row['id']; ?></td>
                    <td class="px-6 py-4">
                        <img src="../Guest side/Gallery/<?= htmlspecialchars($row['image'] ?? ''); ?>" 
                             class="w-32 h-20 object-cover rounded-lg border border-yellow-200" alt="perspective">
                    </td>
                    <td class="px-6 py-4 font-semibold text-yellow-900">
                        <?= htmlspecialchars($row['label'] ?? ''); ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openAshPerspectiveEditModal(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8"); ?>)' 
                                    class="px-4 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                                Edit
                            </button>
                            <button onclick="deleteAshPerspective(<?= $row['id']; ?>, this)"
                                    class="px-4 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="ashPerspectiveModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-lg p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[90vh]">
        <button onclick="closeAshPerspectiveModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="ashPerspectiveModalTitle">Add Perspective</h2>
        
        <form id="ashPerspectiveForm" action="Rukmani_ashwariyam_Perspective_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="ash_p_id">
            
            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Label</label>
                <input type="text" name="label" id="ash_p_label" required
                       class="w-full border border-yellow-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Image</label>
                <input type="file" name="image" id="ash_p_imageInput" accept="image/*"
                       class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="ash_p_previewImg" class="mt-3 w-40 h-24 object-cover rounded hidden border border-yellow-200">
            </div>

            <button type="submit" name="save_ash_perspective" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition shadow-lg">
                Save Perspective
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const ashPModal = document.getElementById('ashPerspectiveModal');
    const ashPForm = document.getElementById('ashPerspectiveForm');
    const ashPPreview = document.getElementById('ash_p_previewImg');

    function openAshPerspectiveAddModal() {
        ashPForm.reset();
        document.getElementById('ash_p_id').value = "";
        document.getElementById('ashPerspectiveModalTitle').innerText = "Add Ashwariyam Perspective";
        ashPPreview.classList.add('hidden');
        ashPModal.classList.remove('hidden');
        ashPModal.classList.add('flex');
    }

    function openAshPerspectiveEditModal(data) {
        document.getElementById('ash_p_id').value = data.id;
        document.getElementById('ash_p_label').value = data.label;
        document.getElementById('ashPerspectiveModalTitle').innerText = "Edit Ashwariyam Perspective";
        
        if(data.image) {
            ashPPreview.src = "../Guest side/Gallery/" + data.image;
            ashPPreview.classList.remove('hidden');
        } else {
            ashPPreview.classList.add('hidden');
        }
        
        ashPModal.classList.remove('hidden');
        ashPModal.classList.add('flex');
    }

    function closeAshPerspectiveModal() {
        ashPModal.classList.replace('flex', 'hidden');
    }

    document.getElementById('ash_p_imageInput').onchange = e => {
        const [file] = e.target.files;
        if (file) {
            ashPPreview.src = URL.createObjectURL(file);
            ashPPreview.classList.remove('hidden');
        }
    }

    function deleteAshPerspective(id, btn) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This perspective image will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('Rukmani_ashwariyam_Perspective_action.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'delete_id=' + id
                })
                .then(res => res.text())
                .then(data => {
                    if(data.trim() === "success") {
                        btn.closest('tr').remove();
                        Swal.fire('Deleted!', 'Perspective removed.', 'success');
                    } else {
                        Swal.fire('Error!', 'Failed to delete.', 'error');
                    }
                });
            }
        });
    }
</script>
<!-- Rukmani Perspective section ends  -->

<!-- Product topology section starts  -->
 <?php
include "db.php";
$query = 'SELECT * FROM "Guest_User_DB"."aurum_product_typology" ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Product Typology Admin</h2>
        <button onclick="openTypoAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
            + Add Typology
        </button>
    </div>

    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-yellow-700 text-white">
                <tr>
                    <th class="px-6 py-4 text-left">ID</th>
                    <th class="px-6 py-4 text-left">Icon</th>
                    <th class="px-6 py-4 text-left">Title</th>
                    <th class="px-6 py-4 text-left">Description</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-6 py-4 font-mono">#<?= $row['id']; ?></td>
                    <td class="px-6 py-4">
                        <img src="../Guest side/Gallery/<?= htmlspecialchars($row['icon_image'] ?? ''); ?>" 
                             class="w-12 h-12 object-contain rounded border bg-gray-50">
                    </td>
                    <td class="px-6 py-4 font-semibold text-yellow-900"><?= htmlspecialchars($row['title'] ?? ''); ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($row['description'] ?? ''); ?></td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openTypoEditModal(<?= json_encode($row); ?>)' 
                                    class="px-4 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deleteTypo(<?= $row['id']; ?>, this)"
                                    class="px-4 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="typoModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg p-6 rounded-xl shadow-2xl relative">
        <button onclick="closeTypoModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="typoModalTitle">Add Typology</h2>
        
        <form id="typoForm" action="aurum_typology_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="typo_id">
            
            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Title</label>
                <input type="text" name="title" id="typo_title" required
                       class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Description</label>
                <textarea name="description" id="typo_desc" rows="3" required
                          class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500"></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Icon Image</label>
                <input type="file" name="icon_image" id="typo_iconInput" accept="image/*"
                       class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="typo_previewImg" class="mt-3 w-16 h-16 object-contain hidden border border-yellow-200 p-1">
            </div>

            <button type="submit" name="save_typology" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition">
                Save Typology
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const tModal = document.getElementById('typoModal');
    const tForm = document.getElementById('typoForm');
    const tPreview = document.getElementById('typo_previewImg');

    function openTypoAddModal() {
        tForm.reset();
        document.getElementById('typo_id').value = "";
        document.getElementById('typoModalTitle').innerText = "Add Typology";
        tPreview.classList.add('hidden');
        tModal.classList.replace('hidden', 'flex');
    }

    function openTypoEditModal(data) {
        document.getElementById('typo_id').value = data.id;
        document.getElementById('typo_title').value = data.title;
        document.getElementById('typo_desc').value = data.description;
        document.getElementById('typoModalTitle').innerText = "Edit Typology";
        
        if(data.icon_image) {
            tPreview.src = "../Guest side/Gallery/" + data.icon_image;
            tPreview.classList.remove('hidden');
        }
        tModal.classList.replace('hidden', 'flex');
    }

    function closeTypoModal() {
        tModal.classList.replace('flex', 'hidden');
    }

    document.getElementById('typo_iconInput').onchange = e => {
        const [file] = e.target.files;
        if (file) {
            tPreview.src = URL.createObjectURL(file);
            tPreview.classList.remove('hidden');
        }
    };

    function deleteTypo(id, btn) {
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('aurum_typology_action.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'delete_id=' + id
                })
                .then(res => res.text())
                .then(data => {
                    if(data.trim() === "success") {
                        btn.closest('tr').remove();
                        Swal.fire('Deleted!', 'Record removed.', 'success');
                    } else {
                        Swal.fire('Error!', 'Failed to delete.', 'error');
                    }
                });
            }
        });
    }
</script>
<!-- Product topology section ends   -->

<!-- Signature Residences section starts  -->
<?php
include "db.php";
$query = 'SELECT * FROM "Guest_User_DB".ashwariyam_signature ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Ashwariyam Signature Residences</h2>
        <button onclick="openAshSigAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition shadow-md">
            + Add Residence
        </button>
    </div>

    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-yellow-700 text-white">
                <tr>
                    <th class="px-4 py-4 text-left">ID</th>
                    <th class="px-4 py-4 text-left">Image</th>
                    <th class="px-4 py-4 text-left">Title/Tag</th>
                    <th class="px-4 py-4 text-left">Price</th>
                    <th class="px-4 py-4 text-left">Features</th>
                    <th class="px-4 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-4 py-4 font-mono">#<?= $row['id']; ?></td>
                    <td class="px-4 py-4">
                        <img src="../Guest side/Gallery/<?= htmlspecialchars($row['image'] ?? ''); ?>" 
                             class="w-24 h-16 object-cover rounded shadow-sm border border-yellow-100">
                    </td>
                    <td class="px-4 py-4">
                        <div class="font-bold text-yellow-900"><?= htmlspecialchars($row['title'] ?? ''); ?></div>
                        <div class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded inline-block mt-1">
                            <?= htmlspecialchars($row['tag'] ?? ''); ?>
                        </div>
                    </td>
                    <td class="px-4 py-4 font-bold text-green-700"><?= htmlspecialchars($row['price'] ?? ''); ?></td>
                    <td class="px-4 py-4 text-xs text-gray-600">
                        • <?= htmlspecialchars($row['feature1'] ?? '-'); ?><br>
                        • <?= htmlspecialchars($row['feature2'] ?? '-'); ?><br>
                        • <?= htmlspecialchars($row['feature3'] ?? '-'); ?>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openAshSigEditModal(<?= json_encode($row); ?>)' 
                                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deleteAshSig(<?= $row['id']; ?>, this)"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="ashSigModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[95vh]">
        <button onclick="closeAshSigModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="ashSigModalTitle">Add Residence</h2>
        
        <form id="ashSigForm" action="Rukmani_ashwariyam_signature_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="ash_sig_id">
            
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Title</label>
                    <input type="text" name="title" id="ash_sig_title" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Tag</label>
                    <input type="text" name="tag" id="ash_sig_tag" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Price</label>
                    <input type="text" name="price" id="ash_sig_price" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Feature 1</label>
                    <input type="text" name="feature1" id="ash_sig_f1" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Feature 2</label>
                    <input type="text" name="feature2" id="ash_sig_f2" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Feature 3</label>
                    <input type="text" name="feature3" id="ash_sig_f3" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Residence Image</label>
                <input type="file" name="image" id="ash_sig_imageInput" accept="image/*" class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="ash_sig_previewImg" class="mt-3 w-40 h-24 object-cover rounded hidden border border-yellow-200">
            </div>

            <button type="submit" name="save_ash_signature" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition shadow-lg">
                Save Residence
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const ashSModal = document.getElementById('ashSigModal');
    const ashSForm = document.getElementById('ashSigForm');
    const ashSPreview = document.getElementById('ash_sig_previewImg');

    function openAshSigAddModal() {
        ashSForm.reset();
        document.getElementById('ash_sig_id').value = "";
        document.getElementById('ashSigModalTitle').innerText = "Add Residence";
        ashSPreview.classList.add('hidden');
        ashSModal.classList.replace('hidden', 'flex');
    }

    function openAshSigEditModal(data) {
        document.getElementById('ash_sig_id').value = data.id;
        document.getElementById('ash_sig_title').value = data.title;
        document.getElementById('ash_sig_tag').value = data.tag;
        document.getElementById('ash_sig_price').value = data.price;
        document.getElementById('ash_sig_f1').value = data.feature1;
        document.getElementById('ash_sig_f2').value = data.feature2;
        document.getElementById('ash_sig_f3').value = data.feature3;
        document.getElementById('ashSigModalTitle').innerText = "Edit Residence";
        
        if(data.image) {
            ashSPreview.src = "../Guest side/Gallery/" + data.image;
            ashSPreview.classList.remove('hidden');
        } else {
            ashSPreview.classList.add('hidden');
        }
        ashSModal.classList.replace('hidden', 'flex');
    }

    function closeAshSigModal() { ashSModal.classList.replace('flex', 'hidden'); }

    document.getElementById('ash_sig_imageInput').onchange = e => {
        const [file] = e.target.files;
        if (file) {
            ashSPreview.src = URL.createObjectURL(file);
            ashSPreview.classList.remove('hidden');
        }
    };

    function deleteAshSig(id, btn) {
        Swal.fire({
            title: 'Delete this Residence?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('Rukmani_ashwariyam_signature_action.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'delete_id=' + id
                })
                .then(res => res.text())
                .then(data => {
                    if(data.trim() === "success") {
                        btn.closest('tr').remove();
                        Swal.fire('Deleted!', 'Record removed.', 'success');
                    } else {
                        Swal.fire('Error!', 'Failed to delete.', 'error');
                    }
                });
            }
        });
    }
</script>
<!-- Signature Residences section ends   -->

<!-- Floor section starts  -->
<?php
include "db.php";
$query = 'SELECT * FROM "Guest_User_DB".ashwariyam_floorplan ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Ashwariyam Floor Plan Admin</h2>
        <button onclick="openAshPlanAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition shadow-md">
            + Add Floor Plan
        </button>
    </div>

    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-yellow-700 text-white">
                <tr>
                    <th class="px-4 py-4 text-left">ID</th>
                    <th class="px-4 py-4 text-left">Tab Name / Title</th>
                    <th class="px-4 py-4 text-left">Unit Details</th>
                    <th class="px-4 py-4 text-left">Total Area</th>
                    <th class="px-4 py-4 text-left">Image</th>
                    <th class="px-4 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-4 py-4 font-mono">#<?= $row['id']; ?></td>
                    <td class="px-4 py-4">
                        <div class="font-bold text-yellow-900"><?= htmlspecialchars($row['tab_name'] ?? ''); ?></div>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($row['title'] ?? ''); ?></div>
                    </td>
                    <td class="px-4 py-4 text-xs">
                        <b>Unit:</b> <?= htmlspecialchars($row['unit'] ?? '-'); ?><br>
                        <b>Suite:</b> <?= htmlspecialchars($row['suite'] ?? '-'); ?><br>
                        <b>Balcony:</b> <?= htmlspecialchars($row['balcony'] ?? '-'); ?>
                    </td>
                    <td class="px-4 py-4 font-bold text-green-700"><?= htmlspecialchars($row['total'] ?? ''); ?></td>
                    <td class="px-4 py-4">
                        <img src="../Guest side/Gallery/<?= htmlspecialchars($row['image'] ?? ''); ?>" 
                             class="w-20 h-14 object-cover rounded border">
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openAshPlanEditModal(<?= json_encode($row); ?>)' 
                                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deleteAshPlan(<?= $row['id']; ?>, this)"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="ashPlanModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[95vh]">
        <button onclick="closeAshPlanModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="ashPlanModalTitle">Add Floor Plan</h2>
        
        <form id="ashPlanForm" action="Rukmani_ashwariyam_floorplan_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="ash_plan_id">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Tab Name (e.g. 1 BHK)</label>
                    <input type="text" name="tab_name" id="ash_plan_tab" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Title</label>
                    <input type="text" name="title" id="ash_plan_title" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Unit No.</label>
                    <input type="text" name="unit" id="ash_plan_unit" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Suite Area</label>
                    <input type="text" name="suite" id="ash_plan_suite" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Balcony Area</label>
                    <input type="text" name="balcony" id="ash_plan_balcony" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Total Area</label>
                    <input type="text" name="total" id="ash_plan_total" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Plan Image</label>
                <input type="file" name="image" id="ash_plan_imageInput" accept="image/*" class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="ash_plan_previewImg" class="mt-3 w-40 h-24 object-contain hidden border border-yellow-200">
            </div>

            <button type="submit" name="save_ash_plan" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition">
                Save Floor Plan
            </button>
        </form>
    </div>
</div>

<script>
    var ash_Modal = document.getElementById('ashPlanModal');
    var ash_Form = document.getElementById('ashPlanForm');
    var ash_Preview = document.getElementById('ash_plan_previewImg');

    function openAshPlanAddModal() {
        if(ash_Form) ash_Form.reset();
        document.getElementById('ash_plan_id').value = "";
        document.getElementById('ashPlanModalTitle').innerText = "Add Floor Plan";
        if(ash_Preview) ash_Preview.classList.add('hidden');
        
        ash_Modal.classList.replace('hidden', 'flex');
    }

    function openAshPlanEditModal(data) {
        document.getElementById('ash_plan_id').value = data.id;
        document.getElementById('ash_plan_tab').value = data.tab_name || '';
        document.getElementById('ash_plan_title').value = data.title || '';
        document.getElementById('ash_plan_unit').value = data.unit || '';
        document.getElementById('ash_plan_suite').value = data.suite || '';
        document.getElementById('ash_plan_balcony').value = data.balcony || '';
        document.getElementById('ash_plan_total').value = data.total || '';
        document.getElementById('ashPlanModalTitle').innerText = "Edit Floor Plan";
        
        if(data.image) {
            ash_Preview.src = "../Guest side/Gallery/" + data.image;
            ash_Preview.classList.remove('hidden');
        } else {
            ash_Preview.classList.add('hidden');
        }
        
        ash_Modal.classList.replace('hidden', 'flex');
    }

    function closeAshPlanModal() { 
        ash_Modal.classList.replace('flex', 'hidden'); 
    }

    if(document.getElementById('ash_plan_imageInput')) {
        document.getElementById('ash_plan_imageInput').onchange = e => {
            const [file] = e.target.files;
            if (file) {
                ash_Preview.src = URL.createObjectURL(file);
                ash_Preview.classList.remove('hidden');
            }
        };
    }

    function deleteAshPlan(id, btn) {
        Swal.fire({
            title: 'Delete this Floor Plan?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('Rukmani_ashwariyam_floorplan_action.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'delete_id=' + id
                })
                .then(res => res.text())
                .then(data => {
                    if(data.trim() === "success") {
                        btn.closest('tr').remove();
                        Swal.fire('Deleted!', 'Plan removed.', 'success');
                    } else {
                        Swal.fire('Error!', 'Failed to delete.', 'error');
                    }
                });
            }
        });
    }
</script>
<!-- Floor section ends  -->

<!-- Amenities section starts here  -->
<?php
include "db.php";
$query = 'SELECT * FROM "Guest_User_DB"."aurum_amenities" ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Amenities Admin</h2>
        <button onclick="openAmenityAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
            + Add Amenity
        </button>
    </div>

    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-yellow-700 text-white">
                <tr>
                    <th class="px-4 py-4 text-left">ID</th>
                    <th class="px-4 py-4 text-left">Icon</th>
                    <th class="px-4 py-4 text-left">Title</th>
                    <th class="px-4 py-4 text-left">Description</th>
                    <th class="px-4 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-4 py-4 font-mono">#<?= $row['id']; ?></td>
                    <td class="px-4 py-4">
                        <div class="w-10 h-10 text-yellow-600">
                            <?= $row['icon_svg']; // SVG direct render ?>
                        </div>
                    </td>
                    <td class="px-4 py-4 font-bold text-yellow-900"><?= htmlspecialchars($row['title'] ?? ''); ?></td>
                    <td class="px-4 py-4 text-gray-600"><?= htmlspecialchars($row['description'] ?? ''); ?></td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openAmenityEditModal(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8"); ?>)' 
                                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deleteAmenity(<?= $row['id']; ?>, this)"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="amenityModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-xl p-6 rounded-xl shadow-2xl relative">
        <button onclick="closeAmenityModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="amenityModalTitle">Add Amenity</h2>
        
        <form id="amenityForm" action="aurum_amenities_action.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="amenity_id">
            
            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Amenity Title</label>
                <input type="text" name="title" id="amenity_title" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Icon SVG Code</label>
                <textarea name="icon_svg" id="amenity_svg" rows="4" required class="w-full border border-yellow-300 rounded-lg p-2 font-mono text-xs outline-none focus:ring-2 focus:ring-yellow-500" placeholder="<svg>...</svg>"></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Description</label>
                <textarea name="description" id="amenity_desc" rows="3" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500"></textarea>
            </div>

            <button type="submit" name="save_amenity" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition">
                Save Amenity
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    var aModal = document.getElementById('amenityModal');
    var aForm = document.getElementById('amenityForm');

    function openAmenityAddModal() {
        aForm.reset();
        document.getElementById('amenity_id').value = "";
        document.getElementById('amenityModalTitle').innerText = "Add Amenity";
        aModal.classList.remove('hidden');
        aModal.classList.add('flex');
    }

    function openAmenityEditModal(data) {
        document.getElementById('amenity_id').value = data.id;
        document.getElementById('amenity_title').value = data.title;
        document.getElementById('amenity_svg').value = data.icon_svg;
        document.getElementById('amenity_desc').value = data.description;
        document.getElementById('amenityModalTitle').innerText = "Edit Amenity";
        aModal.classList.remove('hidden');
        aModal.classList.add('flex');
    }

    function closeAmenityModal() { 
        aModal.classList.replace('flex', 'hidden'); 
    }

    function deleteAmenity(id, btn) {
        Swal.fire({
            title: 'Delete this Amenity?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('aurum_amenities_action.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'delete_id=' + id
                })
                .then(res => res.text())
                .then(data => {
                    if(data.trim() === "success") {
                        btn.closest('tr').remove();
                        Swal.fire('Deleted!', 'Amenity removed.', 'success');
                    } else {
                        Swal.fire('Error!', 'Failed to delete.', 'error');
                    }
                });
            }
        });
    }
</script>
<!-- Aminities section ends  -->



<script src="https://cdn.tailwindcss.com"></script>
</body>
</html>