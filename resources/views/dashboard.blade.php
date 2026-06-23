@extends('layouts.app')

@section('header', 'Dashboard Keuangan')
@section('subheader', 'Ringkasan aktivitas finansial bulan ini')

@section('content')
    <!-- Top Widgets -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Pemasukan -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300 ease-in-out hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full blur-2xl group-hover:bg-emerald-100 transition-all"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600">
                    <i class="fa-solid fa-arrow-trend-up text-xl"></i>
                </div>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-xs font-semibold rounded-lg">+12% dari bulan lalu</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1 relative z-10">Total Pemasukan</h3>
            <p class="text-3xl font-bold text-slate-800 relative z-10">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
        </div>

        <!-- Pengeluaran -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300 ease-in-out hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-rose-50 rounded-full blur-2xl group-hover:bg-rose-100 transition-all"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600">
                    <i class="fa-solid fa-arrow-trend-down text-xl"></i>
                </div>
                <span class="px-3 py-1 bg-rose-50 text-rose-600 text-xs font-semibold rounded-lg">-5% dari bulan lalu</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium mb-1 relative z-10">Total Pengeluaran</h3>
            <p class="text-3xl font-bold text-slate-800 relative z-10">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        </div>

        <!-- Sisa Dana -->
        <div class="bg-brand-600 p-8 rounded-3xl shadow-lg shadow-brand-500/30 hover:shadow-xl hover:shadow-brand-500/40 transition-all duration-300 ease-in-out hover:-translate-y-1 relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-brand-400/30 rounded-full blur-2xl translate-y-1/2 -translate-x-1/2"></div>
            
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-white border border-white/10">
                    <i class="fa-solid fa-wallet text-xl"></i>
                </div>
                <div class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-xs font-semibold rounded-lg border border-white/10 flex items-center space-x-1">
                    <i class="fa-solid fa-bolt text-yellow-300"></i>
                    <span>Sisa {{ $persentaseSisa }}%</span>
                </div>
            </div>
            <h3 class="text-brand-100 text-sm font-medium mb-1 relative z-10">Sisa Uang Bulanan</h3>
            <p class="text-3xl font-bold text-white relative z-10">Rp {{ number_format($sisaUang, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Chart Section -->
        <div class="lg:col-span-2 bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Analitik Keuangan</h3>
                    <p class="text-sm text-slate-500">Perbandingan pemasukan & pengeluaran</p>
                </div>
                <div class="px-4 py-2 bg-slate-50 text-slate-600 text-sm font-medium rounded-xl border border-slate-100 cursor-pointer hover:bg-slate-100 transition-colors">
                    6 Bulan Terakhir <i class="fa-solid fa-chevron-down ml-2 text-xs"></i>
                </div>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300 flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-slate-800">Riwayat Terakhir</h3>
                <a href="{{ route('transaksi.index') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 transition-colors">Lihat Semua</a>
            </div>
            
            <div class="flex-1 overflow-y-auto pr-2 space-y-4">
                @foreach($recentTransactions as $tx)
                <div class="flex items-center justify-between p-4 rounded-2xl hover:bg-slate-50 transition-colors group">
                    <div class="flex items-center space-x-4">
                        @if($tx->jenis == 'pemasukan')
                            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-arrow-down"></i>
                            </div>
                        @else
                            <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center text-rose-600 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-arrow-up"></i>
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-slate-800">{{ $tx->deskripsi }}</p>
                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($tx->tanggal)->translatedFormat('d M Y') }} • {{ $tx->kategori }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold {{ $tx->jenis == 'pemasukan' ? 'text-emerald-600' : 'text-slate-800' }}">
                            {{ $tx->jenis == 'pemasukan' ? '+' : '-' }}Rp {{ number_format($tx->nominal, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script id="chart-data" type="application/json">
    {!! json_encode($chartData) !!}
</script>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
