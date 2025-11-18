@extends('layouts.vertical', ['title' => 'Booking'])

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <!-- Breadcrumb & Title -->
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Booking Laundry</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item active">Booking</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-12">
      <!-- Booking Form Card -->
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Form Booking</h4>
        </div>
        <div class="card-body pt-0">
          <form method="POST" action="{{ route('booking.store') }}">
            @csrf
            <!-- Nama -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Nama</label>
              <div class="col-lg-9">
                <input class="form-control" type="text" name="name" placeholder="Nama pelanggan" value="{{ old('name') }}"
                  required>
                @error('name')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Telephone -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Telephone</label>
              <div class="col-lg-9">
                <input class="form-control" type="tel" name="phone" placeholder="Nomor telepon"
                  value="{{ old('phone') }}">
                @error('phone')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Alamat -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Alamat</label>
              <div class="col-lg-9">
                <input class="form-control" type="text" name="address" placeholder="Alamat pelanggan"
                  value="{{ old('address') }}" required>
                @error('address')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Jenis Layanan -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Pilih Jenis Layanan</label>
              <div class="col-lg-9">
                <select name="service_type" class="form-control" required>
                  <option value="" disabled selected>--Pilih Layanan--</option>
                  <option value="express" {{ old('service_type') == 'express' ? 'selected' : '' }}>🚀 Laundry Express
                  </option>
                  <option value="reguler" {{ old('service_type') == 'reguler' ? 'selected' : '' }}>🕒 Laundry Regular
                  </option>
                </select>
                @error('service_type')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Tanggal & Jam Pemesanan -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Tanggal & Jam Pemesanan</label>
              <div class="col-lg-9">
                <input class="form-control" type="datetime-local" name="booking_datetime"
                  value="{{ old('booking_datetime') }}" required>
                @error('booking_datetime')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Note -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Note</label>
              <div class="col-lg-9">
                <input class="form-control" type="text" name="note" placeholder="Catatan tambahan"
                  value="{{ old('note') }}">
                @error('note')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>


            <!-- Metode Pengantaran -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Metode Pengantaran</label>
              <div class="col-lg-9">
                <select name="delivery_method" class="form-control" required>
                  <option value="" disabled selected>--Pilih Metode--</option>
                  <option value="pickup" {{ old('delivery_method') == 'pickup' ? 'selected' : '' }}>Pickup (Datang ke
                    toko)</option>
                  <option value="delivery" {{ old('delivery_method') == 'delivery' ? 'selected' : '' }}>Delivery
                    (Antar-jemput)</option>
                </select>
                @error('delivery_method')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Berat Cucian -->
            <div class="row mb-3">
              <label class="col-lg-3 col-form-label">Input Berat Cucian</label>
              <div class="col-lg-9">
                <div class="input-group">
                  <input type="number" name="weight" class="form-control" min="0" step="0.1" value="{{ old('weight') }}"
                    required>
                  <span class="input-group-text">Kg</span>
                </div>
                @error('weight')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Submit Button -->
            <div class="row mb-3">
              <div class="col-lg-9 offset-lg-3">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-danger">Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <!-- End Booking Form Card -->
    </div>
  </div>
@endsection

@section('script')
  @vite(['resources/js/pages/index.init.js', 'resources/js/DynamicSelect.js', 'resources/js/app.js'])
@endsection