@extends('layouts.vertical', ['title' => 'Riwayat Transaksi'])

@section('css')
  @vite(['node_modules/simple-datatables/dist/style.css'])
@endsection

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
        <h4 class="page-title">Riwayat Transaksi</h4>
        <div>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
            <li class="breadcrumb-item active">Riwayat Transaksi</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="row mb-3">
    <div class="col-lg-12">
      <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
          <label class="form-label">Bulan</label>
          <select name="filter_month" class="form-select">
            <option value="">- Semua Bulan -</option>
            @for($m = 1; $m <= 12; $m++)
              <option value="{{ $m }}" {{ request('filter_month') == $m ? 'selected' : '' }}>
                {{ DateTime::createFromFormat('!m', $m)->format('F') }}
              </option>
            @endfor
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Tahun</label>
          <select name="filter_year" class="form-select">
            <option value="">- Semua Tahun -</option>
            @foreach($years as $year)
              <option value="{{ $year }}" {{ request('filter_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Cari User/Email/ID</label>
          <input type="text" name="search" class="form-control" value="{{ request('search') }}"
            placeholder="Cari user/email/ID">
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
      </form>
    </div>
  </div>
  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Data Riwayat Transaksi</h4>
        </div>
        <div class="card-body pt-0">
          <div class="table-responsive">
            <table class="table datatable table-bordered table-striped align-middle text-center" id="datatable_transaksi"
              style="width:100%">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>User</th>
                  <th>Kode Booking</th>
                  <th>Delivery Methode</th>
                  <th>Tanggal</th>
                  <th>Metode</th>
                  <th>Status</th>
                  <th>Payment Status</th>
                  <th>Nominal</th>
                  <th>Invoice</th>
                </tr>
              </thead>
              <tbody>
                @forelse($histories as $i => $trx)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>{{ $trx->booking_code ?? '-' }}</td>
                    <td>{{ ucfirst($trx->delivery_method) }}</td>
                    <td>{{ $trx->booking_datetime }}</td>
                    <td>{{ strtoupper($trx->payment_method) }}</td>
                    <td><span class="badge bg-success">{{ ucfirst($trx->status) }}</span></td>
                    <td>
                      @if($trx->payment_status === 'success')
                        <span class="badge bg-success">Success</span>
                      @elseif($trx->payment_status === 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                      @else
                        <span class="badge bg-secondary">{{ ucfirst($trx->payment_status ?? '-') }}</span>
                      @endif
                    </td>
                    <td>Rp {{ number_format($trx->price ?? 0, 0, ',', '.') }}</td>
                    <td>
                      <a href="{{ route('booking.invoice', $trx->id) }}" class="btn btn-sm btn-outline-secondary"
                        target="_blank" title="Cetak Invoice">
                        <i class="las la-file-invoice-dollar fs-20"></i>
                      </a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center">Belum ada data transaksi.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script-bottom')
  @vite(['node_modules/simple-datatables/dist/umd/simple-datatables.js'])
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.simpleDatatables) {
        new simpleDatatables.DataTable('#datatable_transaksi');
      }
    });
  </script>
@endsection