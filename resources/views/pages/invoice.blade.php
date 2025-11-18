@extends('layouts.vertical', ['title' => 'Invoice'])

@section('content')
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-12">
        <div class="card shadow border-0">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="d-flex align-items-center gap-2">
                <img src="/images/logo-sm.png" alt="Logo" style="height:48px;">
                <span class="fw-bold fs-4" style="color:#ff4c93; letter-spacing:1px;">Laundry Syariah</span>
              </div>
              <div class="text-end">
                <div class="text-muted fs-14">No. Invoice</div>
                <h3 class="fw-bold mb-0" style="color:#ff4c93">{{ $invoiceNumber ?? '' }}</h3>
                <div class="text-muted fs-14">Tanggal: {{ $booking->updated_at->format('d-m-Y H:i') }}</div>
              </div>
            </div>
            <div class="mb-4">
              <h2 class="fw-bold mb-1" style="color:#ff4c93">INVOICE</h2>
            </div>
            <hr>
            <div class="row mb-4">
              <div class="col-md-6 mb-2">
                <div class="fw-semibold">Dari:</div>
                <div>Laundry Syariah</div>
                <div class="text-muted">Jl. Contoh Alamat No. 123</div>
                <div class="text-muted">Telp: 0812-3456-7890</div>
              </div>
              <div class="col-md-6 mb-2">
                <div class="fw-semibold">Untuk:</div>
                <div>{{ $booking->name }}</div>
                <div class="text-muted">{{ $booking->address }}</div>
                <div class="text-muted">Telp: {{ $booking->phone }}</div>
              </div>
            </div>
            <div class="table-responsive mb-4">
              <table class="table table-bordered align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Layanan</th>
                    <th>Metode Pengiriman</th>
                    <th>Berat (kg)</th>
                    <th>Harga</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="text-capitalize">{{ $booking->service_type }}</td>
                    <td class="text-capitalize">{{ $booking->delivery_method }}</td>
                    <td>{{ $booking->actual_weight ?? $booking->weight }}</td>
                    <td>Rp {{ number_format($booking->price, 0, ',', '.') }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="d-flex justify-content-end mb-2">
              <div class="me-4">
                <div class="fw-semibold">Total:</div>
              </div>
              <div>
                <h3 class="fw-bold" style="color:#ff4c93">Rp {{ number_format($booking->price, 0, ',', '.') }}</h3>
              </div>
            </div>
            <div class="d-flex justify-content-end align-items-center mt-4">
              <button onclick="window.print()" class="btn btn-outline-primary"><i class="las la-print"></i> Print /
                PDF</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <style>
    @media print {
      body * {
        visibility: hidden;
      }

      .card,
      .card * {
        visibility: visible;
      }

      .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100vw;
      }

      .btn,
      .btn * {
        display: none !important;
      }
    }
  </style>
@endsection