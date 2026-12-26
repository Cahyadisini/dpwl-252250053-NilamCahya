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
## D. Pengembangan Controller Laporan dan Keluaran Cetak

### D.1. Berkas dan Method

Berkas yang dikembangkan:

`application/controllers/Laporan_controller.php`

Method yang digunakan:
- `sewa()` untuk menampilkan halaman laporan.
- `cetakSewa()` untuk menampilkan keluaran siap cetak.
- `ambilDataLaporanSewa()` untuk menyiapkan filter, data, dan rekapitulasi.
- `validasiTanggal()` untuk memvalidasi parameter tanggal.
- `wajibMetode()` untuk membatasi metode HTTP.

### D.2. Pengendalian Permintaan

Controller menerapkan:
- Pemeriksaan hak akses admin menggunakan `require_admin_login()`.
- Pembatasan metode HTTP GET.
- Validasi format dan validitas tanggal menggunakan format `YYYY-MM-DD`.
- Pemeriksaan urutan tanggal mulai dan tanggal selesai.
- Penanganan kesalahan pengambilan data laporan menggunakan `try-catch`.
- Pencatatan pesan kesalahan melalui `error_log()`.

### D.3. Pengolahan dan Penyajian Data

Data laporan diperoleh melalui:

`Dasbor_model::getLaporanTransaksi()`

Rekapitulasi yang disiapkan Controller meliputi:
- Total pembayaran sewa dari pembayaran berstatus valid.
- Total denda dari transaksi yang memiliki data denda.

Data filter, rincian transaksi, dan rekapitulasi disiapkan melalui method `ambilDataLaporanSewa()`. Data yang sama digunakan untuk halaman laporan dan keluaran cetak agar hasilnya tetap konsisten.

### D.4. Hasil Pengujian

- Halaman Laporan Sewa: Sudah disiapkan melalui method `sewa()`, perlu diuji melalui aplikasi.
- Filter periode: Validasi dan pengambilan data berdasarkan periode sudah diterapkan, perlu diuji melalui aplikasi.
- Validasi tanggal: Sudah diterapkan, perlu diuji dengan tanggal valid dan tidak valid.
- Periode tanpa transaksi: Controller menyiapkan hasil laporan kosong, perlu diuji melalui aplikasi.
- Pengendalian akses halaman laporan: Pemeriksaan hak akses admin sudah diterapkan, perlu diuji menggunakan akun admin dan tanpa login.
- Kesesuaian data dan rekapitulasi: Rekapitulasi dihitung dari data laporan yang sama, perlu dicocokkan dengan data pada basis data.

Temuan atau perbaikan:
Ditemukan dua bagian kode Controller yang memiliki deklarasi class dan method yang sama. Kode tersebut digabungkan menjadi satu class `Laporan_controller`. Method `ambilDataLaporanSewa()` digunakan agar pengolahan data untuk halaman laporan dan keluaran cetak menggunakan sumber data yang sama.

### D.5. Kesimpulan

Controller telah disiapkan untuk mengelola permintaan laporan dan keluaran cetak dengan menggunakan sumber data serta parameter periode yang sama. Pengujian melalui aplikasi masih perlu dilakukan untuk memastikan seluruh fungsi berjalan sesuai kebutuhan P15.
### E.3. Pemeriksaan Route dan Navigasi

Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan navigasi P15 telah terintegrasi dengan struktur menu aplikasi.

Aspek pemeriksaan meliputi:
1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1–P14 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
| --- | ----------------------------------- | ------------ | ------ |
| 1 | Pemetaan route laporan | Route laporan direncanakan diarahkan ke `Laporan_controller/sewa`. Perlu diperiksa pada `routes.php`. | Perlu Diperiksa |
| 2 | Pemanggilan method `sewa()` | Method `sewa()` sudah tersedia pada `Laporan_controller.php` dan memanggil proses pengolahan data laporan. | Sesuai Kode |
| 3 | Tautan menu Laporan | Tautan menu diharapkan mengarah ke `admin/laporan/sewa`. Perlu diperiksa pada sidebar. | Perlu Diperiksa |
| 4 | Tautan menu Dasbor Analitik | Tautan menu dashboard perlu diperiksa pada sidebar. | Perlu Diperiksa |
| 5 | Keberlanjutan route dan menu P1–P14 | Belum dilakukan pemeriksaan seluruh route dan menu sebelumnya. | Perlu Diperiksa |
| 6 | Pengendalian akses admin | Method `sewa()` dan `cetakSewa()` menggunakan `require_admin_login()`. | Sesuai Kode |

