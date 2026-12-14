# Sistem Pakar Penyakit Pernapasan (Case-Based Reasoning)

Aplikasi web sistem pakar untuk **skrining awal gangguan pernapasan** menggunakan metode **Case-Based Reasoning (CBR)** dengan siklus **4R** (*Retrieve, Reuse, Revise, Retain*). Dibangun menggunakan PHP 8.1+ *native* berarsitektur MVC sederhana tanpa *framework*.

> **Disclaimer Medis:** Sistem ini hanya merupakan alat bantu skrining awal dan edukasi, **bukan pengganti** pemeriksaan maupun diagnosis resmi dokter. Seluruh berkas *seed* (`database/seed.sql` dan `database/seed_kasus.sql`) berisi **data DUMMY** untuk keperluan pengembangan dan pengujian.

---

## Fitur Utama

### 1. Pasien & Pengunjung (Tamu)
- **Mode Tamu & Akun Pasien:** Pengunjung dapat langsung melakukan skrining tanpa akun (diidentifikasi dengan `session_token` acak 64 karakter) atau mendaftar akun pasien agar riwayat tersimpan.
- **Formulir Gejala Bertahap:** Gejala dikelompokkan per kategori dengan penjelasan bahasa awam dalam tiga tipe input: biner (*Ya/Tidak*), skala keparahan (*0–3*), dan durasi (*0–3*).
- **Deteksi Tanda Bahaya (*Red-Flag*):** Peringatan darurat menuju IGD selalu ditampilkan bila pasien memilih gejala berstatus `is_redflag = 1`, terlepas dari skor CBR.
- **Transparansi Perhitungan CBR:** Menampilkan kandidat penyakit teratas (*Top-K*), solusi/penanganan awal, perbandingan gejala terhadap kasus rujukan, rincian kontribusi bobot tiap gejala, serta status validasi pakar.
- **Riwayat & Penilaian:** Filter riwayat skrining berdasarkan rentang tanggal/penyakit dan penilaian kepuasan hasil (*rating* 1–5).

### 2. Pakar & Administrator
- **Dashboard Analitik:** Ringkasan diagnosa harian/bulanan, rata-rata *similarity*, antrean validasi, ukuran basis kasus aktif, dan grafik distribusi penyakit (Chart.js).
- **Master Penyakit & Gejala:** CRUD lengkap dengan aturan *soft delete* (`is_active = 0`) otomatis apabila data sudah dirujuk oleh basis kasus atau riwayat diagnosa.
- **Pengaturan Bobot Global:** Penyesuaian bobot gejala (skala `1–10`) secara massal beserta pencatatan perubahan di `log_aktivitas`.
- **Manajemen Basis Kasus & CSV:** CRUD basis kasus, deteksi kasus duplikat (`>= threshold_duplikat`), unduh *template* CSV, impor kasus dari CSV, dan ekspor basis kasus ke CSV.
- **Antrean Validasi (*Revise* & *Retain*):** Pakar meninjau diagnosa berstatus `revise` atau `baru` dengan tiga keputusan dalam satu transaksi database:
  - **Terima:** Mengonfirmasi hasil sistem dan menyimpan kasus ke basis kasus (*Retain*) atau menambah `frekuensi_digunakan` bila terdeteksi duplikat.
  - **Revisi:** Mengoreksi penyakit final, nilai gejala, serta saran tambahan sebelum di-*retain*.
  - **Tolak:** Menolak hasil dengan alasan wajib dan mengarsipkan kasus (`status = 'arsip'`) untuk jejak audit.
- **Evaluasi Akurasi (LOOCV):** Pengujian *Leave-One-Out Cross Validation* pada basis kasus aktif lengkap dengan *Top-1 Accuracy*, *Top-3 Accuracy*, *Confusion Matrix*, serta *Precision*, *Recall*, dan *F1-Score* per penyakit.
- **Pengaturan Parameter CBR & Pengguna:** Konfigurasi dinamis ambang batas CBR (`threshold_reuse`, `threshold_revise`, `threshold_duplikat`, `top_k`, `metode_similarity`) dan manajemen akun Pakar/Admin + *audit log*.

