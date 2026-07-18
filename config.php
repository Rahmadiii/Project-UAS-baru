<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
| File : config/config.php
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
require_once __DIR__ . "/koneksi.php";

/*
|--------------------------------------------------------------------------
| Base URL
|--------------------------------------------------------------------------
|
| Ganti jika nama folder project berubah.
|
*/

define("BASE_URL", "http://localhost/smart-event-campus/");
/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

function redirect($path)
{
    header("Location: " . BASE_URL . $path);
    exit;
}

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

function cekLogin()
{
    if (!isset($_SESSION['login'])) {
        redirect("auth/login.php");
    }

    if (isset($_SESSION['login_time'])) {

        $timeout = 60 * 60; // 1 jam

        if ((time() - $_SESSION['login_time']) > $timeout) {

            session_unset();
            session_destroy();

            redirect("auth/login.php");

        }

    }
}


/*
|--------------------------------------------------------------------------
| Cek Sudah Login
|--------------------------------------------------------------------------
*/

function cekSudahLogin()
{
    if (isset($_SESSION['login'])) {
        redirect("dashboard/");
    }
}

/*
|--------------------------------------------------------------------------
| Escape String
|--------------------------------------------------------------------------
*/

function esc($data)
{
    global $conn;

    return mysqli_real_escape_string(
        $conn,
        htmlspecialchars(trim($data))
    );
}

/*
|--------------------------------------------------------------------------
| Format Tanggal Indonesia
|--------------------------------------------------------------------------
*/

function tanggalIndonesia($tanggal)
{
    $bulan = array(
        1 => "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    );

    $pecah = explode("-", $tanggal);

    return
        $pecah[2] . " " .
        $bulan[(int)$pecah[1]] . " " .
        $pecah[0];
}

/*
|--------------------------------------------------------------------------
| Badge Status
|--------------------------------------------------------------------------
*/

function badgeStatus($status)
{
    switch ($status) {

        case "Upcoming":
            return "<span class='badge bg-primary'>Upcoming</span>";

        case "Berlangsung":
            return "<span class='badge bg-success'>Berlangsung</span>";

        case "Selesai":
            return "<span class='badge bg-secondary'>Selesai</span>";

        default:
            return "<span class='badge bg-dark'>Unknown</span>";
    }
}