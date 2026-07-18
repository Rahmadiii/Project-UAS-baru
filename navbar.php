<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
| File : includes/navbar.php
|--------------------------------------------------------------------------
*/

$namaAdmin = isset($_SESSION['nama']) ? $_SESSION['nama'] : "Administrator";

date_default_timezone_set("Asia/Jakarta");

$tanggal = date("d F Y");
$jam = date("H:i");
?>

<div class="content">

    <div class="topbar">

        <div>

            <h3 class="mb-1">
                <i class="bi bi-mortarboard-fill text-primary"></i>
                Smart Event Campus
            </h3>

            <small class="text-muted">
                Sistem Informasi Manajemen Event Kampus
            </small>

        </div>

        <div class="text-end">

            <div>

                <span class="badge bg-primary">

                    <i class="bi bi-person-circle"></i>

                    <?= $namaAdmin; ?>

                </span>

            </div>

            <small class="text-muted">

                <i class="bi bi-calendar3"></i>

                <?= $tanggal; ?>

                |

                <i class="bi bi-clock"></i>

                <?= $jam; ?> WIB

            </small>

        </div>

    </div>