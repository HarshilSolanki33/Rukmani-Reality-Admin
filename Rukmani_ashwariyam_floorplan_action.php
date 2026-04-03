<?php
include "db.php";

// --------------------------------------------------------
// 1. DELETE ACTION (AJAX દ્વારા ચાલશે)
// --------------------------------------------------------
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    
    // પેલા ઈમેજનું નામ મેળવો જેથી સર્વર પરથી ફાઈલ ડિલીટ કરી શકાય
    $q = 'SELECT image FROM "Guest_User_DB".ashwariyam_floorplan WHERE id = $1';
    $res = pg_query_params($conn, $q, array($id));
    
    if ($row = pg_fetch_assoc($res)) {
        if (!empty($row['image']) && file_exists("../Guest side/Gallery/" . $row['image'])) {
            unlink("../Guest side/Gallery/" . $row['image']);
        }
    }

    // ડેટાબેઝમાંથી રેકોર્ડ ડિલીટ કરો
    $del = 'DELETE FROM "Guest_User_DB".ashwariyam_floorplan WHERE id = $1';
    if (pg_query_params($conn, $del, array($id))) { 
        echo "success"; 
    } else { 
        echo "error"; 
    }
    exit;
}

// --------------------------------------------------------
// 2. SAVE ACTION (ADD / EDIT)
// --------------------------------------------------------
if (isset($_POST['save_ash_plan'])) {
    $id = $_POST['id'];
    $tab_name = $_POST['tab_name'];
    $title = $_POST['title'];
    $unit = $_POST['unit'];
    $suite = $_POST['suite'];
    $balcony = $_POST['balcony'];
    $total = $_POST['total'];
    $imageName = "";

    // ઈમેજ અપલોડ લોજિક
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . "_ash_fp_" . basename($_FILES["image"]["name"]);
        $uploadPath = "../Guest side/Gallery/" . $imageName;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
            // જો EDIT મોડ હોય તો જૂની ઈમેજ સર્વર પરથી કાઢી નાખવી
            if (!empty($id)) {
                $old_q = 'SELECT image FROM "Guest_User_DB".ashwariyam_floorplan WHERE id = $1';
                $old_res = pg_query_params($conn, $old_q, array($id));
                if ($old_row = pg_fetch_assoc($old_res)) {
                    $old_path = "../Guest side/Gallery/" . $old_row['image'];
                    if (!empty($old_row['image']) && file_exists($old_path)) {
                        unlink($old_path);
                    }
                }
            }
        }
    }

    if (empty($id)) {
        // --- INSERT LOGIC ---
        $query = 'INSERT INTO "Guest_User_DB".ashwariyam_floorplan (tab_name, title, unit, suite, balcony, total, image) VALUES ($1, $2, $3, $4, $5, $6, $7)';
        pg_query_params($conn, $query, array($tab_name, $title, $unit, $suite, $balcony, $total, $imageName));
    } else {
        // --- UPDATE LOGIC ---
        if (!empty($imageName)) {
            // નવી ઈમેજ સાથે અપડેટ
            $query = 'UPDATE "Guest_User_DB".ashwariyam_floorplan SET tab_name=$1, title=$2, unit=$3, suite=$4, balcony=$5, total=$6, image=$7 WHERE id=$8';
            pg_query_params($conn, $query, array($tab_name, $title, $unit, $suite, $balcony, $total, $imageName, $id));
        } else {
            // ઈમેજ વગર માત્ર ડેટા અપડેટ
            $query = 'UPDATE "Guest_User_DB".ashwariyam_floorplan SET tab_name=$1, title=$2, unit=$3, suite=$4, balcony=$5, total=$6 WHERE id=$7';
            pg_query_params($conn, $query, array($tab_name, $title, $unit, $suite, $balcony, $total, $id));
        }
    }

    // કામ પૂરું થયા પછી જે પેજ પરથી આવ્યા હતા ત્યાં જ રીડાયરેક્ટ કરવું
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>