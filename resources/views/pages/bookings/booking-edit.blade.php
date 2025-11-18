@extends('layouts.vertical', ['title' => 'Edit Booking'])

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Edit Booking</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item"><a href="{{ route('booking.list') }}">Daftar Booking</a></li>
            <li class="breadcrumb-item active">Edit Booking</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10 col-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title mb-0">Form Update Booking</h4>
        </div>
        <div class="card-body pt-0">
          <form method="POST" action="{{ route('booking.update', $booking->id) }}">
            @csrf
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <label class="form-label">Nama User</label>
                <input type="text" class="form-control" name="name" value="{{ old('name', $booking->name) }}" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Kode Booking</label>
                <input type="text" class="form-control" value="{{ $booking->booking_code }}" disabled>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Tanggal Booking</label>
                <input type="text" class="form-control" value="{{ $booking->booking_datetime }}" disabled>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Berat Cucian (Estimasi)</label>
                <input type="text" class="form-control" value="{{ $booking->weight }} kg" disabled>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Alamat</label>
                <input type="text" class="form-control" name="address" value="{{ old('address', $booking->address) }}"
                  required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Layanan</label>
                <select name="delivery_method" class="form-select" required>
                  <option value="pickup" {{ $booking->delivery_method == 'pickup' ? 'selected' : '' }}>Pick Up</option>
                  <option value="delivery" {{ $booking->delivery_method == 'delivery' ? 'selected' : '' }}>Delivery</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Metode Pembayaran</label>
                <select name="payment_method" class="form-select" required>
                  <option value="qris" {{ $booking->payment_method == 'qris' ? 'selected' : '' }}>QRIS</option>
                  <option value="cash" {{ $booking->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Berat Cucian (Aktual)</label>
                <input type="number" step="0.01" min="0" name="actual_weight" class="form-control"
                  value="{{ old('actual_weight', $booking->actual_weight) }}" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Harga</label>
                <input type="number" min="0" name="price" class="form-control" value="{{ old('price', $booking->price) }}"
                  required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Catatan</label>
                <textarea name="note" class="form-control" rows="2">{{ old('note', $booking->note) }}</textarea>
              </div>
            </div>
            <div class="mt-4 text-center">
              <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
              <a href="{{ route('booking.list') }}" class="btn btn-secondary ms-2">Kembali</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection