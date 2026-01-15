# OPERASI NYATA

Aplikasi internal UKM untuk **mencatat kejadian operasional nyata di lapangan**.
Bukan absensi, bukan POS, bukan tracking karyawan.
Fokus pada **kejadian, keputusan darurat, dampak, dan pelajaran lapangan**.

---

## 🇮🇩 DOKUMENTASI (Bahasa Indonesia)

### 1. Gambaran Umum
**Operasi Nyata** membantu owner UKM memahami:
- Masalah operasional yang sering terjadi
- Keputusan darurat di lapangan
- Dampak kejadian terhadap operasional
- Pola kejadian untuk pembentukan SOP informal

Sistem ini **blame-free**, fokus pada kejadian, bukan individu.

---

### 2. Teknologi yang Digunakan
- PHP Native (tanpa framework)
- MySQL (phpMyAdmin)
- Bootstrap 5 (UI)
- GSAP (animasi)

---

### 3. Struktur Folder
```
operasi-nyata/
├── admin/
│   └── dashboard.php
├── api/
│   └── route.php
├── auth/
│   ├── login.php
│   └── logout.php
├── config/
│   └── db.php
├── insight/
│   ├── pola.php
│   ├── waktu.php
│   └── dampak.php
├── kejadian/
│   ├── detail.php
│   ├── lanjut.php
│   └── arsip.php
├── tambah.php
├── daftar.php
├── index.php
├── .env
└── README.md
```

---

### 4. Cara Clone Project
```bash
git clone https://github.com/jojohyperbackend-hub/operasi-nyataCuy.git

Pindahkan ke folder:
```
cd operasi-nyataCuy
```

---

### 5. Cara Membuat Database (phpMyAdmin)

#### 5.1 Buat Database
```sql
CREATE DATABASE operasi_nyata;
USE operasi_nyata;
```

#### 5.2 Tabel Users
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin','user') NOT NULL
);
```

#### 5.3 Tabel Kejadian
```sql
CREATE TABLE kejadian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis VARCHAR(50),
    dampak ENUM('kecil','sedang','besar'),
    tindakan TEXT,
    pelajaran TEXT,
    status ENUM('selesai','rawan','terulang'),
    is_arsip TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

### 6. Query Users (PASTI BISA LOGIN)

```sql
INSERT INTO users (username, password, role) VALUES
('Jokowi', 'HidupEntodSaeit', 'admin'),
('kasir1', '12345', 'user');
```

---

### 7. Cara Login

#### Admin
- URL: `/auth/login.php`
- Username: `Jokowi`
- Password: `HidupEntodSaeit`

Redirect ke:
```
/admin/dashboard.php
```

#### User
- Username: `kasir1`
- Password: `12345`

Redirect ke:
```
/index.php
```

---

### 8. Konsep Role
| Role | Akses |
|-----|------|
| Admin | Semua fitur (add, edit, hapus, arsip, insight) |
| User | Tambah & lihat kejadian |

---

## 🇺🇸 DOCUMENTATION (American English)

### Overview
**Operasi Nyata** is an internal UKM application designed to log real operational incidents.
It focuses on **events, emergency decisions, operational impact, and lessons learned**.

---

### Database Setup
```sql
CREATE DATABASE operasi_nyata;
USE operasi_nyata;
```

### Default Users
```sql
INSERT INTO users (username, password, role) VALUES
('Jokowi', 'HidupEntodSaeit', 'admin'),
('staff1', '12345', 'user');
```

### Login Access
- Admin is redirected to `/admin/dashboard.php`
- User is redirected to `/index.php`

---

## 🇬🇧 DOCUMENTATION (British English)

### Project Description
**Operasi Nyata** records real-world operational incidents within SMEs.
It is not an attendance or POS system.

### Roles
- Admin: Full access
- User: Incident reporting

---

## 🇷🇺 ДОКУМЕНТАЦИЯ (Русский)

### Описание проекта
**Operasi Nyata** — это внутренняя система для фиксации реальных операционных инцидентов.

### Пользователи по умолчанию
```sql
INSERT INTO users (username, password, role) VALUES
('Jokowi', 'HidupEntodSaeit', 'admin');
```

### Вход в систему
- Администратор → `/admin/dashboard.php`
- Пользователь → `/index.php`

---

## Catatan Penting
- Password **tidak di-hash** (khusus tugas akademik)
- Sistem berbasis session PHP
- Semua query menggunakan prepared statement

untuk .env
```
DB_HOST=localhost
DB_NAME=masukin_database
DB_USER=root
DB_PASS=

ADMIN_USERNAME=Jokowi
ADMIN_PASSWORD=HidupEntodSaeit
```
untuk DB_NAME=masukin_database harus sesuai dari query di atas gak bisa kalau gak sesuai
