@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Antrian Cuci</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola antrian cuci kendaraan hari ini</p>
    </div>
    <a href="{{ route('orders.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 text-sm font-medium flex items-center space-x-2 shadow-md shadow-blue-200 hover:shadow-lg hover:shadow-blue-300">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>Tambah Antrian</span>
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200/60 rounded-2xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-amber-700">Menunggu</p>
            <span class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <p class="text-3xl font-bold text-amber-700 mt-1">{{ $orders->where('status', 'menunggu')->count() }}</p>
    </div>
    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-200/60 rounded-2xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-blue-700">Proses</p>
            <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </span>
        </div>
        <p class="text-3xl font-bold text-blue-700 mt-1">{{ $orders->where('status', 'proses')->count() }}</p>
    </div>
    <div class="bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-200/60 rounded-2xl p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-emerald-700">Selesai</p>
            <span class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $orders->where('status', 'selesai')->count() }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="divide-y divide-gray-100">
        @forelse ($orders as $order)
            <div class="p-5 hover:bg-gradient-to-r hover:from-gray-50 hover:to-blue-50/30 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-md shadow-blue-200">
                            {{ $order->queue_number }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $order->customer->name }}</p>
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                <span>{{ $order->customer->vehicle_number }}</span>
                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                <span class="inline-flex items-center space-x-1">
                                    @if ($order->customer->vehicle_type === 'mobil')
                                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 17v-5h14v5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5"/></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                    <span>{{ ucfirst($order->customer->vehicle_type) }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ $order->service->name }}</p>
                        <p class="text-base font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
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
                    <div class="flex items-center space-x-2">
                        @if ($order->status === 'menunggu')
                            <form action="{{ route('orders.status', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="proses">
                                <button class="px-3 py-1.5 text-xs font-semibold bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 shadow-sm shadow-blue-200 hover:shadow-md">Proses</button>
                            </form>
                        @endif
                        @if ($order->status === 'proses')
                            <form action="{{ route('orders.status', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="selesai">
                                <button class="px-3 py-1.5 text-xs font-semibold bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-lg hover:from-emerald-600 hover:to-teal-700 transition-all duration-200 shadow-sm shadow-emerald-200 hover:shadow-md">Selesai</button>
                            </form>
                        @endif
                        @if ($order->status === 'menunggu')
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Yakin hapus antrian ini?')">
                                @csrf @method('DELETE')
                                <button class="p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('orders.receipt', $order) }}" class="p-2 text-gray-300 hover:text-emerald-500 hover:bg-emerald-50 rounded-lg transition-all duration-200" title="Cetak Struk" target="_blank">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        </a>
                        <a href="{{ route('orders.show', $order) }}" class="p-2 text-gray-300 hover:text-blue-500 hover:bg-blue-50 rounded-lg transition-all duration-200" title="Detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-gray-500 font-medium">Belum ada antrian hari ini</p>
                <a href="{{ route('orders.create') }}" class="mt-3 inline-flex items-center text-sm text-blue-600 hover:text-blue-700 font-semibold space-x-1">
                    <span>Tambah antrian baru</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
