<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;

class TransactionHistoryController extends Controller
{
  public function index(Request $request)
  {
    $query = Booking::with('user')
      ->whereIn('status', ['Selesai Laundry', 'Proses Pengiriman', 'Laundry telah diterima']);

    // Filter by month
    if ($request->filled('filter_month')) {
      $month = $request->input('filter_month');
      $query->whereMonth('booking_datetime', $month);
    }

    // Filter by year
    if ($request->filled('filter_year')) {
      $year = $request->input('filter_year');
      $query->whereYear('booking_datetime', $year);
    }

    // Filter by search
    if ($request->filled('search')) {
      $search = $request->input('search');
      $query->where(function ($q) use ($search) {
        $q->where('name', 'like', "%$search%")
          ->orWhere('phone', 'like', "%$search%")
          ->orWhereHas('user', function ($uq) use ($search) {
            $uq->where('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%")
              ->orWhere('id', $search);
          });
      });
    }
    $histories = $query->orderByDesc('booking_datetime')->get();
    $years = Booking::selectRaw('YEAR(booking_datetime) as year')->distinct()->pluck('year')->toArray();
    if (empty($years)) {
      $years[] = date('Y');
    }
    return view('transactions.history', compact('histories', 'years'));
  }
}
