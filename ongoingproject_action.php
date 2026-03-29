<?php
include "db.php";

// DELETE
if (isset($_POST['delete_id'])) {

    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".indexpage_projects WHERE id=$1';
    $result = pg_query_params($conn, $query, array($id));

    echo $result ? "success" : "error";
    exit;
}

// ADD / UPDATE
if (isset($_POST['save'])) {

    $id = $_POST['id'];
    $name = $_POST['project_name'];
    $type = $_POST['project_type'];
    $location = $_POST['location'];
    $status = $_POST['is_completed'];

    $imageName = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if ($imageName != "") {
        $path = "uploads/" . time() . "_" . $imageName;
        move_uploaded_file($tmp, "../Guest side/" . $path);
    }

    if ($id == "") {
        $query = "INSERT INTO \"Guest_User_DB\".indexpage_projects
        (project_name, project_type, location, is_completed, image_path)
        VALUES ('$name','$type','$location','$status','$path')";
    } else {
        if ($imageName != "") {
            $query = "UPDATE \"Guest_User_DB\".indexpage_projects SET
            project_name='$name',
            project_type='$type',
            location='$location',
            is_completed='$status',
            image_path='$path'
            WHERE id=$id";
        } else {
            $query = "UPDATE \"Guest_User_DB\".indexpage_projects SET
            project_name='$name',
            project_type='$type',
            location='$location',
            is_completed='$status'
            WHERE id=$id";
        }
    }

    pg_query($conn, $query);
    header("Location:Home.php");
    exit;
}
?>