<?php
include "db.php";

// DELETE ACTION
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    
    // ઈમેજ ડિલીટ કરવી
    $q = 'SELECT image FROM "Guest_User_DB"."aurum_signature" WHERE id = $1';
    $res = pg_query_params($conn, $q, array($id));
    if ($row = pg_fetch_assoc($res)) {
        if (!empty($row['image'])) {
            unlink("../Guest side/Gallery/" . $row['image']);
        }
    }

    $del = 'DELETE FROM "Guest_User_DB"."aurum_signature" WHERE id = $1';
    if (pg_query_params($conn, $del, array($id))) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}

// SAVE ACTION (ADD/EDIT)
if (isset($_POST['save_signature'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $tag = $_POST['tag'];
    $price = $_POST['price'];
    $f1 = $_POST['feature1'];
    $f2 = $_POST['feature2'];
    $f3 = $_POST['feature3'];
    $imageName = "";

    // Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "../Guest side/Gallery/" . $imageName);
    }

    if (empty($id)) {
        // INSERT
        $query = 'INSERT INTO "Guest_User_DB"."aurum_signature" (title, tag, price, feature1, feature2, feature3, image) 
                  VALUES ($1, $2, $3, $4, $5, $6, $7)';
        pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $imageName));
    } else {
        // UPDATE
        if (!empty($imageName)) {
            $query = 'UPDATE "Guest_User_DB"."aurum_signature" SET 
                      title=$1, tag=$2, price=$3, feature1=$4, feature2=$5, feature3=$6, image=$7 
                      WHERE id=$8';
            pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $imageName, $id));
        } else {
            $query = 'UPDATE "Guest_User_DB"."aurum_signature" SET 
                      title=$1, tag=$2, price=$3, feature1=$4, feature2=$5, feature3=$6 
                      WHERE id=$7';
            pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $id));
        }
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>