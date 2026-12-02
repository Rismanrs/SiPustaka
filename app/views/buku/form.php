<?php require_once __DIR__ . '/../../../includes/header.php'; ?>

<section class="page-heading">
    <div>
        <h1><?= e($page_title) ?></h1>
        <p>Isi informasi buku di bawah ini.</p>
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
            Judul buku
            <input
                name="judul"
                required
                maxlength="150"
                value="<?= e($data['judul']) ?>"
            >
        </label>

        <label>
            Pengarang
            <input
                name="pengarang"
                required
                value="<?= e($data['pengarang']) ?>"
            >
        </label>

        <label>
            Penerbit
            <input
                name="penerbit"
                required
                value="<?= e($data['penerbit']) ?>"
            >
        </label>

        <label>
            Tahun terbit
            <input
                type="number"
                name="tahun_terbit"
                min="1000"
                max="<?= date('Y') ?>"
                required
                value="<?= e((string)$data['tahun_terbit']) ?>"
            >
        </label>

        <label>
            Stok
            <input
                type="number"
                name="stok"
                min="0"
                required
                value="<?= e((string)$data['stok']) ?>"
            >
        </label>

        <div class="form-actions">
            <button class="btn btn-primary">Simpan</button>

            <a class="btn btn-light" href="<?= BASE_URL ?>/index.php?page=buku">
                Batal
            </a>
        </div>

    </form>
</section>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
