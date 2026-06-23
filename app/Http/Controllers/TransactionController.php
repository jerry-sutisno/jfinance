<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class TransactionController extends Controller
{
    public function index()
    {
        // Dummy Data Kategori
        $kategoriPengeluaran = ['Makanan', 'Kost/Kontrakan', 'Transportasi', 'Kuliah', 'Hiburan', 'Lain-lain'];
        $kategoriPemasukan = ['Bulanan', 'Gaji/Freelance', 'Pemberian', 'Lain-lain'];

        // Kamus Deskripsi Nyata
        $deskripsiPengeluaran = [
            'Makanan' => ['Makan siang warteg', 'Beli nasi goreng', 'Kopi kekinian', 'Makan malam McD', 'Beli cemilan Indomaret'],
            'Kost/Kontrakan' => ['Bayar Iuran Kost Bulanan', 'Beli token listrik', 'Bayar iuran kebersihan', 'Beli galon & gas'],
            'Transportasi' => ['Isi Bensin Motor', 'Ongkos Gojek ke Kampus', 'Naik TransJakarta', 'Ganti oli motor'],
            'Kuliah' => ['Beli Buku & Alat Tulis Kuliah', 'Print tugas makalah', 'Bayar denda perpus', 'Beli paket data untuk zoom'],
            'Hiburan' => ['Nonton bioskop', 'Langganan Netflix', 'Top-up game', 'Nongkrong di cafe'],
            'Lain-lain' => ['Beli obat di apotek', 'Parkir kampus', 'Sumbangan teman sakit']
        ];

        $deskripsiPemasukan = [
            'Bulanan' => ['Transferan Uang Jajan Bulanan Ortu', 'Uang saku bulanan dari paman'],
            'Gaji/Freelance' => ['Bayaran project desain', 'Gaji asisten lab', 'Fee freelance nulis'],
            'Pemberian' => ['Dikasih kakek nenek', 'Angpao ulang tahun', 'Dikasih kakak'],
            'Lain-lain' => ['Jual buku bekas', 'Cashback e-wallet', 'Sisa uang kepanitiaan']
        ];

        // Generate more dummy data to test pagination
        $transactions = [];
        for ($i = 1; $i <= 20; $i++) {
            $isPemasukan = $i % 5 == 0;
            $kategori = $isPemasukan ? $kategoriPemasukan[array_rand($kategoriPemasukan)] : $kategoriPengeluaran[array_rand($kategoriPengeluaran)];
            
            // Pilih deskripsi random sesuai kategori
            $listDeskripsi = $isPemasukan ? $deskripsiPemasukan[$kategori] : $deskripsiPengeluaran[$kategori];
            $deskripsi = $listDeskripsi[array_rand($listDeskripsi)];

            $transactions[] = (object)[
                'id' => $i,
                'jenis' => $isPemasukan ? 'pemasukan' : 'pengeluaran',
                'kategori' => $kategori,
                'deskripsi' => $deskripsi,
                'nominal' => rand(1, 10) * 50000,
                'tanggal' => date('Y-m-d', strtotime('-' . rand(0, 30) . ' days'))
            ];
        }

        // Pagination manually for dummy data array
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 6;
        $currentItems = array_slice($transactions, $perPage * ($currentPage - 1), $perPage);
        $paginatedTransactions = new LengthAwarePaginator($currentItems, count($transactions), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath()
        ]);

        return view('transaksi', [
            'kategoriPengeluaran' => $kategoriPengeluaran,
            'kategoriPemasukan' => $kategoriPemasukan,
            'transactions' => $paginatedTransactions
        ]);
    }

    public function store(Request $request)
    {
        // Simulasi berhasil simpan data
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }
}
