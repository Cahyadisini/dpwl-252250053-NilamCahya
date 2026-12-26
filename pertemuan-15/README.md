# pertemuan-15
## A. Validasi Baseline P14

Validasi baseline dilakukan untuk memastikan aplikasi Sistem Informasi Penyewaan Kendaraan hasil pengerjaan P14 dapat digunakan sebagai dasar pengembangan P15. Pemeriksaan dilakukan pada struktur project, konfigurasi, koneksi basis data, serta fitur laporan yang telah dibuat pada pertemuan sebelumnya.

| Komponen | Hasil Pemeriksaan | Status |
| ------------------------- | ----------------- | ------ |
| Sumber artefak P14 | Menggunakan project lanjutan dari hasil pengerjaan P14. | Sesuai |
| Workspace dan konfigurasi | Project menggunakan workspace yang sama dengan pertemuan sebelumnya. | Sesuai |
| Struktur aplikasi dan MVC | Struktur controller, model, view, dan konfigurasi tetap menggunakan pola MVC buatan sendiri. | Sesuai |
| Koneksi basis data | Aplikasi menggunakan koneksi MySQL melalui konfigurasi yang sudah tersedia. | Sesuai |
| Route Laporan Sewa | Route `admin/laporan/sewa` digunakan untuk mengakses halaman Laporan Sewa. | Sesuai |
| Controller Laporan Sewa | `Laporan_controller.php` digunakan untuk mengatur proses pengambilan dan penampilan data laporan. | Sesuai |
| Model pengolahan laporan | `Dasbor_model.php` digunakan untuk mengambil dan mengolah data laporan transaksi. | Sesuai |
| View Laporan Sewa | `laporan_sewa.php` digunakan untuk menampilkan filter periode dan data laporan sewa. | Sesuai |
| Fitur P1–P14 | Fitur dari pertemuan sebelumnya tetap dipertahankan pada project. | Sesuai |
| Pengujian kondisi awal | Halaman Laporan Sewa dapat diakses dan menampilkan data berdasarkan periode yang dipilih. | Sesuai |

**Temuan dan perbaikan:**
- Project P14 digunakan sebagai dasar pengembangan P15.
- Struktur aplikasi MVC tetap dipertahankan.
- Fitur Laporan Sewa dari P14 digunakan sebagai dasar pengembangan fitur laporan lanjutan dan pencetakan.
- Tidak dilakukan perubahan pada fitur sebelumnya yang sudah berjalan.

**Status Baseline P14:** Siap Digunakan

**Catatan:**
- Pengembangan P15 dilakukan dengan melanjutkan project P14.
- Perubahan kode dilakukan sesuai kebutuhan pada modul P15 tanpa mengubah struktur utama aplikasi.
## B. Analisis Kebutuhan Laporan Lanjutan dan Pencetakan

### B.1. Kebutuhan Laporan Lanjutan

Pengembangan P15 melanjutkan fitur Laporan Sewa P14 dengan tetap mempertahankan penyaringan berdasarkan periode. Informasi yang disajikan dalam laporan meliputi:

1. Periode laporan.
2. Rincian transaksi penyewaan.
3. Jumlah transaksi.
4. Total pembayaran sewa.
5. Total denda.

### B.2. Kebutuhan Keluaran Cetak

Keluaran cetak dikembangkan dengan ketentuan:

1. Menggunakan parameter periode yang sama dengan laporan pada layar.
2. Menampilkan rincian dan rekapitulasi laporan.
3. Menggunakan CSS `@media print`.
4. Menggunakan JavaScript `window.print()`.
5. Menyembunyikan elemen antarmuka yang tidak diperlukan saat pencetakan.
6. Mempertahankan pengendalian akses admin.

### B.3. Pemetaan Kebutuhan ke Komponen MVC

| Komponen | Tanggung Jawab |
|----------|----------------|
| Model | Mengambil dan mengolah data Laporan Sewa. |
| Controller | Mengelola akses, parameter, data, dan alur penyajian. |
| View | Menampilkan laporan dan keluaran siap cetak. |

### B.4. Komponen yang Digunakan

| Komponen | File/Method | Rencana Penggunaan |
|----------|-------------|--------------------|
| Model | `Dasbor_model::getLaporanTransaksi()` | Digunakan kembali. |
| Controller | `Laporan_controller::sewa()` | Dipertahankan dan disesuaikan jika diperlukan. |
| Controller | `Laporan_controller::cetakSewa()` | Menangani keluaran cetak. |
| Controller | `Laporan_controller::ambilDataLaporanSewa()` | Menyiapkan data laporan dan rekapitulasi. |
| View | `admin/laporan_sewa.php` | Menampilkan laporan dan tombol cetak. |
| View | `admin/laporan_sewa_cetak.php` | Menampilkan keluaran siap cetak. |
| Route | `admin/laporan/sewa/cetak` | Mengakses method keluaran cetak. |

### B.5. Ketentuan Pengembangan

- Menggunakan kembali model laporan P14.
- Mempertahankan fitur P1–P14 yang masih digunakan.
- Menggunakan parameter dan kriteria laporan yang konsisten.
- Mempertahankan pengendalian akses admin.
- Tidak menambahkan fitur laporan lain di luar ruang lingkup P15.
- Tidak mengubah struktur basis data tanpa kebutuhan yang terbukti.
## C. Pengolahan Data Laporan untuk Keluaran Cetak
### C.1. Model yang Digunakan
Model pengolahan laporan menggunakan berkas:
`application/models/Dasbor_model.php`
Method yang digunakan:
`getLaporanTransaksi($tanggalMulai, $tanggalSelesai)`
Method tersebut digunakan kembali untuk memperoleh data laporan Sewa berdasarkan periode transaksi.
### C.2. Teknik Pengolahan Data
Pengolahan data laporan menerapkan:
1. MySQLi untuk koneksi dan interaksi dengan basis data.
2. Prepared statement untuk pemrosesan parameter periode.
3. INNER JOIN untuk menghubungkan transaksi dengan data penyewa.
4. Subquery untuk menghitung jumlah kendaraan, pembayaran valid, dan denda.
5. COUNT() dan SUM() untuk penghitungan data.
6. Filtering berdasarkan tanggal mulai transaksi.
### C.3. Hasil Pemeriksaan
- Periode yang diperiksa: Menggunakan periode tanggal mulai dan tanggal selesai yang dipilih pada halaman Laporan Sewa.
- Kondisi data: Data diambil dari tabel transaksi, penyewaan kendaraan, pembayaran, dan denda.
- Kesesuaian data transaksi: Data transaksi diambil dari tabel `t_sewa` dan dihubungkan dengan tabel `t_penyewa`.
- Kesesuaian jumlah kendaraan: Jumlah kendaraan dihitung berdasarkan data pada tabel `t_pilih` untuk setiap transaksi.
- Kesesuaian pembayaran dan denda: Pembayaran hanya menghitung data dengan status `valid` dari tabel `t_bayar`, sedangkan denda dihitung berdasarkan data pada tabel `t_denda` yang berhubungan dengan pengembalian.
- Temuan atau perbaikan: Ditemukan method `getLaporanTransaksi()` tertulis dua kali. Salah satu method duplikat dihapus sehingga hanya terdapat satu method dengan nama tersebut.

### C.4. Kesimpulan
Model laporan sewa dapat digunakan kembali untuk menyediakan data pada halaman laporan dan keluaran cetak. Method `getLaporanTransaksi()` telah menyediakan data transaksi, jumlah kendaraan, total pembayaran valid, dan total denda berdasarkan periode yang dipilih.
