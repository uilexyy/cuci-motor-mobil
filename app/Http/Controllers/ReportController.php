<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', today()->format('Y-m-d'));

        $orders = Order::with(['customer', 'service'])
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        $totalPendapatan = $orders->sum('total_price');
        $totalOrders = $orders->count();
        $selesai = $orders->where('status', 'selesai')->count();
        $proses = $orders->where('status', 'proses')->count();
        $menunggu = $orders->where('status', 'menunggu')->count();

        return view('reports.index', compact(
            'orders', 'date', 'totalPendapatan', 'totalOrders',
            'selesai', 'proses', 'menunggu'
        ));
    }

    public function export(Request $request)
    {
        $date = $request->input('date', today()->format('Y-m-d'));
        return (new ReportExport($date))->download();
    }
}
