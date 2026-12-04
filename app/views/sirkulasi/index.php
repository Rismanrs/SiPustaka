<?php require_once __DIR__ . '/../../../includes/header.php'; ?>

<section class="page-heading">
    <div>
        <h1>Sirkulasi</h1>
        <p>Catat peminjaman dan pengembalian buku.</p>
    </div>

    <a class="btn btn-primary" href="<?= BASE_URL ?>/index.php?page=sirkulasi&action=pinjam">
        + Peminjaman Baru
    </a>
</section>

<section class="panel">

    <div class="panel-head">
        <h2>Riwayat Peminjaman</h2>
        <span class="muted">
            Durasi maksimal <?= LOAN_DAYS ?> hari
        </span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tgl pinjam</th>
                    <th>Jatuh tempo</th>
                    <th>Status</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="8" class="empty">
                        Belum ada transaksi.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($rows as $r): ?>

                    <?php
                    $late = $r['status'] === 'dipinjam'
                        && (strtotime($ref) - strtotime($r['tgl_pinjam'])) / 86400 > $days;

                    $tersedia = max(
                        0,
                        (int)$r['stok'] - (int)$r['jumlah_aktif']
                    );

                    $jatuhTempo = date(
                        'Y-m-d',
                        strtotime($r['tgl_pinjam'] . ' +' . $days . ' days')
                    );
                    ?>

                    <tr>
                        <td><?= (int)$r['id_pinjam'] ?></td>

                        <td><?= e($r['nama']) ?></td>

                        <td><?= e($r['judul']) ?></td>

                        <td><?= format_date($r['tgl_pinjam']) ?></td>

                        <td><?= format_date($jatuhTempo) ?></td>

                        <td>
                            <?php if ($late): ?>
                                <span class="badge danger">Terlambat</span>
                            <?php else: ?>
                                <?= status_badge($r['status']) ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= $tersedia ?> / <?= (int)$r['stok'] ?>
                        </td>

                        <td>
                            <?php if ($r['status'] === 'dipinjam'): ?>

                                <form
                                    method="post"
                                    action="<?= BASE_URL ?>/index.php?page=sirkulasi&action=kembali"
                                    onsubmit="return confirm('Proses pengembalian buku ini?')"
                                >
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$r['id_pinjam'] ?>"
                                    >

                                    <button class="btn btn-small btn-success">
                                        Kembalikan
                                    </button>
                                </form>

                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
