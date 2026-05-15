@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('orders.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-all duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Antrian #{{ $order->queue_number }}</h1>
            <p class="text-sm text-gray-500">Ubah layanan atau status antrian</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <form action="{{ route('orders.update', $order) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <div class="bg-gradient-to-br from-gray-50 to-blue-50/50 rounded-xl p-4 border border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow-sm shadow-blue-200">
                        {{ $order->queue_number }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $order->customer->name }}</p>
                        <p class="text-sm text-gray-500">{{ $order->customer->vehicle_number }} &middot; {{ ucfirst($order->customer->vehicle_type) }}</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Layanan</label>
                <select name="service_id" required class="w-full rounded-xl border-gray-200 px-4 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition">
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" {{ (old('service_id', $order->service_id) == $service->id) ? 'selected' : '' }}>
                            {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                <select name="status" required class="w-full rounded-xl border-gray-200 px-4 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition">
                    <option value="menunggu" {{ (old('status', $order->status) === 'menunggu') ? 'selected' : '' }} class="text-amber-600">Menunggu</option>
                    <option value="proses" {{ (old('status', $order->status) === 'proses') ? 'selected' : '' }} class="text-blue-600">Proses</option>
                    <option value="selesai" {{ (old('status', $order->status) === 'selesai') ? 'selected' : '' }} class="text-emerald-600">Selesai</option>
                </select>
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 text-sm font-medium shadow-md shadow-blue-200 hover:shadow-lg flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan</span>
                </button>
                <a href="{{ route('orders.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
