<?php

require_once "../_config/config.php";


// =====================================================
// PENGATURAN KEAMANAN LOGIN
// =====================================================

if (!defined('MAX_LOGIN_ATTEMPTS')) {
    define('MAX_LOGIN_ATTEMPTS', 2);
}

if (!defined('LOGIN_LOCK_TIME')) {
    define('LOGIN_LOCK_TIME', 600); // 10 menit
}


// =====================================================
// GOOGLE CLIENT ID
// =====================================================
//
// GANTI dengan Client ID Google kamu.
//
// Contoh:
// 123456789000-xxxxxxxxxxxxxxxx.apps.googleusercontent.com
//

if (!defined('GOOGLE_CLIENT_ID')) {
    define(
        'GOOGLE_CLIENT_ID',
        'GANTI_DENGAN_GOOGLE_CLIENT_ID'
    );
}


// =====================================================
// INISIALISASI SESSION KEAMANAN
// =====================================================

if (!isset($_SESSION['login_failed_attempts'])) {

    $_SESSION['login_failed_attempts'] = 0;

}


if (!isset($_SESSION['login_locked_until'])) {

    $_SESSION['login_locked_until'] = 0;

}


// =====================================================
// CEK APAKAH LOCK 10 MENIT SUDAH HABIS
// =====================================================

if (
    $_SESSION['login_locked_until'] > 0
    &&
    time() >= $_SESSION['login_locked_until']
) {

    $_SESSION['login_failed_attempts'] = 0;

    $_SESSION['login_locked_until'] = 0;

}


// =====================================================
// STATUS LOGIN LOCK
// =====================================================

$is_locked = false;

if (
    $_SESSION['login_locked_until'] > time()
) {

    $is_locked = true;

}


// =====================================================
// CEK USER SUDAH LOGIN
// =====================================================

if (isset($_SESSION['user'])) {

    echo "<script>
        window.location='" . base_url() . "';
    </script>";

    exit;

}


// =====================================================
// GOOGLE LOGIN
// =====================================================

if (
    isset($_POST['google_credential'])
    &&
    $_POST['google_credential'] != ''
) {

    header(
        'Content-Type: application/json; charset=utf-8'
    );


    $credential =
        trim(
            $_POST['google_credential']
        );


    // -------------------------------------------------
    // Verifikasi token Google
    // -------------------------------------------------

    $verify_url =
        'https://oauth2.googleapis.com/tokeninfo?id_token='
        . urlencode($credential);


    $ch =
        curl_init($verify_url);


    curl_setopt_array(
        $ch,
        [

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_TIMEOUT => 10,

            CURLOPT_CONNECTTIMEOUT => 5,

            CURLOPT_SSL_VERIFYPEER => true,

            CURLOPT_SSL_VERIFYHOST => 2

        ]
    );


    $response =
        curl_exec($ch);


    $http_code =
        curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );


    curl_close($ch);


    // -------------------------------------------------
    // Google gagal diverifikasi
    // -------------------------------------------------

    if (
        $response === false
        ||
        $http_code != 200
    ) {

        echo json_encode([
            'success' => false,
            'message' =>
                'Verifikasi Google gagal.'
        ]);

        exit;

    }


    // -------------------------------------------------
    // Decode data Google
    // -------------------------------------------------

    $google =
        json_decode(
            $response,
            true
        );


    $google_email =
        strtolower(
            trim(
                $google['email'] ?? ''
            )
        );


    $email_verified =
        ($google['email_verified'] ?? 'false')
        === 'true';


    $google_client_id =
        $google['aud'] ?? '';


    // -------------------------------------------------
    // Validasi token
    // -------------------------------------------------

    if (
        $google_client_id !== GOOGLE_CLIENT_ID
        ||
        !$email_verified
        ||
        !filter_var(
            $google_email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        echo json_encode([
            'success' => false,
            'message' =>
                'Akun Google tidak valid.'
        ]);

        exit;

    }


    // -------------------------------------------------
    // CARI USER BERDASARKAN EMAIL
    // -------------------------------------------------
    //
    // Kalau tabel tb_user kamu punya kolom email,
    // Google bisa langsung dicocokkan.
    //

    $google_email_safe =
        mysqli_real_escape_string(
            $con,
            $google_email
        );


    $google_user =
        mysqli_query(
            $con,
            "
            SELECT *
            FROM tb_user
            WHERE email = '$google_email_safe'
            LIMIT 1
            "
        );


    // -------------------------------------------------
    // Kalau email ditemukan
    // -------------------------------------------------

    if (
        $google_user
        &&
        mysqli_num_rows($google_user) > 0
    ) {

        $user_data =
            mysqli_fetch_assoc(
                $google_user
            );


        session_regenerate_id(true);


        $_SESSION['user'] =
            $user_data['username'];


        $_SESSION['login_method'] =
            'google';


        $_SESSION['google_email'] =
            $google_email;


        // RESET KEAMANAN

        $_SESSION['login_failed_attempts'] =
            0;


        $_SESSION['login_locked_until'] =
            0;


        echo json_encode([
            'success' => true,
            'redirect' => base_url()
        ]);


        exit;

    }


    // -------------------------------------------------
    // Kalau email Google belum terdaftar
    // -------------------------------------------------

    echo json_encode([
        'success' => false,
        'message' =>
            'Akun Google belum terdaftar di RumahMedis.'
    ]);


    exit;

}


