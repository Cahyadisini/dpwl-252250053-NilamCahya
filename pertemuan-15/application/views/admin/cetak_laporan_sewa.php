
<?php
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';

$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];

$totalPembayaranSewa = (float) ($total_pembayaran_sewa ?? 0);
$totalDenda = (float) ($total_denda ?? 0);

$e = static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$rp = static fn($value): string =>
    'Rp ' . number_format((float) $value, 0, ',', '.');

$tanggal = static function ($value): string {
    if (empty($value)) return '-';
    $waktu = strtotime((string) $value);
    return $waktu ? date('d-m-Y', $waktu) : (string) $value;
};

$jumlahTransaksi = count($laporan);
?>

<style>
.laporan-cetak {
    background: #fff;
    padding: 30px;
    margin-bottom: 20px;
    color: #222;
}

.laporan-judul {
    text-align: center;
    margin-bottom: 25px;
}

.laporan-judul h2 {
    font-size: 21px;
    font-weight: bold;
    margin: 0 0 5px;
}

.laporan-judul p {
    font-size: 11px;
    color: #777;
    margin: 0;
}

.laporan-periode {
    font-size: 11px;
    margin-bottom: 12px;
}

.laporan-ringkasan {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.laporan-ringkasan .item {
    flex: 1;
    border: 1px solid #aaa;
    padding: 10px;
    min-height: 65px;
}

.laporan-ringkasan .item span {
    display: block;
    font-size: 11px;
    margin-bottom: 5px;
}

.laporan-ringkasan .item strong {
    font-size: 15px;
}

.laporan-tabel {
    width: 100%;
    border-collapse: collapse;
    font-size: 10px;
}

.laporan-tabel th,
.laporan-tabel td {
    border: 1px solid #777 !important;
    padding: 7px 5px !important;
    vertical-align: middle !important;
}

.laporan-tabel th {
    text-align: center;
    background: #f2f2f2;
}

.laporan-aksi {
    text-align: center;
    margin: 25px 0 10px;
}

.laporan-aksi .btn {
    margin: 0 3px;
}

@media print {
    @page {
        size: A4 landscape;
        margin: 12mm;
    }

    body {
        background: #fff !important;
    }

    .main-header,
    .main-sidebar,
    .content-header,
    .main-footer,
    .laporan-aksi,
    .control-sidebar,
    .navbar {
        display: none !important;
    }

    .content-wrapper {
        margin-left: 0 !important;
        min-height: auto !important;
        background: #fff !important;
    }

    .laporan-cetak {
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
    }

    .laporan-tabel {
        font-size: 9px;
    }

    .laporan-tabel th,
    .laporan-tabel td {
        padding: 5px 4px !important;
    }

    .laporan-ringkasan .item {
        break-inside: avoid;
    }

    .laporan-tabel tr {
        break-inside: avoid;
    }
}

@media screen and (max-width: 767px) {
    .laporan-cetak {
        padding: 15px;
    }

    .laporan-ringkasan {
        flex-direction: column;
    }

    .laporan-tabel {
        min-width: 850px;
    }
}
</style>

<div class="content-wrapper">

    <section class="content-header">
        <h1>
            Cetak Laporan Sewa
            <small>Rekapitulasi transaksi penyewaan kendaraan</small>
        </h1>

        <ol class="breadcrumb">
            <li>
                <a href="<?= $e(site_url('admin')) ?>">
                    <i class="fa fa-dashboard"></i> Admin
                </a>
            </li>
            <li>Laporan</li>
            <li class="active">Cetak Laporan Sewa</li>
        </ol>
    </section>

    <section class="content">

        <div class="laporan-cetak">

            <div class="laporan-judul">
                <h2>LAPORAN SEWA KENDARAAN</h2>
                <p>Rekapitulasi transaksi penyewaan kendaraan</p>
            </div>

            <?php if ($errors): ?>

                <div class="alert alert-danger">
                    <strong>Laporan belum dapat ditampilkan.</strong>
                    <ul>
                        <?php foreach ($errors as $pesan): ?>
                            <li><?= $e($pesan) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            <?php else: ?>

                <div class="laporan-periode">
                    <strong>Periode:</strong>
                    <?= $e($tanggal($filter['tanggal_mulai'])) ?>
                    s.d.
                    <?= $e($tanggal($filter['tanggal_selesai'])) ?>
                </div>

                <div class="laporan-ringkasan">

                    <div class="item">
                        <span>Total Pendapatan Sewa (Valid)</span>
                        <strong><?= $e($rp($totalPembayaranSewa)) ?></strong>
                    </div>

                    <div class="item">
                        <span>Total Denda</span>
                        <strong><?= $e($rp($totalDenda)) ?></strong>
                    </div>

                    <div class="item">
                        <span>Jumlah Transaksi</span>
                        <strong>
                            <?= number_format($jumlahTransaksi, 0, ',', '.') ?> transaksi
                        </strong>
                    </div>

                </div>

                <div class="table-responsive">
                    <table class="laporan-tabel">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Sewa</th>
                                <th>Penyewa</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Waktu Aktif</th>
                                <th>Jumlah Kendaraan</th>
                                <th>Status</th>
                                <th>Pembayaran Valid</th>
                                <th>Total Denda</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!$laporan): ?>
                                <tr>
                                    <td colspan="10" class="text-center">
                                        Tidak terdapat transaksi sewa.
                                    </td>
                                </tr>
                            <?php else: ?>

                                <?php foreach ($laporan as $i => $baris): ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $i + 1 ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['kode_sewa'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['nm_lngkp'] ?? '') ?>
                                            <br>
                                            <small>
                                                <?= $e($baris['user_plg'] ?? '') ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?= $e($tanggal($baris['tgl_mulai'] ?? '')) ?>
                                        </td>

                                        <td>
                                            <?= $e($tanggal($baris['tgl_selesai'] ?? '')) ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['wkt_ambil'] ?? '-') ?>
                                        </td>

                                        <td class="text-center">
                                            <?= number_format(
                                                (int) ($baris['jumlah_kendaraan'] ?? 0),
                                                0, ',', '.'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['status_sewa'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= $e($rp($baris['total_pembayaran_valid'] ?? 0)) ?>
                                        </td>

                                        <td>
                                            <?= $e($rp($baris['total_denda'] ?? 0)) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

            <div class="laporan-aksi">

                <?php if (!$errors): ?>
                    <button type="button" class="btn btn-primary"
                        onclick="window.print()">
                        <i class="fa fa-print"></i>
                        Cetak / Simpan sebagai PDF
                    </button>
                <?php endif; ?>

                <a href="<?= $e(site_url(
                    'admin/laporan/sewa?tanggal_mulai=' .
                    urlencode($filter['tanggal_mulai']) .
                    '&tanggal_selesai=' .
                    urlencode($filter['tanggal_selesai'])
                )) ?>" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i>
                    Kembali ke Laporan
                </a>

            </div>

        </div>

    </section>
</div>

<?php require APPPATH . '/views/templates/footer.php'; ?>
