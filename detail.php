<?php

require_once("../config/config.php");

cekLogin();

if (!isset($_GET['id'])) {

    header("Location:index.php");
    exit;

}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM event WHERE id='$id'");

if (mysqli_num_rows($query) == 0) {

    die("Data event tidak ditemukan.");

}

$data = mysqli_fetch_assoc($query);

include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/navbar.php");

?>
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">

                <i class="bi bi-eye-fill text-primary"></i>

                Detail Event

            </h3>

            <small class="text-muted">

                Informasi lengkap event kampus

            </small>

        </div>

        <a href="index.php" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                <?= htmlspecialchars($data['nama_event']); ?>

            </h5>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-lg-4 text-center">
    <?php

$poster = "../assets/uploads/" . $data['poster'];

if (!empty($data['poster']) && file_exists($poster)) {

?>

<img
src="<?= $poster; ?>"
class="img-fluid rounded shadow"
style="max-height:420px;object-fit:cover;">

<?php

} else {

?>

<img
src="../assets/uploads/default.png"
class="img-fluid rounded shadow"
style="max-height:420px;object-fit:cover;">

<?php

}

?>

                </div>

                <div class="col-lg-8">

                <table class="table table-bordered">

<tr>

<th width="220">Nama Event</th>

<td><?= htmlspecialchars($data['nama_event']); ?></td>

</tr>

<tr>

<th>Kategori</th>

<td>

<span class="badge bg-info">

<?= htmlspecialchars($data['kategori']); ?>

</span>

</td>

</tr>

<tr>

<th>Tanggal</th>

<td><?= tanggalIndonesia($data['tanggal']); ?></td>

</tr>

<tr>

<th>Waktu</th>

<td><?= substr($data['waktu'],0,5); ?> WIB</td>

</tr>

<tr>

<th>Lokasi</th>

<td><?= htmlspecialchars($data['lokasi']); ?></td>

</tr>

<tr>

<th>Kuota</th>

<td><?= $data['kuota']; ?> Peserta</td>

</tr>

<tr>

<th>Status</th>

<td><?= badgeStatus($data['status']); ?></td>

</tr>

</table>
<div class="card mt-3">

<div class="card-header bg-light">

<b>Deskripsi Event</b>

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($data['deskripsi'])); ?>

</div>

</div>

<div class="mt-4">

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

<a
href="edit.php?id=<?= $data['id']; ?>"
class="btn btn-warning">

<i class="bi bi-pencil-square"></i>

Edit Event

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php

include("../includes/footer.php");

?>