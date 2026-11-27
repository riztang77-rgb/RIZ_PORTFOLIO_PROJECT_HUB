<?php

require_once __DIR__ . '/../config/config.php';

requireLogin();

// Website ini khusus untuk akun karyawan yang sudah login.
// Pembatasan role dihilangkan agar tidak muncul "Akses ditolak".

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$jId = (int)($_POST['jamaah_id'] ?? 0);

$tanggal = $_POST['tanggal'] ?? '';

$jumlah = (float)str_replace(
    ['.', ','],
    ['', '.'],
    $_POST['jumlah'] ?? 0
);

$metode = $_POST['metode'] ?? 'Transfer Bank';

$jenis = $_POST['jenis_pembayaran'] ?? 'Cicilan';

$keterangan = trim($_POST['keterangan'] ?? '');


/*
|--------------------------------------------------------------------------
| Validasi data
|--------------------------------------------------------------------------
*/

if (
    $jId <= 0 ||
    !$tanggal ||
    $jumlah <= 0 ||
    !in_array(
        $metode,
        ['Cash', 'Transfer Bank', 'EDC', 'Lainnya'],
        true
    ) ||
    !in_array(
        $jenis,
        ['DP', 'Cicilan', 'Pelunasan'],
        true
    )
) {
    header(
        'Location: detail.php?id=' .
        $jId .
        '&payment_error=' .
        urlencode('Data pembayaran tidak valid.')
    );

    exit;
}


try {

    $pdo->beginTransaction();


    /*
    |--------------------------------------------------------------------------
    | EDIT PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    if ($id > 0) {

        $stmt = $pdo->prepare(
            'UPDATE pembayaran
             SET tanggal = ?,
                 jumlah = ?,
                 metode = ?,
                 jenis_pembayaran = ?,
                 keterangan = ?
             WHERE id = ?
               AND jamaah_id = ?'
        );

        $stmt->execute([
            $tanggal,
            $jumlah,
            $metode,
            $jenis,
            $keterangan,
            $id,
            $jId
        ]);

        if ($stmt->rowCount() === 0) {

            throw new RuntimeException(
                'Pembayaran tidak ditemukan atau tidak dapat diubah.'
            );
        }

        $label = 'Mengubah pembayaran';


    /*
    |--------------------------------------------------------------------------
    | TAMBAH PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    } else {

        $noTransaksi = generateNomor(
            'TRX',
            $pdo,
            'pembayaran',
            'no_transaksi'
        );

        $stmt = $pdo->prepare(
            'INSERT INTO pembayaran
            (
                no_transaksi,
                jamaah_id,
                tanggal,
                jumlah,
                metode,
                jenis_pembayaran,
                keterangan,
                dicatat_oleh
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $noTransaksi,
            $jId,
            $tanggal,
            $jumlah,
            $metode,
            $jenis,
            $keterangan,
            currentUser()['id']
        ]);

        $label =
            'Menambahkan pembayaran ' .
            $noTransaksi;
    }


    /*
    |--------------------------------------------------------------------------
    | HITUNG ULANG TOTAL PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    $q = $pdo->prepare(
        'SELECT
            j.id,
            COALESCE(p.harga, 0) AS harga,
            COALESCE(
                (
                    SELECT SUM(jumlah)
                    FROM pembayaran
                    WHERE jamaah_id = j.id
                ),
                0
            ) AS total_bayar
         FROM jamaah j
         LEFT JOIN paket p
            ON j.paket_id = p.id
         WHERE j.id = ?'
    );

    $q->execute([$jId]);

    $row = $q->fetch(PDO::FETCH_ASSOC);


    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS JAMAAH
    |--------------------------------------------------------------------------
    */

    if ($row) {

        $total = (float)$row['total_bayar'];

        $harga = (float)$row['harga'];

        if ($total <= 0) {

            $status = 'belum_bayar';

        } elseif (
            $harga > 0 &&
            $total >= $harga
        ) {

            $status = 'lunas';

        } else {

            $status = 'cicilan';
        }

        $updateStatus = $pdo->prepare(
            'UPDATE jamaah
             SET status_pembayaran = ?
             WHERE id = ?'
        );

        $updateStatus->execute([
            $status,
            $jId
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | CATAT AKTIVITAS
    |--------------------------------------------------------------------------
    */

    logActivity(
        $pdo,
        currentUser()['id'],
        $label .
        ' untuk jamaah ID ' .
        $jId .
        ' sebesar ' .
        rupiah($jumlah)
    );


    /*
    |--------------------------------------------------------------------------
    | SIMPAN
    |--------------------------------------------------------------------------
    */

    $pdo->commit();


    header(
        'Location: detail.php?id=' .
        $jId .
        '&payment_success=1'
    );

    exit;


} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    header(
        'Location: detail.php?id=' .
        $jId .
        '&payment_error=' .
        urlencode($e->getMessage())
    );

    exit;
}