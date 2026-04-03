<?php
include "db.php";

// DELETE ACTION
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $q = 'SELECT image FROM "Guest_User_DB".aurum_floorplan WHERE id = $1';
    $res = pg_query_params($conn, $q, array($id));
    if ($row = pg_fetch_assoc($res)) {
        if (!empty($row['image']) && file_exists("../Guest side/Gallery/" . $row['image'])) {
            unlink("../Guest side/Gallery/" . $row['image']);
        }
    }
    $del = 'DELETE FROM "Guest_User_DB".aurum_floorplan WHERE id = $1';
    if (pg_query_params($conn, $del, array($id))) { echo "success"; } else { echo "error"; }
    exit;
}

// SAVE ACTION
if (isset($_POST['save_plan'])) {
    $id = $_POST['id'];
    $tab_name = $_POST['tab_name'];
    $title = $_POST['title'];
    $unit = $_POST['unit'];
    $suite = $_POST['suite'];
    $balcony = $_POST['balcony'];
    $total = $_POST['total'];
    $imageName = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "../Guest side/Gallery/" . $imageName);
    }

    if (empty($id)) {
        $query = 'INSERT INTO "Guest_User_DB".aurum_floorplan (tab_name, title, unit, suite, balcony, total, image) VALUES ($1, $2, $3, $4, $5, $6, $7)';
        pg_query_params($conn, $query, array($tab_name, $title, $unit, $suite, $balcony, $total, $imageName));
    } else {
        if (!empty($imageName)) {
            $query = 'UPDATE "Guest_User_DB".aurum_floorplan SET tab_name=$1, title=$2, unit=$3, suite=$4, balcony=$5, total=$6, image=$7 WHERE id=$8';
            pg_query_params($conn, $query, array($tab_name, $title, $unit, $suite, $balcony, $total, $imageName, $id));
        } else {
            $query = 'UPDATE "Guest_User_DB".aurum_floorplan SET tab_name=$1, title=$2, unit=$3, suite=$4, balcony=$5, total=$6 WHERE id=$7';
            pg_query_params($conn, $query, array($tab_name, $title, $unit, $suite, $balcony, $total, $id));
        }
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>