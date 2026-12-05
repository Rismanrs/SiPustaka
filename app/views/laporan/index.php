<?php
$page_title = 'Laporan';

$names = [
    1 => 'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
];

$map = [];

while ($r = $transaksi->fetch_assoc()) {
    $map[(int)$r['bulan']] = (int)$r['total_transaksi'];
}

require_once __DIR__ . '/../../../includes/header.php';
?>

<section class="page-heading">
    <div>
        <h1>Laporan</h1>
        <p>Ringkasan koleksi dan transaksi perpustakaan.</p>
    </div>
</section>

<div class="grid-two">

    <!-- Laporan 1f -->
    <section class="panel">
        <div class="panel-head">
            <h2>Jumlah Judul per Penerbit (1f)</h2>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Penerbit</th>
                        <th>Jumlah judul</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($r = $perPenerbit->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($r['penerbit']) ?></td>
                            <td><?= (int)$r['jumlah_judul'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Laporan 1g -->
    <section class="panel">
        <div class="panel-head">
            <h2>Total Stok per Pengarang (1g)</h2>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pengarang</th>
                        <th>Total stok</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$stokPengarang->num_rows): ?>
                        <tr>
                            <td colspan="2" class="empty">
                                Belum ada pengarang dengan total stok di atas 10.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php while ($r = $stokPengarang->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($r['pengarang']) ?></td>
                            <td><?= (int)$r['total_stok'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

<!-- Laporan 1h -->
<section class="panel">
    <div class="panel-head">
        <h2>Transaksi Bulanan Tahun 2026 (1h)</h2>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Total transaksi</th>
                </tr>
            </thead>

            <tbody>
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <tr>
                        <td><?= $names[$i] ?></td>
                        <td><?= $map[$i] ?? 0 ?></td>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
