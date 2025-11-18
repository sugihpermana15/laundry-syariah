@extends('layouts.vertical', ['title' => 'History Booking Dihapus'])

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">History Booking Dihapus</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item active">History Booking Dihapus</li>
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
                <h4 class="card-title">Riwayat Booking yang Telah Dihapus</h4>
              </div>
            </div>
          </div>
          <div class="card-body pt-0">
            <div class="table-responsive">
              <div class="table-responsive-sm table-responsive-md table-responsive-lg">
                <table class="table datatable table-bordered table-striped align-middle text-center"
                  id="datatable_destroy" style="width:100%">
                  <thead class="table-light">
                    <tr>
                      <th>No</th>
                      <th>Kode Booking</th>
                      <th>Nama</th>
                      <th>Alamat</th>
                      <th>Layanan</th>
                      <th>Tanggal Booking</th>
                      <th>Status</th>
                      <th>Waktu Dihapus</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($deletedBookings as $i => $booking)
                      <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $booking->booking_code }}</td>
                        <td>{{ $booking->name }}</td>
                        <td>{{ $booking->address }}</td>
                        <td>{{ ucfirst($booking->delivery_method) }}</td>
                        <td>{{ $booking->booking_datetime }}</td>
                        <td><span class="badge bg-danger">{{ $booking->status }}</span></td>
                        <td>{{ $booking->deleted_at }}</td>
                        <td>
                          <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                            data-bs-target="#detailModal{{ $booking->id }}">Detail</button>
                          <!-- Modal Detail -->
                          <div class="modal fade" id="detailModal{{ $booking->id }}" tabindex="-1"
                            aria-labelledby="detailModalLabel{{ $booking->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content">
                                <div class="modal-header bg-info text-white">
                                  <h5 class="modal-title" id="detailModalLabel{{ $booking->id }}">Detail Booking Dihapus
                                  </h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>Kode Booking:</strong> {{ $booking->booking_code }}
                                    </li>
                                    <li class="list-group-item"><strong>Nama:</strong> {{ $booking->name }}</li>
                                    <li class="list-group-item"><strong>Alamat:</strong> {{ $booking->address }}</li>
                                    <li class="list-group-item"><strong>Layanan:</strong>
                                      {{ ucfirst($booking->delivery_method) }}</li>
                                    <li class="list-group-item"><strong>Tanggal Booking:</strong>
                                      {{ $booking->booking_datetime }}</li>
                                    <li class="list-group-item"><strong>Berat Cucian:</strong> @if($booking->actual_weight)
                                    {{ $booking->actual_weight }} kg @else {{ $booking->weight }} kg @endif
                                    </li>
                                    <li class="list-group-item"><strong>Harga:</strong> Rp
                                      {{ number_format($booking->price, 0, ',', '.') }}
                                    </li>
                                    <li class="list-group-item"><strong>Metode Pembayaran:</strong>
                                      {{ strtoupper($booking->payment_method) }}</li>
                                    <li class="list-group-item"><strong>Status:</strong> <span
                                        class="badge bg-danger">{{ $booking->status }}</span></li>
                                    <li class="list-group-item"><strong>Catatan:</strong> {{ $booking->note }}</li>
                                    <li class="list-group-item"><strong>Waktu Dihapus:</strong> {{ $booking->deleted_at }}
                                    </li>
                                  </ul>
                                </div>
                                <div class="modal-footer justify-content-center">
                                  <form method="POST" action="{{ route('booking.restore', $booking->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                  </form>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="9" class="text-center">Belum ada data booking yang dihapus.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script-bottom')
  @vite(['resources/js/pages/datatable.init.js'])
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.simpleDatatables) {
        new simpleDatatables.DataTable('#datatable_destroy');
      }
    });
  </script>
@endsection

@section('script-bottom')
  @vite(['resources/js/pages/datatable.init.js'])
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.simpleDatatables) {
        new simpleDatatables.DataTable('#datatable_destroy');
      }
    });
  </script>
@endsection