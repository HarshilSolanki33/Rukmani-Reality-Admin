<?php
include "db.php";

// DELETE
if(isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".Timeless_indexpage WHERE id=$1';
    $result = pg_query_params($conn, $query, array($id));

    echo $result ? "success" : "error";
    exit;
}

// ADD / UPDATE
if(isset($_POST['save'])){

    $id = $_POST['id'];
    $alt = $_POST['image_alt'];

    $imageName = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];

    if($imageName != ""){
        $imagePath = "uploads/" . time() . "_" . $imageName;
        move_uploaded_file($tempName, "../Guest Side/" . $imagePath);
    }

    if($id == ""){
        $query = 'INSERT INTO "Guest_User_DB".Timeless_indexpage
        (image_path, image_alt)
        VALUES ($1,$2)';

        pg_query_params($conn, $query, array($imagePath,$alt));

    } else {

        if($imageName != ""){
            $query = 'UPDATE "Guest_User_DB".Timeless_indexpage SET
            image_path=$1,
            image_alt=$2
            WHERE id=$3';

            pg_query_params($conn, $query, array($imagePath,$alt,$id));
        } else {
            $query = 'UPDATE "Guest_User_DB".Timeless_indexpage SET
            image_alt=$1
            WHERE id=$2';

            pg_query_params($conn, $query, array($alt,$id));
        }
    }

    header("Location: Home.php");
    exit;
}
?>