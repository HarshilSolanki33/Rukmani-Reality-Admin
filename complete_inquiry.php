<?php
include "db.php";

if(isset($_POST['id'])){

$id = $_POST['id'];

$query = 'DELETE FROM "Guest_User_DB".inquiries WHERE id=$1';

$result = pg_query_params($conn,$query,array($id));

if($result){
echo "success";
}else{
echo "error";
}

}
?>