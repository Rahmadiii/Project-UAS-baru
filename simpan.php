<?php

require_once("../config/config.php");

cekLogin();

/*
|--------------------------------------------------------------------------
| Pastikan request berasal dari form POST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Ambil Data Form
|--------------------------------------------------------------------------
*/

$nama_event = mysqli_real_escape_string($conn, $_POST['nama_event']);
$kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
$tanggal    = $_POST['tanggal'];
$waktu      = $_POST['waktu'];
$lokasi     = mysqli_real_escape_string($conn, $_POST['lokasi']);
$kuota      = (int) $_POST['kuota'];
$deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$status     = mysqli_real_escape_string($conn, $_POST['status']);

/*
|--------------------------------------------------------------------------
| Default Poster
|--------------------------------------------------------------------------
*/

$poster = "default.png";

/*
|--------------------------------------------------------------------------
| Upload Poster (Opsional)
|--------------------------------------------------------------------------
*/

if (isset($_FILES['poster']) && $_FILES['poster']['error'] == UPLOAD_ERR_OK) {

    $namaFile = $_FILES['poster']['name'];
    $tmpFile  = $_FILES['poster']['tmp_name'];
    $ukuran   = $_FILES['poster']['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = array("jpg", "jpeg", "png");

    // Validasi ekstensi
    if (!in_array($ext, $allowed)) {
        die("Format poster harus JPG, JPEG atau PNG.");
    }

    // Maksimal 2 MB
    if ($ukuran > 2 * 1024 * 1024) {
        die("Ukuran poster maksimal 2 MB.");
    }

    // Nama file baru
    $poster = date("YmdHis") . "_" . uniqid() . "." . $ext;

    // Upload
    if (!move_uploaded_file($tmpFile, "../assets/uploads/" . $poster)) {
        die("Gagal mengupload poster.");
    }
}

/*
|--------------------------------------------------------------------------
| Simpan ke Database
|--------------------------------------------------------------------------
*/

$sql = "INSERT INTO event
(
    nama_event,
    kategori,
    tanggal,
    waktu,
    lokasi,
    kuota,
    poster,
    deskripsi,
    status
)
VALUES
(
    '$nama_event',
    '$kategori',
    '$tanggal',
    '$waktu',
    '$lokasi',
    '$kuota',
    '$poster',
    '$deskripsi',
    '$status'
)";

$query = mysqli_query($conn, $sql);

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

if ($query) {

    header("Location: index.php?success=1");
    exit;

} else {

    die("Gagal menyimpan data : " . mysqli_error($conn));

}

?>