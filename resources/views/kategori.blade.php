@extends('layouts.app')

@section('header', 'Kategori')
@section('subheader', 'Pantau batas pengeluaran (budgeting) tiap kategori')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Tambah Kategori Card -->
        <div class="bg-brand-50 border-2 border-dashed border-brand-200 rounded-3xl p-8 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-brand-100 transition-colors duration-300 min-h-[250px]">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-brand-600 mb-4 shadow-sm">
                <i class="fa-solid fa-plus text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-brand-900">Buat Kategori Baru</h3>
            <p class="text-sm text-brand-600 mt-2">Atur budget pengeluaran baru</p>
        </div>

        @foreach($kategoriList as $kat)
        @php
            $persentase = $kat->budget > 0 ? min(100, round(($kat->terpakai / $kat->budget) * 100)) : 0;
            $isWarning = $persentase >= 80;
            $colorText = $isWarning ? "text-rose-600" : $kat->colorText;
            $colorBg = $isWarning ? "bg-rose-50" : $kat->colorBg;
            $colorBar = $isWarning ? "bg-rose-500" : $kat->colorBar;
            
            $wClass = 'w-0';
            if ($persentase >= 100) $wClass = 'w-full';
            elseif ($persentase >= 91) $wClass = 'w-11/12';
            elseif ($persentase >= 83) $wClass = 'w-5/6';
            elseif ($persentase >= 75) $wClass = 'w-3/4';
            elseif ($persentase >= 66) $wClass = 'w-2/3';
            elseif ($persentase >= 58) $wClass = 'w-7/12';
            elseif ($persentase >= 50) $wClass = 'w-1/2';
            elseif ($persentase >= 41) $wClass = 'w-5/12';
            elseif ($persentase >= 33) $wClass = 'w-1/3';
            elseif ($persentase >= 25) $wClass = 'w-1/4';
            elseif ($persentase >= 16) $wClass = 'w-1/6';
            elseif ($persentase >= 8) $wClass = 'w-1/12';
            elseif ($persentase > 0) $wClass = 'w-[5%]';
        @endphp
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1 relative overflow-hidden group">
            <div class="flex justify-between items-start mb-6 relative z-10">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl {{ $colorBg }} {{ $colorText }} flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid {{ $kat->icon }}"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-lg">{{ $kat->nama }}</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">{{ $isWarning ? 'Mendekati Limit!' : 'Sesuai Target' }}</p>
                    </div>
                </div>
                <button class="w-8 h-8 rounded-full hover:bg-slate-50 flex items-center justify-center text-slate-400 transition-colors">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
            </div>

            <div class="space-y-4 relative z-10">
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-sm text-slate-500 mb-1">Terpakai</p>
                        <p class="font-bold text-slate-800 text-lg">Rp {{ number_format($kat->terpakai, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-500 mb-1">Limit Budget</p>
                        <p class="font-bold text-slate-400">Rp {{ number_format($kat->budget, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                    <div class="h-full {{ $colorBar }} {{ $wClass }} rounded-full transition-all duration-1000"></div>
                </div>
                
                <div class="flex justify-between items-center pt-2">
                    <span class="text-xs font-bold {{ $colorText }}">{{ $persentase }}% Terpakai</span>
                    <span class="text-xs font-medium text-slate-500">Sisa Rp {{ number_format(max(0, $kat->budget - $kat->terpakai), 0, ',', '.') }}</span>
                </div>
            </div>
            
            <!-- Glow Effect -->
            <div class="absolute -right-10 -top-10 w-40 h-40 {{ $colorBg }} rounded-full blur-3xl opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>
        </div>
        @endforeach
    </div>
@endsection
