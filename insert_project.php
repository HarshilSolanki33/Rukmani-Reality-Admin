<?php
include 'db.php';

// ----------------------- ADD / INSERT PROJECT -----------------------
if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $project_name = $_POST['project_name'];
    $project_type = $_POST['project_type'];
    $location = $_POST['location'];
    $is_completed = isset($_POST['is_completed']) ? 't' : 'f';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_dir = "../Guest side/gallery/";
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = "Guest side/gallery/" . $image_name;
        } else {
            die("Failed to upload image.");
        }
    } else {
        die("Image is required.");
    }

    // Insert into DB
    $query = "INSERT INTO \"Guest_User_DB\".indexpage_projects 
              (project_name, project_type, location, image_path, is_completed) 
              VALUES ('$project_name', '$project_type', '$location', '$image_path', '$is_completed')";
    $result = pg_query($conn, $query);

    if ($result) {
        echo "<script>alert('Project added successfully'); window.location='home.php';</script>";
    } else {
        die("Database insert failed: " . pg_last_error($conn));
    }
}

// ----------------------- EDIT / UPDATE PROJECT -----------------------
if (isset($_POST['action']) && $_POST['action'] === 'edit') {

    $id = $_POST['id']; // Hidden field from form
    $project_name = $_POST['project_name'];
    $project_type = $_POST['project_type'];
    $location = $_POST['location'];
    $is_completed = isset($_POST['is_completed']) ? 't' : 'f';

    // Check if a new image uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_dir = "../Guest side/gallery/";
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        $image_path = "Guest side/gallery/" . $image_name;

        // Update with new image
        $query = "UPDATE \"Guest_User_DB\".indexpage_projects 
                  SET project_name='$project_name', project_type='$project_type', 
                      location='$location', is_completed='$is_completed', 
                      image_path='$image_path' 
                  WHERE id=$id";
    } else {
        // Update without changing image
        $query = "UPDATE \"Guest_User_DB\".indexpage_projects 
                  SET project_name='$project_name', project_type='$project_type', 
                      location='$location', is_completed='$is_completed' 
                  WHERE id=$id";
    }

    $result = pg_query($conn, $query);

    if ($result) {
        echo "<script>alert('Project updated successfully'); window.location='home.php';</script>";
    } else {
        die("Database update failed: " . pg_last_error($conn));
    }
}

// ----------------------- DELETE PROJECT -----------------------
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {

    $id = $_GET['id'];

    // Optional: Delete the image file from server
    $query_img = "SELECT image_path FROM \"Guest_User_DB\".indexpage_projects WHERE id=$id";
    $res_img = pg_query($conn, $query_img);
    if ($res_img && pg_num_rows($res_img) > 0) {
        $row_img = pg_fetch_assoc($res_img);
        if(file_exists("../" . $row_img['image_path'])){
            unlink("../" . $row_img['image_path']); // remove image
        }
    }

    // Delete from DB
    $query = "DELETE FROM \"Guest_User_DB\".indexpage_projects WHERE id=$id";
    $result = pg_query($conn, $query);

    if ($result) {
        echo "<script>alert('Project deleted successfully'); window.location='home.php';</script>";
    } else {
        die("Database delete failed: " . pg_last_error($conn));
    }
}
?>