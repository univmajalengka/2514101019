<?php
require 'config/koneksi.php';
$error = ''; $d = ['tiket_id' => $_GET['tiket'] ?? ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $d = baca_pesanan($error);
    if (!$error && $d['tanggal'] < date('Y-m-d')) $error = 'Tanggal kunjungan sudah lewat.';
    if (!$error) {
        $kode = 'IS-' . strtoupper(bin2hex(random_bytes(4)));
        q('INSERT INTO pesanan (kode,nama,no_hp,tanggal,tiket_id,jumlah,total) VALUES (?,?,?,?,?,?,?)',
          [$kode, $d['nama'], $d['no_hp'], $d['tanggal'], $d['tiket_id'], $d['jumlah'], $d['total']]);
        $_SESSION['sukses'] = "Pesanan berhasil. Kode Anda $kode, total " . rp($d['total']) . '. Bayar di loket.';
        header('Location: pesan.php'); exit;
    }
}
kepala('Pesan Tiket');
if (!empty($_SESSION['sukses'])) { echo '<p class="ok">' . e($_SESSION['sukses']) . '</p>'; unset($_SESSION['sukses']); }
if ($error) echo '<p class="err">' . e($error) . '</p>';
echo '<form method="post">' . token(); isian($d); echo '<button>Pesan tiket</button></form>';
kaki();
