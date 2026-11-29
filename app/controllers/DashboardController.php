<?php

require_once __DIR__ . '/../models/DashboardModel.php';

class DashboardController
{
    private $dashboardModel;

    public function __construct($conn)
    {
        $this->dashboardModel = new DashboardModel($conn);
    }

    public function index()
    {
        $page_title = 'Dashboard';

        $ref = reference_date();
        $days = LOAN_DAYS;

        $totalBuku = $this->dashboardModel->getTotalBuku();
        $totalAnggota = $this->dashboardModel->getTotalAnggota();
        $totalAktif = $this->dashboardModel->getTotalAktif();

        $totalTerlambat = $this->dashboardModel
            ->getTotalTerlambat($ref, $days);

        $terlambat = $this->dashboardModel
            ->getPeminjamanTerlambat($ref, $days);

        $popular = $this->dashboardModel
            ->getBukuTerpopuler();

        $months = $this->dashboardModel
            ->getTransaksiBulanan();

        $monthLabels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ];

        require __DIR__ . '/../views/dashboard/index.php';
    }
}
