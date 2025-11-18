@extends('layouts.vertical', ['title' => 'Dashboard'])

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                <h4 class="page-title">Dashboard</h4>
                <div class="">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Laundry Syariah</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-2 flex-wrap"> <!-- gunakan g-2 untuk jarak antar kolom -->
        <div class="col-12 col-lg-6 mb-2 mb-lg-0">
            <div class="card bg-globe-img h-100">
                <div class="card-body">
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-16 fw-semibold">Total Balance (Bulan Ini)</span>
                        </div>
                        <h6 class="my-4 fs-24 fw-semibold">
                            {{ number_format($totalBalanceMonth ?? 0, 0, ',', '.') }} <small class="font-14">IDR</small>
                        </h6>
                        <p class="mb-3 text-muted fw-semibold">
                            <span class="text-success"><i
                                    class="fas fa-arrow-up me-1"></i>{{ $balanceGrowth ?? '0%' }}</span>
                            Outstanding balance boost
                        </p>
                    </div>
                    <p class="mb-0  mt-2 text-success fst-italic">
                        @if(isset($lastTransaction))
                            Transaksi terakhir Rp {{ number_format($lastTransaction['amount'], 0, ',', '.') }} pada
                            {{ $lastTransaction['date'] }}
                        @else
                            Belum ada transaksi bulan ini.
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="row g-2 flex-wrap">
                <div class="col-12 col-sm-6 mb-2 mb-sm-0">
                    <div class="card bg-corner-img h-100">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">
                                <div class="col-9">
                                    <p class="text-muted text-uppercase mb-0 fw-normal fs-13">Pendapatan Hari Ini</p>
                                    <h4 class="mt-1 mb-0 fw-medium">Rp {{ number_format($incomeToday ?? 0, 0, ',', '.') }}
                                    </h4>
                                </div>
                                <div class="col-3 align-self-center">
                                    <div
                                        class="d-flex justify-content-center align-items-center thumb-md border-dashed border-primary rounded mx-auto">
                                        <i class="iconoir-dollar-circle fs-22 align-self-center mb-0 text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 mb-2 mb-sm-0">
                    <div class="card bg-corner-img h-100">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">
                                <div class="col-9">
                                    <p class="text-muted text-uppercase mb-0 fw-normal fs-13">Total Pesanan</p>
                                    <h4 class="mt-1 mb-0 fw-medium">{{ $totalOrders ?? 0 }}</h4>
                                </div>
                                <div class="col-3 align-self-center">
                                    <div
                                        class="d-flex justify-content-center align-items-center thumb-md border-dashed border-info rounded mx-auto">
                                        <i class="iconoir-cart fs-22 align-self-center mb-0 text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="card bg-corner-img h-100">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">
                                <div class="col-9">
                                    <p class="text-muted text-uppercase mb-0 fw-normal fs-13">Sessions</p>
                                    <h4 class="mt-1 mb-0 fw-medium">{{ $sessions ?? 0 }}</h4>
                                </div>
                                <div class="col-3 align-self-center">
                                    <div
                                        class="d-flex justify-content-center align-items-center thumb-md border-dashed border-warning rounded mx-auto">
                                        <i class="iconoir-percentage-circle fs-22 align-self-center mb-0 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="card bg-corner-img h-100">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">
                                <div class="col-9">
                                    <p class="text-muted text-uppercase mb-0 fw-normal fs-13">Total User</p>
                                    <h4 class="mt-1 mb-0 fw-medium">{{ $totalUsers ?? 0 }}</h4>
                                </div>
                                <div class="col-3 align-self-center">
                                    <div
                                        class="d-flex justify-content-center align-items-center thumb-md border-dashed border-danger rounded mx-auto">
                                        <i class="iconoir-hexagon-dice fs-22 align-self-center mb-0 text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 mt-2">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Line Chart Penjualan</h4>
                        </div><!--end col-->
                    </div> <!--end row-->
                </div><!--end card-header-->
                <div class="card-body pt-0">
                    <canvas id="lineChart" style="min-height: 280px; max-height: 320px;"></canvas>
                </div><!--end card-body-->
            </div><!--end card-->
        </div> <!--end col-->
        <div class="col-12 mt-2">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Payments History</h4>
                        </div><!--end col-->
                    </div> <!--end row-->
                </div><!--end card-header-->
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-top-0 text-start">Members</th>
                                    <th class="border-top-0 text-center">Kode Booking</th>
                                    <th class="border-top-0 text-center">Metode Pembayaran</th>
                                    <th class="border-top-0 text-center">Date</th>
                                    <th class="border-top-0 text-center">Harga</th>
                                    <th class="border-top-0 text-center">Status</th>
                                </tr><!--end tr-->
                            </thead>
                            <tbody>
                                @php
                                    $paidPayments = $paymentHistory->where('status', 'Selesai Laundry');
                                @endphp
                                @forelse($paidPayments as $payment)
                                    <tr>
                                        <td class="text-start">
                                            <div class="d-flex flex-column align-items-start justify-content-center">
                                                <img src="/images/users/avatar-1.jpg" height="40"
                                                    class="mb-1 align-self-center rounded" alt="...">
                                                <div class="flex-grow-1 text-truncate align-self-center">
                                                    <h6 class="m-0">{{ $payment->user->name ?? $payment->name }}</h6>
                                                    <p class="fs-12 text-muted mb-0">{{ $payment->user->email ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="fs-12 
                                                                                                @if($payment->service_type === 'express') text-warning
                                                                                                @elseif($payment->service_type === 'reguler') text-primary
                                                                                                @else text-secondary @endif
                                                                                            ">
                                                {{ $payment->booking_code }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ ucfirst($payment->payment_method) }}</td>
                                        <td class="text-center">{{ $payment->updated_at->format('d M Y H:i') }}</td>
                                        <td class="text-center">Rp {{ number_format($payment->price, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success-subtle text-success fs-11 fw-medium px-2">Selesai
                                                Laundry</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada transaksi yang sudah dibayar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table> <!--end table-->
                    </div><!--end /div-->
                </div><!--end card-body-->
            </div><!--end card-->
        </div> <!--end col-->
    </div>
    <style>
        @media (max-width: 991.98px) {
            .card .card-body {
                padding: 1.1rem !important;
            }

            .fs-24 {
                font-size: 1.2rem !important;
            }

            .fs-16 {
                font-size: 1rem !important;
            }

            .fw-semibold,
            .fw-medium {
                font-size: 1rem !important;
            }
        }

        @media (max-width: 767.98px) {
            .row.g-2>[class^='col-'] {
                max-width: 100%;
                flex: 0 0 100%;
            }

            .card {
                margin-bottom: 1rem;
            }

            .card .card-body {
                padding: 0.9rem !important;
            }

            .fs-24 {
                font-size: 1.1rem !important;
            }

            .fs-16 {
                font-size: 0.98rem !important;
            }
        }

        @media (max-width: 575.98px) {
            .card .card-body {
                padding: 0.7rem !important;
            }

            .fs-24 {
                font-size: 1rem !important;
            }

            .fs-16 {
                font-size: 0.95rem !important;
            }

            .fw-semibold,
            .fw-medium {
                font-size: 0.98rem !important;
            }
        }
    </style>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var chartLabels = @json($chartLabels ?? []);
            var chartData = @json($chartData ?? []);
            var chartCanvas = document.getElementById('lineChart');
            if (chartCanvas && typeof Chart !== 'undefined') {
                new Chart(chartCanvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Penjualan (Rp)',
                            data: chartData,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37,99,235,0.12)',
                            pointBackgroundColor: '#2563eb',
                            pointBorderColor: '#fff',
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            fill: true,
                            tension: 0.35,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true, position: 'top', labels: { boxWidth: 16 } },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        let val = context.parsed.y || 0;
                                        return 'Penjualan: Rp ' + val.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Tanggal'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @vite(['resources/js/pages/index.init.js', 'resources/js/DynamicSelect.js'])
@endsection