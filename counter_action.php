<?php
include "db.php";

// DELETE
if(isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".Counter_indexpage WHERE id=$1';
    $result = pg_query_params($conn, $query, array($id));

    echo $result ? "success" : "error";
    exit;
}

// INSERT / UPDATE
$id = $_POST['id'];
$value = $_POST['value'];
$label = $_POST['label'];

if($id == ""){
    $query = 'INSERT INTO "Guest_User_DB".Counter_indexpage (count_value, label_text)
              VALUES ($1,$2)';
    $result = pg_query_params($conn, $query, array($value,$label));
}else{
    $query = 'UPDATE "Guest_User_DB".Counter_indexpage 
              SET count_value=$1, label_text=$2 
              WHERE id=$3';
    $result = pg_query_params($conn, $query, array($value,$label,$id));
}

echo $result ? "success" : "error";