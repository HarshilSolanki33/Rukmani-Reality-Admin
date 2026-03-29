<?php
include "db.php";

// DELETE
if(isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".Timeline_indexpage WHERE id=$1';
    $result = pg_query_params($conn, $query, array($id));

    echo $result ? "success" : "error";
    exit;
}

// ADD / UPDATE
if(isset($_POST['save'])){

    $id = $_POST['id'];
    $step = $_POST['step_number'];
    $title = $_POST['title'];
    $desc = $_POST['description'];

    if($id == ""){
        $query = 'INSERT INTO "Guest_User_DB".Timeline_indexpage
        (step_number, title, description)
        VALUES ($1,$2,$3)';

        pg_query_params($conn, $query, array($step,$title,$desc));

    } else {
        $query = 'UPDATE "Guest_User_DB".Timeline_indexpage SET
        step_number=$1,
        title=$2,
        description=$3
        WHERE id=$4';

        pg_query_params($conn, $query, array($step,$title,$desc,$id));
    }

    header("Location: Home.php");
    exit;
}
?>