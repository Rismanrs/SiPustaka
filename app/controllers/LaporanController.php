<?php

require_once __DIR__ . '/../models/LaporanModel.php';

class LaporanController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new LaporanModel($conn);
    }

    public function index()
    {
        $perPenerbit = $this->model->getJumlahJudulPerPenerbit();
        $stokPengarang = $this->model->getTotalStokPerPengarang();
        $transaksi = $this->model->getTransaksiBulanan();

        require __DIR__ . '/../views/laporan/index.php';
    }
}
