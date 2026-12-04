<?php

require_once __DIR__ . '/../models/SirkulasiModel.php';

class SirkulasiController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new SirkulasiModel($conn);
    }

    // Menampilkan riwayat sirkulasi
    public function index()
    {
        $page_title = 'Sirkulasi';

        $ref = reference_date();
        $days = LOAN_DAYS;

        $rows = $this->model->getAll();

        require __DIR__ . '/../views/sirkulasi/index.php';
    }

    // Menampilkan dan memproses peminjaman baru
    public function pinjam()
    {
        $page_title = 'Peminjaman Baru';

        $anggota = $this->model->getAnggota();
        $buku = $this->model->getBuku();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $a = trim($_POST['id_anggota'] ?? '');
            $b = trim($_POST['id_buku'] ?? '');
            $tgl = trim($_POST['tgl_pinjam'] ?? '');

            $date = DateTime::createFromFormat('Y-m-d', $tgl);
            $validDate = $date && $date->format('Y-m-d') === $tgl;

            if ($a === '' || $b === '' || !$validDate) {
                $error = 'Lengkapi data peminjaman dengan benar.';
            } else {
                try {
                    $this->model->createLoan($a, $b, $tgl);

                    flash('success', 'Peminjaman berhasil dicatat.');
                    redirect('sirkulasi/index.php');

                } catch (RuntimeException $e) {
                    $error = $e->getMessage();

                } catch (Throwable $e) {
                    $error = 'Gagal menyimpan peminjaman. Periksa anggota dan buku.';
                }
            }

            // Memperbarui informasi stok setelah percobaan peminjaman
            $buku = $this->model->getBuku();
        }

        require __DIR__ . '/../views/sirkulasi/pinjam.php';
    }

    // Memproses pengembalian buku
    public function kembali()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('sirkulasi/index.php');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id < 1) {
            flash('error', 'ID transaksi tidak valid.');
            redirect('sirkulasi/index.php');
        }

        try {
            $this->model->returnLoan($id);

            flash('success', 'Buku berhasil dikembalikan.');

        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }

        redirect('sirkulasi/index.php');
    }
}
