@extends('layouts.app')

@section('header', 'Transaksi')
@section('subheader', 'Kelola data pemasukan dan pengeluaran kamu')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Tambah Transaksi -->
        <div class="lg:col-span-1">
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center mr-3">
                        <i class="fa-solid fa-plus text-sm"></i>
                    </div>
                    Catat Transaksi Baru
                </h3>

                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 text-emerald-600 p-4 rounded-2xl flex items-center text-sm border border-emerald-100">
                        <i class="fa-solid fa-circle-check mr-2 text-lg"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Jenis Transaksi (Toggle) -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-3">Jenis Transaksi</label>
                        <div class="flex p-1 bg-slate-50 rounded-2xl border border-slate-200" id="jenis-toggle">
                            <label class="flex-1 text-center py-2.5 rounded-xl cursor-pointer transition-all bg-white shadow-sm border border-slate-200 text-rose-600 font-medium" id="label-pengeluaran">
                                <input type="radio" name="jenis" value="pengeluaran" class="hidden" checked onchange="toggleJenis('pengeluaran')">
                                Pengeluaran
                            </label>
                            <label class="flex-1 text-center py-2.5 rounded-xl cursor-pointer transition-all text-slate-500 font-medium hover:text-slate-700" id="label-pemasukan">
                                <input type="radio" name="jenis" value="pemasukan" class="hidden" onchange="toggleJenis('pemasukan')">
                                Pemasukan
                            </label>
                        </div>
                    </div>

                    <!-- Nominal -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nominal</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-slate-400 font-medium">Rp</span>
                            </div>
                            <input type="number" name="nominal" class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all" placeholder="0" required>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                        <div class="relative">
                            <select name="kategori" id="kategori-select" class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all appearance-none font-medium" required>
                                <!-- Populated by JS -->
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal</label>
                        <input type="date" name="tanggal" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all" required value="{{ date('Y-m-d') }}">
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan</label>
                        <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all resize-none" placeholder="Tulis catatan (opsional)..."></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-2xl shadow-lg shadow-brand-500/30 transition-all hover:-translate-y-0.5 hover:shadow-brand-500/40">
                        Simpan Transaksi
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Transaksi -->
        <div class="lg:col-span-2">
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300 h-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-slate-800">Daftar Transaksi</h3>
                    <div class="flex items-center space-x-2">
                        <div class="relative">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                            <input type="text" id="searchInput" placeholder="Cari..." class="pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all w-48">
                        </div>
                        <div class="relative">
                            <button id="filterButton" class="w-10 h-10 rounded-xl border border-slate-200 bg-white flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-colors">
                                <i class="fa-solid fa-filter text-sm"></i>
                            </button>
                            <!-- Filter Dropdown -->
                            <div id="filterDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50 transform opacity-0 scale-95 transition-all duration-300 origin-top-right">
                                <div class="p-3 border-b border-slate-100 bg-slate-50/50">
                                    <p class="text-xs font-bold text-slate-800">Filter Jenis</p>
                                </div>
                                <div class="p-2 flex flex-col space-y-1">
                                    <label class="flex items-center space-x-2 p-2 rounded-xl hover:bg-slate-50 cursor-pointer transition-colors">
                                        <input type="radio" name="filter_jenis" value="semua" checked class="text-brand-600 focus:ring-brand-500 h-4 w-4 border-slate-300">
                                        <span class="text-sm font-medium text-slate-700">Semua Transaksi</span>
                                    </label>
                                    <label class="flex items-center space-x-2 p-2 rounded-xl hover:bg-slate-50 cursor-pointer transition-colors">
                                        <input type="radio" name="filter_jenis" value="pemasukan" class="text-emerald-600 focus:ring-emerald-500 h-4 w-4 border-slate-300">
                                        <span class="text-sm font-medium text-slate-700">Pemasukan</span>
                                    </label>
                                    <label class="flex items-center space-x-2 p-2 rounded-xl hover:bg-slate-50 cursor-pointer transition-colors">
                                        <input type="radio" name="filter_jenis" value="pengeluaran" class="text-rose-600 focus:ring-rose-500 h-4 w-4 border-slate-300">
                                        <span class="text-sm font-medium text-slate-700">Pengeluaran</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 text-sm">
                                <th class="pb-4 font-medium pl-2">Informasi</th>
                                <th class="pb-4 font-medium">Tanggal</th>
                                <th class="pb-4 font-medium">Kategori</th>
                                <th class="pb-4 font-medium text-right pr-2">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($transactions as $tx)
                            <tr class="group hover:bg-slate-50/50 transition-colors transaction-row" data-jenis="{{ $tx->jenis }}" data-deskripsi="{{ strtolower($tx->deskripsi) }}" data-kategori="{{ strtolower($tx->kategori) }}">
                                <td class="py-4 pl-2">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-xl {{ $tx->jenis == 'pemasukan' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center group-hover:scale-105 transition-transform">
                                            <i class="fa-solid {{ $tx->jenis == 'pemasukan' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                                        </div>
                                        <span class="font-semibold text-slate-800">{{ $tx->deskripsi }}</span>
                                    </div>
                                </td>
                                <td class="py-4 text-slate-500 text-sm">
                                    {{ \Carbon\Carbon::parse($tx->tanggal)->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-lg">
                                        {{ $tx->kategori }}
                                    </span>
                                </td>
                                <td class="py-4 text-right pr-2">
                                    <span class="font-bold {{ $tx->jenis == 'pemasukan' ? 'text-emerald-600' : 'text-slate-800' }}">
                                        {{ $tx->jenis == 'pemasukan' ? '+' : '-' }}Rp {{ number_format($tx->nominal, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="mt-6 border-t border-slate-100 pt-6">
                    <div class="bg-white px-4 py-3 flex items-center justify-between sm:px-6 rounded-2xl">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script id="kategori-data" type="application/json">
    {
        "pengeluaran": {!! json_encode($kategoriPengeluaran) !!},
        "pemasukan": {!! json_encode($kategoriPemasukan) !!}
    }
</script>
<script src="{{ asset('js/transaksi.js') }}"></script>
@endpush
