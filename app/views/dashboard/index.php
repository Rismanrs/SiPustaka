<?php require_once __DIR__ . '/../../../includes/header.php'; ?>

<section class="page-heading">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan aktivitas perpustakaan.</p>
    </div>
</section>

<div class="stats-grid">
    <div class="stat-card">
        <span>Total Buku</span>
        <strong><?= $totalBuku ?></strong>
        <small>Judul koleksi</small>
    </div>

    <div class="stat-card">
        <span>Total Anggota</span>
        <strong><?= $totalAnggota ?></strong>
        <small>Terdaftar</small>
    </div>

    <div class="stat-card">
        <span>Pinjaman Aktif</span>
        <strong><?= $totalAktif ?></strong>
        <small>Belum dikembalikan</small>
    </div>

    <div class="stat-card danger">
        <span>Terlambat</span>
        <strong><?= $totalTerlambat ?></strong>
        <small>Lebih dari 7 hari</small>
    </div>
</div>

<div class="grid-two">

    <section class="panel">
        <div class="panel-head">
            <h2>Transaksi Bulanan 2026</h2>
        </div>

        <canvas id="monthlyChart" height="125"></canvas>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Buku Terpopuler</h2>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Jumlah dipinjam</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($popular as $r): ?>
                    <tr>
                        <td><?= e($r['judul']) ?></td>
                        <td><?= (int) $r['jumlah_dipinjam'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

<section class="panel">

    <div class="panel-head">
        <h2>Daftar Peminjaman Terlambat</h2>

        <a class="btn btn-light"
           href="<?= BASE_URL ?>/index.php?page=sirkulasi">
            Lihat sirkulasi
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tanggal pinjam</th>
                    <th>Terlambat</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($terlambat)): ?>
                <tr>
                    <td colspan="4" class="empty">
                        Tidak ada peminjaman terlambat.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($terlambat as $r): ?>
                <tr>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['judul']) ?></td>
                    <td><?= format_date($r['tgl_pinjam']) ?></td>
                    <td>
                        <span class="badge danger">
                            <?= (int) $r['hari_terlambat'] ?> hari
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

</section>

<script>
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($monthLabels) ?>,
        datasets: [{
            label: 'Transaksi',
            data: <?= json_encode($months) ?>,
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
