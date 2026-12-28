-- Di hosting: hapus baris CREATE DATABASE dan USE
CREATE DATABASE IF NOT EXISTS istana_stabel1 CHARACTER SET utf8mb4;
USE istana_stabel1;
CREATE TABLE tiket (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  harga INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(12) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  no_hp VARCHAR(15) NOT NULL,
  tanggal DATE NOT NULL,
  tiket_id INT NOT NULL,
  jumlah INT NOT NULL,
  total INT NOT NULL,
  status ENUM('Menunggu','Lunas','Batal') NOT NULL DEFAULT 'Menunggu',
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (tiket_id) REFERENCES tiket(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Harga CONTOH, ganti sesuai harga asli
INSERT INTO tiket (nama, harga) VALUES ('Tiket Masuk',15000),('Pony Ride',25000),('Mini Zoo',20000),('Riding School',150000);
