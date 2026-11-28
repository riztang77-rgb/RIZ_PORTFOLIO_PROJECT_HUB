<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
requireRole('admin','finance','pimpinan');

$id=(int)($_POST['id'] ?? 0); $jId=(int)($_POST['jamaah_id'] ?? 0);
if($id<=0 || $jId<=0){ header('Location: list.php'); exit; }
try {
 $pdo->beginTransaction();
 $pdo->prepare('DELETE FROM pembayaran WHERE id=? AND jamaah_id=?')->execute([$id,$jId]);
 $q=$pdo->prepare('SELECT j.id,COALESCE(p.harga,0) harga,COALESCE((SELECT SUM(jumlah) FROM pembayaran WHERE jamaah_id=j.id),0) total_bayar FROM jamaah j LEFT JOIN paket p ON j.paket_id=p.id WHERE j.id=?');
 $q->execute([$jId]); $r=$q->fetch(PDO::FETCH_ASSOC);
 if($r){$total=(float)$r['total_bayar'];$harga=(float)$r['harga'];$status=$total<=0?'belum_bayar':(($harga>0&&$total>=$harga)?'lunas':'cicilan');$pdo->prepare('UPDATE jamaah SET status_pembayaran=? WHERE id=?')->execute([$status,$jId]);}
 $pdo->commit(); header('Location: detail.php?id='.$jId.'&payment_deleted=1'); exit;
} catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();header('Location: detail.php?id='.$jId.'&payment_error='.urlencode($e->getMessage()));exit;}
