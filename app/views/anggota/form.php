<?php require_once __DIR__ . '/../../../includes/header.php'; ?>

<section class="page-heading">
    <div>
        <h1><?= e($page_title) ?></h1>
        <p>Isi informasi anggota.</p>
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
            Nama lengkap
            <input
                name="nama"
                required
                value="<?= e($data['nama']) ?>"
            >
        </label>

        <label>
            Alamat
            <textarea name="alamat" rows="3"><?= e($data['alamat']) ?></textarea>
        </label>

        <label>
            Tanggal daftar
            <input
                type="date"
                name="tgl_daftar"
                required
                value="<?= e($data['tgl_daftar']) ?>"
            >
        </label>

        <div class="form-actions">
            <button class="btn btn-primary">Simpan</button>

            <a class="btn btn-light" href="<?= BASE_URL ?>/index.php?page=anggota">
                Batal
            </a>
        </div>

    </form>
</section>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
