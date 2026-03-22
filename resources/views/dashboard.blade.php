<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />

    <style>
        .card-stats { transition: transform 0.3s; border: none !important; }
        .card-stats:hover { transform: translateY(-5px); }
        .bg-gradient-primary { background: linear-gradient(45deg, #4e73df, #224abe); }
        .bg-gradient-success { background: linear-gradient(45deg, #1cc88a, #13855c); }
        .bg-gradient-warning { background: linear-gradient(45deg, #f6c23e, #dda20a); }
        .bg-gradient-danger { background: linear-gradient(45deg, #e74a3b, #be2617); }

        /* Custom FullCalendar Style agar sinkron dengan Dashboard */
        .fc-toolbar-title { font-size: 1.1rem !important; font-weight: 700; color: #334155; }
        .fc-button-primary { background-color: #4e73df !important; border: none !important; }
        .fc-daygrid-event { border-radius: 4px !important; padding: 2px 4px !important; font-size: 0.75rem; }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card card-stats shadow-sm rounded-4 p-3 bg-gradient-primary text-white">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-white bg-opacity-25 p-3 rounded-3">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 small text-uppercase fw-bold">Total Koleksi</h6>
                                <h3 class="fw-bold mb-0">{{ $totalBooks }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stats shadow-sm rounded-4 p-3 bg-gradient-success text-white">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-white bg-opacity-25 p-3 rounded-3">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 small text-uppercase fw-bold">Anggota Aktif</h6>
                                <h3 class="fw-bold mb-0">{{ $totalMembers }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stats shadow-sm rounded-4 p-3 bg-gradient-warning text-white">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-white bg-opacity-25 p-3 rounded-3">
                                <i class="fas fa-exchange-alt fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 small text-uppercase fw-bold">Buku Dipinjam</h6>
                                <h3 class="fw-bold mb-0">{{ $activeLoansCount }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stats shadow-sm rounded-4 p-3 bg-gradient-danger text-white">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-white bg-opacity-25 p-3 rounded-3">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 small text-uppercase fw-bold">Stok Habis</h6>
                                <h3 class="fw-bold mb-0">{{ $outOfStock }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-chart-line me-2 text-primary"></i>Tren Peminjaman {{ date('Y') }}</h5>
                        <canvas id="loanChart" height="250"></canvas>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-star me-2 text-warning"></i>Buku Terpopuler</h5>
                        <div class="list-group list-group-flush">
                            @forelse($popularBooks as $book)
                                <div class="list-group-item px-0 py-3 border-0 border-bottom">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="me-2">
                                            <div class="fw-bold text-dark small mb-1">{{ $book->title }}</div>
                                            <span class="badge bg-light text-muted small border">Dipinjam: {{ $book->loans_count }}x</span>
                                        </div>
                                        <i class="fas fa-chevron-right text-light"></i>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small">Belum ada data populer.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-5">
                <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-calendar-alt me-2 text-info"></i>Jadwal Pengembalian Buku</h5>
                <div id='calendar'></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <div class="mb-3">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold">Library System v2.0</span>
                </div>
                <h2 class="fw-bold text-dark display-6">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="text-muted fs-5">Sistem Informasi Perpustakaan Politeknik Negeri Padang PSDKU Pelalawan.</p>
                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="{{ route('loans.create') }}" class="btn btn-primary px-5 py-2 rounded-pill fw-bold shadow-sm">Mulai Transaksi</a>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-dark px-5 py-2 rounded-pill fw-bold">Cek Koleksi</a>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // LOGIK CHART (LAMA)
            const ctx = document.getElementById('loanChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: @json($chartData),
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4e73df',
                        pointBorderColor: '#fff',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { drawBorder: false } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // LOGIK KALENDER (BARU)
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 600,
                events: [
                    @foreach($activeLoans as $loan)
                    {
                        title: '{{ $loan->member->name }} - {{ $loan->book->title }}',
                        start: '{{ $loan->loan_date }}',
                        end: '{{ $loan->return_date }}',
                        color: '{{ $loan->status == "dipinjam" ? "#4e73df" : "#1cc88a" }}'
                    },
                    @endforeach
                ]
            });
            calendar.render();
        });
    </script>
</x-app-layout>
