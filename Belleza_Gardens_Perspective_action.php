<?php
include "db.php";

// --------------------------------------------------------
// 1. DELETE ACTION (Triggered via AJAX)
// --------------------------------------------------------
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];

    // Fetch image name to remove file from server
    $fetch_query = 'SELECT image FROM "Guest_User_DB".belleza_gardens_perspective WHERE id = $1';
    $fetch_result = pg_query_params($conn, $fetch_query, array($id));
    
    if ($row = pg_fetch_assoc($fetch_result)) {
        $image_path = "../Guest side/Gallery/" . $row['image'];
        // Delete file if exists
        if (!empty($row['image']) && file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Delete record from Database
    $delete_query = 'DELETE FROM "Guest_User_DB".belleza_gardens_perspective WHERE id = $1';
    $delete_result = pg_query_params($conn, $delete_query, array($id));

    if ($delete_result) {
        echo "success"; // Response for AJAX
    } else {
        echo "error";
    }
    exit;
}

// --------------------------------------------------------
// 2. ADD / EDIT ACTION (Triggered via Form Submit)
// --------------------------------------------------------
if (isset($_POST['save_belleza_perspective'])) {
    $id = $_POST['id']; 
    $label = trim($_POST['label']);
    $imageName = "";

    // Check if a new image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "../Guest side/Gallery/";
        
        // Generate unique name with timestamp and prefix
        $imageName = time() . "_bel_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            // Delete old image if it's an EDIT operation
            if (!empty($id)) {
                $old_res = pg_query_params($conn, 'SELECT image FROM "Guest_User_DB".belleza_gardens_perspective WHERE id = $1', array($id));
                if ($old_row = pg_fetch_assoc($old_res)) {
                    $old_path = "../Guest side/Gallery/" . $old_row['image'];
                    if (!empty($old_row['image']) && file_exists($old_path)) {
                        unlink($old_path);
                    }
                }
            }
        }
    }

    if (empty($id)) {
        // --- INSERT NEW RECORD ---
        $insert_query = 'INSERT INTO "Guest_User_DB".belleza_gardens_perspective (label, image) VALUES ($1, $2)';
        pg_query_params($conn, $insert_query, array($label, $imageName));
        
    } else {
        // --- UPDATE EXISTING RECORD ---
        if (!empty($imageName)) {
            // Update with new image
            $update_query = 'UPDATE "Guest_User_DB".belleza_gardens_perspective SET label = $1, image = $2 WHERE id = $3';
            pg_query_params($conn, $update_query, array($label, $imageName, $id));
        } else {
            // Update only label
            $update_query = 'UPDATE "Guest_User_DB".belleza_gardens_perspective SET label = $1 WHERE id = $2';
            pg_query_params($conn, $update_query, array($label, $id));
        }
    }

    // Redirect back to Admin Page
    header("Location: Belleza_Gardens.php");
    exit;
}
?>