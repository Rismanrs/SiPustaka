<?php

require_once __DIR__ . '/../models/AnggotaModel.php';

class AnggotaController
{
    private $model;
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->model = new AnggotaModel($conn);
    }

    // Menampilkan daftar anggota
    public function index()
    {
        $page_title = 'Data Anggota';

        $q = trim($_GET['q'] ?? '');
        $mode = $_GET['mode'] ?? 'semua';

        if (!in_array($mode, ['semua', 'belum', 'aktif'], true)) {
            $mode = 'semua';
        }

        $rows = $this->model->getAll($q, $mode);

        require __DIR__ . '/../views/anggota/index.php';
    }

    // Form tambah dan edit anggota
    public function form()
    {
        $id = $_GET['id'] ?? '';
        $edit = $id !== '';

        $data = [
            'nama' => '',
            'alamat' => '',
            'tgl_daftar' => date('Y-m-d')
        ];

        if ($edit) {
            $found = $this->model->findById($id);

            if (!$found) {
                flash('error', 'Anggota tidak ditemukan.');
                redirect('anggota/index.php');
            }

            $data = $found;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? '');
            $alamat = trim($_POST['alamat'] ?? '');
            $tgl = trim($_POST['tgl_daftar'] ?? '');

            $date = DateTime::createFromFormat('Y-m-d', $tgl);
            $validDate = $date && $date->format('Y-m-d') === $tgl;

            if ($nama === '' || !$validDate) {
                $error = 'Nama dan tanggal daftar wajib diisi dengan benar.';
            } else {
                try {
                    if ($edit) {
                        $this->model->update(
                            $nama,
                            $alamat,
                            $tgl,
                            $id
                        );

                        flash('success', 'Anggota berhasil diperbarui.');
                    } else {
                        $newId = next_code(
                            $this->conn,
                            'anggota',
                            'id_anggota',
                            'A'
                        );

                        $this->model->create(
                            $newId,
                            $nama,
                            $alamat,
                            $tgl
                        );

                        flash(
                            'success',
                            'Anggota berhasil ditambahkan dengan ID ' . $newId . '.'
                        );
                    }

                    redirect('anggota/index.php');

                } catch (mysqli_sql_exception $e) {
                    $error = 'Gagal menyimpan data anggota.';
                }
            }

            $data = [
                'nama' => $nama,
                'alamat' => $alamat,
                'tgl_daftar' => $tgl
            ];
        }

        $page_title = $edit ? 'Edit Anggota' : 'Tambah Anggota';

        require __DIR__ . '/../views/anggota/form.php';
    }

    // Menghapus anggota
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('anggota/index.php');
        }

        $id = $_POST['id'] ?? '';

        if ($id === '') {
            flash('error', 'ID anggota tidak valid.');
            redirect('anggota/index.php');
        }

        try {
            $this->model->delete($id);
            flash('success', 'Anggota berhasil dihapus.');

        } catch (mysqli_sql_exception $e) {
            flash(
                'error',
                'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.'
            );
        }

        redirect('anggota/index.php');
    }
}
