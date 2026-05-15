<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\Customer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'service'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $services = Service::all();
        return view('orders.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'vehicle_number' => 'required|string|max:20',
            'vehicle_type' => 'required|in:mobil,motor',
            'service_id' => 'required|exists:services,id',
        ]);

        $customer = Customer::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'vehicle_number' => $validated['vehicle_number'],
            'vehicle_type' => $validated['vehicle_type'],
        ]);

        $service = Service::findOrFail($validated['service_id']);

        $lastQueue = Order::whereDate('created_at', today())->max('queue_number') ?? 0;

        Order::create([
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'queue_number' => $lastQueue + 1,
            'status' => 'menunggu',
            'total_price' => $service->price,
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil ditambahkan');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'service']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['customer', 'service']);
        $services = Service::all();
        return view('orders.edit', compact('order', 'services'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,proses,selesai',
            'service_id' => 'required|exists:services,id',
        ]);

        $order->update([
            'status' => $validated['status'],
            'service_id' => $validated['service_id'],
            'total_price' => Service::find($validated['service_id'])->price,
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil diubah');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus');
    }

    public function receipt(Order $order)
    {
        $order->load(['customer', 'service']);
        return view('orders.receipt', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,proses,selesai',
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->route('orders.index')->with('success', 'Status berhasil diubah');
    }
}
