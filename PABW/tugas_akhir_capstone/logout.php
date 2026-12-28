<?php
require 'config/koneksi.php';
if (hash_equals($_SESSION['token'], $_GET['token'] ?? '')) { $_SESSION = []; session_destroy(); }
header('Location: daftar_pesanan.php');
