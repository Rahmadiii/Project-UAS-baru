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

                <i class="bi bi-pencil-square text-warning"></i>

                Edit Event

            </h3>

            <small class="text-muted">

                Perbarui informasi event

            </small>

        </div>

        <a href="index.php" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-warning">

            <h5 class="mb-0 text-dark">

                Form Edit Event

            </h5>

        </div>

        <div class="card-body">

        <form
action="update.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= $data['id']; ?>">

<input
type="hidden"
name="poster_lama"
value="<?= $data['poster']; ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Nama Event

</label>

<input
type="text"
name="nama_event"
class="form-control"
value="<?= htmlspecialchars($data['nama_event']); ?>"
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

<option value="Seminar"
<?= $data['kategori']=="Seminar"?"selected":""; ?>>

Seminar

</option>

<option value="Workshop"
<?= $data['kategori']=="Workshop"?"selected":""; ?>>

Workshop

</option>

<option value="Lomba"
<?= $data['kategori']=="Lomba"?"selected":""; ?>>

Lomba

</option>

<option value="Pelatihan"
<?= $data['kategori']=="Pelatihan"?"selected":""; ?>>

Pelatihan

</option>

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
        value="<?= $data['tanggal']; ?>"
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
        value="<?= substr($data['waktu'],0,5); ?>"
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
        value="<?= htmlspecialchars($data['lokasi']); ?>"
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
        value="<?= $data['kuota']; ?>"
        min="1"
        required>

</div>
<div class="col-md-6 mb-3">

    <label class="form-label">

        Poster Saat Ini

    </label>

    <br>

    <?php

    $poster = "../assets/uploads/" . $data['poster'];

    if (!empty($data['poster']) && file_exists($poster)) {

    ?>

        <img
            id="preview"
            src="<?= $poster; ?>"
            class="img-thumbnail"
            style="width:220px;height:300px;object-fit:cover;">

    <?php

    } else {

    ?>

        <img
            id="preview"
            src="../assets/uploads/default.png"
            class="img-thumbnail"
            style="width:220px;height:300px;object-fit:cover;">

    <?php } ?>

</div>

<div class="col-md-6 mb-3">

    <label class="form-label">

        Ganti Poster (Opsional)

    </label>

    <input
        type="file"
        name="poster"
        id="poster"
        class="form-control"
        accept=".jpg,.jpeg,.png"
        onchange="previewPoster(event)">

    <small class="text-muted">

        Kosongkan jika tidak ingin mengganti poster.

    </small>

</div>
<div class="col-12 mb-3">

    <label class="form-label">

        Deskripsi Event

    </label>

    <textarea
        name="deskripsi"
        class="form-control"
        rows="5"
        required><?= htmlspecialchars($data['deskripsi']); ?></textarea>

</div>
<div class="col-md-6 mb-4">

    <label class="form-label">

        Status Event

    </label>

    <select
        name="status"
        class="form-select"
        required>

        <option value="Upcoming"
            <?= $data['status']=="Upcoming"?"selected":""; ?>>

            Upcoming

        </option>

        <option value="Berlangsung"
            <?= $data['status']=="Berlangsung"?"selected":""; ?>>

            Berlangsung

        </option>

        <option value="Selesai"
            <?= $data['status']=="Selesai"?"selected":""; ?>>

            Selesai

        </option>

    </select>

</div>
<div class="col-md-6 mb-4 d-flex align-items-end">

    <div class="w-100">

        <button
            type="submit"
            class="btn btn-warning w-100">

            <i class="bi bi-save"></i>

            Update Event

        </button>

    </div>

</div>

</div>

</form>
<script>

function previewPoster(event){

    const preview = document.getElementById("preview");

    if(event.target.files.length > 0){

        preview.src = URL.createObjectURL(event.target.files[0]);

    }

}

</script>

<?php

include("../includes/footer.php");

?>