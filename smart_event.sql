-- ===========================================
-- SMART EVENT CAMPUS V2.0
-- Database Final
-- ===========================================

DROP DATABASE IF EXISTS smart_event;
CREATE DATABASE smart_event
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE smart_event;

-- ===========================================
-- TABEL ADMIN
-- ===========================================

CREATE TABLE admin (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nama VARCHAR(100) NOT NULL,

    username VARCHAR(50) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- Password : admin123
INSERT INTO admin
(
nama,
username,
password
)

VALUES
(
'Administrator',
'admin',
SHA2('admin123',256)
);

-- ===========================================
-- TABEL EVENT
-- ===========================================

CREATE TABLE event(

id INT AUTO_INCREMENT PRIMARY KEY,

nama_event VARCHAR(150) NOT NULL,

kategori ENUM
(
'Seminar',
'Workshop',
'Lomba',
'Pelatihan'
)
NOT NULL,

tanggal DATE NOT NULL,

waktu TIME NOT NULL,

lokasi VARCHAR(150) NOT NULL,

kuota INT NOT NULL DEFAULT 0,

poster VARCHAR(255) NOT NULL DEFAULT 'default.png',

deskripsi TEXT,

status ENUM
(
'Upcoming',
'Berlangsung',
'Selesai'
)
DEFAULT 'Upcoming',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP
DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP

);

-- ===========================================
-- DATA DUMMY
-- ===========================================

INSERT INTO event
(
nama_event,
kategori,
tanggal,
waktu,
lokasi,
kuota,
poster,
deskripsi,
status
)

VALUES

(

'Seminar Artificial Intelligence',

'Seminar',

'2026-08-20',

'09:00:00',

'Aula Kampus',

200,

'default.png',

'Seminar mengenai perkembangan Artificial Intelligence di Indonesia.',

'Upcoming'

),

(

'Workshop Laravel 12',

'Workshop',

'2026-08-25',

'08:30:00',

'Laboratorium Komputer',

40,

'default.png',

'Workshop membangun aplikasi menggunakan Laravel 12.',

'Upcoming'

),

(

'Lomba UI UX',

'Lomba',

'2026-09-01',

'08:00:00',

'Gedung Serbaguna',

80,

'default.png',

'Lomba desain antarmuka aplikasi tingkat mahasiswa.',

'Upcoming'

),

(

'Pelatihan Public Speaking',

'Pelatihan',

'2026-09-05',

'13:00:00',

'Ruang Seminar',

60,

'default.png',

'Pelatihan meningkatkan kemampuan berbicara di depan umum.',

'Upcoming'

);

-- ===========================================
-- VIEW DASHBOARD
-- ===========================================

CREATE VIEW v_dashboard AS

SELECT

COUNT(*) AS total_event,

SUM(kategori='Seminar') AS seminar,

SUM(kategori='Workshop') AS workshop,

SUM(kategori='Lomba') AS lomba,

SUM(kategori='Pelatihan') AS pelatihan

FROM event;