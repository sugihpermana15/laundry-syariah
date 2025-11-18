@extends('layouts.vertical', ['title' => 'Booking Berhasil'])

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <!-- Breadcrumb & Title -->
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Booking Laundry</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item"><a href="{{ route('booking.create') }}">Booking</a></li>
            <li class="breadcrumb-item active">Booking Berhasil</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="row justify-content-center mt-5">
    <div class="col-lg-6 col-md-8 col-sm-10">
      <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeInDown"
        style="background: linear-gradient(135deg, #f8fafc 60%, #e0e7ff 100%);">
        <div class="card-body text-center p-5">
          <div class="mb-4">
            <div class="brand-title mb-2 fw-bold text-uppercase text-secondary"
              style="font-size:1.1rem; letter-spacing:1px;">Laundry Syariah</div>
            <div class="d-flex flex-column align-items-center gap-2">
              <span class="fw-semibold">
                Nomor Antrian Anda
              </span>
              <h1 class="display-5 fw-bold mb-0"
                style="letter-spacing: 2px; word-break: break-all; font-size:2.5rem; background: {{ $booking->service_type == 'express' ? 'linear-gradient(90deg, #fda4af 0%, #f472b6 100%)' : 'linear-gradient(90deg, #3473de 0%, #60a5fa 100%)' }}; color: #fff; border-radius: 1rem; padding: 0.5rem 1.2rem; min-width:180px; text-align:center;">
                {{ $booking->booking_code }}
              </h1>
            </div>
          </div>
          <div class="divider my-3 mx-auto"></div>
          <div class="mb-2">
            <span class="fs-6 text-dark">Status:</span>
            <span class="fs-6 fw-semibold text-warning">{{ $booking->status }}</span>
          </div>
          <div class="mb-2">
            <span class="fw-semibold">Tanggal & Jam Pemesanan:</span>
            <span>{{ \Carbon\Carbon::parse($booking->booking_datetime)->format('d M Y, H:i') }}</span>
          </div>
          <a href="{{ route('booking.create') }}"
            class="btn btn-gradient-primary btn-sm rounded-pill shadow-sm w-100 py-2 mt-2"
            style="background: {{ $booking->service_type == 'express' ? 'linear-gradient(90deg, #fda4af 0%, #f472b6 100%)' : 'linear-gradient(90deg, #3473de 0%, #60a5fa 100%)' }}; color: #fff; border: none;">
            <i class="iconoir-home fs-6 me-2"></i> Kembali ke Dashboard
          </a>
          <div class="mt-4 text-start small">
            <div class="border-top pt-3 mt-3 text-center">
              <span class="fw-semibold">CS Laundry Syariah:</span>
              <a href="tel:081234567890" class="text-primary text-decoration-none ms-1">0812-3456-7890</a>
              <br><span class="text-muted">Hubungi CS jika ada kendala pada pemesanan Anda.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <style>
    .btn-gradient-primary {
      background: linear-gradient(90deg, #3473de 0%, #60a5fa 100%);
      color: #fff;
      border: none;
      transition: box-shadow 0.2s;
      font-size: 1rem;
    }

    .btn-gradient-primary.btn-sm {
      font-size: 0.95rem;
      padding: 0.5rem 1.2rem;
    }

    .btn-gradient-primary:hover {
      box-shadow: 0 4px 20px rgba(99, 102, 241, 0.2);
      color: #fff;
    }

    .card.shadow-lg {
      box-shadow: 0 8px 32px rgba(99, 102, 241, 0.12), 0 1.5px 6px rgba(0, 0, 0, 0.04);
    }

    .divider {
      width: 80%;
      height: 2px;
      background: rgba(99, 102, 241, 0.12);
      border-radius: 2px;
      margin-bottom: 1.2rem;
      margin-top: 1.2rem;
    }

    .brand-title {
      font-family: 'Montserrat', Arial, sans-serif;
      letter-spacing: 1px;
      color: #3473de;
      font-weight: 700;
    }

    .animate__animated {
      animation-duration: 1s;
      animation-fill-mode: both;
    }

    .animate__fadeInDown {
      animation-name: fadeInDown;
    }

    .animate__fadeInUp {
      animation-name: fadeInUp;
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-40px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 575.98px) {
      .card-body.p-5 {
        padding: 1.5rem !important;
      }

      .display-5 {
        font-size: 2rem !important;
      }

      .brand-title {
        font-size: 1rem !important;
      }

      .divider {
        width: 100%;
        margin-bottom: 1rem;
        margin-top: 1rem;
      }

      .btn-gradient-primary.btn-sm {
        font-size: 0.9rem;
        padding: 0.5rem 0.8rem;
      }
    }
  </style>
@endsection