**Catatan temuan dan perbaikan:**
- Method `sewa()` sudah tersedia pada Controller untuk menangani halaman Laporan Sewa.
- Method `cetakSewa()` sudah disiapkan untuk menangani keluaran cetak.
- Route `admin/laporan/sewa/cetak` perlu dipastikan sudah ditambahkan pada konfigurasi route.
- Tautan menu Laporan dan Dasbor Analitik perlu diperiksa agar sesuai dengan route yang digunakan.
- Route dan menu P1–P14 perlu dipastikan tetap tersedia setelah penambahan route P15.

**Status Pemeriksaan E.3:** Perlu Pemeriksaan Lanjutan.
## F. Pengembangan View Laporan dan Keluaran Cetak

### F.1. Perubahan View Laporan

Berkas yang diperbarui:

`application/views/admin/laporan_sewa.php`

Perubahan:
- Menambahkan tombol Cetak Laporan.
- Meneruskan parameter tanggal mulai dan tanggal selesai ke route cetak.
- Membuka keluaran cetak pada tab baru.

### F.2. View Keluaran Cetak

Berkas baru:

`application/views/admin/laporan_sewa_cetak.php`

Informasi yang disajikan:
- Judul dan periode laporan.
- Total pembayaran sewa valid.
- Total denda.
- Jumlah transaksi.
- Rincian transaksi penyewaan.

Teknik pencetakan:
- CSS `@page` digunakan untuk mengatur ukuran dan orientasi kertas.
- CSS `@media print` digunakan untuk mengatur tampilan saat dicetak.
- JavaScript `window.print()` digunakan untuk membuka fasilitas pencetakan browser.

### F.3. Hasil Pengujian

- Tombol Cetak Laporan: Belum dapat dipastikan karena View laporan belum diperiksa.
- Penerusan parameter periode: Controller sudah menyiapkan penggunaan parameter periode yang sama, tetapi tautan cetak perlu diuji.
- Kesesuaian rekapitulasi: Perhitungan total pembayaran dan denda sudah disiapkan pada Controller, perlu diuji dengan data aktual.
- Kesesuaian rincian transaksi: Data diambil melalui `getLaporanTransaksi()`, perlu dicocokkan dengan data basis data.
- Penanganan data kosong: Controller sudah menyiapkan array laporan kosong, perlu diuji melalui View.
- Tampilan pratinjau cetak: Belum diuji.
- Penyimpanan PDF: Belum diuji melalui fasilitas pencetakan browser.
- Pengendalian akses route cetak: Pemeriksaan login admin sudah diterapkan pada method `cetakSewa()`, perlu diuji melalui aplikasi.

Temuan atau perbaikan:
- Controller sudah menyediakan method `cetakSewa()` untuk menampilkan keluaran cetak.
- Pengolahan data laporan dan cetak menggunakan method `ambilDataLaporanSewa()` agar parameter periode dan rekapitulasi tetap konsisten.
- View `laporan_sewa_cetak.php` dan tombol Cetak Laporan perlu diperiksa untuk memastikan seluruh fungsi pencetakan berjalan sesuai kebutuhan.

### F.4. Kesimpulan

View laporan dan keluaran cetak telah disiapkan untuk menyajikan data berdasarkan periode yang dipilih dengan menggunakan sumber data, rekapitulasi, dan rincian transaksi yang sama. Pengujian tampilan dan proses pencetakan masih perlu dilakukan untuk memastikan seluruh fungsi berjalan dengan baik.
## G. Penguatan Arsitektur MVC

### G.1. Alur Pemrosesan Aplikasi

Pada aplikasi Sistem Informasi Penyewaan Kendaraan, alur pemrosesan menggunakan pola Homemade MVC. Setiap permintaan dari pengguna diproses melalui beberapa komponen sebelum menghasilkan halaman yang ditampilkan pada browser.

