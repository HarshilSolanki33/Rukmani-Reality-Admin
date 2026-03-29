<?php
include 'db.php';

// DELETE
if (isset($_POST['delete_id'])) {

    $id = $_POST['delete_id'];

    $query = 'DELETE FROM "Guest_User_DB".indexpage_slider WHERE id=$1';
    $result = pg_query_params($conn, $query, array($id));

    echo $result ? "success" : "error";
    exit;
}

// ADD / UPDATE
if (isset($_POST['save'])) {

    $id = $_POST['id'];
    $position = ($_POST['position'] == "") ? 0 : $_POST['position'];

    $imageName = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if ($imageName != "") {
        $path = "uploads/" . time() . "_" . $imageName;
        move_uploaded_file($tmp, "../Guest Side/" . $path);
    }

    if ($id == "") {
        // INSERT
        $query = "INSERT INTO \"Guest_User_DB\".indexpage_slider (image_path, position)
                  VALUES ('$path','$position')";
    } else {
        // UPDATE
        if ($imageName != "") {
            $query = "UPDATE \"Guest_User_DB\".indexpage_slider 
                      SET image_path='$path', position='$position'
                      WHERE id=$id";
        } else {
            $query = "UPDATE \"Guest_User_DB\".indexpage_slider 
                      SET position='$position'
                      WHERE id=$id";
        }
    }

    pg_query($conn, $query);
    header("Location: Home.php");
    exit;
}
?>