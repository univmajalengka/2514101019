<?php include("koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru | SMK Coding</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <header class="page-header">
                <div>
                    <span class="badge-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5"/>
                        </svg>
                        PPDB Online
                    </span>
                    <h1>Pendaftaran Siswa Baru</h1>
                    <p>Sistem Pendaftaran &amp; Data Calon Siswa</p>
                </div>

                <a href="form-daftar.php" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Daftar Baru
                </a>
            </header>

            <?php if (isset($_GET['status'])): ?>
                <?php if ($_GET['status'] == 'sukses'): ?>
                    <div class="alert alert-sukses">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Pendaftaran siswa baru berhasil disimpan ke database!</span>
                    </div>
                <?php else: ?>
                    <div class="alert alert-gagal">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m15 9-6 6M9 9l6 6"/>
                        </svg>
                        <span>Pendaftaran gagal diproses. Silakan coba lagi.</span>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php
            $sql = "SELECT * FROM calon_siswa ORDER BY id DESC";
            $query = mysqli_query($db, $sql);
            $jumlah = $query ? mysqli_num_rows($query) : 0;
            ?>

            <div class="stats-bar">
                <h2>Daftar Siswa yang Sudah Mendaftar</h2>
                <span class="count-chip">Total: <?= $jumlah; ?> Siswa</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <th>Sekolah Asal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if ($query && $jumlah > 0):
                            while ($siswa = mysqli_fetch_assoc($query)):
                                $jkLower = strtolower(trim($siswa['jenis_kelamin']));
                                $jkClass = ($jkLower === 'perempuan') ? 'tag-p' : 'tag-l';
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= htmlspecialchars($siswa['nama']); ?></strong></td>
                                <td><?= htmlspecialchars($siswa['alamat']); ?></td>
                                <td><span class="tag-jk <?= $jkClass; ?>"><?= htmlspecialchars($siswa['jenis_kelamin']); ?></span></td>
                                <td><span class="tag-agama"><?= htmlspecialchars($siswa['agama']); ?></span></td>
                                <td><?= htmlspecialchars($siswa['sekolah_asal']); ?></td>
                            </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="6" class="empty-state">Belum ada data pendaftar. Klik tombol <strong>Daftar Baru</strong> untuk menambahkan data.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
