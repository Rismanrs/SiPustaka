
<?php require_once __DIR__ . '/../../../includes/header.php'; ?>

<section class="page-heading">
    <div>
        <h1>Katalog Buku</h1>
        <p>Kelola koleksi dan pantau jumlah peminjaman.</p>
    </div>

    <a class="btn btn-primary" href="<?= BASE_URL ?>/index.php?page=buku&action=form">
        + Tambah Buku
    </a>
</section>

<section class="panel">

    <form class="filter-form" method="get">
        <input type="hidden" name="page" value="buku">
        <input
            name="q"
            placeholder="Cari judul/pengarang/penerbit..."
            value="<?= e($q) ?>"
        >

        <input
            type="number"
            name="tahun"
            placeholder="Terbit setelah tahun..."
            value="<?= e($tahun) ?>"
        >

        <button class="btn btn-primary">Filter</button>

        <a class="btn btn-light" href="<?= BASE_URL ?>/index.php?page=buku">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Jumlah dipinjam</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="8" class="empty">
                        Data buku tidak ditemukan.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['id_buku']) ?></td>
                    <td><?= e($r['judul']) ?></td>
                    <td><?= e($r['pengarang']) ?></td>
                    <td><?= e($r['penerbit']) ?></td>
                    <td><?= e((string)$r['tahun_terbit']) ?></td>
                    <td><?= (int)$r['stok'] ?></td>
                    <td><?= (int)$r['jumlah_dipinjam'] ?></td>

                    <td class="actions">
                        <a href="<?= BASE_URL ?>/index.php?page=buku&action=form&id=<?= urlencode($r['id_buku']) ?>">
                            Edit
                        </a>

                        <form
                            method="post"
                            action="<?= BASE_URL ?>/index.php?page=buku&action=delete"
                            onsubmit="return confirm('Hapus buku ini?')"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= e($r['id_buku']) ?>"
                            >

                            <button class="link danger-text">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
