<?php require_once __DIR__ . '/../../../includes/header.php'; ?>

<section class="page-heading">
    <div>
        <h1>Peminjaman Baru</h1>
        <p>
            Stok tersedia dihitung dari stok total dikurangi pinjaman aktif.
        </p>
    </div>
</section>

<section class="panel form-panel">

    <?php if (!empty($error)): ?>
        <div class="alert error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-grid">

        <label>
            Anggota

            <select name="id_anggota" required>
                <option value="">Pilih anggota</option>

                <?php foreach ($anggota as $a): ?>
                    <option
                        value="<?= e($a['id_anggota']) ?>"
                        <?= (($_POST['id_anggota'] ?? '') === $a['id_anggota']) ? 'selected' : '' ?>
                    >
                        <?= e($a['id_anggota'] . ' - ' . $a['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Buku

            <select name="id_buku" required>
                <option value="">Pilih buku</option>

                <?php foreach ($buku as $b): ?>
                    <option
                        value="<?= e($b['id_buku']) ?>"
                        <?= (int)$b['tersedia'] < 1 ? 'disabled' : '' ?>
                        <?= (($_POST['id_buku'] ?? '') === $b['id_buku']) ? 'selected' : '' ?>
                    >
                        <?= e(
                            $b['judul'] .
                            ' (tersedia: ' . max(0, (int)$b['tersedia']) . ')'
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Tanggal pinjam

            <input
                type="date"
                name="tgl_pinjam"
                required
                value="<?= e($_POST['tgl_pinjam'] ?? date('Y-m-d')) ?>"
            >
        </label>

        <div class="form-actions">
            <button class="btn btn-primary">
                Simpan Peminjaman
            </button>

            <a class="btn btn-light" href="<?= BASE_URL ?>/index.php?page=sirkulasi">
                Batal
            </a>
        </div>

    </form>
</section>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
