@extends('layouts.vertical', ['title' => 'Tracking Antrian Laundry'])

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <!-- Breadcrumb & Title -->
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Tracking Laundry</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item active">Tracking</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="row justify-content-center mt-4">
    <div class="col-lg-8 col-md-10">
      <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h4 class="mb-3 fw-bold text-center">Trace & Track Antrian Laundry</h4>
        <form method="GET" action="{{ route('booking.track') }}"
          class="d-flex flex-column flex-md-row gap-2 justify-content-center align-items-center mb-3">
          <input type="text" name="code" class="form-control form-control-lg rounded-3"
            placeholder="Masukkan Kode Booking..." value="{{ request('code') }}" required style="max-width:350px;">
          <button type="submit" class="btn btn-danger btn-lg px-4 rounded-3">Search</button>
        </form>
        @if(isset($booking))
          <div class="text-center mb-3">
            <span class="fw-semibold">Kode Booking</span>
            <select class="form-select d-inline-block w-auto ms-2" disabled>
              <option>{{ $booking->booking_code }}</option>
            </select>
          </div>
          <div class="text-center mb-3">
            <button type="button" class="btn btn-info px-4" id="showDetailBtn">Show Detail</button>
          </div>
          @php
            $steps = $booking->delivery_method == 'pickup'
              ? [
                ['label' => 'Menunggu Ditimbang', 'icon' => 'iconoir-box', 'color' => 'danger'],
                ['label' => 'Menunggu Pembayaran', 'icon' => 'iconoir-credit-card', 'color' => 'warning'],
                ['label' => 'Menunggu Antrian', 'icon' => 'iconoir-hourglass', 'color' => 'primary'],
                ['label' => 'Proses Laundry', 'icon' => 'iconoir-washing-machine', 'color' => 'info'],
                ['label' => 'Selesai Laundry', 'icon' => 'iconoir-check-circle', 'color' => 'success'],
              ]
              : [
                ['label' => 'Menunggu Ditimbang', 'icon' => 'iconoir-box', 'color' => 'danger'],
                ['label' => 'Menunggu Pembayaran', 'icon' => 'iconoir-credit-card', 'color' => 'warning'],
                ['label' => 'Menunggu Antrian', 'icon' => 'iconoir-hourglass', 'color' => 'primary'],
                ['label' => 'Proses Laundry', 'icon' => 'iconoir-washing-machine', 'color' => 'info'],
                ['label' => 'Selesai Laundry', 'icon' => 'iconoir-check-circle', 'color' => 'success'],
                ['label' => 'Proses Pengiriman', 'icon' => 'iconoir-motorcycle', 'color' => 'primary'],
                ['label' => 'Laundry telah diterima', 'icon' => 'iconoir-check-circle', 'color' => 'secondary'],
              ];
            $activeStep = 0;
            if ($booking->status == 'Menunggu Ditimbang')
              $activeStep = 0;
            elseif ($booking->status == 'Menunggu Pembayaran')
              $activeStep = 1;
            elseif ($booking->status == 'Menunggu Antrian')
              $activeStep = 2;
            elseif ($booking->status == 'Proses Laundry')
              $activeStep = 3;
            elseif ($booking->status == 'Selesai Laundry')
              $activeStep = 4;
            elseif ($booking->status == 'Proses Pengiriman')
              $activeStep = 5;
            elseif ($booking->status == 'Laundry telah diterima')
              $activeStep = 6;
          @endphp
          <div class="track-steps mb-4">
            <div class="d-flex align-items-center justify-content-between position-relative flex-nowrap" style="gap:0;">
              @foreach($steps as $i => $step)
                <div class="step text-center flex-fill" style="min-width:120px;">
                  <div class="circle mb-2 {{ $i <= $activeStep ? 'active' : '' }}"
                    style="width:70px;height:70px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                    <i class="{{ $step['icon'] }} fs-2 text-{{ $i <= $activeStep ? $step['color'] : 'secondary' }}"></i>
                  </div>
                  <span
                    class="fw-semibold text-{{ $i <= $activeStep ? $step['color'] : 'secondary' }}">{{ $step['label'] }}</span>
                </div>
                @if($i < count($steps) - 1)
                  <div class="track-line flex-fill" style="height:0;position:relative;top:-35px;margin:0 0.5rem;"></div>
                @endif
              @endforeach
            </div>
          </div>
          {{-- <div class="timeline px-2">
            <div class="mb-3">
              <span class="fw-semibold text-danger">{{ $booking->updated_at->format('Y-m-d H:i:s') }}</span>
              <span class="ms-2">Transit Center</span>
              <div class="text-muted small">Paket akan diproses di Laundry Transit Center</div>
            </div>
            <div class="mb-3">
              <span class="fw-semibold text-secondary">{{ $booking->created_at->format('Y-m-d H:i:s') }}</span>
              <span class="ms-2">Pick-Up</span>
              <div class="text-muted small">Paket telah diterima di Laundry oleh {{ $booking->name }}</div>
            </div>
          </div> --}}
          <!-- Modal Detail -->
          <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="detailModalLabel">Detail Booking</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Kode Booking:</strong> {{ $booking->booking_code }}</li>
                    <li class="list-group-item"><strong>Nama User:</strong>
                      {{ $booking->user ? $booking->user->name : $booking->name }}</li>
                    <li class="list-group-item"><strong>Telepon:</strong> {{ $booking->phone }}</li>
                    <li class="list-group-item"><strong>Alamat:</strong> {{ $booking->address }}</li>
                    <li class="list-group-item"><strong>Layanan:</strong> {{ ucfirst($booking->delivery_method) }}</li>
                    <li class="list-group-item"><strong>Tanggal Booking:</strong> {{ $booking->booking_datetime }}</li>
                    <li class="list-group-item"><strong>Berat Cucian:</strong> @if($booking->actual_weight)
                    {{ $booking->actual_weight }} kg @else {{ $booking->weight }} kg @endif
                    </li>
                    <li class="list-group-item"><strong>Harga:</strong> Rp {{ number_format($booking->price, 0, ',', '.') }}
                    </li>
                    <li class="list-group-item"><strong>Metode Pembayaran:</strong>
                      {{ strtoupper($booking->payment_method) }}</li>
                    <li class="list-group-item"><strong>Status:</strong> <span
                        class="badge bg-primary">{{ $booking->status }}</span></li>
                    <li class="list-group-item"><strong>Catatan:</strong> {{ $booking->note }}</li>
                    <li class="list-group-item"><strong>Waktu Update:</strong>
                      {{ $booking->updated_at->format('Y-m-d H:i:s') }}</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <script>
            document.addEventListener('DOMContentLoaded', function () {
              var showBtn = document.getElementById('showDetailBtn');
              if (showBtn) {
                showBtn.addEventListener('click', function () {
                  var modal = new bootstrap.Modal(document.getElementById('detailModal'));
                  modal.show();
                });
              }
            });
          </script>
        @endif
      </div>
    </div>
  </div>
  <style>
    .step .circle {
      box-shadow: 0 2px 8px rgba(220, 53, 69, 0.08);
      background: #f8fafc;
      border: 2px dashed #e5e7eb;
      transition: border-color 0.3s, background 0.3s;
    }

    .step .circle.active {
      background: #fff;
      border-style: solid;
      border-width: 2px;
      border-color: #6366f1;
    }

    .track-steps {
      position: relative;
      margin-bottom: 2rem;
    }

    .track-line {
      border-top: 2px dashed #e5e7eb;
      width: 100%;
      margin: 0 0.5rem;
      z-index: 0;
    }

    .step .fw-semibold {
      font-size: 1rem;
      transition: color 0.3s;
    }

    .timeline {
      border-left: 2px dashed #dc3545;
      margin-left: 35px;
      padding-left: 20px;
    }

    @media (max-width: 575.98px) {
      .card.p-4 {
        padding: 1rem !important;
      }

      .step .circle {
        width: 50px !important;
        height: 50px !important;
      }

      .timeline {
        margin-left: 20px;
        padding-left: 10px;
      }

      .track-line {
        margin: 0 0.2rem;
      }
    }
  </style>
@endsection