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