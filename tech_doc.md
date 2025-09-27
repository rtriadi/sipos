# 📄 Technical Documentation: Aplikasi Tracking Berkas Perkara Pengadilan Agama

**Aplikasi:** Tracking Posisi Berkas Perkara
**Teknologi Utama:** CodeIgniter 3, MySQL, Bootstrap 5 (CDN)
**Role Pengguna:** Admin, Pegawai

---

## 1. Tujuan Aplikasi

Aplikasi ini bertujuan untuk mencatat dan melacak secara _real-time_ posisi fisik berkas perkara. Ini memastikan akuntabilitas (siapa yang bertanggung jawab) dan transparansi (berkas ada di tahap mana) dalam alur kerja penanganan berkas pengadilan agama.

---

## 2. Fitur Utama Berdasarkan Role

### 2.1. Fitur Khusus Admin (Management Data Master)

| Fungsionalitas               | Deskripsi                                                                                | Kebutuhan CRUD |
| :--------------------------- | :--------------------------------------------------------------------------------------- | :------------- |
| **Manajemen User/Pegawai**   | Mengelola data akun pegawai (NIP, nama, role, password).                                 | C R U D        |
| **Manajemen Tahapan Proses** | Mengelola daftar tahapan standar dalam proses berkas (e.g., Pendaftaran, Sidang, Arsip). | C R U D        |
| **Manajemen Jenis Berkas**   | Mengelola kategori atau jenis perkara (e.g., Gugatan Cerai, Permohonan Waris).           | C R U D        |
| **Laporan & Statistik**      | Dashboard ringkasan status berkas (aktif, selesai) dan statistik perpindahan.            | R (Read Only)  |

### 2.2. Fitur Khusus Pegawai (Tracking & Handover)

| Fungsionalitas             | Deskripsi                                                                                                                          |
| :------------------------- | :--------------------------------------------------------------------------------------------------------------------------------- |
| **Pencatatan Berkas Baru** | Input data berkas perkara awal (Nomor Perkara, Jenis Berkas, Tanggal Masuk).                                                       |
| **Serah Terima Berkas**    | Fitur inti untuk mencatat perpindahan berkas dari **Pegawai Saat Ini** ke **Pegawai Penerima** untuk **Tahap Proses** selanjutnya. |
| **Riwayat Tracking**       | Melihat detail seluruh jejak perpindahan berkas dari awal hingga posisi saat ini.                                                  |
| **Pembaruan Status**       | Mengubah posisi/status berkas aktif.                                                                                               |
| **Pencarian Cepat**        | Mencari berkas berdasarkan Nomor Perkara.                                                                                          |

---

## 3. Alur Pengguna (User Flow) Inti: Serah Terima Berkas

Proses ini berulang sampai berkas mencapai Tahap Akhir (Arsip).

1.  **Pegawai A** (Bertanggung Jawab Saat Ini) masuk ke halaman detail Berkas.
2.  Pegawai A memilih tombol **"Lanjut Proses/Serahkan"**.
3.  Sistem menampilkan form **Serah Terima**:
    - Memilih **Pegawai Penerima** (Pegawai B).
    - Memilih **Tahap Proses** selanjutnya.
    - Input Catatan (Opsional).
4.  Pegawai A menekan **Simpan**.
5.  **Sistem Mencatat:**
    - Memperbarui posisi aktif di tabel `berkas_perkara` ke Pegawai B dan Tahap berikutnya.
    - Membuat baris baru di tabel **`tracking_riwayat`** dengan _timestamp_ serah terima.
6.  **Pegawai B** kini bertanggung jawab dan proses berlanjut hingga Tahap Arsip.

---

## 4. Skema Basis Data (Database Schema) MySQL

Berikut adalah struktur tabel utama yang wajib diimplementasikan.

### 4.1. Tabel `users` (Manajemen Akun Pegawai)

| Kolom          | Tipe Data                | Keterangan                         |
| :------------- | :----------------------- | :--------------------------------- |
| `id_user`      | INT(11) **PRIMARY KEY**  | ID unik pengguna/pegawai.          |
| `username`     | VARCHAR(50) **UNIQUE**   | Username untuk login (misal: NIP). |
| `password`     | VARCHAR(255)             | Password ter-_hash_.               |
| `nama_lengkap` | VARCHAR(100)             | Nama lengkap pegawai.              |
| `role`         | ENUM('admin', 'pegawai') | Peran pengguna.                    |

### 4.2. Tabel `master_tahap_proses` (Data Master Tahapan)

| Kolom        | Tipe Data               | Keterangan                     |
| :----------- | :---------------------- | :----------------------------- |
| `id_tahap`   | INT(11) **PRIMARY KEY** | ID unik tahapan.               |
| `nama_tahap` | VARCHAR(100)            | Nama tahapan proses.           |
| `urutan`     | INT(11)                 | Urutan tahapan (untuk _flow_). |

### 4.3. Tabel `berkas_perkara` (Data Utama Berkas)

| Kolom             | Tipe Data                                 | Keterangan                                    |
| :---------------- | :---------------------------------------- | :-------------------------------------------- |
| `id_berkas`       | INT(11) **PRIMARY KEY**                   | ID unik berkas.                               |
| `nomor_perkara`   | VARCHAR(50) **UNIQUE**                    | Nomor perkara unik.                           |
| `id_jenis`        | INT(11) **FK** (ke `master_jenis_berkas`) | Jenis berkas perkara.                         |
| `tanggal_masuk`   | DATE                                      | Tanggal berkas dicatat pertama kali.          |
| `posisi_user_id`  | INT(11) **FK** (ke `users`)               | ID Pegawai yang **sedang** bertanggung jawab. |
| `posisi_tahap_id` | INT(11) **FK** (ke `master_tahap_proses`) | ID Tahap proses **saat ini**.                 |
| `status_berkas`   | ENUM('aktif', 'selesai', 'ditunda')       | Status keseluruhan berkas.                    |

### 4.4. Tabel `tracking_riwayat` (Riwayat Perpindahan Berkas)

| Kolom                    | Tipe Data                            | Keterangan                                        |
| :----------------------- | :----------------------------------- | :------------------------------------------------ |
| `id_riwayat`             | INT(11) **PRIMARY KEY**              | ID unik riwayat.                                  |
| `id_berkas`              | INT(11) **FK** (ke `berkas_perkara`) | Berkas yang sedang di-_tracking_.                 |
| `id_tahap_proses`        | INT(11) **FK**                       | Tahap proses saat riwayat ini dicatat.            |
| `user_bertanggung_jawab` | INT(11) **FK** (ke `users`)          | ID Pegawai yang **menerima** berkas di tahap ini. |
| `user_penyerah`          | INT(11) **FK** (ke `users`)          | ID Pegawai yang **menyerahkan** berkas.           |
| `waktu_serah_terima`     | DATETIME                             | **Timestamp** pencatatan serah terima.            |
| `catatan`                | TEXT                                 | Catatan tambahan.                                 |
