<?php
require '../auth.php';

$auth = new Auth();

$hasil = $auth->masuk($_POST['email'], $_POST['password']);

if ($hasil === true) {
    Session::arahkanSesuaiRole();
} else {
    echo "<script>
            alert('$hasil');
            history.back();
          </script>";
}
