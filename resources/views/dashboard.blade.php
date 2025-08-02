@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-dark">📊 Dashboard Statistik Kepegawaian</h4>
        <span class="badge badge-pill badge-info p-2 shadow-sm">Updated: {{ now()->format('d M Y') }}</span>
    </div>

    <!-- Card Statistik -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-primary animated fadeIn">
                <div class="card-body text-center">
                    <h6 class="card-title text-muted mb-2">Total Pegawai</h6>
                    <h3 class="text-primary font-weight-bold" id="totalPegawai">{{ $totalPegawai }}</h3>
                </div>
            </div>
        </div>
        <!-- Tambahkan card lain jika perlu -->
    </div>

    <!-- Grafik Per Status & Pendidikan -->
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">📌 Status Pegawai</h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">🎓 Pendidikan Terakhir</h6>
                </div>
                <div class="card-body">
                    <canvas id="pendidikanChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Ruangan & Pangkat -->
    <div class="row mt-2">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">🏢 Ruangan / Unit</h6>
                </div>
                <div class="card-body">
                    <canvas id="ruanganChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">📎 Pangkat / Golongan</h6>
                </div>
                <div class="card-body">
                    <canvas id="pangkatChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    console.log("Status Labels:", {!! json_encode($statByStatus->keys()) !!});
    console.log("Status Data:", {!! json_encode($statByStatus->values()) !!});
</script>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Optional animation plugin -->
<script src="https://cdn.jsdelivr.net/npm/countup.js@1.9.3/dist/countUp.min.js"></script>

<script>
    // Animasi total pegawai
    const totalPegawai = new CountUp('totalPegawai', {{ $totalPegawai }});
        if (!totalPegawai.error) totalPegawai.start();

        const statusChart = new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: {!! json_encode($statByStatus->keys()) !!},
            datasets: [{
                data: {!! json_encode($statByStatus->values()) !!},
                backgroundColor: [
                    '#687FE5', // Warna untuk status 1
                    '#008a6d', // Warna untuk status 2
                    '#36A2EB', // Warna untuk status 3
                    '#FFCE56', // Warna untuk status 4
                    '#4BC0C0', // Warna untuk status 5
                    '#FF5733', // Warna untuk status 6
                    '#C70039', // Warna untuk status 7
                    // '#900C3F', // Warna untuk status 8
                    // '#581845', // Warna untuk status 9
                    // '#FFC300'  // Warna untuk status 10
                ],
                borderWidth: 1,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            animation: { animateScale: true },
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    const pendidikanChart = new Chart(document.getElementById('pendidikanChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($statByPendidikan->keys()) !!},
            datasets: [{
                label: 'Jumlah',
                data: {!! json_encode($statByPendidikan->values()) !!},
                backgroundColor: ['#FF5733', '#33FF57', '#3357FF'], // Ubah warna di sini
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    const ruanganChart = new Chart(document.getElementById('ruanganChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($statByRuangan->keys()) !!},
            datasets: [{
                label: 'Jumlah',
                data: {!! json_encode($statByRuangan->values()) !!},
                backgroundColor: ['#C70039', '#FFC300', '#900C3F'], // Ubah warna di sini
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { beginAtZero: true }
            }
        }
    });

    const pangkatChart = new Chart(document.getElementById('pangkatChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($statByPangkat->keys()) !!},
            datasets: [{
                data: {!! json_encode($statByPangkat->values()) !!},
                backgroundColor: [
                    '#581845', // Warna untuk pangkat 1
                    '#900C3F', // Warna untuk pangkat 2
                    '#C70039', // Warna untuk pangkat 3
                    '#FF5733', // Warna untuk pangkat 4
                    '#FFC300', // Warna untuk pangkat 5
                    '#FF6384', // Warna untuk pangkat 6
                    '#36A2EB', // Warna untuk pangkat 7
                    '#63ffde', // Warna untuk pangkat 8
                    '#4BC0C0', // Warna untuk pangkat 9
                    '#17a2b8'   // Warna untuk pangkat 10
                ],
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            animation: { animateRotate: true },
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

</script>

<style>
    /* Custom styles for a more professional look */
    .card {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .badge {
        font-size: 0.9rem;
    }

    h4 {
        font-size: 1.5rem;
    }

    @media (max-width: 768px) {
        h4 {
            font-size: 1.2rem;
        }

        .card {
            margin-bottom: 1rem;
        }
    }
</style>
@endsection