add.php
<?php include_once('../_header.php'); ?>

<!-- CSS Flatpickr, Select2 & Custom CSS dari folder css/login.css -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link href="<?=base_url('css/login.css');?>" rel="stylesheet">

<!-- Panggil CKEditor versi 4.25.2-lts terbaru -->
<script src="https://cdn.ckeditor.com/4.25.2/standard/ckeditor.js"></script>

<div class="box">
    <h1>Rekam Medis</h1>
    <h4>
        <small>Tambah Data Rekam Medis</small>
        <div class="pull-right">
            <a href="data.php" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-chevron-left"></i> Kembali</a>
        </div>
    </h4>
    <div class="row">
        <div class="col-lg-6 col-lg-offset-3">
            <form action="proses.php" method="post">
                
                <!-- 1. Pasien -->
                <div class="form-group">
                    <label for="pasien">Nama Pasien</label>
                    <select name="id_pasien" id="pasien" class="form-control" required>
                        <option value="">- Pilih Pasien -</option>
                        <?php
                        $sql_pasien = mysqli_query($con, "SELECT * FROM tb_pasien") or die(mysqli_error($con));
                        while ($data_pasien = mysqli_fetch_array($sql_pasien)) {
                            echo '<option value="'.$data_pasien['id_pasien'].'">'.$data_pasien['nama_pasien'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- 2. Dokter -->
                <div class="form-group">
                    <label for="dokter">Nama Dokter</label>
                    <select name="id_dokter" id="dokter" class="form-control" required>
                        <option value="">- Pilih Dokter -</option>
                        <?php
                        $sql_dokter = mysqli_query($con, "SELECT * FROM tb_dokter") or die(mysqli_error($con));
                        while ($data_dokter = mysqli_fetch_array($sql_dokter)) {
                            echo '<option value="'.$data_dokter['id_dokter'].'">'.$data_dokter['nama_dokter'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- 3. Poli -->
                <div class="form-group">
                    <label for="poli">Poli</label>
                    <select name="id_poli" id="poli" class="form-control" required>
                        <option value="">- Pilih Poli -</option>
                        <?php
                        $sql_poli = mysqli_query($con, "SELECT * FROM tb_poliklinik") or die(mysqli_error($con));
                        while ($data_poli = mysqli_fetch_array($sql_poli)) {
                            echo '<option value="'.$data_poli['id_poli'].'">'.$data_poli['nama_poli'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- 4. Keluhan (Menggunakan CKEditor) -->
                <div class="form-group">
                    <label for="keluhan">Keluhan</label>
                    <textarea name="keluhan" id="keluhan" class="form-control" rows="2" required></textarea>
                </div>

                <!-- 5. Diagnosa (Textarea biasa tanpa CKEditor) -->
                <div class="form-group">
                    <label for="diagnosa">Diagnosa</label>
                    <textarea name="diagnosa" id="diagnosa" class="form-control" rows="2" required></textarea>
                </div>

                <!-- 6. Obat -->
                <div class="form-group">
                    <label for="obat">Obat (Ketik untuk mencari nama obat)</label>
                    <select name="obat[]" id="obat" class="form-control" multiple required>
                        <?php
                        $sql_obat = mysqli_query($con, "SELECT * FROM tb_obat") or die(mysqli_error($con));
                        while ($data_obat = mysqli_fetch_array($sql_obat)) {
                            echo '<option value="'.$data_obat['id'].'">'.$data_obat['nama_obat'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- 7. Tanggal Periksa -->
                <div class="form-group">
                    <label for="tgl">Tanggal Periksa</label>
                    <input type="text" name="tgl" id="tgl" class="form-control" value="<?=date('Y-m-d')?>" required>
                </div>
                
                <div class="form-group pull-right">
                    <button type="reset" class="btn btn-default">Reset</button>
                    <input type="submit" name="add" value="Simpan" class="btn btn-success">
                </div>
            </form>   
        </div>   
    </div>
</div> 

<!-- JS Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
    // Flatpickr Tanggal
    flatpickr("#tgl", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "j F Y",
        locale: "id",
        monthSelectorType: "dropdown"
    });

    // Inisialisasi Select2 dan CKEditor setelah dokumen siap
    $(document).ready(function() {
        $('#pasien, #dokter, #poli, #obat').select2({
            width: '100%',
            placeholder: "Pilih / Ketik untuk mencari..."
        });

        // Inisialisasi CKEditor HANYA untuk Keluhan
        CKEDITOR.replace('keluhan', {
            uiColor: '#ec971f'
        });
    });
</script>

<?php include_once('../_footer.php'); ?>
data.php
<?php include_once('../_header.php'); ?>

<div class="box">
    <h1>Rekam Medis</h1>
    <h4>
        <small>Data Rekam Medis</small>
        <div class="pull-right">
            <a href="" class="btn btn-default btn-xs"><i class="glyphicon glyphicon-refresh"></i></a>
            <a href="add.php" class="btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i> Tambah Rekam Medis</a>
        </div>
    </h4>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover" id="rekam_medis">
            <thead>
                <tr>
                    <th width="4%" class="text-center">No.</th>
                    <th width="11%">Tanggal</th>
                    <th>Nama Pasien</th>
                    <th>Nama Dokter</th>
                    <th>Poli</th>
                    <th>Keluhan</th>
                    <th>Diagnosa</th>
                    <th>Obat</th>
                    <th width="6%" class="text-center"><i class="glyphicon glyphicon-cog"></i></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                
                $query = "SELECT * FROM tb_rekammedis 
                          JOIN tb_pasien ON tb_rekammedis.id_pasien = tb_pasien.id_pasien 
                          JOIN tb_dokter ON tb_rekammedis.id_dokter = tb_dokter.id_dokter 
                          JOIN tb_poliklinik ON tb_rekammedis.id_poli = tb_poliklinik.id_poli";
                
                $sql_rm = mysqli_query($con, $query) or die(mysqli_error($con));
                
                if (mysqli_num_rows($sql_rm) > 0) {
                    while ($data = mysqli_fetch_array($sql_rm)) { ?>
                        <tr>
                            <td align="center"><?=$no++ ?>.</td>
                            <td><?=(tgl_indo($data['tgl_periksa'])) ?></td>
                            <td><strong><?=$data['nama_pasien'] ?></strong></td>
                            <td><?=$data['nama_dokter'] ?></td>
                            <td><?=$data['nama_poli'] ?></td>
                            <td><?=$data['keluhan'] ?></td>
                            <td><?=$data['diagnosa'] ?></td>
                            <td>
                                <?php
                                $id_rm = $data['id_rm'];
                                $sql_obat = mysqli_query($con, "SELECT * FROM tb_rm_obat JOIN tb_obat ON tb_rm_obat.id_obat = tb_obat.id WHERE id_rm = '$id_rm'") or die(mysqli_error($con));
                                while ($data_obat = mysqli_fetch_array($sql_obat)) {
                                    echo '- ' . $data_obat['nama_obat'] . '<br>';
                                }
                                ?>
                            </td>
                            <td align="center">
                                <a href="del.php?id=<?=$data['id_rm']?>" onclick="return confirm('Yakin ingin menghapus data rekam medis ini?')" class="btn btn-danger btn-xs" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    echo "<tr><td colspan=\"9\" align=\"center\">Belum ada data rekam medis.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <script type="text/javascript">
    $(document).ready(function() {
        $('#rekam_medis').DataTable({
            columnDefs: [
               { 
                "searchable": false,
                "orderable": false,
                "targets": 8
            }
        ],
        });
    });
    </script>
</div>

<?php include_once('../_footer.php'); ?>
del.php
<?php
require_once "../_config/config.php";
mysqli_query($con, "DELETE FROM tb_rekammedis WHERE id_rm = '$_GET[id]'") or die(mysqli_error($con));
echo "<script>window.location='data.php';</script>";
?>
proses.php
<?php
// Pastikan path ini benar sesuai struktur folder (_asseth) milikmu
require_once "../_config/config.php";
require "../_asseth/libs/vendor/autoload.php";

use Ramsey\Uuid\Uuid;

if (isset($_POST['add'])) {
    
    // 1. Validasi sederhana: pastikan field utama dan obat tidak kosong
    if (empty($_POST['id_pasien']) || empty($_POST['id_dokter']) || empty($_POST['id_poli']) || empty($_POST['obat'])) {
        echo "<script>alert('Harap isi semua field dan pilih obat!'); window.history.back();</script>";
        exit;
    }

    // 2. Mulai Transaction (Menjaga data agar tidak setengah-setengah/korup)
    mysqli_begin_transaction($con);

    try {
        $uuid = Uuid::uuid4()->toString();
        $pasien   = $_POST['id_pasien'];
        $dokter   = $_POST['id_dokter'];
        $poli     = $_POST['id_poli'];
        $keluhan  = $_POST['keluhan'];
        $diagnosa = $_POST['diagnosa'];
        $tgl      = $_POST['tgl'];

        // 3. Prepared Statement untuk Rekam Medis (100% Aman dari SQL Injection)
        $stmt = $con->prepare("INSERT INTO tb_rekammedis (id_rm, id_pasien, keluhan, id_dokter, diagnosa, id_poli, tgl_periksa) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $uuid, $pasien, $keluhan, $dokter, $diagnosa, $poli, $tgl);
        $stmt->execute();

        // 4. Prepared Statement untuk Relasi Obat (Looping banyak obat)
        $stmt_obat = $con->prepare("INSERT INTO tb_rm_obat (id_rm, id_obat) VALUES (?, ?)");
        foreach ($_POST['obat'] as $id_obat) {
            $stmt_obat->bind_param("ss", $uuid, $id_obat);
            $stmt_obat->execute();
        }

        // Jika semua proses di atas sukses tanpa error, simpan permanen ke database
        mysqli_commit($con);
        
        echo "<script>alert('Data rekam medis berhasil disimpan!'); window.location='data.php';</script>";

    } catch (Exception $e) {
        // Jika ada satu saja yang gagal, batalkan seluruh penyimpanan (Rollback)
        mysqli_rollback($con);
        echo "<script>alert('Gagal menyimpan data. Terjadi kesalahan sistem!'); window.history.back();</script>";
    }
}
?>