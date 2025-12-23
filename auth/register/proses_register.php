<?php
require '../auth.php';

$auth = new Auth();

$hasil = $auth->daftar($_POST);

if ($hasil === true) {
    echo "<script>
            alert('Registrasi berhasil, silakan login!');
            window.location='../login/formlogin.php';
          </script>";
} else {
    echo "<script>
            alert('$hasil');
            history.back();
          </script>";
}
