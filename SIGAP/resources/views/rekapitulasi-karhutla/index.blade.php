
@extends('layouts.app')

@section('title', 'Dashboard Rekapitulasi Karhutla | SIGAP')

@section('content')

<div class="container-fluid" id="fsi12-dashboard">

    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="text-danger fw-semibold small">
                <i class="bi bi-grid-1x2-fill me-1"></i>
                FSI-12
            </span>
            <span class="text-secondary small">/</span>
            <span class="text-secondary small">Dashboard Rekapitulasi</span>
        </div>

        <h2 class="mb-2">Dashboard Rekapitulasi Karhutla</h2>
        <p class="text-secondary mb-0">
            Ringkasan data kejadian kebakaran hutan dan lahan
            untuk pemantauan dan evaluasi BPBD Kabupaten Banyumas.
        </p>
    </div>

    {{-- KARTU INFORMASI --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small fw-semibold mb-2">
                                TOTAL KEJADIAN
                            </p>
                            <h3 class="fw-bold mb-1">
                                {{ number_format($totalKejadian, 0, ',', '.') }}
                            </h3>
                            <p class="text-secondary small mb-0">
                                Seluruh laporan kejadian karhutla
                            </p>
                        </div>
                        <div class="fsi12-icon bg-danger-subtle text-danger">
                            <i class="bi bi-fire"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small fw-semibold mb-2">
                                TOTAL LUAS TERDAMPAK
                            </p>
                            <h3 class="fw-bold mb-1">
                                {{ number_format((float) $totalLuasTerdampak, 2, ',', '.') }}
                            </h3>
                            <p class="text-secondary small mb-0">
                                Akumulasi estimasi luas area terdampak
                            </p>
                        </div>
                        <div class="fsi12-icon bg-warning-subtle text-warning">
                            <i class="bi bi-bounding-box"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-secondary small fw-semibold mb-2">
                                RATA-RATA WAKTU PENANGANAN
                            </p>
                            <h3 class="fw-bold mb-1">
                                {{ number_format($rataRataWaktuPenanganan, 2, ',', '.') }}
                            </h3>
                            <p class="text-secondary small mb-0">
                                Jam untuk kejadian yang telah selesai ditangani
                            </p>
                        </div>
                        <div class="fsi12-icon bg-success-subtle text-success">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- GRAFIK STATISTIK --}}
    <div class="card">
        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">
                        Statistik Kejadian Karhutla
                    </h5>
                    <p class="text-secondary small mb-0">
                        Jumlah kejadian berdasarkan bulan dan tahun.
                    </p>
                </div>

                <span class="badge bg-danger-subtle text-danger px-3 py-2">
                    <i class="bi bi-bar-chart-fill me-1"></i>
                    Grafik Statistik
                </span>
            </div>

            <div style="position: relative; height: 340px;">
                <canvas id="grafikKejadianKarhutla"></canvas>
            </div>

        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    #fsi12-dashboard .card {
        border: 1px solid #e8edf2;
        border-radius: 16px;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .03);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    #fsi12-dashboard .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(15, 23, 42, .07);
    }

    #fsi12-dashboard .fsi12-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    #fsi12-dashboard h3 {
        font-size: 27px;
        color: #202938;
    }

    @media (max-width: 576px) {
        #fsi12-dashboard h3 {
            font-size: 23px;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const dataBulanan = @json($statistikBulanan);

    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    const labels = dataBulanan.map(item => {
        return namaBulan[item.bulan - 1] + ' ' + item.tahun;
    });

    const values = dataBulanan.map(item => Number(item.jumlah));

    const canvas = document.getElementById('grafikKejadianKarhutla');

    if (!canvas) return;

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Kejadian',
                data: values,
                backgroundColor: 'rgba(200, 30, 30, 0.75)',
                borderColor: '#c81e1e',
                borderWidth: 1,
                borderRadius: 7,
                maxBarThickness: 48
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Kejadian'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Periode'
                    }
                }
            }
        }
    });

});
</script>
@endpush
