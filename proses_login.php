<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
| File : auth/proses_login.php
|--------------------------------------------------------------------------
*/

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../config/config.php");

cekSudahLogin();

if ($_SERVER['REQUEST_METHOD'] != "POST") {
    redirect("auth/login.php");
}

if (!isset($_POST['login'])) {
    redirect("auth/login.php");
}

$username = esc($_POST['username']);
$password = hash("sha256", $_POST['password']);

$sql = "SELECT * FROM admin
        WHERE username='$username'
        AND password='$password'
        LIMIT 1";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Query Error : " . mysqli_error($conn));
}

if (mysqli_num_rows($query) == 1) {

    $admin = mysqli_fetch_assoc($query);

    session_regenerate_id(true);

    $_SESSION['login']      = true;
    $_SESSION['id_admin']   = $admin['id'];
    $_SESSION['nama']       = $admin['nama'];
    $_SESSION['username']   = $admin['username'];
    $_SESSION['login_time'] = time();

    header("Location: " . BASE_URL . "dashboard/index.php");
    exit;

} else {

    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    <script>
    Swal.fire({
        icon:'error',
        title:'Login Gagal',
        text:'Username atau Password salah'
    }).then(function(){
        window.location='login.php';
    });
    </script>
    ";

}
?>