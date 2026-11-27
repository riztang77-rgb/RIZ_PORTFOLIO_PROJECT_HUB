<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$id = $_GET['id'] ?? null;
$data = [
    'no_pendaftaran'=>'', 'nama_lengkap'=>'', 'nik'=>'', 'no_kk'=>'', 'tempat_lahir'=>'',
    'tanggal_lahir'=>'', 'jenis_kelamin'=>'L', 'alamat'=>'', 'no_hp'=>'', 'email'=>'',
    'nama_kontak_darurat'=>'', 'hp_kontak_darurat'=>'', 'paket_id'=>'', 'status_pembayaran'=>'belum_bayar',
    'status_dokumen'=>'belum_lengkap', 'status_keberangkatan'=>'menunggu', 'catatan'=>'', 'email_verified_at'=>null, 'phone_verified_at'=>null
];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM jamaah WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $data = $found; $isEdit = true; }
}

$paketList = $pdo->query("SELECT id, nama_paket FROM paket ORDER BY nama_paket")->fetchAll();
$pageTitle = $isEdit ? 'Edit Jamaah' : 'Tambah Jamaah';
include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['success'])): ?><div class="notif-item notif-info" style="background:rgba(24,160,102,.08);border-radius:10px;margin-bottom:16px;"><i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span><?= e($_GET['success']) ?></span></div><?php endif; ?>