---

## Teknologi

- **Backend:** PHP 8.1+ *native* (pola MVC sederhana, tanpa *framework*)
- **Database:** MySQL 8.0.16+ / MariaDB 10.5+ (InnoDB, akses murni **PDO Prepared Statements**)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript, Bootstrap 5.3, Bootstrap Icons, DataTables, Chart.js, SweetAlert2
- **Pengujian:** PHPUnit 10.5
- **Lingkungan Lokal:** Laragon (Apache + MySQL)

---

## Struktur Direktori

```text
sistem-pakar-cbr/
├── app/
│   ├── controllers/   # Controller MVC (Auth, Diagnosa, Penyakit, Gejala, Kasus, Bobot, Validasi, Evaluasi, dll.)
│   ├── models/        # Akses data PDO (User, Penyakit, Gejala, Kasus, Diagnosa, Validasi, Pengaturan, LogAktivitas)
│   ├── services/      # Logika domain CBR murni (CBREngine.php: Retrieve, Reuse, Revise, Retain, LOOCV)
│   ├── views/         # Antarmuka HTML/PHP (publik/pasien & panel pakar/admin)
│   └── helpers.php    # Escaping output, CSRF, sesi/RBAC, flash message, security headers, audit log
├── config/
│   ├── .env.example   # Contoh berkas konfigurasi (salin menjadi config/.env)
│   └── database.php   # Pemuat .env dan koneksi tunggal PDO
├── database/
│   ├── schema.sql     # Skema tabel & pengaturan awal CBR
│   ├── seed.sql       # Data DUMMY penyakit & gejala
│   ├── seed_kasus.sql # Data DUMMY 20 kasus awal
│   └── setup_init.php # Skrip CLI inisialisasi seed DUMMY & pembuatan akun Admin/Pakar pertama
├── docs/
│   └── PRD.md         # Dokumen spesifikasi kebutuhan produk (Product Requirements Document)
├── public/            # Satu-satunya titik masuk web (index.php, css/, js/)
└── tests/             # Unit & integration test PHPUnit (CBREngineTest, ValidasiTest, ValidasiDbTest, EvaluasiTest)
```

---

## Panduan Instalasi & Menjalankan Proyek

### Prasyarat
- **Laragon** (direkomendasikan) atau Apache + PHP >= 8.1 (`pdo_mysql`, `mbstring`, `json`, `fileinfo`, `mod_rewrite` aktif)
- **MySQL 8.0.16+** atau **MariaDB 10.5+**
- **Composer** (opsional untuk menjalankan aplikasi web; diperlukan bila ingin menginstal dan menjalankan PHPUnit)

### Langkah Instalasi

1. **Tempatkan proyek di folder web server**
   Letakkan folder proyek di dalam direktori `www` Laragon, misalnya:
   ```text
   C:\laragon\www\sistem-pakar-cbr
   ```

2. **Siapkan berkas konfigurasi `config/.env`**
   Salin `config/.env.example` menjadi `config/.env`, lalu sesuaikan nama database, pengguna, dan kata sandi MySQL Anda:
   ```powershell
   Copy-Item config\.env.example config\.env
   ```

3. **Impor skema database**
   Pastikan MySQL/MariaDB di Laragon sudah berjalan, kemudian jalankan:
   ```bash
   mysql -u root < database/schema.sql
   ```
   *(Jika akun `root` MySQL Anda memakai kata sandi, tambahkan `-p`: `mysql -u root -p < database/schema.sql`.)*

4. **Inisialisasi data awal (DUMMY) dan akun Admin/Pakar**
   Jalankan skrip penyiapan melalui terminal dari *root* proyek:
   ```bash
   php database/setup_init.php --with-cases
   ```
   Skrip ini akan:
   - Memasukkan master penyakit & gejala *dummy* (`database/seed.sql`).
   - Memasukkan 20 basis kasus *dummy* awal (`database/seed_kasus.sql`) karena opsi `--with-cases`.
   - Membuat akun pertama `admin@sistem-pakar.test` (Admin) dan `pakar@sistem-pakar.test` (Pakar) dengan **kata sandi acak** yang ditampilkan **satu kali** di terminal. **Simpan kata sandi tersebut.**

