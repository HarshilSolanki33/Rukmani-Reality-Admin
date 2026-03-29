<?php
include "db.php";

// DELETE
if(isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".residence_typologies WHERE id=$1';
    $result = pg_query_params($conn,$query,[$id]);

    echo $result ? "success" : "error";
    exit;
}

// ADD / UPDATE
if(isset($_POST['save'])){

    $id = $_POST['id'];
    $alt = $_POST['image_alt'];
    $title = $_POST['overlay_title'];
    $desc = $_POST['overlay_desc'];
    $type = $_POST['unit_type'];
    $features = $_POST['unit_features'];

    // Image
    if($_FILES['image']['name'] != ""){
        $path = "uploads/" . time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../Guest Side/".$path);
    }

    if($id == ""){
        $query = 'INSERT INTO "Guest_User_DB".residence_typologies
        (image_path, image_alt, overlay_title, overlay_desc, unit_type, unit_features)
        VALUES ($1,$2,$3,$4,$5,$6)';

        $result = pg_query_params($conn,$query,[$path,$alt,$title,$desc,$type,$features]);
    } else {
        $query = 'UPDATE "Guest_User_DB".residence_typologies SET
        image_alt=$1,
        overlay_title=$2,
        overlay_desc=$3,
        unit_type=$4,
        unit_features=$5
        WHERE id=$6';

        $result = pg_query_params($conn,$query,[$alt,$title,$desc,$type,$features,$id]);
    }

    header("Location: Home.php");
    exit;
}
?>