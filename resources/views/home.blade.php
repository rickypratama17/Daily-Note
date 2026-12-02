@extends('dashboardPage')

@section('content')
    <div class="max-w-5xl mx-auto">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">
                Halo, {{ auth()->user()->name ?? 'User' }}!
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Selamat datang kembali di Daily Note Anda.
            </p>
        </div>

        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Total Catatan</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">12</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Catatan Bulan Ini</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">5</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Catatan Terakhir</p>
                <p class="text-sm font-medium text-slate-700 mt-2">Hari ini, 09:00</p>
            </div>
        </div>

        {{-- Daftar Catatan Terbaru --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-slate-900">Catatan Terbaru</h2>
                <a href="#" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    + Buat Catatan
                </a>
            </div>
            <p class="text-sm text-slate-500">Belum ada catatan hari ini. Mulai tulis catatan pertama Anda!</p>
        </div>
    </div>
@endsection