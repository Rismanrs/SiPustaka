<?php require_once __DIR__ . '/../../../includes/header.php'; ?>

<section class="page-heading">
    <div>
        <h1>Data Anggota</h1>
        <p>Kelola data anggota perpustakaan.</p>
    </div>

    <a class="btn btn-primary" href="<?= BASE_URL ?>/index.php?page=anggota&action=form">
        + Tambah Anggota
    </a>
</section>

<section class="panel">

    <form class="filter-form" method="get">
        <input type="hidden" name="page" value="anggota">

        <input
            name="q"
            placeholder="Cari nama atau ID anggota..."
            value="<?= e($q) ?>"
        >

        <select name="mode">
            <option value="semua" <?= $mode === 'semua' ? 'selected' : '' ?>>
                Semua anggota
            </option>

            <option value="belum" <?= $mode === 'belum' ? 'selected' : '' ?>>
                Belum pernah meminjam
            </option>

            <option value="aktif" <?= $mode === 'aktif' ? 'selected' : '' ?>>
                Memiliki lebih dari 3 judul pinjaman
            </option>
        </select>

        <button class="btn btn-primary">Terapkan</button>

        <a class="btn btn-light" href="<?= BASE_URL ?>/index.php?page=anggota">Reset</a>

    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Tanggal daftar</th>
                    <th>Pinjaman aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="6" class="empty">
                        Data anggota tidak ditemukan.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['id_anggota']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['alamat']) ?></td>
                    <td><?= format_date($r['tgl_daftar']) ?></td>
                    <td><?= (int)$r['pinjaman_aktif'] ?></td>

                    <td class="actions">

                        <a href="<?= BASE_URL ?>/index.php?page=anggota&action=form&id=<?= urlencode($r['id_anggota']) ?>">
                            Edit
                        </a>

                        <form
                            method="post"
                            action="<?= BASE_URL ?>/index.php?page=anggota&action=delete"
                            onsubmit="return confirm('Hapus anggota ini?')"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= e($r['id_anggota']) ?>"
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
