<?php
include "db.php";

// ૧. DELETE Operation
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    
    // પેલા જૂની ફાઈલો (Image & PDF) ના નામ મેળવો જેથી ફોલ્ડરમાંથી ડિલીટ કરી શકાય
    $res = pg_query($conn, "SELECT image, brochure_path FROM \"Guest_User_DB\".ashwariyam_bgremove WHERE id=$id");
    $row = pg_fetch_assoc($res);
    
    if($row) {
        // ઈમેજ ડિલીટ કરો
        if(!empty($row['image']) && file_exists("../Guest side/Gallery/".$row['image'])) {
            unlink("../Guest side/Gallery/".$row['image']);
        }
        // પીડીએફ ડિલીટ કરો
        if(!empty($row['brochure_path']) && file_exists("../Guest side/".$row['brochure_path'])) {
            unlink("../Guest side/".$row['brochure_path']);
        }
    }

    $query = "DELETE FROM \"Guest_User_DB\".ashwariyam_bgremove WHERE id=$id";
    if (pg_query($conn, $query)) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}

// ૨. SAVE / UPDATE Operation
if (isset($_POST['save_ashwariyam'])) {
    $id = $_POST['id'];
    $title = pg_escape_string($conn, $_POST['title']);
    
    $update_fields = [];
    $update_fields[] = "title='$title'";

    // --- Image Upload Logic ---
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_img_" . $_FILES['image']['name'];
        if(move_uploaded_file($_FILES['image']['tmp_name'], "../Guest side/Gallery/" . $image_name)) {
            $update_fields[] = "image='$image_name'";
        }
    }

    // --- Brochure (PDF) Upload Logic ---
    if (!empty($_FILES['brochure']['name'])) {
        $pdf_name = time() . "_doc_" . $_FILES['brochure']['name'];
        // PDF મોટેભાગે રૂટ અથવા કોઈ ડોક્યુમેન્ટ ફોલ્ડરમાં હોય છે, અહીં 'Gallery' ની બહાર રાખ્યું છે
        if(move_uploaded_file($_FILES['brochure']['tmp_name'], "../Guest side/" . $pdf_name)) {
            $update_fields[] = "brochure_path='$pdf_name'";
        }
    }

    if (!empty($id)) {
        // UPDATE
        $query = "UPDATE \"Guest_User_DB\".ashwariyam_bgremove SET " . implode(', ', $update_fields) . " WHERE id=$id";
    } else {
        // INSERT
        $final_image = isset($image_name) ? $image_name : "";
        $final_pdf = isset($pdf_name) ? $pdf_name : "";
        $query = "INSERT INTO \"Guest_User_DB\".ashwariyam_bgremove (title, image, brochure_path) VALUES ('$title', '$final_image', '$final_pdf')";
    }

    if (pg_query($conn, $query)) {
        // સફળતાપૂર્વક સેવ થયા પછી પાછા એડમિન પેજ પર જશે
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        echo "Error: " . pg_last_error($conn);
    }
}
?>