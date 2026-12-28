<?php
require 'config/koneksi.php';
wajib_admin();
$id = (int)($_GET['id'] ?? 0); $error = '';
$d = q('SELECT * FROM pesanan WHERE id = ?', [$id])->fetch_assoc();
if (!$d) { header('Location: daftar_pesanan.php'); exit; }
if (isset($_POST['nama'])) {
    cek_token();
    $baru = baca_pesanan($error);
    $status = in_array($_POST['status'] ?? '', ['Menunggu', 'Lunas', 'Batal']) ? $_POST['status'] : 'Menunggu';
    if (!$error) {
        q('UPDATE pesanan SET nama=?,no_hp=?,tanggal=?,tiket_id=?,jumlah=?,total=?,status=? WHERE id=?',
          [$baru['nama'], $baru['no_hp'], $baru['tanggal'], $baru['tiket_id'], $baru['jumlah'], $baru['total'], $status, $id]);
        header('Location: daftar_pesanan.php'); exit;
    }
    $d = $baru + ['status' => $status];
}
kepala('Edit Pesanan');
if ($error) echo '<p class="err">' . e($error) . '</p>';
echo '<form method="post">' . token(); isian($d);
echo '<label>Status<select name="status">';
foreach (['Menunggu', 'Lunas', 'Batal'] as $s) echo '<option' . ($d['status'] === $s ? ' selected' : '') . ">$s</option>";
echo '</select></label><button>Simpan perubahan</button></form>';
kaki();
