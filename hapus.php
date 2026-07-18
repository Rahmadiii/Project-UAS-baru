<?php

session_start();

include("../config/koneksi.php");

if(!isset($_SESSION['login']))
{
header("Location: ../auth/login.php");
}

$id=$_GET['id'];

$query=mysqli_query($conn,

"DELETE FROM event WHERE id='$id'");

if($query)
{

echo "<script>

alert('Data berhasil dihapus');

window.location='index.php';

</script>";

}

else
{

echo "

<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<script>

Swal.fire({

icon:'success',

title:'Berhasil',

text:'Event berhasil ditambahkan'

}).then(()=>{

window.location='index.php';

});

</script>

";
}

?>