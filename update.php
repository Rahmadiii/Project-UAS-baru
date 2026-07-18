<?php

require_once("../config/config.php");

cekLogin();

if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("Location:index.php");
    exit;
}

$id          = (int)$_POST['id'];
$poster_lama = $_POST['poster_lama'];

$nama_event = mysqli_real_escape_string($conn, $_POST['nama_event']);
$kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
$tanggal    = $_POST['tanggal'];
$waktu      = $_POST['waktu'];
$lokasi     = mysqli_real_escape_string($conn, $_POST['lokasi']);
$kuota      = (int)$_POST['kuota'];
$deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$status     = mysqli_real_escape_string($conn, $_POST['status']);

$poster = $poster_lama;
/*
|--------------------------------------------------------------------------
| Upload Poster Baru
|--------------------------------------------------------------------------
*/

if (isset($_FILES['poster']) && $_FILES['poster']['error'] == UPLOAD_ERR_OK) {

    $namaFile = $_FILES['poster']['name'];
    $tmpFile  = $_FILES['poster']['tmp_name'];
    $ukuran   = $_FILES['poster']['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = array("jpg", "jpeg", "png");

    if (!in_array($ext, $allowed)) {
        die("Format gambar harus JPG, JPEG atau PNG.");
    }

    if ($ukuran > 2 * 1024 * 1024) {
        die("Ukuran gambar maksimal 2 MB.");
    }

    $poster = date("YmdHis") . "_" . uniqid() . "." . $ext;

    if (!move_uploaded_file($tmpFile, "../assets/uploads/" . $poster)) {
        die("Upload poster gagal.");
    }

    if ($poster_lama != "default.png") {

        $fileLama = "../assets/uploads/" . $poster_lama;

        if (file_exists($fileLama)) {
            unlink($fileLama);
        }

    }

}
$sql = "UPDATE event SET

nama_event = '$nama_event',
kategori   = '$kategori',
tanggal    = '$tanggal',
waktu      = '$waktu',
lokasi     = '$lokasi',
kuota      = '$kuota',
poster     = '$poster',
deskripsi  = '$deskripsi',
status     = '$status'

WHERE id = '$id'";
$query = mysqli_query($conn, $sql);

if ($query) {

    header("Location:index.php?update=success");
    exit;

} else {

    die("Gagal mengupdate data : " . mysqli_error($conn));

}

?>