Alur pemrosesan aplikasi adalah sebagai berikut:

1. **Front Controller**

   Pengguna mengakses URL melalui browser. Permintaan diterima oleh file Front Controller, yaitu `index.php`, sebagai pintu masuk utama aplikasi.

2. **Router**

   Front Controller meneruskan permintaan ke Router. Router membaca URL, menentukan controller dan method yang sesuai, serta memproses parameter yang diperlukan.

3. **Controller**

   Controller menerima permintaan dari Router. Pada P15, `Laporan_controller` menangani permintaan halaman Laporan Sewa melalui method `sewa()` dan keluaran cetak melalui method `cetakSewa()`.

4. **Model**

   Controller memanggil `Dasbor_model` untuk mengambil dan mengolah data laporan melalui method `getLaporanTransaksi()`.

5. **Basis Data**

   Model menjalankan query ke MySQL untuk mengambil data dari tabel yang diperlukan, seperti `t_sewa`, `t_penyewa`, `t_pilih`, `t_bayar`, `t_kembali`, dan `t_denda`.

6. **View**

   Hasil pengolahan data dikirim kembali oleh Controller ke View. View menampilkan informasi laporan kepada pengguna atau menampilkan halaman khusus yang siap dicetak.

Dengan alur tersebut, proses aplikasi menjadi lebih terstruktur karena setiap komponen memiliki tugas masing-masing.

### G.2. Pemisahan Tanggung Jawab

Pemisahan tanggung jawab komponen Homemade MVC pada aplikasi adalah sebagai berikut:

| Komponen | Tanggung Jawab |
| --- | --- |
| Front Controller | Menjadi pintu masuk utama untuk menerima setiap permintaan pengguna. |
| Router | Membaca URL dan menentukan Controller serta method yang akan dijalankan. |
| Controller | Mengatur alur permintaan, melakukan validasi, memeriksa hak akses, memanggil Model, dan menentukan View. |
| Model | Mengelola proses pengambilan dan pengolahan data dari basis data. |
| View | Menampilkan data yang telah disiapkan Controller kepada pengguna. |

Pada P15, pemisahan tanggung jawab diterapkan dengan menggunakan `Laporan_controller` untuk mengatur proses laporan dan `Dasbor_model` untuk mengambil data transaksi. Sementara itu, View digunakan untuk menampilkan laporan dan hasil cetak tanpa menangani query basis data.

### G.3. Pemetaan Homemade MVC dengan Framework Web

Homemade MVC yang dikembangkan memiliki konsep yang serupa dengan framework CodeIgniter 3. Pemetaan komponennya adalah sebagai berikut:

| Homemade MVC | CodeIgniter 3 | Keterangan |
| --- | --- | --- |
| `index.php` sebagai Front Controller | `index.php` | Menjadi pintu masuk utama aplikasi. |
| Router buatan sendiri | URI Routing | Mengatur URL menuju Controller dan method. |
| `Controller` | Controller | Mengatur alur proses aplikasi. |
| `Dasbor_model.php` | Model | Mengelola pengambilan dan pengolahan data. |
| View buatan sendiri | View | Menampilkan informasi kepada pengguna. |
| Konfigurasi route | `application/config/routes.php` | Mengatur pemetaan URL aplikasi. |

Pemetaan tersebut menunjukkan bahwa aplikasi Homemade MVC memiliki dasar konsep yang sama dengan CodeIgniter 3, meskipun cara kerja internal dan fitur yang disediakan berbeda.

### G.4. Kesimpulan

Pengembangan P15 membantu memperkuat pemahaman mengenai arsitektur Model-View-Controller (MVC). Setiap komponen memiliki tanggung jawab yang berbeda, mulai dari menerima permintaan, mengatur route, memproses data, berkomunikasi dengan basis data, hingga menampilkan hasil kepada pengguna.

Melalui pengembangan aplikasi Homemade MVC, pemahaman mengenai alur kerja Controller, Model, dan View menjadi lebih jelas. Pemahaman tersebut dapat digunakan sebagai dasar untuk mempelajari framework web seperti CodeIgniter 3 karena konsep pemisahan tanggung jawab dan alur pemrosesan aplikasinya memiliki kesamaan.