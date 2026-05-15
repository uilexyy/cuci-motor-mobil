@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div class="flex items-center space-x-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Laporan Harian</h1>
            <p class="text-gray-500 text-sm mt-1">Rekap transaksi dan pendapatan per hari</p>
        </div>
        <form method="GET" class="flex items-center space-x-2">
            <div class="relative">
                <input type="date" name="date" value="{{ $date }}" class="rounded-lg border-gray-300 pl-3 pr-3 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition shadow-sm">
            </div>
            <button type="submit" class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 text-sm font-medium shadow-sm shadow-blue-200">Cari</button>
        </form>
    </div>
    <a href="{{ route('reports.export', ['date' => $date]) }}" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-xl hover:from-emerald-600 hover:to-teal-700 transition-all duration-200 text-sm font-medium shadow-sm shadow-emerald-200 hover:shadow-md space-x-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span>Export Excel</span>
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <p class="text-sm text-gray-500 font-medium">Total Pendapatan</p>
            <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <p class="text-sm text-gray-500 font-medium">Total Antrian</p>
            <div class="w-9 h-9 bg-gradient-to-br from-gray-400 to-gray-600 rounded-xl flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-800">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <p class="text-sm text-gray-500 font-medium">Selesai</p>
            <div class="w-9 h-9 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-emerald-600">{{ $selesai }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <p class="text-sm text-gray-500 font-medium">Proses / Menunggu</p>
            <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-amber-600">{{ $proses }} / {{ $menunggu }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-800 flex items-center space-x-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Detail Transaksi</span>
        </h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-blue-50/50 text-gray-600">
                    <th class="text-left px-6 py-3.5 font-semibold">Antrian</th>
                    <th class="text-left px-6 py-3.5 font-semibold">Pelanggan</th>
                    <th class="text-left px-6 py-3.5 font-semibold hidden md:table-cell">Kendaraan</th>
                    <th class="text-left px-6 py-3.5 font-semibold hidden lg:table-cell">Layanan</th>
                    <th class="text-left px-6 py-3.5 font-semibold">Status</th>
                    <th class="text-right px-6 py-3.5 font-semibold">Harga</th>
                    <th class="text-left px-6 py-3.5 font-semibold hidden sm:table-cell">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-blue-50/30 transition-all duration-200">
                        <td class="px-6 py-4">
                            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-xs shadow-sm shadow-blue-200">{{ $order->queue_number }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-800">{{ $order->customer->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 hidden md:table-cell">
                            <span class="inline-flex items-center space-x-1">
                                @if ($order->customer->vehicle_type === 'mobil')
                                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 17v-5h14v5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5"/></svg>
                                @else
                                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                                <span>{{ $order->customer->vehicle_number }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 hidden lg:table-cell">{{ $order->service->name }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full
                                @if ($order->status === 'menunggu') bg-amber-100 text-amber-700
                                @elseif ($order->status === 'proses') bg-blue-100 text-blue-700
                                @else bg-emerald-100 text-emerald-700 @endif">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                    @if ($order->status === 'menunggu') bg-amber-500 animate-pulse
                                    @elseif ($order->status === 'proses') bg-blue-500 animate-pulse
                                    @else bg-emerald-500 @endif">
                                </span>
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-semibold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-gray-400 hidden sm:table-cell">{{ $order->created_at->format('H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <p class="text-gray-500 font-medium">Tidak ada transaksi pada tanggal ini</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
