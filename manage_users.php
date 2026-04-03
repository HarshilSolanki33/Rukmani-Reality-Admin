<?php
session_start();
include "db.php";

// Cache Control
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// --- DELETE LOGIC ---
if (isset($_GET['delete_id'])) {
    $id = pg_escape_string($conn, $_GET['delete_id']);
    $delete_query = "DELETE FROM \"Guest_User_DB\".users WHERE id = '$id'";
    if (pg_query($conn, $delete_query)) {
        header("Location: manage_users.php?status=deleted");
        exit();
    }
}

// Fetch Users
$query = 'SELECT * FROM "Guest_User_DB".users ORDER BY id DESC';
$result = pg_query($conn, $query);

if (!$result) {
    die("Query failed: " . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Admin Side</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-50">

    <?php include 'Sidebar.php'; ?>

    <div class="max-w-7xl mx-auto p-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Registered Users</h2>
                <p class="text-gray-500">Manage your guest accounts and profiles</p>
            </div>
            <div class="bg-[#b9874b] text-white px-5 py-2 rounded-lg shadow-md font-medium">
                Total Users: <?= pg_num_rows($result); ?>
            </div>
        </div>

        <div class="bg-white shadow-xl rounded-2xl border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-800 text-white text-sm uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                       
                        <th class="px-6 py-4">Full Name</th>
                        <th class="px-6 py-4">Contact info</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    <?php while ($user = pg_fetch_assoc($result)): 
                        // STATUS LOGIC: 5 min ni activity check
                        $last_act = isset($user['last_activity']) ? strtotime($user['last_activity']) : 0;
                        $is_online = (time() - $last_act) < 300; 
                    ?>
                    <tr class="hover:bg-gray-50 transition duration-200">
                        
                        <td class="px-6 py-4 font-mono text-gray-500">#<?= $user['id']; ?></td>

                        

                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800"><?= htmlspecialchars($user['name'] ?? 'N/A'); ?></div>
                            <span class="text-xs text-gray-400">ID: <?= htmlspecialchars($user['google_id'] ?? 'Manual'); ?></span>
                        </td>

                        <td class="px-6 py-4 text-sm">
                            <div class="text-blue-600 hover:underline">
                                <a href="mailto:<?= htmlspecialchars($user['email']); ?>"><?= htmlspecialchars($user['email']); ?></a>
                            </div>
                            <div class="text-gray-500"><?= htmlspecialchars($user['phone'] ?? 'No Phone'); ?></div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <?php if ($is_online): ?>
                                <span class="px-3 py-1 text-[10px] font-bold bg-green-100 text-green-600 rounded-full border border-green-200">● ACTIVE</span>
                            <?php else: ?>
                                <span class="px-3 py-1 text-[10px] font-bold bg-gray-100 text-gray-500 rounded-full border border-gray-200">○ INACTIVE</span>
                            <?php endif; ?>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <button onclick="confirmDelete(<?= $user['id']; ?>)" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <?php if (pg_num_rows($result) === 0): ?>
            <div class="text-center py-20">
                <div class="text-6xl mb-4">👥</div>
                <h3 class="text-xl font-bold text-gray-800">No users found</h3>
            </div>
            <?php endif; ?>
        </div>
    </div>

 <script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Delete User?',
        text: "Are you sure you want to delete this user? This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'manage_users.php?delete_id=' + id;
        }
    })
}

// Jyare status deleted hoy tyare alert batavo
<?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
    Swal.fire({
        title: 'Deleted!',
        text: 'User successfully deleted.',
        icon: 'success',
        confirmButtonColor: '#b9874b'
    }).then(() => {
        // AA LINE MAIN CHE: Alert na OK par click karta j URL mathi '?status=deleted' kadhi nakhse
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
    });
<?php endif; ?>
</script>
</body>
</html>