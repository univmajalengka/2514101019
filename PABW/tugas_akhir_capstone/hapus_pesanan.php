<?php
require 'config/koneksi.php';
wajib_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { cek_token(); q('DELETE FROM pesanan WHERE id = ?', [(int)$_POST['id']]); }
header('Location: daftar_pesanan.php');
