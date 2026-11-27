<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

start_secure_session();
post();
csrf();

$userId = auth();

$data = json_decode(
    file_get_contents('php://input'),
    true
);

if (!is_array($data)) {
    json_response([
        'ok' => false,
        'message' => 'Data checkout tidak valid.'
    ], 422);
}

/*
 * Ambil data checkout
 */
$name = trim(
    (string) ($data['name'] ?? '')
);

$phone = normalize_phone(
    (string) ($data['phone'] ?? '')
);

$address = trim(
    (string) ($data['address'] ?? '')
);

$city = trim(
    (string) ($data['city'] ?? '')
);

$items = $data['items'] ?? [];

/*
 * Validasi data diri
 */
if (
    mb_strlen($name) < 2 ||
    mb_strlen($name) > 80
) {
    json_response([
        'ok' => false,
        'message' => 'Nama lengkap tidak valid.'
    ], 422);
}

/*
 * Validasi nomor WhatsApp
 */
if (!valid_phone($phone)) {
    json_response([
        'ok' => false,
        'message' => 'Nomor WhatsApp tidak valid.'
    ], 422);
}

/*
 * Validasi alamat
 */
if (
    $address === '' ||
    mb_strlen($address) > 300
) {
    json_response([
        'ok' => false,
        'message' => 'Alamat tidak valid.'
    ], 422);
}

/*
 * Validasi kota
 */
if (
    $city === '' ||
    mb_strlen($city) > 80
) {
    json_response([
        'ok' => false,
        'message' => 'Kota tidak valid.'
    ], 422);
}

/*
 * Validasi keranjang
 */
if (
    !is_array($items) ||
    count($items) < 1 ||
    count($items) > 50
) {
    json_response([
        'ok' => false,
        'message' => 'Keranjang kosong atau data produk tidak valid.'
    ], 422);
}

$pdo = db();

try {

    /*
     * Ambil data akun dari database.
     *
     * Nomor WhatsApp yang tersimpan di database
     * menjadi sumber yang dipercaya.
     */
    $stmt = $pdo->prepare(
        'SELECT
            id,
            name,
            phone,
            phone_verified
         FROM users
         WHERE id = ?
         LIMIT 1'
    );

    $stmt->execute([
        $userId
    ]);

    $user = $stmt->fetch();

    if (!$user) {

        json_response([
            'ok' => false,
            'message' => 'Akun tidak ditemukan.'
        ], 401);
    }

    /*
     * Nomor WhatsApp harus sudah diverifikasi.
     */
    if ((int) $user['phone_verified'] !== 1) {

        json_response([
            'ok' => false,
            'message' =>
                'Verifikasi nomor WhatsApp terlebih dahulu.'
        ], 403);
    }

    /*
     * Normalisasi nomor yang tersimpan
     * supaya perbandingan konsisten.
     */
    $registeredPhone = normalize_phone(
        (string) $user['phone']
    );

    /*
     * NOMOR CHECKOUT HARUS SAMA DENGAN
     * NOMOR WHATSAPP AKUN.
     */
    if ($phone !== $registeredPhone) {

        json_response([
            'ok' => false,
            'message' =>
                'Nomor WhatsApp checkout harus sama dengan nomor yang terdaftar di akun.'
        ], 422);
    }

    /*
     * Mulai transaksi database.
     */
    $pdo->beginTransaction();

    $total = 0;

    $cleanItems = [];

    /*
     * Ambil harga produk langsung dari database.
     *
     * Harga dari browser TIDAK dipercaya.
     */
    $stmtProduct = $pdo->prepare(
        'SELECT
            id,
            name,
            price
         FROM products
         WHERE name = ?
         LIMIT 1'
    );

    foreach ($items as $item) {

        if (!is_array($item)) {

            throw new RuntimeException(
                'Produk tidak valid.'
            );
        }

        $productName = trim(
            (string) ($item['name'] ?? '')
        );

        $quantity = (int) (
            $item['quantity'] ?? 0
        );

        /*
         * Validasi produk.
         */
        if (
            $productName === '' ||
            mb_strlen($productName) > 255 ||
            $quantity < 1 ||
            $quantity > 99
        ) {

            throw new RuntimeException(
                'Produk tidak valid.'
            );
        }

        /*
         * Cari produk di database.
         */
        $stmtProduct->execute([
            $productName
        ]);

        $product = $stmtProduct->fetch();

        if (!$product) {

            throw new RuntimeException(
                'Produk tidak ditemukan.'
            );
        }

        /*
         * Harga berasal dari database.
         */
        $unitPrice = (int) $product['price'];

        /*
         * Hitung subtotal.
         */
        $subtotal =
            $unitPrice * $quantity;

        /*
         * Tambahkan ke total.
         */
        $total += $subtotal;

        /*
         * Simpan item yang sudah dibersihkan.
         */
        $cleanItems[] = [
            (int) $product['id'],
            $product['name'],
            $unitPrice,
            $quantity,
            $subtotal
        ];
    }

    /*
     * Pastikan total masuk akal.
     */
    if ($total <= 0) {

        throw new RuntimeException(
            'Total pesanan tidak valid.'
        );
    }

    /*
     * Buat nomor pesanan unik.
     */
    $orderNo =
        'RZ' .
        date('YmdHis') .
        strtoupper(
            bin2hex(
                random_bytes(3)
            )
        );

    /*
     * Simpan pesanan utama.
     */
    $stmt = $pdo->prepare(
        'INSERT INTO orders
        (
            order_no,
            user_id,
            name,
            phone,
            address,
            city,
            total,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $orderNo,
        $userId,
        $name,
        $phone,
        $address,
        $city,
        $total,
        'pending'
    ]);

    /*
     * Ambil ID pesanan.
     */
    $orderId = (int) $pdo->lastInsertId();

    /*
     * Simpan detail produk pesanan.
     */
    $stmt = $pdo->prepare(
        'INSERT INTO order_items
        (
            order_id,
            product_id,
            product_name,
            unit_price,
            quantity,
            subtotal
        )
        VALUES (?, ?, ?, ?, ?, ?)'
    );

    foreach ($cleanItems as $item) {

        $stmt->execute([
            $orderId,
            $item[0],
            $item[1],
            $item[2],
            $item[3],
            $item[4]
        ]);
    }

    /*
     * Semua berhasil.
     */
    $pdo->commit();

    json_response([
        'ok' => true,
        'message' =>
            'Pesanan berhasil dibuat.',
        'order_no' => $orderNo,
        'total' => $total
    ]);

} catch (Throwable $e) {

    /*
     * Batalkan transaksi kalau terjadi error.
     */
    if ($pdo->inTransaction()) {

        $pdo->rollBack();
    }

    /*
     * Jangan tampilkan detail error database
     * kepada pengunjung.
     */
    json_response([
        'ok' => false,
        'message' =>
            'Pesanan gagal disimpan.'
    ], 422);
}