// =====================================================
// PROSES LOGIN USERNAME + PASSWORD
// =====================================================

if (isset($_POST['login'])) {


    // =================================================
    // JANGAN PROSES JIKA MASIH LOCK
    // =================================================

    if ($is_locked) {

        $remaining =
            $_SESSION['login_locked_until']
            -
            time();


        $minutes =
            ceil(
                $remaining / 60
            );


        ?>

        <div class="row">

            <div class="col-lg-6 col-lg-offset-3">

                <div
                    class="alert alert-danger"
                    role="alert"
                    style="text-align:center;"
                >

                    <strong
                        style="
                            display:block;
                            font-size:28px;
                            margin-bottom:10px;
                        "
                    >

                        🔒 LOGIN DIKUNCI

                    </strong>


                    Login dikunci sementara.


                    <br>


                    Silakan pilih akun Google
                    untuk verifikasi.


                    <br>


                    atau tunggu sekitar
                    <strong>
                        <?= $minutes; ?> menit
                    </strong>.

                </div>

            </div>

        </div>

        <?php

    } else {


        // =============================================
        // AMBIL USERNAME
        // =============================================

        $user =
            trim(
                mysqli_real_escape_string(
                    $con,
                    $_POST['user'] ?? ''
                )
            );


        // =============================================
        // AMBIL PASSWORD
        // =============================================

        $pass =
            trim(
                mysqli_real_escape_string(
                    $con,
                    $_POST['pass'] ?? ''
                )
            );


        // =============================================
        // PASSWORD SHA1
        // =============================================

        $pass =
            sha1($pass);


        // =============================================
        // QUERY DATABASE
        // =============================================

        $sql_login =
            mysqli_query(
                $con,
                "
                SELECT *
                FROM tb_user
                WHERE username = '$user'
                AND password = '$pass'
                LIMIT 1
                "
            )
            or die(
                mysqli_error($con)
            );


        // =============================================
        // LOGIN BERHASIL
        // =============================================

        if (
            mysqli_num_rows($sql_login) > 0
        ) {

            session_regenerate_id(true);


            $_SESSION['user'] =
                $user;


            $_SESSION['login_method'] =
                'password';


            // RESET PERCOBAAN

            $_SESSION['login_failed_attempts'] =
                0;


            $_SESSION['login_locked_until'] =
                0;


            echo "<script>
                window.location='" .
                base_url() .
                "';
            </script>";


            exit;

        }


        // =============================================
        // LOGIN SALAH
        // =============================================

        $_SESSION['login_failed_attempts']++;


        // =============================================
        // SALAH 1 KALI
        // =============================================

        if (
            $_SESSION['login_failed_attempts']
            < MAX_LOGIN_ATTEMPTS
        ) {

            ?>

            <div class="row">

                <div class="col-lg-6 col-lg-offset-3">

                    <div
                        class="alert alert-danger alert-dismissable"
                        role="alert"
                    >

                        <a
                            href="#"
                            class="close"
                            data-dismiss="alert"
                            aria-label="close"
                        >
                            &times;
                        </a>


                        <span
                            class="
                            glyphicon
                            glyphicon-exclamation-sign
                            "
                        ></span>


                        <strong>
                            Login gagal!
                        </strong>


                        Username / password salah.


                        <br>


                        Silakan coba lagi.

                    </div>

                </div>

            </div>

            <?php

        }


        // =============================================
        // SALAH 2 KALI
        // =============================================

        else {


            // MULAI LOCK 10 MENIT

            $_SESSION['login_locked_until'] =
                time() + LOGIN_LOCK_TIME;


            ?>

            <div class="row">

                <div class="col-lg-6 col-lg-offset-3">

                    <div
                        class="alert alert-danger"
                        role="alert"
                        style="text-align:center;"
                    >


                        <strong
                            style="
                                display:block;
                                font-size:30px;
                                margin-bottom:12px;
                            "
                        >

                            🔒 LOGIN DIKUNCI

                        </strong>


                        <span
                            class="
                            glyphicon
                            glyphicon-exclamation-sign
                            "
                        ></span>


                        <strong>
                            Username / password salah
                            sebanyak 2 kali.
                        </strong>


                        <br><br>


                        Silakan pilih akun Google
                        untuk verifikasi keamanan.


                        <br><br>


                        <div
                            id="google-security-login"
                        ></div>


                        <br>


                        <small>

                            Jika tidak melakukan
                            verifikasi Google,
                            login terkunci selama
                            10 menit.

                        </small>


                    </div>

                </div>

            </div>

            <?php

        }

    }

}


