<?php

//setting default timezone
date_default_timezone_set('Asia/Jakarta'); /*ini buat set timezone*/

session_start();

include_once "conn.php";


// =====================================================
// KEAMANAN LOGIN
// =====================================================

// Maksimal login gagal
define('MAX_LOGIN_ATTEMPTS', 2);

// Lama penguncian = 10 menit
define('LOGIN_LOCK_TIME', 600);


// =====================================================
// GOOGLE LOGIN
// =====================================================

// Ganti dengan Google Client ID milik project kamu
define(
    'GOOGLE_CLIENT_ID',
    'GANTI_DENGAN_GOOGLE_CLIENT_ID'
);


// Email Google yang diizinkan
define(
    'GOOGLE_ALLOWED_EMAILS',
    [
        'EMAIL_GOOGLE_KAMU@gmail.com'
    ]
);


// =====================================================
// KONEKSI DATABASE
// =====================================================

$con = mysqli_connect(
    $con['host'],
    $con['user'],
    $con['pass'],
    $con['db']
);

if(mysqli_connect_errno()) {

    echo mysqli_connect_error();

}


// =====================================================
// FUNGSI BASE URL
// =====================================================

function base_url($url = null) {

    $base_url = "http://localhost/rumahmedis";

    if($url != null) {

        return $base_url."/".$url;

    } else {

        return $base_url;

    }

}

?>