<?php
// Sesuaikan dengan server (InfinityFree: lihat menu MySQL Databases)
$host = 'localhost'; $user = 'root'; $pass = ''; $db = 'istana_stabel1';
const ADMIN_USER = 'admin';
const ADMIN_PASSWORD = 'admin123'; // GANTI sebelum di-hosting

date_default_timezone_set('Asia/Jakarta');
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = new mysqli($host, $user, $pass, $db);
$koneksi->set_charset('utf8mb4');
$_SESSION['token'] ??= bin2hex(random_bytes(16));

function q($sql, $p = []) {
    global $koneksi;
    $s = $koneksi->prepare($sql);
    if ($p) $s->bind_param(str_repeat('s', count($p)), ...$p);
    $s->execute();
    return $s->get_result();
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function rp($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
function token() { return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }
function cek_token() { if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Sesi habis, muat ulang halaman.'); }

function kepala($judul) { $admin = !empty($_SESSION['admin']); ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul) ?> - Istana Stable Cikebo</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/pesan.css">
</head><body>
<div class="top-bar"><p>Nikmati wisata berkuda &amp; rekreasi keluarga di Cikebo Majalengka!</p></div>
<nav class="navbar"><div class="nav-container">
<a href="index.php" class="nav-logo"><i class="fa-solid fa-horse"></i> Istana Stable</a>
<ul class="nav-menu">
<li><a href="index.php"><i class="fa-solid fa-house"></i> Beranda</a></li>
<li><a href="pesan.php"><i class="fa-solid fa-ticket"></i> Pesan Tiket</a></li>
<?php if ($admin): ?>
<li><a href="daftar_pesanan.php"><i class="fa-solid fa-list"></i> Daftar Pesanan</a></li>
<li><a href="logout.php?token=<?= $_SESSION['token'] ?>" class="btn-nav-book">Keluar</a></li>
<?php else: ?>
<li><a href="daftar_pesanan.php" class="btn-nav-book">Login Admin</a></li>
<?php endif; ?>
</ul></div></nav>
<header class="judul-halaman"><h1><?= e($judul) ?></h1></header>
<main class="isi">
<?php }
function kaki() { ?>
</main>
<footer><div class="footer-bottom"><p>&copy; 2026 <strong>Istana Stable Cikebo</strong>. Seluruh Hak Cipta Dilindungi.</p></div></footer>
<script src="js/pesan.js"></script></body></html>
<?php }

function wajib_admin() {
    header('Cache-Control: no-store'); // halaman admin tidak disimpan browser
    // Keluar otomatis setelah 30 menit tidak aktif
    if (!empty($_SESSION['admin']) && time() - ($_SESSION['aktif'] ?? 0) > 1800) unset($_SESSION['admin']);
    if (!empty($_SESSION['admin'])) { $_SESSION['aktif'] = time(); return; }

    $error = '';
    if (isset($_POST['sandi'])) {
        cek_token();
        if (hash_equals(ADMIN_USER, $_POST['user'] ?? '') && hash_equals(ADMIN_PASSWORD, $_POST['sandi'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            $_SESSION['aktif'] = time();
            header('Location: daftar_pesanan.php'); exit;
        }
        sleep(1); // memperlambat tebak sandi
        $error = 'Username atau kata sandi salah.';
    }
    kepala('Login Admin');
    if ($error) echo '<p class="err">' . $error . '</p>';
    echo '<form method="post">' . token() . '<label>Username<input type="text" name="user" autocomplete="username" required></label><label>Kata sandi<input type="password" name="sandi" autocomplete="current-password" required></label><button>Masuk</button></form>';
    kaki(); exit;
}

// Validasi isian pesanan; total selalu dihitung di server
function baca_pesanan(&$error) {
    $d = [];
    foreach (['nama', 'no_hp', 'tanggal', 'tiket_id', 'jumlah'] as $k) $d[$k] = trim($_POST[$k] ?? '');
    $t = q('SELECT harga FROM tiket WHERE id = ?', [$d['tiket_id']])->fetch_assoc();
    if ($d['nama'] === '' || strlen($d['nama']) > 100) $error = 'Nama wajib diisi (maks. 100 karakter).';
    elseif (!preg_match('/^[0-9+]{9,15}$/', $d['no_hp'])) $error = 'No. HP harus 9–15 angka.';
    elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d['tanggal'])) $error = 'Tanggal tidak valid.';
    elseif (!$t) $error = 'Pilih jenis tiket.';
    elseif (!ctype_digit($d['jumlah']) || $d['jumlah'] < 1 || $d['jumlah'] > 50) $error = 'Jumlah tiket 1–50.';
    $d['total'] = $error ? 0 : $t['harga'] * $d['jumlah'];
    return $d;
}

function isian($d) {
    foreach (['nama' => ['Nama lengkap', 'text'], 'no_hp' => ['No. HP / WhatsApp', 'tel'], 'tanggal' => ['Tanggal kunjungan', 'date']] as $k => [$l, $tipe])
        echo "<label>$l<input type=\"$tipe\" name=\"$k\" value=\"" . e($d[$k] ?? '') . '" required></label>';
    echo '<label>Jenis tiket<select name="tiket_id" id="tiket" required>';
    foreach (q('SELECT * FROM tiket') as $t)
        echo '<option value="' . $t['id'] . '" data-harga="' . $t['harga'] . '"' . (($d['tiket_id'] ?? '') == $t['id'] ? ' selected' : '') . '>' . e($t['nama']) . ' (' . rp($t['harga']) . ')</option>';
    echo '</select></label><label>Jumlah<input type="number" name="jumlah" id="jumlah" min="1" max="50" value="' . e($d['jumlah'] ?? 1) . '" required></label><p>Total: <strong id="total"></strong></p>';
}
