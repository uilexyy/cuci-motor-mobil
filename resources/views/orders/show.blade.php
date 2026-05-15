@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('orders.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-all duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Antrian</h1>
            <p class="text-sm text-gray-500">Informasi lengkap pesanan cuci</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-7 space-y-6">
            <div class="flex items-center justify-between">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-2xl shadow-md shadow-blue-200">
                    {{ $order->queue_number }}
                </div>
                <span class="inline-flex items-center px-3.5 py-1.5 text-sm font-semibold rounded-full
                    @if ($order->status === 'menunggu') bg-amber-100 text-amber-700
                    @elseif ($order->status === 'proses') bg-blue-100 text-blue-700
                    @else bg-emerald-100 text-emerald-700 @endif">
                    <span class="w-2 h-2 rounded-full mr-2
                        @if ($order->status === 'menunggu') bg-amber-500 animate-pulse
                        @elseif ($order->status === 'proses') bg-blue-500 animate-pulse
                        @else bg-emerald-500 @endif">
                    </span>
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-br from-gray-50 to-blue-50/50 rounded-xl p-5 border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Data Pelanggan</span>
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Nama</span>
                            <span class="font-medium text-gray-800">{{ $order->customer->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Telepon</span>
                            <span class="font-medium text-gray-800">{{ $order->customer->phone }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">No. Kendaraan</span>
                            <span class="font-medium text-gray-800">{{ $order->customer->vehicle_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tipe</span>
                            <span class="font-medium text-gray-800">{{ ucfirst($order->customer->vehicle_type) }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gray-50 to-indigo-50/50 rounded-xl p-5 border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>Detail Layanan</span>
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Layanan</span>
                            <span class="font-medium text-gray-800">{{ $order->service->name }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                            <span class="text-gray-700 font-medium">Total Harga</span>
                            <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center text-xs text-gray-400 pt-2">
                Dibuat pada {{ $order->created_at->format('d M Y H:i') }}
            </div>
        </div>

        <div class="px-7 py-4 bg-gradient-to-r from-gray-50 to-blue-50/30 border-t border-gray-100 flex items-center space-x-3">
            @if ($order->status === 'menunggu')
                <form action="{{ route('orders.status', $order) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="proses">
                    <button class="px-5 py-2.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 text-sm font-semibold shadow-sm shadow-blue-200 hover:shadow-md flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Proses</span>
                    </button>
                </form>
            @endif
            @if ($order->status === 'proses')
                <form action="{{ route('orders.status', $order) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="selesai">
                    <button class="px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-xl hover:from-emerald-600 hover:to-teal-700 transition-all duration-200 text-sm font-semibold shadow-sm shadow-emerald-200 hover:shadow-md flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Selesai</span>
                    </button>
                </form>
            @endif
            <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-xl hover:from-emerald-600 hover:to-teal-700 transition-all duration-200 text-sm font-medium shadow-sm shadow-emerald-200 flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Struk</span>
            </a>
            <a href="{{ route('orders.edit', $order) }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 text-sm font-medium">Edit</a>
        </div>
    </div>
</div>
@endsection
