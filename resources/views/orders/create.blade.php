@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('orders.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-all duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Antrian Baru</h1>
            <p class="text-sm text-gray-500">Isi data pelanggan dan pilih layanan</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7">
        <form action="{{ route('orders.store') }}" method="POST" class="space-y-6" x-data="{
            vehicleType: 'mobil',
            services: {{ $services->toJson() }},
            get filteredServices() {
                return this.services.filter(s => s.type === this.vehicleType);
            },
            selectedServiceId: '',
            get selectedService() {
                return this.services.find(s => s.id == this.selectedServiceId);
            }
        }">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Pelanggan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-gray-200 pl-10 pr-4 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition @error('name') border-red-300 @enderror" placeholder="Nama lengkap">
                    </div>
                    @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No. Telepon</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-xl border-gray-200 pl-10 pr-4 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition" placeholder="0812xxxx">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No. Kendaraan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 17v-5h14v5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5"/></svg>
                        </div>
                        <input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}" required class="w-full rounded-xl border-gray-200 pl-10 pr-4 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition" placeholder="B 1234 CD">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe Kendaraan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <select name="vehicle_type" x-model="vehicleType" required class="w-full rounded-xl border-gray-200 pl-10 pr-4 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition appearance-none bg-white">
                            <option value="mobil">Mobil</option>
                            <option value="motor">Motor</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Pilih Layanan</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none z-10">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <select name="service_id" x-model="selectedServiceId" required class="w-full rounded-xl border-gray-200 pl-10 pr-4 py-2.5 text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition appearance-none bg-white">
                        <option value="">-- Pilih Layanan --</option>
                        <template x-for="service in filteredServices" :key="service.id">
                            <option :value="service.id" x-text="`${service.name} - Rp ${new Intl.NumberFormat('id-ID').format(service.price)}`"></option>
                        </template>
                    </select>
                </div>
                <div x-show="selectedService" class="mt-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 rounded-xl" x-cloak>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Total Harga</p>
                                <p class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600" x-text="`Rp ${new Intl.NumberFormat('id-ID').format(selectedService?.price || 0)}`"></p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400" x-text="`${selectedService?.name || ''}`"></span>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 text-sm font-medium shadow-md shadow-blue-200 hover:shadow-lg hover:shadow-blue-300 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan</span>
                </button>
                <a href="{{ route('orders.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
