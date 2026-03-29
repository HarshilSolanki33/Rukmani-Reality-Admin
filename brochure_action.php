<?php
include "db.php";

// DELETE
if(isset($_POST['delete_id'])){

    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".brochure_indexpage WHERE id=$1';
    $result = pg_query_params($conn, $query, array($id));

    if($result){
        echo "success";
    }else{
        echo "error: " . pg_last_error($conn);
    }

    exit;
}

// SAVE (ADD / UPDATE)
if(isset($_POST['save'])){

    $id = $_POST['id'];
    $name = $_POST['project_name'];
    $type = $_POST['project_type'];
    $location = $_POST['project_location'];

    if($name == "" || $type == "" || $location == ""){
        die("All fields required");
    }

    if($id == ""){
        $query = 'INSERT INTO "Guest_User_DB".brochure_indexpage
        (project_name, project_type, project_location)
        VALUES ($1,$2,$3)';

        $result = pg_query_params($conn, $query, array($name,$type,$location));

    } else {
        $query = 'UPDATE "Guest_User_DB".brochure_indexpage SET
        project_name=$1,
        project_type=$2,
        project_location=$3
        WHERE id=$4';

        $result = pg_query_params($conn, $query, array($name,$type,$location,$id));
    }

    if(!$result){
        die("Error: " . pg_last_error($conn));
    }

    header("Location: brochure_index.php"); // 🔥 change karo
    exit;
}
?>