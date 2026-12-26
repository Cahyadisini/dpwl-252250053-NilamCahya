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

