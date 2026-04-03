<?php
include "db.php";

// DELETE
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    
    // ઈમેજ ડિલીટ કરવા માટે
    $q = 'SELECT icon_image FROM "Guest_User_DB"."aurum_product_typology" WHERE id = $1';
    $res = pg_query_params($conn, $q, array($id));
    if ($row = pg_fetch_assoc($res)) {
        if (!empty($row['icon_image'])) {
            unlink("../Guest side/Gallery/" . $row['icon_image']);
        }
    }

    $del = 'DELETE FROM "Guest_User_DB"."aurum_product_typology" WHERE id = $1';
    if (pg_query_params($conn, $del, array($id))) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}

// SAVE (ADD/EDIT)
if (isset($_POST['save_typology'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $imageName = "";

    // Image Upload
    if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . "_" . $_FILES["icon_image"]["name"];
        move_uploaded_file($_FILES["icon_image"]["tmp_name"], "../Guest side/Gallery/" . $imageName);
    }

    if (empty($id)) {
        // INSERT
        $query = 'INSERT INTO "Guest_User_DB"."aurum_product_typology" (title, description, icon_image) VALUES ($1, $2, $3)';
        pg_query_params($conn, $query, array($title, $desc, $imageName));
    } else {
        // UPDATE
        if (!empty($imageName)) {
            // જૂની ઈમેજ કાઢવી હોય તો unlink કરી શકાય
            $query = 'UPDATE "Guest_User_DB"."aurum_product_typology" SET title=$1, description=$2, icon_image=$3 WHERE id=$4';
            pg_query_params($conn, $query, array($title, $desc, $imageName, $id));
        } else {
            $query = 'UPDATE "Guest_User_DB"."aurum_product_typology" SET title=$1, description=$2 WHERE id=$3';
            pg_query_params($conn, $query, array($title, $desc, $id));
        }
    }

    header("Location: " . $_SERVER['HTTP_REFERER']); // પાછા એ જ પેજ પર
    exit;
}
?>