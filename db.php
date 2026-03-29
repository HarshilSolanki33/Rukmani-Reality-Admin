<?php
$host = "localhost";
$port = "5432";
$dbname = "postgres";      // database name (je screenshot ma che)
$user = "postgres";        // default superuser (tame use karo cho)
$password = "Heet@123";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo "Connection failed: " . pg_last_error($conn);
    exit;
}

// Aa query use kar:
$query = 'SELECT * FROM "Guest_User_DB".indexpage_projects ORDER BY id ASC';
$result = pg_query($conn, $query);

if (!$result) {
    die("Query failed: " . pg_last_error($conn));
}
?>
