<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Burger;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.burger')
            ->latest()
            ->take(5)
            ->get();

        $popularMenus = Burger::withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->take(3)
            ->get();

        return view('admin.dashboard', compact('orders', 'popularMenus'));
    }

    public function stats()
    {
        $orders = Order::latest()
            ->take(10)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'totalOrders' => Order::count(),
            'totalMenus' => Burger::count(),
            'totalCustomers' => User::where('role', 'pelanggan')->count(),
            'totalRevenue' => Order::where('status', '!=', 'Dibatalkan')
            ->sum('total_price'),

            'latestOrders' => Order::select('id','customer_name', 'total_price', 'status', 'payment_proof', 'request_note')
            ->latest()
            ->take(5)
            ->get(),

            'salesLabels' => $orders->map(fn ($order) => 'Order #' . $order->id),
            'salesData' => $orders->map(fn ($order) => $order->total_price),
        ]);
    }

    public function completeOrder($id)
    {
        $order = Order::findOrFail($id);

        $order->status = 'Selesai';
        $order->save();

        return redirect('/admin/dashboard')->with('success', 'Pesanan selesai');

    }
    public function cancelOrder($id)
{
    $order = Order::with('items.burger')->findOrFail($id);

    if ($order->status != 'Dibatalkan') {
        foreach ($order->items as $item) {
            if ($item->burger) {
                $item->burger->stock += $item->quantity;
                $item->burger->save();
            }
        }

        $order->status = 'Dibatalkan';
        $order->save();
    }

    return redirect('/admin/dashboard')->with('success', 'Pesanan dibatalkan');
        }

        public function report()
        {
            $orders = Order::with(['items.burger', 'review'])
                ->latest()
                ->take(5)
                ->get();

            $totalRevenue = Order::where('status', '!=', 'Dibatalkan')
                ->sum('total_price');

            return view('admin.report', compact('orders', 'totalRevenue'));
        }

        public function exportReport()
        {
            $orders = Order::with('items.burger')
                ->latest()
                ->get();

            $fileName = 'laporan-penjualan.csv';

            $headers = [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
            ];

            $callback = function () use ($orders) {
                $file = fopen('php://output', 'w');

                fputcsv($file, ['ID Order', 'Customer', 'Total', 'Status', 'Tanggal']);

                foreach ($orders as $order) {
                    fputcsv($file, [
                        $order->id,
                        $order->customer_name,
                        $order->total_price,
                        $order->status,
                        $order->created_at,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        public function viewProof($file)
        {
            return view('admin.payment-proof', compact('file'));
        }
}