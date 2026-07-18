<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
| File : config/koneksi.php
|--------------------------------------------------------------------------
*/

$host     = "localhost";
$username = "root";
$password = "";
$database = "smart_event";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

date_default_timezone_set("Asia/Jakarta");
?>