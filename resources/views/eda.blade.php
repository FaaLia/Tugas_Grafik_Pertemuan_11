<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Praktikum Data - Mudah Dipahami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .metric-card { transition: all 0.3s ease; border: none; }
        .metric-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="bg-light py-4">
    <div class="container">
        
        <div class="text-center mb-4">
            <h1 class="fw-black text-dark">Menemukan Pola Kelulusan</h1>
            <p class="text-muted">Menganalisis Titik Distribusi Frekuensi Berdasarkan Rumus Sturges</p>
        </div>

        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 text-secondary">Kesimpulan Data:</h5>
                @if(array_sum($freqTepatWaktu) > array_sum($freqBelakangan))
                    <div class="alert alert-success border-0 p-3 mb-0">
                        <strong>Kabar Baik!</strong> Pola data menunjukkan mahasiswa cenderung lebih banyak <strong>Lulus Bersama / Duluan (Tepat Waktu)</strong> dibandingkan lulus belakangan.
                    </div>
                @else
                    <div class="alert alert-warning border-0 p-3 mb-0">
                        <strong>Perhatian!</strong> Pola sebaran titik menunjukkan tren mahasiswa lebih banyak <strong>Lulus Belakangan (Tidak Tepat Waktu)</strong>.
                    </div>
                @endif
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card metric-card h-100 shadow-sm text-center bg-primary text-white">
                    <div class="card-body p-4">
                        <h6 class="text-uppercase fw-bold mb-2 text-white-50">Total Data (n)</h6>
                        <h1 class="display-4 fw-bold">{{ $n }}</h1>
                        <p class="small mb-0">Mahasiswa terdata</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card metric-card h-100 shadow-sm text-center bg-warning text-dark">
                    <div class="card-body p-4">
                        <h6 class="text-uppercase fw-bold mb-2 text-black-50">Jangkauan (R)</h6>
                        <h1 class="display-4 fw-bold">{{ $R }}</h1>
                        <p class="small mb-0">Xmax - Xmin</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card metric-card h-100 shadow-sm text-center bg-success text-white">
                    <div class="card-body p-4">
                        <h6 class="text-uppercase fw-bold mb-2 text-white-50">Banyak Kelas (K)</h6>
                        <h1 class="display-4 fw-bold">{{ $K }}</h1>
                        <p class="small mb-0">1 + 3.3 log(n)</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card metric-card h-100 shadow-sm text-center bg-danger text-white">
                    <div class="card-body p-4">
                        <h6 class="text-uppercase fw-bold mb-2 text-white-50">Panjang Kelas (P)</h6>
                        <h1 class="display-4 fw-bold">{{ $P }}</h1>
                        <p class="small mb-0">Interval per kelas</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-5">
                <div class="card shadow-sm border-0 h-100 bg-white">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-secondary mb-3">Tabel Distribusi Frekuensi</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Interval SKS</th>
                                        <th>F (Tepat Waktu)</th>
                                        <th>F (Belakangan)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $index => $cat)
                                    <tr>
                                        <td class="fw-bold text-muted">{{ $cat }}</td>
                                        <td class="text-success fw-bold">{{ $freqTepatWaktu[$index] }}</td>
                                        <td class="text-danger fw-bold">{{ $freqBelakangan[$index] }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card shadow-sm border-0 h-100 bg-white">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-secondary mb-3">Grafik Poligon: Mencari Pola Titik Kelulusan</h5>
                        <div style="position: relative; height: 320px;">
                            <canvas id="poligonChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        const ctx = document.getElementById('poligonChart').getContext('2d');
        new Chart(ctx, {
            type: 'line', // Tetap menggunakan tipe line/garis untuk menghubungkan pola titik tengah frekuensi
            data: {
                labels: {!! json_encode($categories) !!},
                datasets: [
                    {
                        label: 'Lulus Bersama / Duluan (Tepat Waktu)',
                        data: {!! json_encode($freqTepatWaktu) !!},
                        borderColor: '#22c55e', // Warna hijau elegan bawaan asli
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        fill: true,
                        tension: 0.2,
                        pointRadius: 6, // Menonjolkan pola titik koordinatnya
                        pointBackgroundColor: '#22c55e'
                    },
                    {
                        label: 'Lulus Belakangan',
                        data: {!! json_encode($freqBelakangan) !!},
                        borderColor: '#ef4444', // Warna merah outlier bawaan asli
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        fill: true,
                        tension: 0.2,
                        pointRadius: 6,
                        pointBackgroundColor: '#ef4444'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { title: { display: true, text: 'Interval Nilai SKS Kelulusan Mahasiswa' } },
                    y: { beginAtZero: true, title: { display: true, text: 'Frekuensi (Jumlah Orang)' } }
                }
            }
        });
    </script>
</body>
</html>