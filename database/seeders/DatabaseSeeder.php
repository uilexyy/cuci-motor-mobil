<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@admin.com', 'password' => bcrypt('admin123'), 'role' => 'admin']);
        User::create(['name' => 'User', 'email' => 'user@user.com', 'password' => bcrypt('user123'), 'role' => 'user']);

        $services = [
            ['name' => 'Cuci Mobil Standar', 'type' => 'mobil', 'price' => 50000, 'description' => 'Cuci mobil exterior dan interior standar'],
            ['name' => 'Cuci Mobil Premium', 'type' => 'mobil', 'price' => 80000, 'description' => 'Cuci mobil exterior, interior, dan poles body ringan'],
            ['name' => 'Cuci Mobil Salon', 'type' => 'mobil', 'price' => 150000, 'description' => 'Cuci mobil lengkap dengan wax & poles detail'],
            ['name' => 'Cuci Motor Standar', 'type' => 'motor', 'price' => 20000, 'description' => 'Cuci motor exterior standar'],
            ['name' => 'Cuci Motor Premium', 'type' => 'motor', 'price' => 35000, 'description' => 'Cuci motor lengkap dengan chain clean & glaze'],
        ];
        foreach ($services as $s) {
            Service::create($s);
        }

        $customers = [
            ['name' => 'Budi Santoso', 'phone' => '081234567890', 'vehicle_number' => 'B 1234 ABC', 'vehicle_type' => 'mobil'],
            ['name' => 'Siti Rahmawati', 'phone' => '081298765432', 'vehicle_number' => 'D 5678 DEF', 'vehicle_type' => 'mobil'],
            ['name' => 'Ahmad Hidayat', 'phone' => '082134567890', 'vehicle_number' => 'F 9012 GHI', 'vehicle_type' => 'motor'],
            ['name' => 'Dewi Lestari', 'phone' => '085612345678', 'vehicle_number' => 'B 3456 JKL', 'vehicle_type' => 'mobil'],
            ['name' => 'Rudi Hermawan', 'phone' => '087823456789', 'vehicle_number' => 'A 7890 MNO', 'vehicle_type' => 'motor'],
            ['name' => 'Ani Kusuma', 'phone' => '081345678901', 'vehicle_number' => 'B 1122 PQR', 'vehicle_type' => 'mobil'],
            ['name' => 'Doni Prasetyo', 'phone' => '082256789012', 'vehicle_number' => 'T 3344 STU', 'vehicle_type' => 'motor'],
            ['name' => 'Rina Marlina', 'phone' => '085767890123', 'vehicle_number' => 'B 5566 VWX', 'vehicle_type' => 'mobil'],
            ['name' => 'Agus Wijaya', 'phone' => '087878901234', 'vehicle_number' => 'F 7788 YZA', 'vehicle_type' => 'motor'],
            ['name' => 'Mega Sari', 'phone' => '081389012345', 'vehicle_number' => 'D 9900 BCD', 'vehicle_type' => 'mobil'],
            ['name' => 'Irfan Hakim', 'phone' => '082190123456', 'vehicle_number' => 'B 1111 EFG', 'vehicle_type' => 'motor'],
            ['name' => 'Fitri Handayani', 'phone' => '085701234567', 'vehicle_number' => 'A 2222 HIJ', 'vehicle_type' => 'mobil'],
        ];
        foreach ($customers as $c) {
            Customer::create($c);
        }

        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');
        $twoDaysAgo = now()->subDays(2)->format('Y-m-d');

        $orders = [
            ['customer_id' => 1, 'service_id' => 2, 'queue_number' => 1, 'status' => 'selesai', 'total_price' => 80000, 'date' => $twoDaysAgo, 'time' => '08:00:00'],
            ['customer_id' => 2, 'service_id' => 1, 'queue_number' => 2, 'status' => 'selesai', 'total_price' => 50000, 'date' => $twoDaysAgo, 'time' => '08:30:00'],
            ['customer_id' => 3, 'service_id' => 5, 'queue_number' => 3, 'status' => 'selesai', 'total_price' => 35000, 'date' => $twoDaysAgo, 'time' => '09:00:00'],
            ['customer_id' => 4, 'service_id' => 3, 'queue_number' => 4, 'status' => 'selesai', 'total_price' => 150000, 'date' => $twoDaysAgo, 'time' => '09:30:00'],
            ['customer_id' => 5, 'service_id' => 4, 'queue_number' => 5, 'status' => 'selesai', 'total_price' => 20000, 'date' => $twoDaysAgo, 'time' => '10:00:00'],
            ['customer_id' => 6, 'service_id' => 1, 'queue_number' => 1, 'status' => 'selesai', 'total_price' => 50000, 'date' => $yesterday, 'time' => '08:15:00'],
            ['customer_id' => 7, 'service_id' => 5, 'queue_number' => 2, 'status' => 'selesai', 'total_price' => 35000, 'date' => $yesterday, 'time' => '08:45:00'],
            ['customer_id' => 8, 'service_id' => 2, 'queue_number' => 3, 'status' => 'selesai', 'total_price' => 80000, 'date' => $yesterday, 'time' => '09:30:00'],
            ['customer_id' => 9, 'service_id' => 4, 'queue_number' => 4, 'status' => 'selesai', 'total_price' => 20000, 'date' => $yesterday, 'time' => '10:00:00'],
            ['customer_id' => 10, 'service_id' => 3, 'queue_number' => 5, 'status' => 'proses', 'total_price' => 150000, 'date' => $yesterday, 'time' => '10:30:00'],
            ['customer_id' => 11, 'service_id' => 5, 'queue_number' => 1, 'status' => 'selesai', 'total_price' => 35000, 'date' => $today, 'time' => '07:30:00'],
            ['customer_id' => 12, 'service_id' => 1, 'queue_number' => 2, 'status' => 'selesai', 'total_price' => 50000, 'date' => $today, 'time' => '08:00:00'],
            ['customer_id' => 1, 'service_id' => 2, 'queue_number' => 3, 'status' => 'proses', 'total_price' => 80000, 'date' => $today, 'time' => '08:30:00'],
            ['customer_id' => 3, 'service_id' => 4, 'queue_number' => 4, 'status' => 'menunggu', 'total_price' => 20000, 'date' => $today, 'time' => '09:00:00'],
            ['customer_id' => 5, 'service_id' => 2, 'queue_number' => 5, 'status' => 'menunggu', 'total_price' => 80000, 'date' => $today, 'time' => '09:15:00'],
            ['customer_id' => 2, 'service_id' => 3, 'queue_number' => 6, 'status' => 'menunggu', 'total_price' => 150000, 'date' => $today, 'time' => '09:30:00'],
            ['customer_id' => 7, 'service_id' => 5, 'queue_number' => 7, 'status' => 'menunggu', 'total_price' => 35000, 'date' => $today, 'time' => '09:45:00'],
            ['customer_id' => 8, 'service_id' => 1, 'queue_number' => 8, 'status' => 'menunggu', 'total_price' => 50000, 'date' => $today, 'time' => '10:00:00'],
            ['customer_id' => 10, 'service_id' => 2, 'queue_number' => 9, 'status' => 'menunggu', 'total_price' => 80000, 'date' => $today, 'time' => '10:15:00'],
            ['customer_id' => 12, 'service_id' => 4, 'queue_number' => 10, 'status' => 'menunggu', 'total_price' => 20000, 'date' => $today, 'time' => '10:30:00'],
        ];

        foreach ($orders as $o) {
            Order::create([
                'customer_id' => $o['customer_id'],
                'service_id' => $o['service_id'],
                'queue_number' => $o['queue_number'],
                'status' => $o['status'],
                'total_price' => $o['total_price'],
                'created_at' => $o['date'] . ' ' . $o['time'],
                'updated_at' => $o['date'] . ' ' . $o['time'],
            ]);
        }
    }
}
