<?php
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

<!-- ================= MODAL TAMBAH (HANYA 1x) ================= -->
<div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Isi</label>
                        <textarea class="form-control" name="isi" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- ================= END MODAL TAMBAH ================= -->


<script>
$(document).ready(function () {
    load_data();

    function load_data(hlm = 1) {
        $.ajax({
            url: "article_data.php",
            method: "POST",
            data: { hlm: hlm },
            success: function (data) {
                $("#article_data").html(data);
            }
        })
    }
    $(document).on('click', '.halaman', function(){
    var hlm = $(this).attr("id");
    load_data(hlm);
});
});
</script>

<?php
/* ===================== SIMPAN / UPDATE ===================== */
if (isset($_POST['simpan'])) {

    $judul     = $_POST['judul'];
    $isi       = $_POST['isi'];
    $tanggal   = date("Y-m-d H:i:s");
    $username  = $_SESSION['username'];
    $gambar    = '';

    if (!empty($_FILES['gambar']['name'])) {
        $upload = upload_foto($_FILES['gambar']);
        if ($upload['status']) {
            $gambar = $upload['message'];
        } else {
            echo "<script>alert('{$upload['message']}');</script>";
            exit;
        }
    }

    // INSERT
    $stmt = $conn->prepare(
        "INSERT INTO article (judul, isi, gambar, tanggal, username)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);

    if ($stmt->execute()) {
        echo "<script>alert('Simpan data sukses');location='admin.php?page=article';</script>";
    } else {
        echo "<script>alert('Simpan data gagal');</script>";
    }

    $stmt->close();
    $conn->close();
}

/* ===================== HAPUS ===================== */
if (isset($_POST['hapus'])) {

    $id     = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar && file_exists("img/$gambar")) {
        unlink("img/$gambar");
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Hapus data sukses');location='admin.php?page=article';</script>";
    } else {
        echo "<script>alert('Hapus data gagal');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
