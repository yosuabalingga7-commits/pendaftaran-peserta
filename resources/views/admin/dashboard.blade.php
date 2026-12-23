<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Eksekutif - Pimpinan</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite('resources/css/app.css')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased h-screen flex overflow-hidden">

    @include('partials.sidebar')

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- Ornamen Latar -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>

        @include('partials.navbar')

        <main class="flex-1 overflow-y-auto p-6 md:p-8">
            
            <!-- Header & Filter Tahun -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Ringkasan Eksekutif</h1>
                    <p class="text-slate-500">Pantau performa pendaftaran dan demografi peserta secara *real-time*.</p>
                </div>
                
                <!-- Form Filter Tahun -->
                <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full md:w-auto">
                    <div class="relative">
                        <select name="tahun" onchange="this.form.submit()" class="w-full md:w-40 appearance-none bg-white border border-slate-300 text-slate-700 py-2.5 px-4 pr-10 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 font-semibold text-sm cursor-pointer shadow-sm">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>Tahun {{ $year }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                            <i class="bi bi-chevron-down text-xs"></i>
                        </div>
                    </div>
                </form>
            </div>

            <!-- KARTU KPI -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Pendaftar -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 relative overflow-hidden group hover-card">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Total Pendaftar</p>
                            <h3 class="text-3xl font-extrabold text-slate-900">{{ number_format($totalPendaftar) }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Diterima -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 relative overflow-hidden group hover-card">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Diterima</p>
                            <h3 class="text-3xl font-extrabold text-slate-900">{{ number_format($totalDiterima) }}</h3>
                            <p class="text-xs font-bold text-emerald-600 mt-1"><i class="bi bi-graph-up-arrow"></i> {{ $persentaseDiterima }}% dari total</p>
                        </div>
                    </div>
                </div>

                <!-- Pending -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 relative overflow-hidden group hover-card">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Pending</p>
                            <h3 class="text-3xl font-extrabold text-slate-900">{{ number_format($totalPending) }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Ditolak -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 relative overflow-hidden group hover-card">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-12 h-12 bg-red-100 text-red-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Ditolak</p>
                            <h3 class="text-3xl font-extrabold text-slate-900">{{ number_format($totalDitolak) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AREA GRAFIK -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Grafik Tren Pendaftaran -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 lg:col-span-2">
                    <h3 class="font-bold text-slate-800 mb-4 text-lg">Tren Pendaftaran Tahun {{ $tahun }}</h3>
                    <div class="h-72 w-full relative">
                        @if(array_sum($trenCounts) > 0)
                            <canvas id="trenChart"></canvas>
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400">
                                <i class="bi bi-bar-chart-line text-5xl mb-3 opacity-20"></i>
                                <p class="text-sm font-medium">Belum ada data pendaftaran di tahun ini.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Grafik Kabupaten -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <h3 class="font-bold text-slate-800 mb-4 text-lg">Top 5 Kabupaten Terbanyak</h3>
                    <div class="h-64 w-full relative">
                        @if($kabupatenCounts->sum() > 0)
                            <canvas id="kabupatenChart"></canvas>
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400">
                                <i class="bi bi-geo-alt text-5xl mb-3 opacity-20"></i>
                                <p class="text-sm font-medium">Belum ada data.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Grafik Pendidikan -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <h3 class="font-bold text-slate-800 mb-4 text-lg">Berdasarkan Pendidikan Terakhir</h3>
                    <div class="h-64 w-full relative">
                        @if($pendidikanCounts->sum() > 0)
                            <canvas id="pendidikanChart"></canvas>
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400">
                                <i class="bi bi-mortarboard text-5xl mb-3 opacity-20"></i>
                                <p class="text-sm font-medium">Belum ada data.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Grafik Gender -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 lg:col-span-2">
                    <h3 class="font-bold text-slate-800 mb-4 text-lg">Perbandingan Jenis Kelamin</h3>
                    <div class="h-64 w-full flex justify-center relative">
                        @if($genderCounts->sum() > 0)
                            <div class="w-full max-w-sm">
                                <canvas id="genderChart"></canvas>
                            </div>
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400">
                                <i class="bi bi-gender-ambiguous text-5xl mb-3 opacity-20"></i>
                                <p class="text-sm font-medium">Belum ada data.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Script Chart.js -->
    <script>
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#64748b';

        // 1. Chart Tren Pendaftaran (Line) - Hanya render jika ada canvas
        if (document.getElementById('trenChart')) {
            new Chart(document.getElementById('trenChart'), {
                type: 'line',
                data: {
                    labels: @json($trenLabels),
                    datasets: [{
                        label: 'Jumlah Pendaftar',
                        data: @json($trenCounts),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#2563eb',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // 2. Chart Kabupaten
        if (document.getElementById('kabupatenChart')) {
            new Chart(document.getElementById('kabupatenChart'), {
                type: 'bar',
                data: {
                    labels: @json($kabupatenLabels),
                    datasets: [{
                        label: 'Pendaftar',
                        data: @json($kabupatenCounts),
                        backgroundColor: '#0ea5e9',
                        borderRadius: 6
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        // 3. Chart Pendidikan
        if (document.getElementById('pendidikanChart')) {
            new Chart(document.getElementById('pendidikanChart'), {
                type: 'bar',
                data: {
                    labels: @json($pendidikanLabels),
                    datasets: [{
                        label: 'Pendaftar',
                        data: @json($pendidikanCounts),
                        backgroundColor: '#10b981',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // 4. Chart Jenis Kelamin
        if (document.getElementById('genderChart')) {
            new Chart(document.getElementById('genderChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($genderLabels),
                    datasets: [{
                        data: @json($genderCounts),
                        backgroundColor: ['#3b82f6', '#ec4899'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '70%'
                }
            });
        }
    </script>
</body>
</html>