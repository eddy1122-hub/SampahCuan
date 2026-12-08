<?php
require 'config/koneksi.php';

$_SESSION = [];
session_destroy();
session_start();
set_pesan('sukses', 'Anda telah keluar.');
redirect('login.php');
