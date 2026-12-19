# pertemuan-14
## A. Validasi Baseline P13

| Komponen | Hasil Pemeriksaan | Status |
|---|---|---|
| Sumber artefak P13 | Menggunakan project dari hasil pengerjaan Pertemuan 13. | Sesuai |
| Workspace dan konfigurasi | Project dijalankan menggunakan Laragon, Apache, MySQL, dan PHP 8.4. | Sesuai |
| Struktur aplikasi dan MVC | Susunan folder controller, model, dan view masih berjalan sesuai fungsinya. | Sesuai |
| Koneksi basis data | Aplikasi berhasil terhubung dengan database MySQL. | Sesuai |
| Tabel dan relasi basis data | Tabel dan relasi database dari pertemuan sebelumnya masih digunakan. | Sesuai |
| Fitur P1–P13 | Fitur-fitur dari pertemuan sebelumnya masih dipertahankan. | Sesuai |

**Temuan dan perbaikan:**
- Memeriksa kembali susunan folder dan file aplikasi.
- Memeriksa koneksi aplikasi dengan database.
- Memperbaiki bagian username pada header admin agar tidak muncul warning.
- Tidak ada perubahan pada fitur utama dari pertemuan sebelumnya.

**Status Baseline P13:** Siap Digunakan

**Catatan:** Project P13 digunakan sebagai dasar untuk mengerjakan Pertemuan 14. Fitur-fitur sebelumnya tetap dipertahankan dan pengembangan selanjutnya dilakukan tanpa mengganggu fitur yang sudah ada.
## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi
### B.1. Kebutuhan Dasbor
Dasbor menyajikan enam indikator utama:
1. Total transaksi penyewaan.
2. Total kendaraan yang disewa.
3. Total pembayaran terverifikasi.
4. Total nominal pembayaran terverifikasi.
5. Total transaksi selesai.
6. Total denda tercatat.
Visualisasi menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status.
### B.2. Kebutuhan Pengolahan Data
Pengolahan data menggunakan tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda
sesuai relasi basis data aplikasi.
Dasar periode disesuaikan dengan jenis informasi:
- Transaksi dan kendaraan: `t_sewa.tgl_mulai`.
- Transaksi selesai dan denda: `t_kembali.tgl_wkt_blk`.
- Pembayaran: `t_bayar.tgl_wkt_byr`.
Pengolahan menggunakan JOIN, prepared statement, dan fungsi agregasi dengan memperhatikan
kemungkinan penggandaan hasil akibat relasi antartabel.
### B.3. Kebutuhan Laporan
Laporan menyajikan informasi transaksi, penyewa, kendaraan, status transaksi, pembayaran, dan denda
sesuai ketersediaan data.
Penyaringan dilakukan berdasarkan periode yang dipilih. Hasil rincian dan rekapitulasi harus
konsisten dengan data sumber.
### B.4. Pembagian Tanggung Jawab MVC
- **Model:** mengambil dan mengolah data dasbor serta laporan.
- **Controller:** mengendalikan akses, memvalidasi parameter, dan menyiapkan data untuk View.
- **View:** menyajikan indikator, grafik donat, filter periode, dan laporan transaksi.
### B.5. Catatan Analisis
- Temuan atau keputusan khusus: Fitur dasbor analitik dan laporan transaksi akan dibuat berdasarkan data transaksi yang sudah tersedia di database.
- Hal yang perlu diperhatikan saat implementasi: Data yang ditampilkan harus sesuai dengan data transaksi sebenarnya dan tidak mengganggu fitur yang sudah dibuat pada pertemuan sebelumnya.

**Status Analisis:** Selesai
## C. Implementasi Model Dasbor Analitik dan Laporan Transaksi

### C.1. Implementasi Model Dasbor

Model Dasbor dibuat pada file `application/models/Dasbor_model.php` menggunakan PHP dan MySQLi prepared statement untuk mengambil data dari database.

Model ini memiliki beberapa method, yaitu:

- `getRingkasan()` untuk mengambil enam informasi utama pada dasbor sesuai periode yang dipilih.
- `getTransaksiPerStatus()` untuk menghitung jumlah transaksi berdasarkan status penyewaan.
- `getTransaksiPerPeriode()` untuk menampilkan jumlah transaksi berdasarkan bulan.
- `getPembayaranPerPeriode()` untuk menampilkan jumlah dan total pembayaran valid setiap bulan.
- `getLaporanTransaksi()` untuk mengambil data laporan transaksi, jumlah kendaraan yang disewa, total pembayaran valid, dan total denda.

