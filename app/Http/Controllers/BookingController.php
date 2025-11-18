<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class BookingController extends Controller
{
    /**
     * Show the booking creation form.
     */
    public function create()
    {
        return view('pages.bookings.bookings-create');
    }

    /**
     * Store a new booking.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'service_type' => 'required|in:express,reguler',
            'booking_datetime' => 'required|date',
            'note' => 'nullable|string',
            'delivery_method' => 'required|in:pickup,delivery',
            'weight' => 'required|numeric|min:0',
            'phone' => 'required|string',
        ]);

        // Generate booking code
        $prefix = $request->service_type === 'express' ? 'EX0' : 'RE0';
        $lastId = Booking::max('id') + 1;
        $bookingCode = $prefix . str_pad($lastId, 3, '0', STR_PAD_LEFT);

        $user = Auth::user();
        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'name' => $request->name,
            'address' => $request->address,
            'service_type' => $request->service_type,
            'booking_datetime' => $request->booking_datetime,
            'note' => $request->note,
            'delivery_method' => $request->delivery_method,
            'weight' => $request->weight,
            'phone' => $request->phone,
            'status' => 'Menunggu Ditimbang',
            'user_id' => $user ? $user->id : null,
        ]);

        // Redirect ke halaman sukses GET
        return redirect()->route('booking.success', ['id' => $booking->id]);
    }
    /**
     * Show laundry room card for employees (after edit or for processing bookings)
     */
    public function laundryRoom(Request $request)
    {
        // Allow admin and karyawan
        if (!Auth::user() || !in_array(Auth::user()->role, ['karyawan', 'admin'])) {
            abort(403, 'Unauthorized');
        }
        // Ambil semua booking yang belum selesai
        $bookings = Booking::where(function ($query) {
            $query->whereIn('status', [
                'Menunggu Pembayaran',
                'Menunggu Antrian',
                'Proses Laundry',
            ])
                ->orWhere(function ($q) {
                    $q->where('delivery_method', 'delivery')
                        ->whereIn('status', ['Selesai Laundry', 'Proses Pengiriman']);
                });
        })
            ->orderBy('updated_at', 'asc')->get();
        return view('pages.laundry-room', compact('bookings'));
    }

    /**
     * Update booking status step-by-step by employee or admin
     */
    public function updateStatus(Request $request, $id)
    {
        // Allow admin and karyawan
        if (!Auth::user() || !in_array(Auth::user()->role, ['karyawan', 'admin'])) {
            abort(403, 'Unauthorized');
        }
        $booking = Booking::findOrFail($id);
        $current = $booking->status;
        // Proses status khusus untuk delivery
        if ($booking->delivery_method === 'delivery') {
            if ($booking->status === 'Selesai Laundry') {
                $booking->status = 'Proses Pengiriman';
                $booking->save();
                $this->createTransactionHistoryIfNeeded($booking);
                return redirect()->route('laundry.room')->with('success', 'Status booking diperbarui ke: Proses Pengiriman');
            } elseif ($booking->status === 'Proses Pengiriman') {
                $booking->status = 'Laundry telah diterima';
                $booking->save();
                $this->createTransactionHistoryIfNeeded($booking);
                return redirect()->route('laundry.room')->with('success', 'Status booking diperbarui ke: Laundry telah diterima');
            }
        }
        $next = $booking->getNextStatus();
        if ($next) {
            // Jika status sebelumnya Menunggu Pembayaran dan next Menunggu Antrian, set payment_status success
            if ($booking->status === 'Menunggu Pembayaran' && $next === 'Menunggu Antrian') {
                $booking->payment_status = 'success';
            }
            $booking->status = $next;
            $booking->save();
            if (in_array($booking->status, ['Selesai Laundry', 'Proses Pengiriman', 'Laundry telah diterima'])) {
                $this->createTransactionHistoryIfNeeded($booking);
            }
            return redirect()->route('laundry.room')->with('success', 'Status booking diperbarui ke: ' . $next);
        } else {
            return redirect()->route('laundry.room')->with('info', 'Booking sudah selesai.');
        }
    }

    // Tambahkan fungsi helper untuk insert transaction_histories jika belum ada
    private function createTransactionHistoryIfNeeded($booking)
    {
        if (!\App\Models\TransactionHistory::where('booking_id', $booking->id)->exists()) {
            \App\Models\TransactionHistory::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'amount' => $booking->price ?? 0,
                'status' => 'success',
                'payment_method' => $booking->payment_method,
                'transaction_date' => now()->toDateString(),
            ]);
        }
    }

    /**
     * Show booking success page by id.
     */
    public function success($id)
    {
        $booking = Booking::findOrFail($id);
        return view('pages.bookings.booking-success', [
            'booking' => $booking
        ]);
    }
    /**
     * Tracking antrian laundry berdasarkan kode booking.
     */
    public function track(Request $request)
    {
        $booking = null;
        if ($request->has('code')) {
            $booking = Booking::where('booking_code', $request->code)->first();
        }
        return view('pages.bookings.booking-track', compact('booking'));
    }

    public function list(Request $request)
    {
        // Hanya tampilkan booking yang statusnya belum selesai laundry
        $query = Booking::with('user')
            ->whereNotIn('status', ['Selesai Laundry', 'Proses Pengiriman', 'Laundry telah diterima']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%$search%")
                    ->orWhere('name', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere('address', 'like', "%$search%")
                    ->orWhere('status', 'like', "%$search%")
                    ->orWhere('payment_method', 'like', "%$search%")
                    ->orWhere('note', 'like', "%$search%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%$search%")
                            ->orWhere('email', 'like', "%$search%")
                            ->orWhere('phone', 'like', "%$search%");
                    });
            });
        }
        // Custom order: 'Menunggu Pembayaran' at the top, then others by id desc
        $bookings = $query->get()->sort(function ($a, $b) {
            if ($a->status === 'Menunggu Pembayaran' && $b->status !== 'Menunggu Pembayaran') {
                return -1;
            } elseif ($a->status !== 'Menunggu Pembayaran' && $b->status === 'Menunggu Pembayaran') {
                return 1;
            } else {
                return $b->id <=> $a->id;
            }
        })->values();
        return view('pages.bookings.booking-list', compact('bookings'));
    }

    /**
     * Show edit booking form.
     */
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        return view('pages.bookings.booking-edit', compact('booking'));
    }

    /**
     * Update booking (actual_weight, price, payment_method, status) via POST.
     */
    public function update(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $booking = Booking::findOrFail($id);
            $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'delivery_method' => 'required|in:pickup,delivery',
                'actual_weight' => 'required|numeric|min:0',
                'price' => 'required|numeric|min:0',
                'payment_method' => 'required|in:qris,cash',
                'note' => 'nullable|string',
            ]);
            $booking->name = $request->name;
            $booking->address = $request->address;
            $booking->delivery_method = $request->delivery_method;
            $booking->actual_weight = $request->actual_weight;
            $booking->price = $request->price;
            $booking->payment_method = $request->payment_method;
            $booking->note = $request->note;
            $booking->status = 'Menunggu Pembayaran';
            $booking->save();
            return redirect()->route('booking.list')->with('success', 'Booking updated!');
        }
        abort(405, 'Method Not Allowed');
    }

    /**
     * Delete booking.
     */
    public function destroyHistory()
    {
        $deletedBookings = DB::table('deleted_bookings')->orderByDesc('deleted_at')->get();
        return view('pages.bookings.booking-destroy', compact('deletedBookings'));
    }
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        // Copy to deleted_bookings
        DB::table('deleted_bookings')->insert([
            'booking_code' => $booking->booking_code,
            'name' => $booking->name,
            'address' => $booking->address,
            'service_type' => $booking->service_type,
            'booking_datetime' => $booking->booking_datetime,
            'note' => $booking->note,
            'delivery_method' => $booking->delivery_method,
            'weight' => $booking->weight,
            'phone' => $booking->phone,
            'actual_weight' => $booking->actual_weight,
            'price' => $booking->price,
            'payment_method' => $booking->payment_method,
            'status' => $booking->status,
            'user_id' => $booking->user_id,
            'deleted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $booking->delete();
        return redirect()->route('booking.list')->with('success', 'Booking deleted!');
    }

    /**
     * Restore deleted booking (admin only).
     */
    public function restore($id)
    {
        // Only allow admin
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        $deleted = DB::table('deleted_bookings')->where('id', $id)->first();
        if (!$deleted) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }
        // Move data back to bookings
        Booking::create([
            'booking_code' => $deleted->booking_code,
            'name' => $deleted->name,
            'address' => $deleted->address,
            'service_type' => $deleted->service_type,
            'booking_datetime' => $deleted->booking_datetime,
            'note' => $deleted->note,
            'delivery_method' => $deleted->delivery_method,
            'weight' => $deleted->weight,
            'phone' => $deleted->phone,
            'actual_weight' => $deleted->actual_weight,
            'price' => $deleted->price,
            'payment_method' => $deleted->payment_method,
            'status' => $deleted->status,
            'user_id' => $deleted->user_id,
        ]);
        DB::table('deleted_bookings')->where('id', $id)->delete();
        return redirect()->route('booking.destroy.history')->with('success', 'Booking berhasil direstore!');
    }

    /**
     * Show invoice for a booking by id.
     */
    public function invoice($id)
    {
        $booking = Booking::findOrFail($id);
        // Only allow invoice if status is 'Menunggu Antrian' or after
        $allowedStatuses = [
            'Menunggu Antrian',
            'Proses Laundry',
            'Selesai Laundry',
            'Proses Pengiriman',
            'Laundry telah diterima',
        ];
        if (!in_array($booking->status, $allowedStatuses)) {
            abort(403, 'Invoice hanya tersedia setelah status Menunggu Antrian.');
        }
        // Format: INVLS+kode booking
        $bookingCode = $booking->booking_code;
        $invoiceNumber = 'INVLS' . $bookingCode;
        return view('pages.invoice', compact('booking', 'invoiceNumber'));
    }
}
