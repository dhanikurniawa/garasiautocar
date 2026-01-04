<?php
include "koneksi.php";

/* ================== PAGINATION SETUP ================== */
$hlm = isset($_POST['hlm']) ? (int)$_POST['hlm'] : 1;
$limit = 3;
$limit_start = ($hlm - 1) * $limit;
$no = $limit_start + 1;

/* ================== DATA ================== */
$sql = "SELECT * FROM article 
        ORDER BY tanggal DESC 
        LIMIT $limit_start, $limit";
$hasil = $conn->query($sql);
?>

<table class="table table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th width="5%">No</th>
            <th width="25%">Judul</th>
            <th>Isi</th>
            <th width="15%">Gambar</th>
            <th width="10%">Aksi</th>
        </tr>
    </thead>
    <tbody>

        <?php while ($row = $hasil->fetch_assoc()) { ?>
            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <strong><?= htmlspecialchars($row["judul"]) ?></strong><br>
                    <small>
                        <?= $row["tanggal"] ?><br>
                        oleh <?= htmlspecialchars($row["username"]) ?>
                    </small>
                </td>

                <td><?= nl2br(htmlspecialchars($row["isi"])) ?></td>

                <td>
                    <?php if ($row["gambar"] && file_exists("img/" . $row["gambar"])) { ?>
                        <img src="img/<?= $row["gambar"] ?>" width="90" class="rounded">
                    <?php } else { ?>
                        <small class="text-muted">-</small>
                    <?php } ?>
                </td>

                <td>
                    <a href="#" class="badge rounded-pill text-bg-success"
                       data-bs-toggle="modal"
                       data-bs-target="#modalEdit<?= $row["id"] ?>">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <a href="#" class="badge rounded-pill text-bg-danger"
                       data-bs-toggle="modal"
                       data-bs-target="#modalHapus<?= $row["id"] ?>">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </td>
            </tr>

            <!-- ============ MODAL EDIT ============ -->
            <div class="modal fade" id="modalEdit<?= $row["id"] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Article</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form method="post" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                <input type="hidden" name="gambar_lama" value="<?= $row["gambar"] ?>">

                                <div class="mb-3">
                                    <label>Judul</label>
                                    <input type="text" class="form-control"
                                           name="judul"
                                           value="<?= htmlspecialchars($row["judul"]) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Isi</label>
                                    <textarea class="form-control" name="isi" rows="4" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Ganti Gambar</label>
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

            <!-- ============ MODAL HAPUS ============ -->
            <div class="modal fade" id="modalHapus<?= $row["id"] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Hapus Article</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form method="post">
                            <div class="modal-body">
                                Yakin hapus <strong><?= htmlspecialchars($row["judul"]) ?></strong>?
                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                <input type="hidden" name="gambar" value="<?= $row["gambar"] ?>">
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        <?php } ?>

    </tbody>
</table>

<?php
/* ================== TOTAL DATA ================== */
$sql_total = "SELECT COUNT(*) as total FROM article";
$result_total = $conn->query($sql_total);
$data_total = $result_total->fetch_assoc();
$total_records = $data_total['total'];

$jumlah_page = ceil($total_records / $limit);
?>

<p>Total article : <?= $total_records ?></p>

<nav>
    <ul class="pagination justify-content-end">
        <?php if ($hlm > 1) { ?>
            <li class="page-item halaman" id="<?= $hlm - 1 ?>">
                <a class="page-link">&laquo;</a>
            </li>
        <?php } ?>

        <?php for ($i = 1; $i <= $jumlah_page; $i++) { ?>
            <li class="page-item halaman <?= ($i == $hlm) ? 'active' : '' ?>" id="<?= $i ?>">
                <a class="page-link"><?= $i ?></a>
            </li>
        <?php } ?>

        <?php if ($hlm < $jumlah_page) { ?>
            <li class="page-item halaman" id="<?= $hlm + 1 ?>">
                <a class="page-link">&raquo;</a>
            </li>
        <?php } ?>
    </ul>
</nav>
