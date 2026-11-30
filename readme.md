# Sistem Pendukung Keputusan Penilaian Kinerja Karyawan Hotel Madani dengan Metode WASPAS

Aplikasi web Sistem Pendukung Keputusan (SPK) untuk mengevaluasi dan meranking kinerja karyawan Hotel Madani menggunakan metode **Weighted Aggregated Sum Product Assessment (WASPAS)**. Aplikasi dibangun dengan CodeIgniter 4 dan MySQL, dengan antarmuka berbasis Bootstrap SB Admin 2.

Proyek ini merupakan implementasi dari artikel ilmiah yang dipublikasikan pada *Journal of Computer Science, Information Technology and Telecommunication Engineering (JCoSITTE)*, Vol. 6, No. 2, September 2025.

## Latar Belakang

Penilaian kinerja karyawan di industri perhotelan sering dilakukan secara manual sehingga cenderung subjektif dan memakan waktu. Sistem ini menggantikan proses tersebut dengan perhitungan otomatis berbasis kriteria dan bobot yang terukur, sehingga hasil peringkat lebih objektif, konsisten, dan dapat ditelusuri langkah demi langkah.

## Fitur

- **Autentikasi** dengan halaman login dan CAPTCHA penjumlahan sederhana.
- **Manajemen kriteria dan bobot**: tambah, ubah, dan hapus kriteria beserta atribut (benefit/cost) dan bobotnya. Bobot dinormalisasi otomatis saat perhitungan.
- **Manajemen data karyawan**: input, ubah, hapus, dan pencarian nilai evaluasi tiap karyawan per kriteria.
- **Perhitungan WASPAS transparan**: menampilkan tahapan matriks keputusan, matriks ternormalisasi, nilai preferensi SAW (Q1), WP (Q2), hingga nilai akhir Q.
- **Hasil keputusan**: tabel peringkat karyawan berdasarkan nilai Q dari tertinggi ke terendah.

## Metode WASPAS

WASPAS menggabungkan *Simple Additive Weighting* (SAW) dan *Weighted Product* (WP).

Normalisasi matriks keputusan:

- Kriteria benefit: `r_ij = x_ij / max(x_ij)`
- Kriteria cost: `r_ij = min(x_ij) / x_ij`

Nilai preferensi:

```
Q1_i = sum_j ( r_ij * w_j )          (SAW)
Q2_i = prod_j ( r_ij ^ w_j )         (WP)
Q_i  = 0.5 * Q1_i + 0.5 * Q2_i       (WASPAS)
```

Bobot `w_j` diperoleh dengan membagi bobot mentah setiap kriteria dengan total seluruh bobot. Implementasinya ada di `app/Controllers/WaspasController.php`.

## Kriteria Penilaian

Skala penilaian 1 sampai 5. Seluruh kriteria bertipe benefit.

| Kode | Kriteria | Bobot | Bobot Ternormalisasi |
|------|----------|------:|---------------------:|
| C1 | Accuracy of Doing Job | 10 | 0,1667 |
| C2 | Job Knowledge | 9 | 0,1500 |
| C3 | Potential to Learn to Other Section | 7 | 0,1167 |
| C4 | Initiative / Motivation | 6 | 0,1000 |
| C5 | Hard Working | 7 | 0,1167 |
| C6 | Able to Communicate with Others | 7 | 0,1167 |
| C7 | Discipline | 6 | 0,1000 |
| C8 | Productivity / Efficiency | 4 | 0,0667 |
| C9 | Responsibility | 4 | 0,0667 |

## Hasil Pengujian

Pengujian menggunakan 10 sampel karyawan. Peringkat dari sistem dibandingkan dengan penilaian manual tim HRD menggunakan koefisien korelasi Spearman dan menghasilkan **rho = 0,88**, yang menunjukkan korelasi positif tinggi.

| Peringkat | Karyawan | Q1 (SAW) | Q2 (WP) | Q (WASPAS) |
|:---------:|----------|---------:|--------:|-----------:|
| 1 | A.P. | 0,8000 | 0,7863 | 0,7932 |
| 2 | J.S. | 0,8100 | 0,7633 | 0,7866 |
| 3 | F.H. | 0,7933 | 0,7715 | 0,7824 |
| 4 | M.Z.S. | 0,8000 | 0,7640 | 0,7820 |
| 5 | D.E.P. | 0,7533 | 0,7263 | 0,7398 |
| 6 | B.S. | 0,7300 | 0,7179 | 0,7240 |
| 7 | H.N. | 0,7033 | 0,6880 | 0,6957 |
| 8 | M.A.N.U. | 0,6533 | 0,6390 | 0,6462 |
| 9 | M.F. | 0,6000 | 0,5679 | 0,5839 |
| 10 | E.W. | 0,5833 | 0,5721 | 0,5777 |

Nama karyawan ditampilkan dalam bentuk inisial.

## Teknologi

