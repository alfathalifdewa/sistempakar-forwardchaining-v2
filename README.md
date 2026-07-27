# 📱 Sistem Pakar Diagnosis Kerusakan Smartphone

Sistem Pakar Diagnosis Kerusakan Smartphone adalah aplikasi berbasis web yang membantu pengguna mengidentifikasi kemungkinan kerusakan pada smartphone berdasarkan gejala yang dipilih. Sistem ini menerapkan metode **Forward Chaining** untuk menghasilkan diagnosis beserta solusi yang relevan.

![Preview](preview.png)

---

## ✨ Tentang Proyek

Proyek ini dikembangkan sebagai implementasi metode **Forward Chaining** pada sistem pakar. Pengguna hanya perlu memilih gejala yang dialami, kemudian sistem akan melakukan proses inferensi berdasarkan basis pengetahuan (knowledge base) untuk menentukan kemungkinan jenis kerusakan.

Aplikasi dibuat menggunakan **PHP Native** sehingga ringan, mudah dipelajari, dan dapat dijalankan langsung melalui XAMPP.

---

## 🚀 Fitur

### 👤 Pengguna
- Melakukan diagnosis kerusakan smartphone
- Memilih satu atau lebih gejala
- Menampilkan hasil diagnosis
- Menampilkan solusi perbaikan
- Menyimpan riwayat konsultasi

### 🔐 Administrator
- Login Admin
- Kelola data gejala
- Kelola data kerusakan
- Kelola aturan (Rule IF-THEN)
- Kelola riwayat diagnosis
- Dashboard statistik

---

## 🧠 Metode Forward Chaining

Forward Chaining merupakan metode penalaran yang dimulai dari kumpulan fakta (gejala) yang diberikan pengguna. Sistem kemudian mencocokkan fakta tersebut dengan aturan yang tersedia hingga memperoleh kesimpulan berupa jenis kerusakan smartphone.

```
IF
    Smartphone tidak bisa menyala
AND
    Tidak dapat diisi daya
THEN
    Kerusakan IC Power
```

---

## 🛠️ Tech Stack

| Teknologi | Keterangan |
|-----------|------------|
| PHP Native | Backend |
| MySQL | Database |
| HTML5 | Struktur Halaman |
| CSS3 | Styling |
| JavaScript | Interaksi |
| Bootstrap 5 | UI Framework |
| XAMPP | Web Server |

---

## 📂 Struktur Sistem

```
📦 Sistem Pakar
├── admin/
├── assets/
├── config/
├── database/
├── includes/
├── pages/
├── process/
├── index.php
└── README.md
```

---

## 📸 Tampilan Aplikasi

### Landing Page
- Tampilan modern dan responsif
- Form diagnosis
- Navigasi riwayat diagnosis

### Dashboard Admin
- Manajemen data gejala
- Manajemen kerusakan
- Manajemen rule
- Riwayat diagnosis

---

## ⚙️ Instalasi

1. Clone repository

```bash
git clone https://github.com/alfathalifdewa/spforward.git
```

2. Pindahkan project ke folder **htdocs**

3. Buat database

```
spforward_chaining
```

4. Import file SQL

5. Jalankan melalui browser

```
http://localhost/sistem-pakar-smartphone
```

---

## 🔑 Login Admin

| Username | Password |
|----------|----------|
| admin | password |

> Ganti username dan password setelah instalasi pertama demi keamanan.

---

## 📋 Contoh Diagnosis

| Gejala | Hasil |
|---------|-------|
| Smartphone mati total | IC Power Rusak |
| Baterai cepat habis | Kerusakan Baterai |
| Touchscreen tidak responsif | Kerusakan Touchscreen |

---

## 🎯 Tujuan Pengembangan

- Membantu pengguna mengenali kerusakan smartphone.
- Mempermudah teknisi pemula dalam proses identifikasi awal.
- Mengimplementasikan konsep Artificial Intelligence menggunakan metode Forward Chaining.
- Menjadi media pembelajaran mengenai sistem pakar berbasis web.

---

## 👨‍💻 Developer

**Alfathalif Dewa Listyoka**

Fresh Graduate - Teknik Informatika  
Universitas Indraprasta PGRI

GitHub : https://github.com/alfathalifdewa

---

## 📄 Lisensi

Project ini dibuat untuk keperluan penelitian dan pembelajaran. Silakan gunakan sebagai referensi dengan tetap mencantumkan kredit kepada pengembang.