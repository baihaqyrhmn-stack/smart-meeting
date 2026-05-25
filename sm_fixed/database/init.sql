CREATE DATABASE IF NOT EXISTS db_office_smart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_office_smart;

CREATE TABLE IF NOT EXISTS m_ruangan (
    id_ruangan INT PRIMARY KEY AUTO_INCREMENT,
    nama_ruangan VARCHAR(50) NOT NULL,
    kapasitas INT NOT NULL DEFAULT 10,
    fasilitas TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS m_karyawan (
    id_karyawan INT PRIMARY KEY AUTO_INCREMENT,
    nik VARCHAR(20) NOT NULL UNIQUE,
    nama_karyawan VARCHAR(100) NOT NULL,
    divisi VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS t_booking (
    id_booking INT PRIMARY KEY AUTO_INCREMENT,
    id_karyawan INT NOT NULL,
    id_ruang INT NOT NULL,
    tanggal_rapat DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    agenda VARCHAR(255),
    status TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_karyawan) REFERENCES m_karyawan(id_karyawan) ON DELETE CASCADE,
    FOREIGN KEY (id_ruang) REFERENCES m_ruangan(id_ruangan) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS t_log_aktivitas (
    id_log INT PRIMARY KEY AUTO_INCREMENT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO m_ruangan (nama_ruangan, kapasitas, fasilitas) VALUES
('R - Kalimantan', 20, 'Proyektor, TV 65 inch, 20 Kursi, 5 Meja, Whiteboard, AC'),
('R - Sumatera', 15, 'TV 55 inch, 15 Kursi, 3 Meja, AC, Sound System'),
('R - Jawa', 30, 'Proyektor, TV 75 inch, 30 Kursi, 8 Meja, Whiteboard, AC, Podium'),
('R - Sulawesi', 10, 'TV 43 inch, 10 Kursi, 2 Meja, AC'),
('R - Papua', 8, 'TV 43 inch, 8 Kursi, 2 Meja, AC, Whiteboard');

INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES
('EMP001', 'Wawan Sismadi', 'Marketing'),
('EMP002', 'Budi Santoso', 'IT Development'),
('EMP003', 'Sari Dewi', 'HRD'),
('EMP004', 'Ahmad Fauzi', 'Finance'),
('EMP005', 'Rina Marlina', 'Operations');

INSERT INTO t_booking (id_karyawan, id_ruang, tanggal_rapat, jam_mulai, jam_selesai, agenda, status) VALUES
(1, 1, '2026-05-12', '09:00:00', '11:00:00', 'Meeting Internal Marketing Q2', 'Pinjam'),
(2, 2, '2026-05-12', '10:00:00', '12:00:00', 'Sprint Planning IT', 'Pinjam'),
(3, 3, '2026-05-13', '13:00:00', '15:00:00', 'Rekrutmen Karyawan Baru', 'Pinjam');