| Komponen | Teknologi |
|----------|-----------|
| Bahasa | PHP |
| Framework | CodeIgniter 4 (arsitektur MVC) |
| Basis data | MySQL |
| Antarmuka | Bootstrap, template SB Admin 2 |
| Autentikasi | Myth:Auth (tabel migrasi) dan login sesi kustom |
| Dependensi | Composer |
| Lingkungan pengembangan | XAMPP, Visual Studio Code, Git |

## Struktur Direktori

```
.
├── app/
│   ├── Config/            Konfigurasi aplikasi, rute, dan basis data
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── KriteriaBobotController.php
│   │   ├── DataKaryawanController.php
│   │   └── WaspasController.php      Perhitungan WASPAS dan hasil keputusan
│   ├── Database/Migrations/          Skema tabel
│   ├── Filters/                      Filter autentikasi
│   ├── Libraries/CaptchaLib.php      Pembuat CAPTCHA
│   ├── Models/
│   └── Views/
│       ├── auth/                     Halaman login dan registrasi
│       └── waspas/                   Beranda, kriteria, karyawan, metode, hasil
├── public/                           Document root (index.php dan aset)
├── tests/
├── writable/
├── composer.json
└── spark                             CLI CodeIgniter
```

## Skema Basis Data

| Tabel | Kolom utama |
|-------|-------------|
| `kriteria` | `id`, `kriteria`, `bobot_kriteria`, `atribut` (benefit/cost) |
| `data_karyawan` | `id`, `nama` |
| `nilai_evaluasi` | `id`, `karyawan_id`, `kriteria_id`, `nilai` |

Tabel autentikasi bawaan Myth:Auth juga dibuat oleh migrasi.

## Instalasi

### Prasyarat

- PHP 8.1 atau lebih baru dengan ekstensi `intl`, `mbstring`, `mysqlnd`, dan `gd` (dibutuhkan untuk CAPTCHA)
- Composer
- MySQL atau MariaDB (misalnya melalui XAMPP)
- Git

### Langkah

1. Clone repositori dan masuk ke direktorinya.

   ```bash
   git clone https://github.com/<username>/<nama-repo>.git
   cd <nama-repo>
   ```

2. Pasang dependensi.

   ```bash
   composer install
   ```

3. Salin berkas environment.

   ```bash
   cp env .env
   ```

4. Buat basis data MySQL bernama `waspas_kel11`, lalu sesuaikan koneksi pada `.env` (atau `app/Config/Database.php`).

   ```ini
   database.default.hostname = localhost
   database.default.database = waspas_kel11
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```

5. Jalankan migrasi.

   ```bash
   php spark migrate --all
   ```

6. Jalankan server pengembangan.

   ```bash
   php spark serve
   ```

   Buka `http://localhost:8080` pada browser.

### Alur Penggunaan

1. Login ke aplikasi.
2. Buka menu **Kriteria dan Bobot** dan pastikan kriteria serta bobot sudah sesuai.
3. Buka menu **Data Karyawan** dan masukkan nilai evaluasi tiap karyawan.
4. Buka menu **Metode WASPAS** untuk melihat tahapan perhitungan.
5. Buka menu **Hasil Keputusan** untuk melihat peringkat akhir.

Aplikasi tidak menyertakan seeder, sehingga data kriteria dan karyawan perlu dimasukkan secara manual melalui antarmuka.

## Catatan Keamanan

- Kredensial login saat ini ditulis langsung (hardcoded) di `app/Controllers/AuthController.php`. Ganti dengan autentikasi berbasis basis data dan hash kata sandi sebelum aplikasi digunakan di lingkungan produksi.
- Jangan mengunggah berkas `.env` yang berisi kredensial basis data ke repositori publik. Pastikan `.env` tercantum di `.gitignore`.
- Atur `CI_ENVIRONMENT = production` saat dideploy.

## Pengembangan Lanjutan

- Penambahan kriteria seperti kepuasan rekan kerja dan inovasi kerja
- Pengujian pada populasi karyawan yang lebih besar dan pada periode berbeda
- Modul laporan dan dashboard visualisasi interaktif

## Penulis

Proyek ini dikembangkan oleh Kelompok 11, Program Studi Ilmu Komputer, Universitas Negeri Medan:

- Louders Yoakim Telaumbanua
- Rendy Zikriansyah Fauzi Saragih
- Joel Arie Putranta Ginting

Korespondensi: Rendy Zikriansyah Fauzi Saragih (rendy.saragih99@gmail.com)

## Sitasi

Jika proyek ini membantu penelitian Anda, silakan merujuk pada artikel berikut:

```
Telaumbanua, L. Y., Saragih, R. Z. F., Ginting, J. A. P., & Niska, D. Y. (2025).
Web-Based Decision Support System for Employee Performance Evaluation at Madani Hotel
Using the WASPAS (Weighted Aggregated Sum Product Assessment) Method.
Journal of Computer Science, Information Technology and Telecommunication Engineering
(JCoSITTE), 6(2), 862-869. https://doi.org/10.30596/jcositte.v6i2.24790
```

## Lisensi

Kode sumber mengikuti lisensi pada berkas [LICENSE](LICENSE). Artikel ilmiah terkait dilisensikan di bawah Creative Commons Attribution-ShareAlike 4.0 International.
