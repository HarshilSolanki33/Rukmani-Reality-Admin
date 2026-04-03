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
    <title>Aurum Heights</title>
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
$query = 'SELECT * FROM "Guest_User_DB".aurum_bgremove ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Background Image Section</h2>
        <button onclick="openAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
            + Add Content
        </button>
    </div>

    <div class="bg-white shadow-lg rounded-xl border border-yellow-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-yellow-700 text-white">
                <tr>
                    <th class="px-6 py-4 text-left">ID</th>
                    <th class="px-6 py-4 text-left">Image</th>
                    <th class="px-6 py-4 text-left">Title</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-6 py-4 font-mono">#<?= $row['id']; ?></td>
                    <td class="px-6 py-4">
                        <img src="../Guest Side/Gallery/<?= htmlspecialchars($row['image'] ?? ''); ?>" 
                             class="w-32 h-20 object-cover rounded-lg border border-yellow-200">
                    </td>
                    <td class="px-6 py-4 font-semibold text-yellow-900">
                        <?= htmlspecialchars($row['title'] ?? ''); ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openEditModal(<?= json_encode($row); ?>)' 
                                    class="px-4 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                                Edit
                            </button>
                            <button onclick="deleteData(<?= $row['id']; ?>, this)"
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

<div id="aurumModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[90vh]">
        
        <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="modalTitle">Add / Edit Content</h2>
        
        <form id="aurumForm" action="Aurum_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="aurum_id">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Title</label>
                    <input type="text" name="title" id="title" required
                           class="w-full border border-yellow-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Content 1</label>
                    <textarea name="content1" id="content1" rows="2" required
                              class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500"></textarea>
                </div>

                <div class="md:col-span-1">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Content 2</label>
                    <textarea name="content2" id="content2" rows="3" required
                              class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500"></textarea>
                </div>

                <div class="md:col-span-1">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Content 3</label>
                    <textarea name="content3" id="content3" rows="3" required
                              class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500"></textarea>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Background Image</label>
                <input type="file" name="image" id="imageInput" accept="image/*"
                       class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="previewImg" class="mt-3 w-40 h-24 object-cover rounded hidden border border-yellow-200">
            </div>

            <button type="submit" name="save" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition">
                Save Content
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const modal = document.getElementById('aurumModal');
    const form = document.getElementById('aurumForm');
    const preview = document.getElementById('previewImg');

    function openAddModal() {
        form.reset();
        document.getElementById('aurum_id').value = "";
        document.getElementById('modalTitle').innerText = "Add Content";
        preview.classList.add('hidden');
        modal.classList.replace('hidden', 'flex');
    }

    function openEditModal(data) {
        document.getElementById('aurum_id').value = data.id;
        document.getElementById('title').value = data.title;
        document.getElementById('modalTitle').innerText = "Edit Content";
        
        preview.src = "../Guest Side/Gallery/" + data.image;
        preview.classList.remove('hidden');
        modal.classList.replace('hidden', 'flex');
        modal.classList.remove('hidden');
    modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.replace('flex', 'hidden');
        modal.classList.add('hidden');
    modal.classList.remove('flex');
    }

    // Preview
    document.getElementById('imageInput').onchange = e => {
        const [file] = e.target.files;
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    };

    function deleteData(id, btn) {
        Swal.fire({
            title: 'Are you sure?',
            text: "Content will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('aurum_action.php', {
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
    function openEditModal(data) {
    document.getElementById('aurum_id').value = data.id;
    document.getElementById('title').value = data.title;
    
    // ડેટાબેઝની કોલમ મુજબ ડેટા સેટ થશે
    document.getElementById('content1').value = data.content1;
    document.getElementById('content2').value = data.content2;
    document.getElementById('content3').value = data.content3;

    document.getElementById('modalTitle').innerText = "Edit Content";
    
    preview.src = "../Guest Side/Gallery/" + data.image;
    preview.classList.remove('hidden');
    modal.classList.replace('hidden', 'flex');
}
</script>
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

<div class="max-w-7xl mx-auto p-8 font-sans">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Perspective Admin</h2>
        <button onclick="openPerspectiveAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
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
                <?php while ($row = pg_fetch_assoc($perspectives)): ?>
                <tr class="hover:bg-yellow-50 transition">
                    <td class="px-6 py-4 font-mono">
                        #<?= $row['id']; ?>
                    </td>
                    <td class="px-6 py-4">
                        <img src="../Guest side/Gallery/<?= htmlspecialchars($row['image'] ?? ''); ?>" 
                             class="w-32 h-20 object-cover rounded-lg border border-yellow-200" alt="perspective image">
                    </td>
                    <td class="px-6 py-4 font-semibold text-yellow-900">
                        <?= htmlspecialchars($row['label'] ?? ''); ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick='openPerspectiveEditModal(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)' 
                                    class="px-4 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                                Edit
                            </button>
                            <button onclick="deletePerspective(<?= $row['id']; ?>, this)"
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

<div id="perspectiveModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-lg p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[90vh]">
        
        <button onclick="closePerspectiveModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="perspectiveModalTitle">Add Perspective</h2>
        
        <form id="perspectiveForm" action="aurum_perspective_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="perspective_id">
            
            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Label</label>
                <input type="text" name="label" id="perspective_label" required
                       class="w-full border border-yellow-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Image</label>
                <input type="file" name="image" id="perspective_imageInput" accept="image/*"
                       class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="perspective_previewImg" class="mt-3 w-40 h-24 object-cover rounded hidden border border-yellow-200">
            </div>

            <button type="submit" name="save_perspective" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition">
                Save Perspective
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const pModal = document.getElementById('perspectiveModal');
    const pForm = document.getElementById('perspectiveForm');
    const pPreview = document.getElementById('perspective_previewImg');

    function openPerspectiveAddModal() {
        pForm.reset();
        document.getElementById('perspective_id').value = "";
        document.getElementById('perspectiveModalTitle').innerText = "Add Perspective";
        pPreview.classList.add('hidden');
        pModal.classList.replace('hidden', 'flex');
    }

    function openPerspectiveEditModal(data) {
        document.getElementById('perspective_id').value = data.id;
        document.getElementById('perspective_label').value = data.label;
        document.getElementById('perspectiveModalTitle').innerText = "Edit Perspective";
        
        // જો ઈમેજ હોય તો બતાવો
        if(data.image) {
            pPreview.src = "../Guest side/Gallery/" + data.image;
            pPreview.classList.remove('hidden');
        } else {
            pPreview.classList.add('hidden');
        }
        
        pModal.classList.replace('hidden', 'flex');
    }

    function closePerspectiveModal() {
        pModal.classList.replace('flex', 'hidden');
    }

    // Image Preview Logic
    document.getElementById('perspective_imageInput').onchange = e => {
        const [file] = e.target.files;
        if (file) {
            pPreview.src = URL.createObjectURL(file);
            pPreview.classList.remove('hidden');
        }
    }

    // Delete Logic Using Fetch API
    function deletePerspective(id, btn) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This perspective will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // ખાતરી કરો કે 'aurum_perspective_action.php' પર 'delete_id' હેન્ડલ થાય છે.
                fetch('aurum_perspective_action.php', {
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
<!-- Perspective section ends  -->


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
$query = 'SELECT * FROM "Guest_User_DB"."aurum_signature" ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Signature Residences Admin</h2>
        <button onclick="openSigAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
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
                            <button onclick='openSigEditModal(<?= json_encode($row); ?>)' 
                                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deleteSig(<?= $row['id']; ?>, this)"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="sigModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[95vh]">
        <button onclick="closeSigModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="sigModalTitle">Add Residence</h2>
        
        <form id="sigForm" action="aurum_signature_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="sig_id">
            
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Title</label>
                    <input type="text" name="title" id="sig_title" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Tag</label>
                    <input type="text" name="tag" id="sig_tag" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Price</label>
                    <input type="text" name="price" id="sig_price" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Feature 1</label>
                    <input type="text" name="feature1" id="sig_f1" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Feature 2</label>
                    <input type="text" name="feature2" id="sig_f2" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Feature 3</label>
                    <input type="text" name="feature3" id="sig_f3" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Residence Image</label>
                <input type="file" name="image" id="sig_imageInput" accept="image/*" class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="sig_previewImg" class="mt-3 w-40 h-24 object-cover rounded hidden border border-yellow-200">
            </div>

            <button type="submit" name="save_signature" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition">
                Save Residence
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const sModal = document.getElementById('sigModal');
    const sForm = document.getElementById('sigForm');
    const sPreview = document.getElementById('sig_previewImg');

    function openSigAddModal() {
        sForm.reset();
        document.getElementById('sig_id').value = "";
        document.getElementById('sigModalTitle').innerText = "Add Residence";
        sPreview.classList.add('hidden');
        sModal.classList.replace('hidden', 'flex');
    }

    function openSigEditModal(data) {
        document.getElementById('sig_id').value = data.id;
        document.getElementById('sig_title').value = data.title;
        document.getElementById('sig_tag').value = data.tag;
        document.getElementById('sig_price').value = data.price;
        document.getElementById('sig_f1').value = data.feature1;
        document.getElementById('sig_f2').value = data.feature2;
        document.getElementById('sig_f3').value = data.feature3;
        document.getElementById('sigModalTitle').innerText = "Edit Residence";
        
        if(data.image) {
            sPreview.src = "../Guest side/Gallery/" + data.image;
            sPreview.classList.remove('hidden');
        }
        sModal.classList.replace('hidden', 'flex');
    }

    function closeSigModal() { sModal.classList.replace('flex', 'hidden'); }

    document.getElementById('sig_imageInput').onchange = e => {
        const [file] = e.target.files;
        if (file) {
            sPreview.src = URL.createObjectURL(file);
            sPreview.classList.remove('hidden');
        }
    };

    function deleteSig(id, btn) {
        Swal.fire({
            title: 'Delete this Residence?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('aurum_signature_action.php', {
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
$query = 'SELECT * FROM "Guest_User_DB".aurum_floorplan ORDER BY id ASC';
$result = pg_query($conn, $query);
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-7xl mx-auto p-8 font-sans">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-yellow-800">Floor Plan Admin</h2>
        <button onclick="openPlanAddModal()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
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
                            <button onclick='openPlanEditModal(<?= json_encode($row); ?>)' 
                                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deletePlan(<?= $row['id']; ?>, this)"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="planModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-2xl p-6 rounded-xl shadow-2xl relative overflow-y-auto max-h-[95vh]">
        <button onclick="closePlanModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">✖</button>
        <h2 class="text-2xl font-bold text-yellow-800 mb-4" id="planModalTitle">Add Floor Plan</h2>
        
        <form id="planForm" action="Aurum_floorplan_action.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="plan_id">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Tab Name (e.g. 1 BHK)</label>
                    <input type="text" name="tab_name" id="plan_tab" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Title</label>
                    <input type="text" name="title" id="plan_title" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Unit No.</label>
                    <input type="text" name="unit" id="plan_unit" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Suite Area</label>
                    <input type="text" name="suite" id="plan_suite" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Balcony Area</label>
                    <input type="text" name="balcony" id="plan_balcony" class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-yellow-800 mb-1">Total Area</label>
                    <input type="text" name="total" id="plan_total" required class="w-full border border-yellow-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-yellow-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-yellow-800 mb-1">Plan Image</label>
                <input type="file" name="image" id="plan_imageInput" accept="image/*" class="w-full border border-yellow-300 rounded-lg p-2 bg-gray-50 text-sm">
                <img id="plan_previewImg" class="mt-3 w-40 h-24 object-contain hidden border border-yellow-200">
            </div>

            <button type="submit" name="save_plan" class="w-full bg-yellow-600 text-white py-3 rounded-lg font-bold hover:bg-yellow-700 transition">
                Save Floor Plan
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Variable ના નામ બદલ્યા છે જેથી Error ના આવે
    var plan_Modal = document.getElementById('planModal');
    var plan_Form = document.getElementById('planForm');
    var plan_Preview = document.getElementById('plan_previewImg');

    function openPlanAddModal() {
        if(plan_Form) plan_Form.reset();
        document.getElementById('plan_id').value = "";
        document.getElementById('planModalTitle').innerText = "Add Floor Plan";
        if(plan_Preview) plan_Preview.classList.add('hidden');
        
        plan_Modal.classList.remove('hidden');
        plan_Modal.classList.add('flex');
    }

    function openPlanEditModal(data) {
        document.getElementById('plan_id').value = data.id;
        document.getElementById('plan_tab').value = data.tab_name || '';
        document.getElementById('plan_title').value = data.title || '';
        document.getElementById('plan_unit').value = data.unit || '';
        document.getElementById('plan_suite').value = data.suite || '';
        document.getElementById('plan_balcony').value = data.balcony || '';
        document.getElementById('plan_total').value = data.total || '';
        document.getElementById('planModalTitle').innerText = "Edit Floor Plan";
        
        if(data.image) {
            plan_Preview.src = "../Guest side/Gallery/" + data.image;
            plan_Preview.classList.remove('hidden');
        } else {
            plan_Preview.classList.add('hidden');
        }
        
        plan_Modal.classList.remove('hidden');
        plan_Modal.classList.add('flex');
    }

    function closePlanModal() { 
        plan_Modal.classList.replace('flex', 'hidden'); 
    }

    // ઈમેજ સિલેક્ટ કરો ત્યારે પ્રિવ્યુ બતાવવા માટે
    if(document.getElementById('plan_imageInput')) {
        document.getElementById('plan_imageInput').onchange = e => {
            const [file] = e.target.files;
            if (file) {
                plan_Preview.src = URL.createObjectURL(file);
                plan_Preview.classList.remove('hidden');
            }
        };
    }

    function deletePlan(id, btn) {
        Swal.fire({
            title: 'Delete this Plan?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('Aurum_floorplan_action.php', {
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
                })
                .catch(err => {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                });
            }
        });
    }
</script>
<!-- Floor section ends  -->


<!-- Aminities section starts  -->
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