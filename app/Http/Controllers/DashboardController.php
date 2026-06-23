<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Dummy Data
        $totalPemasukan = 4500000;
        $totalPengeluaran = 2150000;
        $sisaUang = $totalPemasukan - $totalPengeluaran;
        
        // Menghitung persentase sisa dana
        $persentaseSisa = $totalPemasukan > 0 ? round(($sisaUang / $totalPemasukan) * 100) : 0;

        // Data untuk chart (dummy 6 bulan terakhir)
        $chartData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            'pemasukan' => [4000000, 4200000, 4500000, 4300000, 4600000, 4500000],
            'pengeluaran' => [2500000, 2100000, 2300000, 2400000, 2200000, 2150000],
        ];

        // Recent Logs
        $recentTransactions = [
            (object)[
                'id' => 1,
                'jenis' => 'pengeluaran',
                'kategori' => 'Makanan',
                'deskripsi' => 'Makan siang warteg',
                'nominal' => 25000,
                'tanggal' => date('Y-m-d')
            ],
            (object)[
                'id' => 2,
                'jenis' => 'pengeluaran',
                'kategori' => 'Transportasi',
                'deskripsi' => 'Isi bensin motor',
                'nominal' => 30000,
                'tanggal' => date('Y-m-d', strtotime('-1 days'))
            ],
            (object)[
                'id' => 3,
                'jenis' => 'pemasukan',
                'kategori' => 'Bulanan',
                'deskripsi' => 'Uang bulanan orang tua',
                'nominal' => 4500000,
                'tanggal' => date('Y-m-d', strtotime('-5 days'))
            ],
            (object)[
                'id' => 4,
                'jenis' => 'pengeluaran',
                'kategori' => 'Kuliah',
                'deskripsi' => 'Beli buku referensi',
                'nominal' => 150000,
                'tanggal' => date('Y-m-d', strtotime('-10 days'))
            ]
        ];

        return view('dashboard', compact('totalPemasukan', 'totalPengeluaran', 'sisaUang', 'persentaseSisa', 'chartData', 'recentTransactions'));
    }

    public function kategori()
    {
        $kategoriList = [
            (object)['nama' => 'Makanan & Minuman', 'icon' => 'fa-utensils', 'colorBg' => 'bg-orange-50', 'colorText' => 'text-orange-600', 'colorBar' => 'bg-orange-500', 'terpakai' => 1200000, 'budget' => 1500000],
            (object)['nama' => 'Kost/Kontrakan', 'icon' => 'fa-house', 'colorBg' => 'bg-blue-50', 'colorText' => 'text-blue-600', 'colorBar' => 'bg-blue-500', 'terpakai' => 800000, 'budget' => 800000],
            (object)['nama' => 'Transportasi', 'icon' => 'fa-car', 'colorBg' => 'bg-emerald-50', 'colorText' => 'text-emerald-600', 'colorBar' => 'bg-emerald-500', 'terpakai' => 250000, 'budget' => 400000],
            (object)['nama' => 'Keperluan Kuliah', 'icon' => 'fa-book', 'colorBg' => 'bg-purple-50', 'colorText' => 'text-purple-600', 'colorBar' => 'bg-purple-500', 'terpakai' => 450000, 'budget' => 500000],
            (object)['nama' => 'Hiburan', 'icon' => 'fa-gamepad', 'colorBg' => 'bg-sky-50', 'colorText' => 'text-sky-600', 'colorBar' => 'bg-sky-500', 'terpakai' => 350000, 'budget' => 300000],
        ];

        return view('kategori', compact('kategoriList'));
    }
}
