<?php
include "db.php";

// DELETE ACTION
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $del = 'DELETE FROM "Guest_User_DB"."aurum_amenities" WHERE id = $1';
    if (pg_query_params($conn, $del, array($id))) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}

// SAVE ACTION (ADD/EDIT)
if (isset($_POST['save_amenity'])) {
    $id          = $_POST['id'];
    $title       = $_POST['title'];
    $icon_svg    = $_POST['icon_svg'];
    $description = $_POST['description'];

    if (empty($id)) {
        // INSERT
        $query = 'INSERT INTO "Guest_User_DB"."aurum_amenities" (title, icon_svg, description) VALUES ($1, $2, $3)';
        pg_query_params($conn, $query, array($title, $icon_svg, $description));
    } else {
        // UPDATE
        $query = 'UPDATE "Guest_User_DB"."aurum_amenities" SET title=$1, icon_svg=$2, description=$3 WHERE id=$4';
        pg_query_params($conn, $query, array($title, $icon_svg, $description, $id));
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>