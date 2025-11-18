@extends('layouts.vertical', ['title' => 'Daftar Booking'])

@section('css')
  @vite(['node_modules/simple-datatables/dist/style.css', 'node_modules/animate.css/animate.min.css', 'node_modules/sweetalert2/dist/sweetalert2.min.css'])
@endsection

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Daftar Booking</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item active">Daftar Booking</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="col-md-12 col-lg-12">
        <div class="card">
          <div class="card-header">
            <div class="row align-items-center">
              <div class="col">
                <h4 class="card-title">Daftar Booking</h4>
              </div><!--end col-->
            </div> <!--end row-->
          </div><!--end card-header-->
          <div class="card-body pt-0">
            <div class="table-responsive">
              <div class="table-responsive-sm table-responsive-md table-responsive-lg">
                <table class="table datatable table-bordered table-striped align-middle text-center" id="datatable_1"
                  style="width:100%">
                  <thead class="table-light">
                    <tr>
                      <th>No</th>
                      <th>User</th>
                      <th>Kode Booking</th>
                      <th>Tanggal Booking</th>
                      <th>Berat Cucian</th>
                      <th>Alamat</th>
                      <th>Layanan</th>
                      <th>Pembayaran</th>
                      <th>Harga</th>
                      <th>Status</th>
                      <th>Note</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($bookings as $i => $booking)
                      <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-center">
                          <div class="d-flex flex-column flex-md-row align-items-center justify-content-center">
                            <img src="/images/users/avatar-1.jpg" height="40"
                              class="me-md-2 mb-2 mb-md-0 align-self-center rounded" alt="...">
                            <div class="flex-grow-1 text-truncate align-self-center">
                              <h6 class="m-0">{{ $booking->name }}</h6>
                              <p class="fs-12 text-muted mb-0">{{ $booking->phone }}</p>
                            </div>
                          </div>
                        </td>
                        <td class="text-center align-middle">{{ $booking->booking_code }}</td>
                        <td class="text-center align-middle">{{ $booking->booking_datetime }}</td>
                        <td class="text-center align-middle">
                          @if($booking->actual_weight)
                            {{ $booking->actual_weight }} kg
                          @else
                            {{ $booking->weight }} kg
                          @endif
                        </td>
                        <td class="text-center align-middle">{{ $booking->address }}</td>
                        <td class="text-center align-middle">{{ ucfirst($booking->delivery_method) }}</td>
                        <td class="text-center align-middle">{{ strtoupper($booking->payment_method) }}</td>
                        <td class="text-center align-middle">Rp {{ number_format($booking->price, 0, ',', '.') }}</td>
                        <td class="text-center align-middle">
                          @php
                            $statusBadgeClass = match ($booking->status) {
                              'Menunggu Ditimbang' => 'bg-danger text-white',
                              'Menunggu Pembayaran' => 'bg-warning text-dark',
                              'Menunggu Antrian' => 'bg-primary text-white',
                              'Proses Laundry' => 'bg-info text-dark',
                              'Selesai Laundry' => 'bg-success text-white',
                              default => 'bg-light text-dark',
                            };
                          @endphp
                          <span class="badge {{ $statusBadgeClass }} fs-11 fw-medium px-2">
                            {{ ucfirst($booking->status) }}
                          </span>
                        </td>
                        <td class="text-center align-middle">{{ $booking->note }}</td>
                        <td class="text-center align-middle">
                          <div class="d-flex flex-row align-items-center justify-content-center gap-2">
                            @if(in_array($booking->status, ['Menunggu Antrian', 'Proses Laundry']))
                              <a href="{{ route('booking.invoice', $booking->id) }}" class="btn btn-sm btn-outline-secondary"
                                title="Invoice">
                                <i class="las la-file-invoice-dollar fs-20"></i>
                              </a>
                            @endif
                            @if(!in_array($booking->status, ['Menunggu Antrian', 'Proses Laundry']))
                              <a href="{{ route('booking.edit', $booking->id) }}" class="btn btn-sm btn-outline-primary"
                                title="Edit">
                                <i class="las la-pen fs-20"></i>
                              </a>
                            @endif
                            <form action="{{ route('booking.delete', $booking->id) }}" method="POST"
                              class="delete-booking-form" style="display:inline-block;">
                              @csrf
                              @method('DELETE')
                              <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $booking->id }}" title="Hapus">
                                <i class="las la-trash-alt fs-20"></i>
                              </button>
                              <div class="modal fade" id="deleteModal{{ $booking->id }}" tabindex="-1"
                                aria-labelledby="deleteModalLabel{{ $booking->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                  <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                      <h5 class="modal-title" id="deleteModalLabel{{ $booking->id }}">Konfirmasi Hapus
                                        Booking</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                      <img src="/images/users/avatar-1.jpg" alt="Avatar"
                                        class="thumb-lg rounded-circle d-block mx-auto mb-2">
                                      <h6 class="mb-2">Apakah Anda yakin ingin menghapus booking <span
                                          class="fw-bold">{{ $booking->booking_code }}</span>?</h6>
                                      <p class="mb-0 text-muted">Data yang dihapus tidak dapat dikembalikan.</p>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                      <button type="button" class="btn btn-secondary btn-sm"
                                        data-bs-dismiss="modal">Batal</button>
                                      <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </form>
                          </div>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="12" class="text-center">Belum ada data booking.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div><!--end /div-->
            </div><!--end card-body-->
          </div><!--end card-->
        </div> <!--end col-->
      </div>
    </div>
@endsection
  @section('script-bottom')
    @vite(['resources/js/pages/datatable.init.js', 'resources/js/pages/sweet-alert.init.js'])
    @if(session('success'))
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          function showSwalSuccess() {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: @json(session('success')),
              timer: 2000,
              showConfirmButton: false
            });
          }
          if (typeof Swal === 'undefined') {
            var script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
            script.onload = showSwalSuccess;
            document.head.appendChild(script);
          } else {
            showSwalSuccess();
          }
        });
      </script>
    @endif
    <script>
      // Prevent form submit except via modal confirm
      document.querySelectorAll('.delete-booking-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
          var modal = form.querySelector('.modal');
          if (modal && !modal.classList.contains('show')) {
            e.preventDefault();
          }
        });
      });
    </script>
  @endsection