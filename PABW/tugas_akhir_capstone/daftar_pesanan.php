<?php
require 'config/koneksi.php';
wajib_admin();
kepala('Daftar Pesanan');
$rows = q('SELECT p.*, t.nama AS tiket FROM pesanan p JOIN tiket t ON t.id = p.tiket_id ORDER BY p.id DESC');
$s = q("SELECT COUNT(*) n, COALESCE(SUM(IF(status<>'Batal',jumlah,0)),0) tiket, COALESCE(SUM(IF(status='Menunggu',1,0)),0) tunggu, COALESCE(SUM(IF(status='Lunas',total,0)),0) uang FROM pesanan")->fetch_assoc();
echo '<div class="ringkas">';
foreach (['Total pesanan' => $s['n'], 'Tiket dipesan' => $s['tiket'], 'Menunggu bayar' => $s['tunggu'], 'Pendapatan lunas' => rp($s['uang'])] as $l => $v) echo "<div>$l<b>$v</b></div>";
echo '</div><div class="alat"><input type="search" id="cari" placeholder="Cari nama, kode, atau No. HP" aria-label="Cari pesanan"><select id="saring" aria-label="Saring status"><option value="">Semua status</option><option>Menunggu</option><option>Lunas</option><option>Batal</option></select></div>';
echo '<div class="tabel"><table><tr><th>Kode</th><th>Nama</th><th>No. HP</th><th>Tanggal</th><th>Tiket</th><th>Jml</th><th>Total</th><th>Status</th><th>Aksi</th></tr>';
foreach ($rows as $r) {
    echo '<tr data-status="' . e($r['status']) . '">';
    foreach (['kode', 'nama', 'no_hp', 'tanggal', 'tiket', 'jumlah'] as $k) echo '<td>' . e($r[$k]) . '</td>';
    echo '<td>' . rp($r['total']) . '</td><td><span class="status ' . e($r['status']) . '">' . e($r['status']) . '</span></td><td><a class="edit" href="edit_pesanan.php?id=' . $r['id'] . '">Edit</a><form method="post" action="hapus_pesanan.php" class="hapus">' . token() . '<input type="hidden" name="id" value="' . $r['id'] . '"><button>Hapus</button></form></td></tr>';
}
echo '</table></div><p id="kosong" hidden>Tidak ada pesanan yang cocok.</p>';
if (!$rows->num_rows) echo '<p>Belum ada pesanan.</p>';
kaki();
