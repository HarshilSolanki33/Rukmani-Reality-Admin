<?php
include "db.php";

// --------------------------------------------------------
// 1. DELETE ACTION (AJAX દ્વારા)
// --------------------------------------------------------
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];

    // પેલા ઈમેજ અને પીડીએફના નામ મેળવો જેથી સર્વર પરથી ફાઈલો ડિલીટ કરી શકાય
    $q = 'SELECT image, brochure FROM "Guest_User_DB".Belleza_Gardens_bgremove WHERE id = $1';
    $res = pg_query_params($conn, $q, array($id));
    
    if ($row = pg_fetch_assoc($res)) {
        // ઈમેજ ડિલીટ કરવી
        if (!empty($row['image'])) {
            $img_path = "../Guest side/Gallery/" . $row['image'];
            if (file_exists($img_path)) { unlink($img_path); }
        }
        // બ્રોશર પીડીએફ ડિલીટ કરવી
        if (!empty($row['brochure'])) {
            $pdf_path = "../Guest side/Gallery/Brochures/" . $row['brochure'];
            if (file_exists($pdf_path)) { unlink($pdf_path); }
        }
    }

    // ડેટાબેઝમાંથી રેકોર્ડ ડિલીટ કરો
    $del = 'DELETE FROM "Guest_User_DB".Belleza_Gardens_bgremove WHERE id = $1';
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
if (isset($_POST['save_belleza'])) {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $imageName = "";
    $brochureName = "";

    // --- Image Upload Logic ---
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . "_bel_img_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "../Guest side/Gallery/" . $imageName);
        
        // જો EDIT હોય તો જૂની ઈમેજ કાઢી નાખવી
        if (!empty($id)) {
            $old = pg_query_params($conn, 'SELECT image FROM "Guest_User_DB".Belleza_Gardens_bgremove WHERE id=$1', array($id));
            if ($row = pg_fetch_assoc($old)) {
                if (!empty($row['image']) && file_exists("../Guest side/Gallery/" . $row['image'])) {
                    unlink("../Guest side/Gallery/" . $row['image']);
                }
            }
        }
    }

    // --- Brochure PDF Upload Logic ---
    if (isset($_FILES['brochure']) && $_FILES['brochure']['error'] === UPLOAD_ERR_OK) {
        $brochureName = time() . "_bel_pdf_" . basename($_FILES["brochure"]["name"]);
        move_uploaded_file($_FILES["brochure"]["tmp_name"], "../Guest side/Gallery/Brochures/" . $brochureName);
        
        // જો EDIT હોય તો જૂની PDF કાઢી નાખવી
        if (!empty($id)) {
            $old = pg_query_params($conn, 'SELECT brochure FROM "Guest_User_DB".Belleza_Gardens_bgremove WHERE id=$1', array($id));
            if ($row = pg_fetch_assoc($old)) {
                if (!empty($row['brochure']) && file_exists("../Guest side/Gallery/Brochures/" . $row['brochure'])) {
                    unlink("../Guest side/Gallery/Brochures/" . $row['brochure']);
                }
            }
        }
    }

    if (empty($id)) {
        // --- INSERT ---
        $query = 'INSERT INTO "Guest_User_DB".Belleza_Gardens_bgremove (title, image, brochure) VALUES ($1, $2, $3)';
        pg_query_params($conn, $query, array($title, $imageName, $brochureName));
    } else {
        // --- UPDATE ---
        $sql = 'UPDATE "Guest_User_DB".Belleza_Gardens_bgremove SET title = $1';
        $params = array($title);
        $count = 2;

        if (!empty($imageName)) {
            $sql .= ", image = $" . $count++;
            $params[] = $imageName;
        }
        if (!empty($brochureName)) {
            $sql .= ", brochure = $" . $count++;
            $params[] = $brochureName;
        }

        $sql .= " WHERE id = $" . $count;
        $params[] = $id;

        pg_query_params($conn, $sql, $params);
    }

    // પાછા એડમિન પેજ પર મોકલી દેશે
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>