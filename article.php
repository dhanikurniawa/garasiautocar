<?php
session_start();
include "koneksi.php";
include "upload_foto.php";
?>

<div class="container mt-3">

    <!-- Button Tambah -->
    <button type="button" class="btn btn-secondary mb-3"
        data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Article
    </button>

    <!-- DATA TABLE (AJAX) -->
    <div class="table-responsive" id="article_data"></div>

</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>
                <textarea name="isi" class="form-control mb-2" rows="4" placeholder="Isi" required></textarea>
                <input type="file" name="gambar" class="form-control">
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button name="tambah" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function load_data(hlm = 1) {
    $.ajax({
        url: "article_data.php",
        method: "POST",
        data: { hlm: hlm },
        success: function (data) {
            $("#article_data").html(data);
        }
    });
}

$(document).ready(function () {
    load_data();

    $(document).on('click', '.halaman', function(){
        load_data($(this).attr("id"));
    });

    // 🔥 HAPUS FIX
    $(document).on("submit", ".form-hapus", function(e){
        e.preventDefault();

        $.ajax({
            url: "article_data.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res){
                if(res.status === "ok"){
                    $(".modal").modal("hide");
                    load_data();
                }
            }
        });
    });

    // 🔥 EDIT FIX
    $(document).on("submit", ".form-edit", function(e){
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "article_data.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(){
                $(".modal").modal("hide");
                load_data();
            }
        });
    });
});
</script>


<?php
/* ===================== TAMBAH ===================== */
if (isset($_POST['tambah'])) {

    $judul    = $_POST['judul'];
    $isi      = $_POST['isi'];
    $tanggal  = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar   = '';

    if (!empty($_FILES['gambar']['name'])) {
        $upload = upload_foto($_FILES['gambar']);
        if ($upload['status']) {
            $gambar = $upload['message'];
        } else {
            echo "<script>alert('{$upload['message']}');</script>";
            exit;
        }
    }

    $stmt = $conn->prepare(
        "INSERT INTO article (judul, isi, gambar, tanggal, username)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
    $stmt->execute();

    echo "<script>alert('Article berhasil ditambahkan');location='admin.php?page=article';</script>";
}
?>
