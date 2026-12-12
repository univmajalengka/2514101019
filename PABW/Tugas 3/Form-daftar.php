<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container container--narrow">
        <div class="card">
            <header class="page-header">
                <div>
                    <span class="badge-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                        Formulir Registrasi
                    </span>
                    <h1>Pendaftaran Siswa Baru</h1>
                    <p>Lengkapi data calon siswa dengan benar</p>
                </div>
            </header>

            <form action="proses-pendaftaran-2.php" method="POST">
                <div class="form-group">
                    <label for="nama" class="field-label">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required />
                </div>

                <div class="form-group">
                    <label for="alamat" class="field-label">Alamat</label>
                    <textarea id="alamat" name="alamat" class="form-control" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>

                <div class="form-group">
                    <span class="field-label">Jenis Kelamin</span>
                    <div class="radio-group">
                        <label class="radio-card">
                            <input type="radio" name="jenis_kelamin" value="laki-laki" required>
                            <span>Laki-laki</span>
                        </label>
                        <label class="radio-card">
                            <input type="radio" name="jenis_kelamin" value="perempuan" required>
                            <span>Perempuan</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="agama" class="field-label">Agama</label>
                    <select id="agama" name="agama" class="form-control" required>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Atheis">Atheis</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sekolah_asal" class="field-label">Sekolah Asal</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal" class="form-control" placeholder="Masukkan nama sekolah asal" required />
                </div>

                <div class="form-actions">
                    <button type="submit" name="daftar" value="Daftar" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Simpan Pendaftaran
                    </button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
