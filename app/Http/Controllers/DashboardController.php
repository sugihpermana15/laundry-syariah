<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startOfDay = $now->copy()->startOfDay();
        $endOfDay = $now->copy()->endOfDay();

        // Total Balance bulan ini (semua booking selesai dan sudah dibayar)
        $totalBalanceMonth = Booking::where('status', 'Selesai Laundry')
            ->whereBetween('updated_at', [$startOfMonth, $endOfMonth])
            ->sum('price');

        // Pendapatan hari ini (semua booking selesai dan sudah dibayar hari ini)
        $incomeToday = Booking::where('status', 'Selesai Laundry')
            ->whereBetween('updated_at', [$startOfDay, $endOfDay])
            ->sum('price');

        // Total pesanan
        $totalOrders = Booking::count();

        // Total user
        $totalUsers = User::count();

        // Sessions (dummy, bisa diganti dengan logic session tracking)
        $sessions = 0;

        // Growth bulan ini dibanding bulan lalu
        $lastMonthStart = $startOfMonth->copy()->subMonth();
        $lastMonthEnd = $endOfMonth->copy()->subMonth();
        $lastMonthBalance = Booking::where('status', 'Selesai Laundry')
            ->whereBetween('updated_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('price');
        $balanceGrowth = $lastMonthBalance > 0
            ? number_format((($totalBalanceMonth - $lastMonthBalance) / $lastMonthBalance) * 100, 1) . '%'
            : '0%';

        // Transaksi terakhir bulan ini
        $lastTransaction = Booking::where('status', 'Selesai Laundry')
            ->whereBetween('updated_at', [$startOfMonth, $endOfMonth])
            ->orderByDesc('updated_at')
            ->first();
        $lastTransactionData = $lastTransaction ? [
            'amount' => $lastTransaction->price,
            'date' => $lastTransaction->updated_at->format('d-m-Y H:i'),
        ] : null;

        // Data untuk line chart penjualan (7 hari terakhir)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $label = $date->format('d M');
            $chartLabels[] = $label;
            $sum = Booking::where('status', 'Selesai Laundry')
                ->whereDate('updated_at', $date->toDateString())
                ->sum('price');
            $chartData[] = $sum;
        }

        // Payment history (10 transaksi terakhir)
        $paymentHistory = Booking::with('user')
            ->orderByDesc('updated_at')
            ->limit(10)
            ->get();

        return view('index', [
            'totalBalanceMonth' => $totalBalanceMonth,
            'incomeToday' => $incomeToday,
            'totalOrders' => $totalOrders,
            'totalUsers' => $totalUsers,
            'sessions' => $sessions,
            'balanceGrowth' => $balanceGrowth,
            'lastTransaction' => $lastTransactionData,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'paymentHistory' => $paymentHistory,
        ]);
    }
}
