<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
| File : event/index.php
|--------------------------------------------------------------------------
*/

require_once("../config/config.php");

cekLogin();

$query = mysqli_query($conn,"
SELECT *
FROM event
ORDER BY tanggal DESC,id DESC
");
$totalEvent = mysqli_num_rows($query);

include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/navbar.php");
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">

                <i class="bi bi-calendar-event-fill text-primary"></i>

                Data Event

            </h3>

            <small class="text-muted">

                Kelola seluruh event kampus

            </small>

        </div>

        <a
            href="tambah.php"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Tambah Event

        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                <i class="bi bi-table"></i>

                Daftar Event

            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="datatable"
                    class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>

                            <th width="60">No</th>

                            <th width="100">Poster</th>

                            <th>Nama Event</th>

                            <th>Kategori</th>

                            <th>Tanggal</th>

                            <th>Lokasi</th>

                            <th>Status</th>

                            <th width="180">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    <tbody>

<?php

$no = 1;

while($data = mysqli_fetch_assoc($query)){

?>

<tr>

<td>

<?= $no++; ?>

</td>

<td>

<?php

$poster = "../assets/uploads/" . $data['poster'];

if(file_exists($poster)){

?>

<img
src="<?= $poster; ?>"
class="poster">

<?php

}else{

?>

<img
src="../assets/uploads/default.png"
class="poster">

<?php

}

?>

</td>

<td>

<b>

<?= htmlspecialchars($data['nama_event']); ?>

</b>

<br>

<small class="text-muted">

<?= $data['kuota']; ?>

 Peserta

</small>

</td>

<td>

<span class="badge bg-info">

<?= $data['kategori']; ?>

</span>

</td>

<td>

<?= tanggalIndonesia($data['tanggal']); ?>

<br>

<small>

<?= substr($data['waktu'],0,5); ?>

 WIB

</small>

</td>

<td>

<?= htmlspecialchars($data['lokasi']); ?>

</td>

<td>

<?= badgeStatus($data['status']); ?>

</td>

<td>  
    <a
href="detail.php?id=<?= $data['id']; ?>"
class="btn btn-info btn-sm"
title="Detail">

<i class="bi bi-eye-fill"></i>

</a>

<a
href="edit.php?id=<?= $data['id']; ?>"
class="btn btn-warning btn-sm"
title="Edit">

<i class="bi bi-pencil-square"></i>

</a>

<a
href="#"
onclick="konfirmasiHapus('hapus.php?id=<?= $data['id']; ?>')"
class="btn btn-danger btn-sm"
title="Hapus">

<i class="bi bi-trash-fill"></i>

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-lg-8">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

<i class="bi bi-bar-chart-fill"></i>

Ringkasan Event

</h5>

</div>

<div class="card-body">

<p>

Total data event yang tersimpan pada sistem adalah

<b>

<?= $totalEvent; ?>

</b>

event.

</p>

<p>

Gunakan tombol

<b>

Tambah Event

</b>

untuk menambahkan kegiatan kampus baru.

</p>

<div class="alert alert-info mb-0">

<i class="bi bi-lightbulb-fill"></i>

Klik ikon

<b>

👁

</b>

untuk melihat detail event.

Klik ikon

<b>

✏

</b>

untuk mengubah data.

Klik ikon

<b>

🗑

</b>

untuk menghapus data.

</div>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

<i class="bi bi-info-circle-fill"></i>

Informasi

</h5>

</div>

<div class="card-body">

<table class="table">

<tr>

<th>Total Event</th>

<td>

<?= $totalEvent; ?>

</td>

</tr>

<tr>

<th>Status</th>

<td>

Aktif

</td>

</tr>

<tr>

<th>Versi</th>

<td>

2.0

</td>

</tr>

<tr>

<th>Database</th>

<td>

MySQL

</td>

</tr>

</table>

</div>

</div>

</div>

</div>
</div>

<?php

include("../includes/footer.php");

?>  