Selain itu, terdapat method `ambilSatuBaris()` dan `ambilSemuaBaris()` yang digunakan untuk menjalankan query ke database dan mengambil hasil datanya dalam bentuk array.
Pengolahan data menggunakan subquery dan fungsi agregasi. Pada laporan transaksi, agregasi
kendaraan, pembayaran, dan denda dilakukan secara terpisah agar relasi one-to-many tidak
menggandakan nilai agregat per transaksi.
Periode transaksi, kendaraan, transaksi selesai, dan denda mengikuti `t_sewa.tgl_mulai`. Periode
pembayaran mengikuti `t_bayar.tgl_wkt_byr` dengan status pembayaran `valid`.
### D.1. Pengembangan Controller Admin
Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan
`Dasbor_model.php`.
Pengembangan meliputi:
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`.
- Validasi format dan validitas tanggal serta urutan periode.
- Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan
periode, serta pembayaran berdasarkan periode.
- Pengiriman data dan pesan kesalahan ke View `admin/index`.
- Pembatasan metode permintaan menggunakan method `wajibMetode()`.
Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona
waktu `Asia/Jakarta`.
### D.2. Implementasi Controller Laporan Transaksi
Controller Laporan dibuat pada `application/controllers/Laporan_controller.php` untuk menangani
halaman laporan transaksi.
Implementasi meliputi:
- Integrasi dengan `Dasbor_model.php`.
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Pembatasan permintaan menggunakan metode HTTP `GET`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan dan validasi parameter `tanggal_mulai` dan `tanggal_selesai`.
- Pemanggilan method `getLaporanTransaksi()` untuk mengambil data laporan.
- Penghitungan rekapitulasi pembayaran dan denda dari baris laporan yang sama.
- Pengiriman data laporan, filter, rekapitulasi, dan pesan kesalahan ke View `admin/laporan_sewa`.
- Penanganan kesalahan pengambilan data dari Model.
Validasi periode memastikan tanggal menggunakan format `YYYY-MM-DD`, merupakan tanggal kalender yang
valid, dan tanggal mulai tidak melebihi tanggal selesai.
### E.1. Penambahan Route Laporan Transaksi
Route laporan transaksi ditambahkan pada `application/config/routes.php` dengan pemetaan:
- URL: `admin/laporan/sewa`
- Controller: `Laporan_controller`
- Method: `sewa()`
Route tersebut digunakan untuk mengakses halaman laporan transaksi melalui Controller Laporan. Route
yang telah tersedia dari P1–P13 tetap dipertahankan.
### E.2. Penambahan Menu Laporan Transaksi
Navigasi admin dikembangkan pada `application/views/templates/sidebar.php`.
Perubahan meliputi:
- Mengubah label Dashboard menjadi Dasbor Analitik.
- Menambahkan menu Laporan dengan submenu Laporan Sewa.
- Menghubungkan submenu dengan route `admin/laporan/sewa`.
- Menampilkan penanda aktif pada menu sesuai route yang sedang dibuka.
- Mempertahankan menu administrasi yang telah tersedia pada P1–P13.
Navigasi menggunakan struktur menu AdminLTE 2.4.18 dan URL yang dibentuk melalui `site_url()`.
### E.3. Pemeriksaan Route dan Navigasi
Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan
navigasi P14 telah terintegrasi dengan struktur menu aplikasi.
Aspek pemeriksaan meliputi:
1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1–P13 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.
Pada tahap ini, pesan View tidak ditemukan dapat diterima apabila menunjukkan bahwa Controller telah
mencapai proses pemanggilan View laporan. Kondisi tersebut belum menunjukkan bahwa halaman laporan
berhasil ditampilkan. Pengujian tampilan dilanjutkan setelah View dibuat pada tahap F.

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
|---|---|---|---|
| 1 | Pemetaan route laporan | Route `admin/laporan/sewa` sudah disiapkan untuk menuju method `sewa()`. | Sesuai |
| 2 | Pemanggilan method `sewa()` | Method `sewa()` dipanggil melalui route laporan. | Sesuai |
| 3 | Tautan menu Laporan | Menu Laporan dan submenu Laporan Sewa sudah ditambahkan pada sidebar admin. | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Menu Dasbor Analitik sudah diarahkan ke halaman `admin`. | Sesuai |
| 5 | Keberlanjutan route dan menu P1–P13 | Menu dan route dari pertemuan sebelumnya tetap dipertahankan. | Sesuai |
| 6 | Pengendalian akses admin | Akses halaman admin tetap menggunakan `require_admin_login()`. | Sesuai |

**Catatan temuan dan perbaikan:**
- Menu Dasbor Analitik dan Laporan ditambahkan ke sidebar admin.
- Susunan sidebar dirapikan agar tidak ada menu yang ditampilkan dua kali.
- Halaman laporan belum dapat ditampilkan sebelum file View laporan dibuat pada tahap F.

**Status Pemeriksaan E.3:** Sesuai
### F.1. Pengembangan View Dasbor Admin

View dasbor admin dikembangkan pada `application/views/admin/index.php`.

Hasil implementasi meliputi:
1. Enam indikator utama dasbor.
2. Filter periode berdasarkan tanggal mulai dan tanggal selesai.
3. Informasi periode yang dipilih.
4. Satu grafik Doughnut berdasarkan status transaksi.
5. Keterangan status dan jumlah transaksi.
6. Integrasi Chart.js menggunakan aset lokal AdminLTE 2.4.18.
7. Penanganan kondisi data kosong.

**Catatan temuan dan perbaikan:**
- Menghapus kode tampilan lama yang masih tertinggal agar tidak terjadi duplikasi halaman.
- Menyesuaikan tampilan dasbor dengan template AdminLTE yang sudah digunakan pada aplikasi.
- Menambahkan penanganan data kosong agar dasbor tetap dapat ditampilkan meskipun belum ada transaksi pada periode yang dipilih.
- Memastikan grafik mengambil data status transaksi dari controller.

**Status Implementasi:** Selesai
### F.2. Pengembangan View Laporan Transaksi

View laporan transaksi dibuat pada `application/views/admin/laporan_sewa.php`.

Hasil implementasi meliputi:
1. Filter laporan berdasarkan tanggal mulai dan tanggal selesai.
2. Informasi periode laporan.
3. Rekapitulasi total pembayaran valid dan total denda.
4. Tabel rincian transaksi dan identitas penyewa.
5. Informasi periode sewa, kendaraan, dan status transaksi.
6. Total pembayaran valid dan total denda per transaksi.
7. Penanganan kondisi laporan tanpa data.

**Catatan temuan dan perbaikan:**
- Menyesuaikan tampilan laporan dengan template AdminLTE yang digunakan pada aplikasi.
- Menampilkan data transaksi berdasarkan rentang tanggal yang dipilih.
- Menambahkan informasi pembayaran valid dan denda agar admin dapat melihat ringkasan transaksi.
- Menambahkan kondisi ketika tidak ada transaksi pada periode yang dipilih agar tabel tetap menampilkan pesan yang sesuai.

**Status Implementasi:** Selesai
### F.3. Pengujian View Dasbor dan Laporan Sewa

| No. | Skenario | Hasil Aktual | Status |
| --- | ----------------------------------------------- | ------------ | ------ |
| 1 | Menampilkan dasbor analitik | Halaman dasbor berhasil ditampilkan dengan enam indikator utama. | Sesuai |
| 2 | Filter periode dasbor | Data dasbor berubah mengikuti tanggal mulai dan tanggal selesai yang dipilih. | Sesuai |
| 3 | Menampilkan grafik transaksi berdasarkan status | Grafik Doughnut menampilkan jumlah transaksi berdasarkan status transaksi. | Sesuai |
| 4 | Menampilkan halaman Laporan Sewa | Halaman laporan sewa berhasil ditampilkan. | Sesuai |
| 5 | Filter periode laporan | Data laporan ditampilkan berdasarkan periode yang dipilih. | Sesuai |
| 6 | Menampilkan ringkasan pembayaran dan denda | Total pembayaran valid dan total denda berhasil ditampilkan. | Sesuai |
| 7 | Menampilkan tabel laporan transaksi | Tabel menampilkan rincian transaksi dan identitas penyewa. | Sesuai |
| 8 | Pengujian regresi menu dan fitur P1–P13 | Menu dan fitur sebelumnya tetap dapat digunakan setelah penambahan P14. | Sesuai |

**Catatan pengujian:**
- Tanggal pengujian: 19 Desember 2026.
- Data uji: Data transaksi, pembayaran, pengembalian, dan denda yang tersedia pada basis data aplikasi.
- Temuan: Pemeriksaan dilakukan pada tampilan dasbor analitik dan laporan sewa.
- Perbaikan: Menyesuaikan tampilan dan memastikan data yang ditampilkan sesuai dengan periode yang dipilih.