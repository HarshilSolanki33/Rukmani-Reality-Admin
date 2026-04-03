<?php
include "db.php";

// --------------------------------------------------------
// 1. DELETE ACTION (AJAX દ્વારા)
// --------------------------------------------------------
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    
    // પેલા ઈમેજનું નામ મેળવો જેથી સર્વર પરથી ફાઈલ ડિલીટ કરી શકાય
    $q = 'SELECT image FROM "Guest_User_DB"."ashwariyam_signature" WHERE id = $1';
    $res = pg_query_params($conn, $q, array($id));
    
    if ($row = pg_fetch_assoc($res)) {
        if (!empty($row['image']) && file_exists("../Guest side/Gallery/" . $row['image'])) {
            unlink("../Guest side/Gallery/" . $row['image']);
        }
    }

    // ડેટાબેઝમાંથી રેકોર્ડ ડિલીટ કરો
    $del = 'DELETE FROM "Guest_User_DB"."ashwariyam_signature" WHERE id = $1';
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
if (isset($_POST['save_ash_signature'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $tag = $_POST['tag'];
    $price = $_POST['price'];
    $f1 = $_POST['feature1'];
    $f2 = $_POST['feature2'];
    $f3 = $_POST['feature3'];
    $imageName = "";

    // ઈમેજ અપલોડ લોજિક
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . "_ash_sig_" . basename($_FILES["image"]["name"]);
        $uploadPath = "../Guest side/Gallery/" . $imageName;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
            // જો EDIT મોડ હોય તો જૂની ઈમેજ સર્વર પરથી કાઢી નાખવી
            if (!empty($id)) {
                $old_q = 'SELECT image FROM "Guest_User_DB"."ashwariyam_signature" WHERE id = $1';
                $old_res = pg_query_params($conn, $old_q, array($id));
                if ($old_row = pg_fetch_assoc($old_res)) {
                    if (!empty($old_row['image']) && file_exists("../Guest side/Gallery/" . $old_row['image'])) {
                        unlink("../Guest side/Gallery/" . $old_row['image']);
                    }
                }
            }
        }
    }

    if (empty($id)) {
        // --- નવો રેકોર્ડ ઉમેરો (INSERT) ---
        $query = 'INSERT INTO "Guest_User_DB"."ashwariyam_signature" (title, tag, price, feature1, feature2, feature3, image) 
                  VALUES ($1, $2, $3, $4, $5, $6, $7)';
        pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $imageName));
    } else {
        // --- જૂનો રેકોર્ડ અપડેટ કરો (UPDATE) ---
        if (!empty($imageName)) {
            // જો નવી ઈમેજ અપલોડ કરી હોય તો ઈમેજ સહિત અપડેટ
            $query = 'UPDATE "Guest_User_DB"."ashwariyam_signature" SET 
                      title=$1, tag=$2, price=$3, feature1=$4, feature2=$5, feature3=$6, image=$7 
                      WHERE id=$8';
            pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $imageName, $id));
        } else {
            // ઈમેજ વગર માત્ર ટેક્સ્ટ અપડેટ
            $query = 'UPDATE "Guest_User_DB"."ashwariyam_signature" SET 
                      title=$1, tag=$2, price=$3, feature1=$4, feature2=$5, feature3=$6 
                      WHERE id=$7';
            pg_query_params($conn, $query, array($title, $tag, $price, $f1, $f2, $f3, $id));
        }
    }

    // કામ પૂરું થયા પછી પાછા એ જ પેજ પર મોકલી દેશે
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>