<div class="panel">
<form method="POST" action="save.php">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <div class="form-grid">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required value="<?= e($data['nama_lengkap']) ?>">
        </div>
        <div class="form-group">
            <label>NIK</label>
            <input type="text" name="nik" required maxlength="20" value="<?= e($data['nik']) ?>">
        </div>
        <div class="form-group">
            <label>No. KK</label>
            <input type="text" name="no_kk" maxlength="20" value="<?= e($data['no_kk']) ?>">
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin">
                <option value="L" <?= $data['jenis_kelamin']=='L'?'selected':'' ?>>Laki-laki</option>
                <option value="P" <?= $data['jenis_kelamin']=='P'?'selected':'' ?>>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="<?= e($data['tempat_lahir']) ?>">
        </div>
        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="<?= e($data['tanggal_lahir']) ?>">
        </div>
        <div class="form-group full">
            <label>Alamat</label>
            <textarea name="alamat" rows="2"><?= e($data['alamat']) ?></textarea>
        </div>
        <div class="form-group">
            <label>No. WhatsApp <span style="color:#e25b5b">*</span></label>
            <input type="text" name="no_hp" id="no_hp" required placeholder="081234567890" value="<?= e($data['no_hp']) ?>">
        </div>
        <div class="form-group">
            <label>Gmail <span style="color:#e25b5b">*</span></label>
            <input type="email" name="email" id="email" required placeholder="nama@gmail.com" value="<?= e($data['email']) ?>">
        </div>
        <?php if ($isEdit): ?>
        <div class="form-group full" style="border:1px solid #e5ebe8;border-radius:14px;padding:16px;background:#fbfdfc;">
            <div style="font-weight:700;margin-bottom:6px;"><i class="fa-solid fa-shield-halved"></i> Verifikasi Kontak Jamaah</div>
            <div style="font-size:12px;color:var(--text-400);margin-bottom:14px;">OTP benar-benar dikirim ke Gmail dan WhatsApp yang tercatat. Jika Gmail/nomor diganti, verifikasi harus diulang.</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div style="border:1px solid #e8ecea;border-radius:12px;padding:12px;">
                    <div style="font-size:12px;color:var(--text-400)">Gmail</div>
                    <div id="emailValue" style="font-weight:600;margin:4px 0 8px;word-break:break-all"><?= e($data['email']) ?></div>
                    <div id="emailStatus" style="font-size:12px;margin-bottom:8px"><?= $data['email_verified_at'] ? '<span style="color:#168f61">✓ Terverifikasi</span>' : '<span style="color:#d9822b">Belum terverifikasi</span>' ?></div>
                    <button type="button" class="btn-secondary" onclick="sendVerification('email')" style="margin-right:6px">Kirim Kode ke Gmail</button>
                    <span id="emailBox"></span>
                </div>
                <div style="border:1px solid #e8ecea;border-radius:12px;padding:12px;">
                    <div style="font-size:12px;color:var(--text-400)">WhatsApp</div>
                    <div id="phoneValue" style="font-weight:600;margin:4px 0 8px"><?= e($data['no_hp']) ?></div>
                    <div id="phoneStatus" style="font-size:12px;margin-bottom:8px"><?= $data['phone_verified_at'] ? '<span style="color:#168f61">✓ Terverifikasi</span>' : '<span style="color:#d9822b">Belum terverifikasi</span>' ?></div>
                    <button type="button" class="btn-secondary" onclick="sendVerification('phone')" style="margin-right:6px">Kirim Kode ke WhatsApp</button>
                    <span id="phoneBox"></span>
                </div>
            </div>
            <div id="verifyMessage" style="margin-top:12px;font-size:12px;"></div>
        </div>
        <?php else: ?>
        <div class="form-group full" style="padding:12px 14px;border-radius:10px;background:rgba(24,160,102,.07);font-size:13px;">Simpan data terlebih dahulu. Setelah tersimpan, halaman ini akan menyediakan verifikasi OTP Gmail dan WhatsApp.</div>
        <?php endif; ?>

        <div class="form-group">
            <label>Kontak Darurat (Nama)</label>
            <input type="text" name="nama_kontak_darurat" value="<?= e($data['nama_kontak_darurat']) ?>">
        </div>
        <div class="form-group">
            <label>Kontak Darurat (No. HP)</label>
            <input type="text" name="hp_kontak_darurat" value="<?= e($data['hp_kontak_darurat']) ?>">
        </div>

        <div class="form-group">
            <label>Paket Haji</label>
            <select name="paket_id">
                <option value="">— Pilih Paket —</option>
                <?php foreach ($paketList as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $data['paket_id']==$p['id']?'selected':'' ?>><?= e($p['nama_paket']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Status Pembayaran</label>
            <select name="status_pembayaran">
                <?php foreach (['belum_bayar'=>'Belum Bayar','dp'=>'DP','cicilan'=>'Cicilan','lunas'=>'Lunas'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $data['status_pembayaran']==$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Status Dokumen</label>
            <select name="status_dokumen">
                <?php foreach (['belum_lengkap'=>'Belum Lengkap','lengkap'=>'Lengkap'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $data['status_dokumen']==$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Status Keberangkatan</label>
            <select name="status_keberangkatan">
                <?php foreach (['menunggu'=>'Menunggu','siap'=>'Siap Berangkat','berangkat'=>'Berangkat','pulang'=>'Sudah Pulang','batal'=>'Batal'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $data['status_keberangkatan']==$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group full">
            <label>Catatan</label>
            <textarea name="catatan" rows="2"><?= e($data['catatan']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Data</button>
            <a href="list.php" class="btn-secondary">Batal</a>
        </div>
    </div>
</form>
</div>

<script>
async function sendVerification(type) {
    const id = <?= (int)$id ?>;
    const msg = document.getElementById('verifyMessage');
    const box = document.getElementById(type + 'Box');
    msg.textContent = 'Mengirim OTP...';
    const fd = new FormData();
    fd.append('action', 'send'); fd.append('type', type); fd.append('jamaah_id', id);
    try {
        const r = await fetch('../api/verification.php', {method:'POST', body:fd});
        const text = await r.text();
        let data;
        try { data = JSON.parse(text); }
        catch (e) { throw new Error('Server mengembalikan respons tidak valid: ' + text.substring(0, 300)); }
        if (!data.ok) { msg.textContent = data.message; msg.style.color = '#d9534f'; return; }
        msg.textContent = data.message; msg.style.color = '#168f61';
        box.innerHTML = '<input id="otp_'+type+'" inputmode="numeric" maxlength="6" placeholder="OTP 6 digit" style="width:125px;margin-right:6px"><button type="button" class="btn-primary" onclick="verifyCode(\''+type+'\')">Verifikasi</button>';
    } catch (e) { msg.textContent = e.message || 'Gagal terhubung ke server verifikasi.'; msg.style.color = '#d9534f'; }
}
async function verifyCode(type) {
    const id = <?= (int)$id ?>;
    const otp = document.getElementById('otp_'+type).value.trim();
    const msg = document.getElementById('verifyMessage');
    const fd = new FormData(); fd.append('action','verify'); fd.append('type',type); fd.append('jamaah_id',id); fd.append('otp',otp);
    try {
        const r = await fetch('../api/verification.php', {method:'POST', body:fd});
        const text = await r.text();
        let data;
        try { data = JSON.parse(text); }
        catch (e) { throw new Error('Server mengembalikan respons tidak valid: ' + text.substring(0, 300)); }
        msg.textContent = data.message; msg.style.color = data.ok ? '#168f61' : '#d9534f';
        if (data.ok) {
            document.getElementById(type+'Status').innerHTML = '<span style="color:#168f61">✓ Terverifikasi</span>';
            document.getElementById(type+'Box').innerHTML = '';
        }
    } catch (e) { msg.textContent = e.message || 'Gagal terhubung ke server verifikasi.'; msg.style.color = '#d9534f'; }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