// =====================================================
// TAMPILAN LOGIN ASLI RUMAHMEDIS
// =====================================================

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">


    <meta
        http-equiv="X-UA-Compatible"
        content="IE=edge"
    >


    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >


    <meta
        name="description"
        content=""
    >


    <meta
        name="author"
        content=""
    >


    <title>
        Login - Rumahmedis
    </title>


    <!-- Bootstrap Core CSS -->

    <link
        href="<?=base_url('_assets/css/bootstrap.min.css')?>"
        rel="stylesheet"
    >


    <link
        rel="icon"
        href="<?=base_url()?>/_assets/redcross.png"
    >

</head>


<body>


<div id="wrapper">


    <div class="container">


        <div
            align="center"
            style="margin-top: 300px;"
        >


            <!-- =====================================
                 FORM LOGIN ASLI
                 ===================================== -->

            <form
                action=""
                method="post"
                class="navbar-form"
            >


                <!-- USERNAME -->

                <div class="input-group">

                    <span class="input-group-addon">

                        <i
                            class="
                            glyphicon
                            glyphicon-user
                            "
                        ></i>

                    </span>


                    <input
                        type="text"
                        name="user"
                        class="form-control"
                        placeholder="Username"
                        required
                        autofocus
                        <?=
                        (
                            $is_locked
                            ?
                            'disabled'
                            :
                            ''
                        )
                        ?>
                    >

                </div>


                <!-- PASSWORD -->

                <div class="input-group">

                    <span class="input-group-addon">

                        <i
                            class="
                            glyphicon
                            glyphicon-lock
                            "
                        ></i>

                    </span>


                    <input
                        type="password"
                        name="pass"
                        class="form-control"
                        placeholder="Password"
                        required
                        <?=
                        (
                            $is_locked
                            ?
                            'disabled'
                            :
                            ''
                        )
                        ?>
                    >

                </div>


                <!-- LOGIN BUTTON -->

                <div class="input-group">

                    <input
                        type="submit"
                        name="login"
                        class="btn btn-primary"
                        value="login"
                        <?=
                        (
                            $is_locked
                            ?
                            'disabled'
                            :
                            ''
                        )
                        ?>
                    >

                </div>


            </form>


        </div>


    </div>


</div>


<!-- =================================================
     GOOGLE ACCOUNT CHOOSER
     HANYA MUNCUL SETELAH 2X GAGAL
     ================================================= -->


<?php

if (
    isset($_SESSION['login_failed_attempts'])
    &&
    $_SESSION['login_failed_attempts']
    >= MAX_LOGIN_ATTEMPTS
) {

?>


<script
    src="https://accounts.google.com/gsi/client"
    async
    defer
></script>


<script>


function handleGoogleLogin(response)
{

    var form =
        document.createElement('form');


    form.method =
        'POST';


    form.action =
        'login.php';


    var input =
        document.createElement('input');


    input.type =
        'hidden';


    input.name =
        'google_credential';


    input.value =
        response.credential;


    form.appendChild(
        input
    );


    document.body.appendChild(
        form
    );


    form.submit();

}


// =====================================================
// GOOGLE ACCOUNT SELECTOR
// =====================================================

window.addEventListener(
    'load',
    function()
    {

        if (
            typeof google === 'undefined'
            ||
            !google.accounts
            ||
            !google.accounts.id
        ) {

            return;

        }


        google.accounts.id.initialize({

            client_id:
                '<?=htmlspecialchars(
                    GOOGLE_CLIENT_ID,
                    ENT_QUOTES,
                    'UTF-8'
                )?>',

            callback:
                handleGoogleLogin,

            auto_select:
                false

        });


        google.accounts.id.renderButton(

            document.getElementById(
                'google-security-login'
            ),

            {

                theme:
                    'outline',

                size:
                    'large',

                text:
                    'signin_with',

                shape:
                    'rectangular',

                width:
                    320

            }

        );

    }
);


</script>


<?php

}

?>


<!-- =================================================
     JAVASCRIPT ASLI
     ================================================= -->

<script
    src="<?=base_url('_assets/js/jquery.js')?>"
></script>


<script
    src="<?=base_url('_assets/js/bootstrap.min.js')?>"
></script>


</body>

</html>