5. **(Opsional) Instal dependensi pengembangan untuk PHPUnit**
   Aplikasi web sudah memiliki *autoloader* bawaan sehingga dapat langsung berjalan tanpa `vendor/`. Jika ingin menjalankan pengujian PHPUnit:
   ```bash
   composer install
   ```

6. **Buka aplikasi di browser**
   - Virtual host Laragon: `http://sistem-pakar-cbr.test` (atau `http://sistem-pakar.test` sesuai konfigurasi vhost Laragon Anda)
   - Atau via `localhost`: `http://localhost/sistem-pakar-cbr`

---

## Menjalankan Pengujian (PHPUnit)

Dari direktori *root* proyek, jalankan:

```bash
composer test
```
atau langsung dengan binari PHPUnit:
```bash
vendor/bin/phpunit
```

Cakupan pengujian di folder `tests/`:
- `CBREngineTest.php` — pengujian murni rumus *Nearest Neighbor* terbobot (termasuk kasus uji rujukan `0,870`), *Weighted Jaccard*, *union* gejala aktif, penentuan jalur ambang batas, agregasi penyakit *Top-K*, dan deteksi *red-flag*.
- `ValidasiTest.php` — pengujian murni validasi parameter CBR, batas inklusif duplikat *Retain*, dan perbandingan gejala.
- `ValidasiDbTest.php` — pengujian integrasi transaksi *Revise* & *Retain* (terima, revisi, tolak, duplikat) menggunakan *rollback* otomatis sehingga tidak mengotori database.
- `EvaluasiTest.php` — pengujian konsistensi matematis evaluasi akurasi *Leave-One-Out Cross Validation* (LOOCV).

---

## Ringkasan Metode CBR

- **Nearest Neighbor Terbobot (default):**
  $$\text{Sim}(T, S) = \frac{\sum (w_i \times \text{sim}_i)}{\sum w_i}$$
  Dihitung hanya atas gabungan (*union*) gejala yang bernilai `> 0` pada kasus pasien ($T$) atau kasus lama ($S$) agar gejala bernilai `0` di kedua sisi tidak menggelembungkan skor kemiripan.
  - Gejala biner: `1` jika sama, `0` jika berbeda.
  - Gejala skala / durasi (`0–3`): $1 - \frac{|a - b|}{3}$.
- **Weighted Jaccard (alternatif di Pengaturan CBR):**
  $$J_w(T, S) = \frac{\sum w_i \min(T_i, S_i)}{\sum w_i \max(T_i, S_i)}$$
- **Jalur Keputusan (dibaca dinamis dari tabel `pengaturan`):**
  - `similarity >= threshold_reuse` → **Reuse** (solusi langsung digunakan, `frekuensi_digunakan` bertambah).
  - `threshold_revise <= similarity < threshold_reuse` → **Revise** (masuk antrean validasi pakar).
  - `similarity < threshold_revise` → **Kasus Baru** (masuk antrean validasi pakar).
  - **Retain** hanya dijalankan setelah divalidasi pakar (tanpa *auto-retain*).

---

## Standar Keamanan

- Seluruh query database menggunakan **PDO Prepared Statements** (`ATTR_EMULATE_PREPARES = false`).
- Kata sandi di-*hash* dengan `password_hash(..., PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`.
- Seluruh formulir `POST` dilindungi token **CSRF** (`hash_equals`) dan seluruh output HTML di-*escape* melalui `htmlspecialchars()`.
- Kontrol akses berbasis peran (**RBAC**: `pasien`, `pakar`, `admin`) diverifikasi di sisi server beserta proteksi kepemilikan riwayat (anti-IDOR).
- Cookie sesi menggunakan atribut `HttpOnly`, `SameSite=Lax`, `use_strict_mode=1`, regenerasi ID sesi saat login/logout, serta *rate limiting* percobaan login gagal.
- Kredensial database hanya disimpan di `config/.env` (diabaikan oleh Git) dan folder internal diblokir oleh `.htaccess`.
