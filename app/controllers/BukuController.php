<?php

require_once __DIR__ . '/../models/BukuModel.php';

class BukuController
{
    private $model;
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->model = new BukuModel($conn);
    }

    // Menampilkan katalog buku
    public function index()
    {
        $page_title = 'Katalog Buku';

        $tahun = trim($_GET['tahun'] ?? '');
        $q = trim($_GET['q'] ?? '');

        $rows = $this->model->getAll($tahun, $q);

        require __DIR__ . '/../views/buku/index.php';
    }

    // Menampilkan form tambah dan edit buku
    public function form()
    {
        $id = $_GET['id'] ?? '';
        $edit = $id !== '';

        $data = [
            'judul' => '',
            'pengarang' => '',
            'penerbit' => '',
            'tahun_terbit' => date('Y'),
            'stok' => 0
        ];

        if ($edit) {
            $found = $this->model->findById($id);

            if (!$found) {
                flash('error', 'Buku tidak ditemukan.');
                redirect('buku/index.php');
            }

            $data = $found;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judul = trim($_POST['judul'] ?? '');
            $pengarang = trim($_POST['pengarang'] ?? '');
            $penerbit = trim($_POST['penerbit'] ?? '');
            $tahun = (int)($_POST['tahun_terbit'] ?? 0);
            $stok = (int)($_POST['stok'] ?? 0);

            // Validasi data buku
            if (
                $judul === '' ||
                $pengarang === '' ||
                $penerbit === '' ||
                $tahun < 1000 ||
                $tahun > (int)date('Y') ||
                $stok < 0
            ) {
                $error = 'Lengkapi data dengan benar. Stok tidak boleh negatif.';
            } else {
                try {
                    if ($edit) {
                        // Memperbarui buku
                        $this->model->update(
                            $judul,
                            $pengarang,
                            $penerbit,
                            $tahun,
                            $stok,
                            $id
                        );

                        flash('success', 'Data buku berhasil diperbarui.');
                    } else {
                        // Membuat ID buku otomatis
                        $newId = next_code(
                            $this->conn,
                            'buku',
                            'id_buku',
                            'B'
                        );

                        // Menyimpan buku baru
                        $this->model->create(
                            $newId,
                            $judul,
                            $pengarang,
                            $penerbit,
                            $tahun,
                            $stok
                        );

                        flash(
                            'success',
                            'Buku berhasil ditambahkan dengan ID ' . $newId . '.'
                        );
                    }

                    redirect('buku/index.php');

                } catch (mysqli_sql_exception $e) {
                    $error = 'Gagal menyimpan data buku. Silakan periksa kembali data.';
                }
            }

            // Mempertahankan data ketika validasi gagal
            $data = [
                'judul' => $judul,
                'pengarang' => $pengarang,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun,
                'stok' => $stok
            ];
        }

        $page_title = $edit ? 'Edit Buku' : 'Tambah Buku';

        require __DIR__ . '/../views/buku/form.php';
    }

    // Menghapus buku
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('buku/index.php');
        }

        $id = $_POST['id'] ?? '';

        if ($id === '') {
            flash('error', 'ID buku tidak valid.');
            redirect('buku/index.php');
        }

        try {
            $this->model->delete($id);
            flash('success', 'Buku berhasil dihapus.');

        } catch (mysqli_sql_exception $e) {
            flash(
                'error',
                'Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman.'
            );
        }

        redirect('buku/index.php');
    }
}
