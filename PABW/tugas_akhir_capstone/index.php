<?php
try {
    require __DIR__ . '/config/koneksi.php';
    $tiket = q('SELECT * FROM tiket ORDER BY id')->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $x) { $tiket = []; }
$info = [
    'Tiket Masuk'   => ['wpl', 'Akses masuk ke area wisata Istana Stable.'],
    'Pony Ride'     => ['pn', 'Pengalaman menunggang kuda poni.'],
    'Mini Zoo'      => ['mnzoo', 'Melihat satwa dari dekat di kebun binatang mini.'],
    'Riding School' => ['kuda', 'Latihan dasar berkuda.'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Istana Stable Cikebo - Wisata Berkuda & Rekreasi Keluarga Modern</title>
    
    <!-- Google Fonts & Font Awesome Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- TOP PROMO BAR -->
    <div class="top-bar">
        <p><i class="fa-solid fa-sparkles"></i> Nikmati keindahan wisata berkuda & rekreasi keluarga di Cikebo Majalengka! <a href="#pemesanan">Hubungi Kami</a></p>
    </div>

    <!-- NAVIGATION BAR -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#beranda" class="nav-logo"><i class="fa-solid fa-horse"></i> Istana Stable</a>
            <ul class="nav-menu" id="navMenu">
                <li><a href="#beranda" class="active"><i class="fa-solid fa-house"></i> Beranda</a></li>
                <li><a href="#about"><i class="fa-solid fa-circle-info"></i> About</a></li>
                <li><a href="#obyek-wisata"><i class="fa-solid fa-mountain-sun"></i> Obyek Wisata</a></li>
                <li><a href="#fasilitas"><i class="fa-solid fa-icons"></i> Fasilitas</a></li>
                <li><a href="#lokasi-media"><i class="fa-solid fa-photo-film"></i> Media & Lokasi</a></li>
                <li><a href="#galeri"><i class="fa-solid fa-images"></i> Galeri</a></li>
                <li><a href="#tiket"><i class="fa-solid fa-ticket"></i> Pesan Tiket</a></li>
                <li><a href="#pemesanan" class="btn-nav-book"><i class="fa-solid fa-phone"></i> Kontak Kami</a></li>
            </ul>
        </div>
    </nav>

    <!-- HERO BANNER -->
    <header class="hero-banner" id="beranda">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="logo-badge">
                <i class="fa-solid fa-horse-head"></i>
            </div>
            <span class="hero-subtitle">Destinasi Wisata Favorit Majalengka</span>
            <h1>ISTANA STABLE CIKEBO</h1>
            <p>Rasakan sensasi berkuda profesional dengan pemandangan alam hijau yang asri dan sejuk di kaki Gunung Ciremai.</p>
            
            <div class="hero-buttons">
                <a href="#tiket" class="btn btn-primary"><i class="fa-solid fa-ticket"></i> Pesan Tiket</a>
                <a href="#lokasi-media" class="btn btn-secondary"><i class="fa-solid fa-circle-play"></i> Tonton Video</a>
            </div>
        </div>

        <div class="hero-features">
            <div class="feature-card">
                <img src="images/mnzoo.jpeg" alt="Joy Ride">
                <div class="feature-text">
                    <h4>Mini zoo/Playground</h4>
                    <p>Bermain dan berteman dengan satwa yang jinak</p>
                </div>
            </div>
            <div class="feature-card">
                <img src="images/pn.jpeg" alt="Pony Ride">
                <div class="feature-text">
                    <h4>Pony Ride</h4>
                    <p>Ramah Anak-Anak</p>
                </div>
            </div>
            <div class="feature-card">
                <img src="images/aes.jpeg" alt="Pemandangan">
                <div class="feature-text">
                    <h4>Spot Foto Aesthetic</h4>
                    <p>Latar Pegunungan</p>
                </div>
            </div>
        </div>
    </header>

    <!-- ABOUT SECTION -->
    <section class="section-padding" id="about">
        <div class="container-narrow">
            <div class="about-grid">
                <div class="about-image">
                    <img src="images/wp.jpeg" alt="Suasana Istana Stable Cikebo">
                </div>
                <div class="about-text">
                    <span class="sub-heading">Tentang Kami</span>
                    <h2>Mengenal Istana Stable Cikebo</h2>
                    <p>Istana Stable Cikebo adalah destinasi rekreasi berkuda dan edukasi alam pertama di Majalengka. Berada di dataran tinggi Cikebo dengan latar Gunung Ciremai yang megah, kami menyediakan arena edukasi satwa, kelas equestrian, hingga rekreasi keluarga yang menyenangkan.</p>
                    <div class="about-badges">
                        <span><i class="fa-solid fa-check"></i> Instruktur Berpengalaman</span>
                        <span><i class="fa-solid fa-check"></i> Kuda Jinak & Terlatih</span>
                        <span><i class="fa-solid fa-check"></i> Standar Keamanan Lengkap</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS BAR -->
    <section class="stats-bar">
        <div class="stat-item">
            <h3><i class="fa-solid fa-smile"></i> 10.000+</h3>
            <p>Pengunjung Puas</p>
        </div>
        <div class="stat-item">
            <h3><i class="fa-solid fa-horse"></i> 15+</h3>
            <p>Kuda Terlatih</p>
        </div>
        <div class="stat-item">
            <h3><i class="fa-solid fa-user-shield"></i> 100%</h3>
            <p>Aman & Berlisensi</p>
        </div>
        <div class="stat-item">
            <h3><i class="fa-solid fa-star"></i> 4.9/5</h3>
            <p>Rating Pengunjung</p>
        </div>
    </section>

    <!-- OBYEK WISATA SECTION -->
    <section class="section-padding bg-alt" id="obyek-wisata">
        <div class="container-narrow">
            <div class="section-title text-center">
                <span class="sub-heading">Wahana & Atraksi</span>
                <h2>Obyek Wisata Unggulan</h2>
                <p>Klik pada obyek wisata untuk melihat detail & koleksi foto di dalamnya</p>
            </div>
            <div class="grid-3">
                <div class="attraction-card clickable" onclick="openWisataModal('arena')">
                    <div class="attraction-badge"><i class="fa-solid fa-images"></i> Klik Lihat Foto</div>
                    <img src="images/kuda.jpeg" alt="Arena Berkuda">
                    <div class="attraction-body">
                        <h3><i class="fa-solid fa-horse"></i> Arena Berkuda Utama</h3>
                        <p>Lintasan pacuan dan berkuda santai seluas 2 hektar dilapisi rumput asri dengan panorama Cikebo.</p>
                    </div>
                </div>

                <div class="attraction-card clickable" onclick="openWisataModal('edukasi')">
                    <div class="attraction-badge"><i class="fa-solid fa-images"></i> Klik Lihat Foto</div>
                    <img src="images/stw.jpeg" alt="Edukasi Satwa">
                    <div class="attraction-body">
                        <h3><i class="fa-solid fa-heart"></i> Taman Edukasi Satwa</h3>
                        <p>Area interaksi langsung di mana anak-anak dapat menyapa, memandikan, dan memberi makan kuda poni.</p>
                    </div>
                </div>

                <div class="attraction-card clickable" onclick="openWisataModal('spotfoto')">
                    <div class="attraction-badge"><i class="fa-solid fa-images"></i> Klik Lihat Foto</div>
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzibSgo_M9JYGD-QNv6_G6deaw3Kncx2Mpb75x-nmMHfS95mmcAo6gye-c&s=10" alt="Spot Foto Aesthetic">
                    <div class="attraction-body">
                        <h3><i class="fa-solid fa-camera"></i> Spot Foto Aesthetic</h3>
                        <p>Puluhan sudut fotografi romantis dan Instagramable berlatar Tugu Istana Stable & lanskap Gunung Ciremai.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FASILITAS SECTION -->
    <section class="section-padding" id="fasilitas">
        <div class="container-narrow">
            <div class="section-title text-center">
                <span class="sub-heading">Kenyamanan Pengunjung</span>
                <h2>Fasilitas Wisata Lengkap</h2>
                <p>Kami memastikan kunjungan Anda nyaman dengan berbagai sarana pendukung modern</p>
            </div>
            <div class="grid-4">
                <div class="facility-box">
                    <i class="fa-solid fa-utensils"></i>
                    <h4>Resto & Cafe Cikebo</h4>
                    <p>Hidangan kuliner lokal dan tempat bersantai</p>
                </div>
                <div class="facility-box">
                    <i class="fa-solid fa-square-parking"></i>
                    <h4>Parkir Luas</h4>
                    <p>Kapasitas besar untuk bus dan mobil</p>
                </div>
                <div class="facility-box">
                    <i class="fa-solid fa-mosque"></i>
                    <h4>Mushola Bersih</h4>
                    <p>Sarana ibadah yang nyaman dan terawat</p>
                </div>
                <div class="facility-box">
                    <i class="fa-solid fa-restroom"></i>
                    <h4>Toilet & Locker</h4>
                    <p>Fasilitas umum bersih berserta tempat ganti</p>
                </div>
            </div>
        </div>
    </section>

    <!-- MEDIA & MAPS SECTION (SEIMBANG YOUTUBE & MAPS TANPA KOSONG) -->
    <section class="section-padding bg-alt" id="lokasi-media">
        <div class="container-narrow">
            <div class="media-maps-grid">
                
                <!-- KOLOM KIRI: VIDEO YOUTUBE -->
                <div class="media-box">
                    <div class="section-title">
                        <span class="sub-heading">Video Suasana</span>
                        <h2>Keseruan di Istana Stable</h2>
                        <p>Intip keindahan alam & aktivitas pengunjung secara langsung.</p>
                    </div>
                    <div class="responsive-video-main">
                        <iframe
                        src="https://www.youtube.com/embed/ecQnJQBbG3g"
                        title="Wisata Istana Stable Cikebo"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                        </iframe>
                    </div>
                </div>
                <!-- KOLOM KANAN: MAPS & LOKASI -->
                <div class="maps-box">
                    <div class="section-title">
                        <span class="sub-heading">Peta Lokasi</span>
                        <h2>Google Maps & Rute</h2>
                        <p>Akses gampang menuju Cikebo, Majalengka.</p>
                    </div>
                    <div class="responsive-maps-main">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.552994991191!2d108.2612349!3d-6.8240209!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f2f25b128bb9f%3A0x8e833f2cf32f501b!2sIstana%20Stable!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <a href="https://maps.google.com/?q=Istana+Stable+Cikebo+Majalengka" target="_blank" class="btn-maps-link">
                        <i class="fa-solid fa-diamond-turn-right"></i> Buka Petunjuk Arah
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section class="section-padding bg-alt" id="tiket">
        <div class="container-narrow">
            <div class="section-title text-center">
                <h2>Daftar Paket Wisata</h2>
                <p>Pilih paket, isi data kunjungan, lalu bayar di loket.</p>
            </div>
            <?php if (!$tiket): ?><p class="alert">Pemesanan online belum tersedia. Silakan hubungi kami.</p><?php endif; ?>
            <div class="paket-grid">
                <?php foreach ($tiket as $t): [$foto, $ket] = $info[$t['nama']] ?? ['wpl', '']; ?>
                <article class="paket-card">
                    <img src="images/<?= $foto ?>.jpeg" alt="<?= e($t['nama']) ?>">
                    <div>
                        <h3><?= e($t['nama']) ?></h3>
                        <p><?= e($ket) ?></p>
                        <strong><?= rp($t['harga']) ?></strong>
                        <a href="pesan.php?tiket=<?= (int)$t['id'] ?>" class="btn btn-primary">Pesan</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- GALERI SECTION -->
    <section class="section-padding" id="galeri">
        <div class="container-narrow">
            <div class="section-title text-center">
                <span class="sub-heading">Dokumentasi</span>
                <h2>Galeri Wisata Cikebo</h2>
                <p>Klik gambar untuk melihat momen-momen seru pengunjung Istana Stable</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (1).jpeg" alt="Spot Pemandangan">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (2).jpeg" alt="Aktivitas Berkuda">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (3).jpeg" alt="Kuda Poni Anak">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (4).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (4).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (4).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (5).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (6).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (7).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (8).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (9).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (10).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (12).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (13).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div><div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (14).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (15).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (16).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (17).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (18).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (19).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (20).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (21).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (22).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (23).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (24).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (25).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (27).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (28).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (29).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (30).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (31).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (32).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (33).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (34).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (35).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div class="gallery-card" onclick="openLightbox(this)">
                    <img src="images/doc (36).jpeg" alt="Keindahan Cikebo">
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="pemesanan">
        <div class="footer-body">
            <div class="footer-col">
                <h2><i class="fa-solid fa-horse"></i> Istana Stable Cikebo</h2>
                <p>Destinasi rekreasi keluarga terlengkap dengan standar keselamatan berkuda nomor satu di Majalengka.</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi Cepat</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#about">Tentang Kami</a></li>
                    <li><a href="#obyek-wisata">Obyek Wisata</a></li>
                    <li><a href="#fasilitas">Fasilitas</a></li>
                    <li><a href="#lokasi-media">Media & Lokasi</a></li>
                    <li><a href="#galeri">Galeri Foto</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Kontak Informasi</h4>
                <p><i class="fa-solid fa-phone"></i> +62 821-1949-8600</p>
                <p><i class="fa-solid fa-envelope"></i> info@istanastablecikebo.com</p>
                <p><i class="fa-solid fa-location-dot"></i> Jl. Raya Cikebo, Teras, Cigasong, Majalengka</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 <strong>Istana Stable Cikebo</strong>. Seluruh Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- LIGHTBOX MODAL UNTUK GALERI SATUAN -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="close-btn">&times;</span>
        <img class="lightbox-content" id="lightbox-img">
    </div>

    <!-- MODAL DETAIL OBYEK WISATA -->
    <div id="wisataModal" class="modal-wisata">
        <div class="modal-wisata-content">
            <span class="close-wisata-btn" onclick="closeWisataModal()">&times;</span>
            <h2 id="modalTitle">Judul Wisata</h2>
            <p id="modalDesc">Deskripsi wisata...</p>
            <h4 style="margin: 15px 0 10px 0; color: var(--primary);"><i class="fa-solid fa-images"></i> Foto Galeri Wahana:</h4>
            <div class="modal-photo-grid" id="modalPhotoGrid"></div>
        </div>
    </div>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281234567890" target="_blank" class="float-wa" title="Hubungi Kami via WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <script src="js/script.js"></script>
</body>
</html>