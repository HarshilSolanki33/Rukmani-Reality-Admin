<?php
include "db.php";

// DELETE Operation
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    
    // પેલા જૂની ફાઈલનું નામ મેળવો જેથી ફોલ્ડરમાંથી ડિલીટ કરી શકાય
    $res = pg_query($conn, "SELECT image FROM \"Guest_User_DB\".aurum_bgremove WHERE id=$id");
    $row = pg_fetch_assoc($res);
    if($row && file_exists("../Guest Side/Gallery/".$row['image'])) {
        unlink("../Guest Side/Gallery/".$row['image']);
    }

    $query = "DELETE FROM \"Guest_User_DB\".aurum_bgremove WHERE id=$id";
    if (pg_query($conn, $query)) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}

// SAVE / UPDATE Operation
if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $title = pg_escape_string($conn, $_POST['title']);
    $image_name = "";

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../Guest Side/Gallery/" . $image_name);
    }

    if (!empty($id)) {
        // UPDATE
        if ($image_name != "") {
            $query = "UPDATE \"Guest_User_DB\".aurum_bgremove SET title='$title', image='$image_name' WHERE id=$id";
        } else {
            $query = "UPDATE \"Guest_User_DB\".aurum_bgremove SET title='$title' WHERE id=$id";
        }
    } else {
        // INSERT
        $query = "INSERT INTO \"Guest_User_DB\".aurum_bgremove (title, image) VALUES ('$title', '$image_name')";
    }

    if (pg_query($conn, $query)) {
        header("Location: Aurum_Heights.php");
    } else {
        echo "Error: " . pg_last_error($conn);
    }
}
?>