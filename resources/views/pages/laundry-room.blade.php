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
    <div class="col-12">
      {{-- Notifikasi success akan ditampilkan dengan SweetAlert --}}
      @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: @json(session('success')),
              confirmButtonColor: '#3085d6',
              timer: 2200,
              timerProgressBar: true,
              showConfirmButton: false
            });
          });
        </script>
      @endif
      @if(isset($bookings) && count($bookings))
        <div class="row g-3 flex-wrap">
          @foreach($bookings as $booking)
            @if($booking->status !== 'Laundry telah diterima')
              <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
                <div class="card flex-fill" style="min-width: 0;">
                  <div class="card-body p-3 d-flex flex-column justify-content-between h-100">
                    <div>
                      <div class="d-flex align-items-center mb-2 pb-1 border-dashed-bottom">
                        <div class="flex-grow-1 ms-2 text-truncate">
                          <h5 class="fw-bold mb-1 fs-15">Laundry Syariah</h5>
                          <p class="text-dark mb-0 fs-13 fw-semibold">
                            <span class="text-muted">User : </span>{{ $booking->name }}
                          </p>
                        </div>
                      </div>
                      <div class="d-flex flex-column align-items-center my-2">
                        <span class="text-muted mb-1">Kode Booking</span>
                        <div class="img-group d-flex justify-content-center">
                          <h3 class="mb-0" style="
                                                                  @if($booking->service_type == 'express')
                                                                    color: #f472b6;
                                                                  @elseif($booking->service_type == 'reguler')
                                                                    color: #3473de;
                                                                  @endif
                                                                ">{{ $booking->booking_code }}</h3>
                        </div>
                      </div>
                      <div class="fw-normal text-muted fs-12 mb-1">
                        Status :
                        <span class="badge px-2 py-1 mb-1
                                                    @if($booking->status == 'Menunggu Pembayaran') bg-danger
                                                    @elseif($booking->status == 'Menunggu Antrian') bg-primary text-white
                                                    @elseif($booking->status == 'Proses Laundry') bg-info text-dark
                                                    @elseif($booking->status == 'Selesai Laundry') bg-success
                                                    @elseif($booking->status == 'Proses Pengiriman') bg-info text-dark
                                                    @elseif($booking->status == 'Laundry telah diterima') bg-primary text-white
                                                    @else bg-secondary @endif
                                                    fw-semibold" style="font-size:13px;">
                          {{ $booking->status }}
                        </span>
                      </div>
                      <div class="fw-normal text-muted fs-12 mb-2">
                        Update: <span class="text-dark fw-semibold">{{ $booking->updated_at->format('d-m-Y H:i') }}</span>
                      </div>
                    </div>
                    <div>
                      @if($booking->status !== 'Selesai Laundry' && $booking->status !== 'Proses Pengiriman' && $booking->status !== 'Laundry telah diterima')
                        <form method="POST" action="{{ route('booking.status.update', $booking->id) }}" class="mt-2">
                          @csrf
                          <button type="submit" class="btn btn-success w-100 btn-sm">
                            {{ $booking->getNextActionLabel() ?? 'Lanjutkan Proses' }}
                          </button>
                        </form>
                      @elseif($booking->delivery_method === 'delivery' && $booking->status == 'Selesai Laundry')
                        <form method="POST" action="{{ route('booking.status.update', $booking->id) }}" class="mt-2">
                          @csrf
                          <button type="submit" class="btn btn-info w-100 btn-sm">
                            Proses Pengiriman
                          </button>
                        </form>
                      @elseif($booking->delivery_method === 'delivery' && $booking->status == 'Proses Pengiriman')
                        <form method="POST" action="{{ route('booking.status.update', $booking->id) }}" class="mt-2">
                          @csrf
                          <button type="submit" class="btn btn-primary w-100 btn-sm">
                            Laundry telah diterima
                          </button>
                        </form>
                      @elseif($booking->delivery_method === 'delivery' && $booking->status == 'Laundry telah diterima')
                        <div class="alert alert-success text-center mt-2 mb-0 p-2">Pengiriman <b>SELESAI</b>.</div>
                      @else
                        <div class="alert alert-success text-center mt-2 mb-0 p-2">Booking telah <b>SELESAI</b>.</div>
                      @endif
                    </div>
                  </div><!--end card-body-->
                </div><!--end card-->
              </div>
            @endif
          @endforeach
        </div>
        <style>
          @media (max-width: 575.98px) {
            .card .card-body {
              padding: 1.1rem !important;
            }

            .card h3.mb-0 {
              font-size: 1.2rem !important;
            }

            .card h5.fw-bold {
              font-size: 1rem !important;
            }

            .btn-sm {
              font-size: 0.95rem !important;
              padding: 0.5rem 0.7rem !important;
            }
          }

          @media (max-width: 767.98px) {

            .col-sm-6,
            .col-md-4,
            .col-lg-3 {
              max-width: 100%;
              flex: 0 0 100%;
            }

            .card {
              margin-bottom: 1rem;
            }
          }

          @media (min-width: 576px) and (max-width: 991.98px) {

            .col-md-4,
            .col-lg-3 {
              max-width: 50%;
              flex: 0 0 50%;
            }
          }

          @media (min-width: 992px) {
            .col-lg-3 {
              max-width: 25%;
              flex: 0 0 25%;
            }
          }
        </style>
      @else
        <div class="alert alert-info text-center">Tidak ada data booking yang diproses.</div>
      @endif
    </div>
  </div>
@endsection