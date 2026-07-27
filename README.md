# 📱 Sistem Pakar Diagnosis Kerusakan Smartphone

Sistem Pakar Diagnosis Kerusakan Smartphone merupakan aplikasi berbasis web yang membantu pengguna mengidentifikasi kemungkinan kerusakan pada smartphone berdasarkan gejala yang dipilih. Sistem ini menggunakan metode **Forward Chaining** sebagai mesin inferensi untuk menghasilkan diagnosis beserta solusi perbaikan.

> Dibangun menggunakan **PHP Native**, **MySQL**, dan **Bootstrap** sehingga ringan, mudah dikembangkan, dan mudah dijalankan secara lokal menggunakan XAMPP.

---

## ✨ Fitur

### Pengguna

- Melakukan diagnosis kerusakan smartphone
- Memilih satu atau lebih gejala
- Menampilkan hasil diagnosis
- Menampilkan solusi perbaikan
- Melihat riwayat diagnosis
- Detail hasil diagnosis

### Administrator

- Login Admin
- Dashboard Admin
- CRUD Data Gejala
- CRUD Data Kerusakan
- CRUD Basis Pengetahuan (Rule)
- Kelola Riwayat Diagnosis
- Kelola Data Administrator

---

## 🧠 Metode Forward Chaining

Metode **Forward Chaining** merupakan teknik penalaran yang dimulai dari fakta (gejala) yang dipilih pengguna, kemudian sistem akan mencocokkannya dengan aturan (Rule IF-THEN) hingga memperoleh kesimpulan berupa jenis kerusakan smartphone.

### Contoh Rule

```
IF
    Smartphone tidak dapat menyala
AND
    Tidak dapat diisi daya
THEN
    Kerusakan IC Power
```

---

## 🛠️ Teknologi

| Teknologi | Digunakan Untuk |
|-----------|-----------------|
| PHP Native | Backend |
| MySQL | Database |
| HTML5 | Struktur Halaman |
| CSS3 | Tampilan |
| JavaScript | Interaksi |
| Bootstrap 5 | User Interface |
| XAMPP | Local Server |

---

## 📂 Struktur Project

```text
📦 Sistem-Pakar-Smartphone
├── 📁 admin/              # Halaman administrator
├── 📁 assets/             # CSS, JS, gambar, icon
├── 📁 classes/            # Class aplikasi
├── 📁 config/             # Konfigurasi database
├── 📁 database/           # File SQL Database
│
├── 📄 index.php           # Halaman utama
├── 📄 diagnosis.php       # Form diagnosis
├── 📄 riwayat.php         # Riwayat diagnosis
├── 📄 detail_riwayat.php  # Detail hasil diagnosis
├── 📄 README.md
```

---

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/alfathalifdewa/sistem-pakar-smartphone.git
```

### 2. Pindahkan Project

Salin project ke folder

```
xampp/htdocs/
```

### 3. Buat Database

```
spforward_chaining
```

### 4. Import Database

Import file SQL yang terdapat pada folder

```
database/
```

### 5. Jalankan

```
http://localhost/nama-folder-project
```

---

## 🔐 Login Administrator

| Username | Password |
|----------|----------|
| admin | password |

> Disarankan mengganti username dan password setelah instalasi pertama.

---

## 📸 Tampilan Aplikasi

- Landing Page
- Form Diagnosis
- Hasil Diagnosis
- Riwayat Diagnosis
- Dashboard Admin
- Manajemen Gejala
- Manajemen Kerusakan
- Manajemen Rule

---

## 🎯 Tujuan

- Membantu pengguna melakukan diagnosis awal kerusakan smartphone.
- Membantu teknisi pemula dalam proses identifikasi kerusakan.
- Mengimplementasikan metode Forward Chaining pada Sistem Pakar.
- Menjadi media pembelajaran mengenai Artificial Intelligence berbasis web.

---

## 👨‍💻 Developer

**Alfathalif Dewa Listyoka**

Fresh Graduate Teknik Informatika  
Universitas Indraprasta PGRI

GitHub:
https://github.com/alfathalifdewa

LinkedIn:
https://www.linkedin.com/in/alfathalif-dewa/

---

## 📄 Lisensi

Project ini dikembangkan untuk keperluan akademik dan pembelajaran. Silakan digunakan sebagai referensi dengan tetap mencantumkan kredit kepada pengembang.