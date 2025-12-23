<?php
require 'models/Auth.php';

$auth = new Auth();
$auth->keluar();

header("Location: formlogin.php");
exit;
