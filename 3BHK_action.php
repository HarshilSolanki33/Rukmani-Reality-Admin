<?php
include "db.php";

// =======================
// DELETE (AJAX)
// =======================
if (isset($_POST['delete_id'])) {

    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".triple_properties WHERE id=$1';
    $result = pg_query_params($conn, $query, array($id));

    if ($result) {
        echo "success";
    } else {
        echo "error";
    }

    exit; // IMPORTANT
}


// =======================
// ADD / UPDATE
// =======================
if (isset($_POST['save'])) {

    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $meta = $_POST['meta'];
    $rent = $_POST['rent'];
    $status = $_POST['status'];

    // Image Upload
    $imageName = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];

    if ($imageName != "") {
        $imagePath = "uploads/" . time() . "_" . $imageName;
        move_uploaded_file($tempName, "../Guest Side/" . $imagePath);
    }

    if ($id == "") {
        // INSERT
        $query = "INSERT INTO \"Guest_User_DB\".triple_properties 
        (title, description, meta, rent, status, image)
        VALUES ('$title','$description','$meta','$rent','$status','$imagePath')";
    } else {
        // UPDATE
        if ($imageName != "") {
            $query = "UPDATE \"Guest_User_DB\".triple_properties SET
            title='$title',
            description='$description',
            meta='$meta',
            rent='$rent',
            status='$status',
            image='$imagePath'
            WHERE id=$id";
        } else {
            $query = "UPDATE \"Guest_User_DB\".triple_properties SET
            title='$title',
            description='$description',
            meta='$meta',
            rent='$rent',
            status='$status'
            WHERE id=$id";
        }
    }

    pg_query($conn, $query);
    header("Location: 3%20BHK.php");
    exit;
}
?>