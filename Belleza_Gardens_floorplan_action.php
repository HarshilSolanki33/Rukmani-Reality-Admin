<?php
// Error reporting to catch any other issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

// --------------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------------
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    
    // Fetch image name
    $fetch_query = 'SELECT image FROM "Guest_User_DB".belleza_gardens_floorplan WHERE id = $1';
    $fetch_result = pg_query_params($conn, $fetch_query, array($id));
    
    if ($row = pg_fetch_assoc($fetch_result)) {
        $file_path = "../Guest side/Gallery/" . $row['image'];
        if (!empty($row['image']) && file_exists($file_path)) {
            unlink($file_path);
        }
    }

    $delete_query = 'DELETE FROM "Guest_User_DB".belleza_gardens_floorplan WHERE id = $1';
    if (pg_query_params($conn, $delete_query, array($id))) { 
        echo "success"; 
    } else { 
        echo "error: " . pg_last_error($conn); 
    }
    exit;
}

// --------------------------------------------------------
// 2. SAVE ACTION (ADD / EDIT)
// --------------------------------------------------------
if (isset($_POST['save_bel_plan'])) {
    $id = $_POST['id'];
    $tab_name = $_POST['tab_name'];
    $title = $_POST['title'];
    $unit = $_POST['unit'];
    $suite = $_POST['suite'];
    $balcony = $_POST['balcony'];
    $total = $_POST['total'];
    $imageName = "";

    // Image Upload Logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . "_bel_fp_" . basename($_FILES["image"]["name"]);
        $uploadPath = "../Guest side/Gallery/" . $imageName;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
            if (!empty($id)) {
                $old_q = 'SELECT image FROM "Guest_User_DB".belleza_gardens_floorplan WHERE id = $1';
                $old_res = pg_query_params($conn, $old_q, array($id));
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
        // --- INSERT ---
        $query = 'INSERT INTO "Guest_User_DB".belleza_gardens_floorplan (tab_name, title, unit, suite, balcony, total, image) 
                  VALUES ($1, $2, $3, $4, $5, $6, $7)';
        $params = array($tab_name, $title, $unit, $suite, $balcony, $total, $imageName);
        $result = pg_query_params($conn, $query, $params);
    } else {
        // --- UPDATE ---
        if (!empty($imageName)) {
            $query = 'UPDATE "Guest_User_DB".belleza_gardens_floorplan 
                      SET tab_name=$1, title=$2, unit=$3, suite=$4, balcony=$5, total=$6, image=$7 
                      WHERE id=$8';
            $params = array($tab_name, $title, $unit, $suite, $balcony, $total, $imageName, $id);
        } else {
            $query = 'UPDATE "Guest_User_DB".belleza_gardens_floorplan 
                      SET tab_name=$1, title=$2, unit=$3, suite=$4, balcony=$5, total=$6 
                      WHERE id=$7';
            $params = array($tab_name, $title, $unit, $suite, $balcony, $total, $id);
        }
        $result = pg_query_params($conn, $query, $params);
    }

    if (!$result) {
        die("Database Error: " . pg_last_error($conn));
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>