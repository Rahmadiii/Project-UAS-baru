<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
| File : includes/footer.php
|--------------------------------------------------------------------------
*/
?>

<footer class="footer mt-5">

    <hr>

    <p class="mb-0">

        &copy; <?= date("Y"); ?>

        Smart Event Campus

    </p>

    <small>

        Developed with Madi using PHP Native & Bootstrap 5

    </small>

</footer>

</div>

<!-- JQuery -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){

    if($("#datatable").length){

        $("#datatable").DataTable({

            language:{

                search:"Cari :",

                lengthMenu:"Tampilkan _MENU_ data",

                info:"Menampilkan _START_ - _END_ dari _TOTAL_ data",

                paginate:{

                    previous:"←",

                    next:"→"

                },

                zeroRecords:"Data tidak ditemukan"

            }

        });

    }

});

function konfirmasiHapus(url){

    Swal.fire({

        title:"Hapus Data?",

        text:"Data yang dihapus tidak dapat dikembalikan.",

        icon:"warning",

        showCancelButton:true,

        confirmButtonColor:"#dc3545",

        cancelButtonColor:"#6c757d",

        confirmButtonText:"Ya, Hapus",

        cancelButtonText:"Batal"

    }).then((result)=>{

        if(result.isConfirmed){

            window.location=url;

        }

    });

}

</script>

</body>

</html>