<?php
include "db.php";

// --------------------------------------------------------
// 1. DELETE ACTION (Triggered via AJAX)
// --------------------------------------------------------
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    
    // Fetch the image name first to delete the file from the server
    $fetch_query = 'SELECT image FROM "Guest_User_DB"."belleza_gardens_signature" WHERE id = $1';
    $fetch_result = pg_query_params($conn, $fetch_query, array($id));
    
    if ($row = pg_fetch_assoc($fetch_result)) {
        $image_path = "../Guest side/Gallery/" . $row['image'];
        if (!empty($row['image']) && file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Delete the record from the database
    $delete_query = 'DELETE FROM "Guest_User_DB"."belleza_gardens_signature" WHERE id = $1';
    $delete_result = pg_query_params($conn, $delete_query, array($id));

    if ($delete_result) {
        echo "success"; // Response for AJAX
    } else {
        echo "error";
    }
    exit;
}

// --------------------------------------------------------
// 2. SAVE ACTION (ADD / EDIT via Form Submit)
// --------------------------------------------------------
if (isset($_POST['save_belleza_signature'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $tag = $_POST['tag'];
    $price = $_POST['price'];
    $f1 = $_POST['feature1'];
    $f2 = $_POST['feature2'];
    $f3 = $_POST['feature3'];
    $imageName = "";

    // Image Upload Logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Create unique name with 'bel_sig' prefix
        $imageName = time() . "_bel_sig_" . basename($_FILES["image"]["name"]);
        $uploadPath = "../Guest side/Gallery/" . $imageName;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
            // If in EDIT mode, delete the old image from server
            if (!empty($id)) {
                $old_q = 'SELECT image FROM "Guest_User_DB"."belleza_gardens_signature" WHERE id = $1';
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
        // --- INSERT NEW RECORD ---
        $query = 'INSERT INTO "Guest_User_DB"."belleza_gardens_signature" (title, tag, price, feature1, feature2, feature3, image) 
                  VALUES ($1, $2, $3, $4, $5, $6, $7)';
        pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $imageName));
    } else {
        // --- UPDATE EXISTING RECORD ---
        if (!empty($imageName)) {
            // Update with new image
            $query = 'UPDATE "Guest_User_DB"."belleza_gardens_signature" SET 
                      title=$1, tag=$2, price=$3, feature1=$4, feature2=$5, feature3=$6, image=$7 
                      WHERE id=$8';
            pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $imageName, $id));
        } else {
            // Update without changing the image
            $query = 'UPDATE "Guest_User_DB"."belleza_gardens_signature" SET 
                      title=$1, tag=$2, price=$3, feature1=$4, feature2=$5, feature3=$6 
                      WHERE id=$7';
            pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $id));
        }
    }

    // Redirect back to the previous page after operation
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>