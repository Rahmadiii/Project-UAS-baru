<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
|--------------------------------------------------------------------------
| File : event/tambah.php
|--------------------------------------------------------------------------
*/

require_once("../config/config.php");

cekLogin();

include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/navbar.php");
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">

                <i class="bi bi-plus-circle-fill text-primary"></i>

                Tambah Event

            </h3>

            <small class="text-muted">

                Tambahkan kegiatan kampus baru

            </small>

        </div>

        <a href="index.php" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                Form Tambah Event

            </h5>

        </div>

        <div class="card-body">

            <form
    action="simpan.php"
    method="POST"
    enctype="multipart/form-data"
    onsubmit="return testSubmit();">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Nama Event

                        </label>

                        <input
                            type="text"
                            name="nama_event"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Kategori

                        </label>

                        <select
                            name="kategori"
                            class="form-select"
                            required>

                            <option value="">-- Pilih Kategori --</option>

                            <option value="Seminar">Seminar</option>

                            <option value="Workshop">Workshop</option>

                            <option value="Lomba">Lomba</option>

                            <option value="Pelatihan">Pelatihan</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Tanggal

                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Waktu

                        </label>

                        <input
                            type="time"
                            name="waktu"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Lokasi

                        </label>

                        <input
                            type="text"
                            name="lokasi"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Kuota Peserta

                        </label>

                        <input
                            type="number"
                            name="kuota"
                            class="form-control"
                            min="1"
                            required>

                    </div>

                                        <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Poster Event

                        </label>

                        <input
                            type="file"
                            name="poster"
                            id="poster"
                            class="form-control"
                            accept=".jpg,.jpeg,.png"
                            onchange="previewPoster(event)">

                        <small class="text-muted">

                            Format: JPG, JPEG, PNG (Maksimal 2 MB)

                        </small>

                    </div>

                    <div class="col-md-6 mb-3 text-center">

                        <label class="form-label d-block">

                            Preview Poster

                        </label>

                        <img
                            id="preview"
                            src="../assets/uploads/default.png"
                            class="img-thumbnail"
                            style="width:220px;height:280px;object-fit:cover;">

                    </div>

                    <div class="col-12 mb-3">

                        <label class="form-label">

                            Deskripsi Event

                        </label>

                        <textarea
                            name="deskripsi"
                            class="form-control"
                            rows="5"
                            placeholder="Masukkan deskripsi event..."
                            required></textarea>

                    </div>

                    <div class="col-md-6 mb-4">

                        <label class="form-label">

                            Status Event

                        </label>

                        <select
                            name="status"
                            class="form-select"
                            required>

                            <option value="Upcoming">

                                Upcoming

                            </option>

                            <option value="Berlangsung">

                                Berlangsung

                            </option>

                            <option value="Selesai">

                                Selesai

                            </option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-4 d-flex align-items-end">

                        <div class="w-100">

                            <button
                                type="submit"
                                class="btn btn-primary w-100">

                                <i class="bi bi-save"></i>

                                Simpan Event

                            </button>

                        </div>

                    </div>

                    <div class="col-12">

                        <a
                            href="index.php"
                            class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>

                            Kembali

                        </a>

                        <button
                            type="reset"
                            class="btn btn-warning"
                            onclick="resetPreview()">

                            <i class="bi bi-arrow-clockwise"></i>

                            Reset

                        </button>

                    </div>
                                    </div>

            </form>

        </div>

    </div>

</div>

<script>

function previewPoster(event){

    const preview = document.getElementById("preview");

    if(event.target.files.length > 0){

        preview.src = URL.createObjectURL(event.target.files[0]);

    }

}

function resetPreview(){

    document.getElementById("preview").src="../assets/uploads/default.png";

    document.getElementById("poster").value="";

}
function testSubmit(){

    alert("FORM TERKIRIM");

    return true;

}
</script>

<?php

include("../includes/footer.php");

?>