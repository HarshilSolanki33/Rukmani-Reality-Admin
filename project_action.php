<?php
include "db.php";

$year = $_GET['year'];
$table = '"Guest_User_DB".projects_'.$year;


// ================= DELETE =================
if(isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];

    $result = pg_query_params($conn, "DELETE FROM $table WHERE id=$1", array($id));

    echo $result ? "success" : "error";
    exit;
}


// ================= ADD / UPDATE =================
if(isset($_POST['save'])){

    $id = $_POST['id'];
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $explore = $_POST['explore'];

    $imagePath = null;

    // image upload
    if(!empty($_FILES['image']['name'])){
        $imageName = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        $imagePath = "uploads/" . time() . "_" . $imageName;
        move_uploaded_file($tmp, "../Guest Side/" . $imagePath);
    }

    if($id == ""){
        // INSERT
        $query = "INSERT INTO $table (title, subtitle, explore, image_path)
                  VALUES ($1,$2,$3,$4)";
        $result = pg_query_params($conn, $query, array($title,$subtitle,$explore,$imagePath));
    } else {
        // UPDATE
        if($imagePath){
            $query = "UPDATE $table SET title=$1, subtitle=$2, explore=$3, image_path=$4 WHERE id=$5";
            $result = pg_query_params($conn, $query, array($title,$subtitle,$explore,$imagePath,$id));
        } else {
            $query = "UPDATE $table SET title=$1, subtitle=$2, explore=$3 WHERE id=$4";
            $result = pg_query_params($conn, $query, array($title,$subtitle,$explore,$id));
        }
    }

    if(!$result){
        die("Query Error: " . pg_last_error($conn)); // 🔥 error બતાવશે
    }

    header("Location: Our_projects.php?year=".$year);
    exit;
}
?>