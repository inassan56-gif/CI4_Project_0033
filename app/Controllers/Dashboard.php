<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'  => 'Dashboard',
            'active' => 'dashboard',
            'user'   => $this->user(),
            'stats'  => [
                ['label' => 'Mata Kuliah',   'value' => 8,  'icon' => 'fa-book',           'color' => 'info'],
                ['label' => 'Total SKS',     'value' => 22, 'icon' => 'fa-graduation-cap', 'color' => 'success'],
                ['label' => 'Tugas Selesai', 'value' => 14, 'icon' => 'fa-check-circle',   'color' => 'warning'],
                ['label' => 'Tugas Aktif',   'value' => 3,  'icon' => 'fa-tasks',          'color' => 'danger'],
            ],
            'chartLabels' => ['PBO', 'PBW', 'DBMS', 'SIA', 'ERP', 'Statistik', 'DSI', 'AI'],
            'chartData'   => [85, 90, 88, 80, 84, 78, 86, 82],
            'jadwal'      => [
                ['hari' => 'Senin',  'matkul' => 'Pemrograman Web',            'jam' => '08.00 - 10.30'],
                ['hari' => 'Selasa', 'matkul' => 'Pengelolaan DBMS',           'jam' => '10.30 - 13.00'],
                ['hari' => 'Rabu',   'matkul' => 'Fundamental ERP',            'jam' => '13.00 - 15.30'],
                ['hari' => 'Kamis',  'matkul' => 'Sistem Informasi Akuntansi', 'jam' => '08.00 - 10.30'],
            ],
        ];

        return view('dashboard', $data);
    }
}