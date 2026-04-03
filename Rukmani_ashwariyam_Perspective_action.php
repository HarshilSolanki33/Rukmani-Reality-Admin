<?php
include "db.php";

// --------------------------------------------------------
// 1. DELETE ACTION (AJAX દ્વારા ચાલશે)
// --------------------------------------------------------
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];

    // ડેટાબેઝમાંથી ઈમેજનું નામ મેળવો જેથી ફોલ્ડરમાંથી પણ ઈમેજ ડિલીટ કરી શકાય
    $fetch_query = 'SELECT image FROM "Guest_User_DB"."ashwariyam_perspective" WHERE id = $1';
    $fetch_result = pg_query_params($conn, $fetch_query, array($id));
    
    if ($row = pg_fetch_assoc($fetch_result)) {
        $image_path = "../Guest side/Gallery/" . $row['image'];
        // જો ફોલ્ડરમાં ઈમેજ હોય તો તેને ડિલીટ કરો
        if (!empty($row['image']) && file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // ડેટાબેઝમાંથી રેકોર્ડ ડિલીટ કરો
    $delete_query = 'DELETE FROM "Guest_User_DB"."ashwariyam_perspective" WHERE id = $1';
    $delete_result = pg_query_params($conn, $delete_query, array($id));

    if ($delete_result) {
        echo "success"; // AJAX ને success મેસેજ મોકલો
    } else {
        echo "error";
    }
    exit;
}

// --------------------------------------------------------
// 2. ADD / EDIT ACTION (Form Submit દ્વારા ચાલશે)
// --------------------------------------------------------
if (isset($_POST['save_ash_perspective'])) {
    $id = $_POST['id']; // જો ખાલી હોય તો Add, જો ID હોય તો Edit
    $label = trim($_POST['label']);
    $imageName = "";

    // જો નવી ઈમેજ અપલોડ કરવામાં આવી હોય
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "../Guest side/Gallery/";
        
        // ઈમેજનું નામ યુનિક બનાવવા માટે તેની આગળ timestamp લગાવીએ છીએ
        $imageName = time() . "_ash_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $uploadDir . $imageName;

        // ઈમેજને ફોલ્ડરમાં મૂકો
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            // જો Edit મોડ હોય, તો જૂની ઈમેજ ડિલીટ કરવાનું લોજીક
            if (!empty($id)) {
                $old_res = pg_query_params($conn, 'SELECT image FROM "Guest_User_DB"."ashwariyam_perspective" WHERE id = $1', array($id));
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
        // --- ADD LOGIC ---
        $insert_query = 'INSERT INTO "Guest_User_DB"."ashwariyam_perspective" (label, image) VALUES ($1, $2)';
        $result = pg_query_params($conn, $insert_query, array($label, $imageName));
        
    } else {
        // --- EDIT LOGIC ---
        if (!empty($imageName)) {
            // નવી ઈમેજ સાથે અપડેટ કરો
            $update_query = 'UPDATE "Guest_User_DB"."ashwariyam_perspective" SET label = $1, image = $2 WHERE id = $3';
            $result = pg_query_params($conn, $update_query, array($label, $imageName, $id));
        } else {
            // જો ઈમેજ નથી બદલી, તો માત્ર Label અપડેટ કરો
            $update_query = 'UPDATE "Guest_User_DB"."ashwariyam_perspective" SET label = $1 WHERE id = $2';
            $result = pg_query_params($conn, $update_query, array($label, $id));
        }
    }

    // ઓપરેશન પૂરું થયા પછી પાછા એડમિન પેજ પર રીડાયરેક્ટ કરો
    header("Location: Rukmani_Ashwariyam.php");
    exit;
}
?>