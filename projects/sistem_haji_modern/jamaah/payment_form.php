<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$id=(int)($_GET['id'] ?? 0); $jId=(int)($_GET['jamaah_id'] ?? 0);
if($id>0){$s=$pdo->prepare('SELECT * FROM pembayaran WHERE id=?');$s->execute([$id]);$p=$s->fetch();if(!$p){header('Location:list.php');exit;}$jId=(int)$p['jamaah_id'];}else{$p=['id'=>0,'tanggal'=>date('Y-m-d'),'jumlah'=>'','metode'=>'Transfer Bank','jenis_pembayaran'=>'Cicilan','keterangan'=>''];}
$j=$pdo->prepare('SELECT nama_lengkap,no_pendaftaran FROM jamaah WHERE id=?');$j->execute([$jId]);$jamaah=$j->fetch();if(!$jamaah){header('Location:list.php');exit;}
$pageTitle=$id?'Edit Pembayaran':'Tambah Pembayaran';include __DIR__.'/../includes/header.php';
?>
<div class="panel" style="max-width:760px">
 <div class="panel-title"><?= $id?'Edit Pembayaran':'Tambah Pembayaran' ?> <a href="detail.php?id=<?=$jId?>" class="btn-secondary" style="padding:6px 12px;font-size:12px">Kembali</a></div>
 <p style="margin-bottom:18px"><b><?=e($jamaah['nama_lengkap'])?></b> <span style="color:var(--text-400)">(<?=e($jamaah['no_pendaftaran'])?>)</span></p>
 <form method="POST" action="payment_save.php"><input type="hidden" name="id" value="<?=$p['id']?>"><input type="hidden" name="jamaah_id" value="<?=$jId?>">
 <div class="form-grid">
  <div class="form-group"><label>Tanggal Pembayaran</label><input type="date" name="tanggal" required value="<?=e($p['tanggal'])?>"></div>
  <div class="form-group"><label>Jumlah (Rp)</label><input type="number" name="jumlah" required min="1" value="<?=e($p['jumlah'])?>"></div>
  <div class="form-group"><label>Jenis Pembayaran</label><select name="jenis_pembayaran"><option <?= $p['jenis_pembayaran']=='DP'?'selected':''?>>DP</option><option <?= $p['jenis_pembayaran']=='Cicilan'?'selected':''?>>Cicilan</option><option <?= $p['jenis_pembayaran']=='Pelunasan'?'selected':''?>>Pelunasan</option></select></div>
  <div class="form-group"><label>Metode</label><select name="metode"><option <?= $p['metode']=='Transfer Bank'?'selected':''?>>Transfer Bank</option><option <?= $p['metode']=='Cash'?'selected':''?>>Cash</option><option <?= $p['metode']=='EDC'?'selected':''?>>EDC</option><option <?= $p['metode']=='Lainnya'?'selected':''?>>Lainnya</option></select></div>
  <div class="form-group full"><label>Keterangan</label><input type="text" name="keterangan" value="<?=e($p['keterangan'])?>" placeholder="Contoh: Pembayaran Juli"></div>
  <div class="form-actions"><button class="btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Simpan</button><a href="detail.php?id=<?=$jId?>" class="btn-secondary">Batal</a></div>
 </div></form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
