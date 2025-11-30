<?php
$host = 'localhost';
$dbname = 'shabar_tour';
$user = 'postgres';
$password = ' ';
$conn = pg_connect("host=$host dbname=$dbname user=$user
password=$password");
if (!$conn) {
die("Koneksi gagal: " . pg_last_error());
}
// Set search_path ke shabar_tour
pg_query($conn,
"SET search_path TO public");
?>