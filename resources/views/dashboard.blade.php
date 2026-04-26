<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shrimp Pond Water Quality</title>
    <meta http-equiv="refresh" content="30">
    
    <!-- Bootstrap Icons & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* SEMUA STYLE SAMA TIDAK BERUBAH */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #0a1120 0%, #0f1a2f 100%); min-height: 100vh; color: #fff; overflow-x: hidden; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }
        .sidebar { background: rgba(10, 20, 35, 0.95); backdrop-filter: blur(20px); width: 300px; min-height: 100vh; border-right: 1px solid rgba(255,255,255,0.08); position: relative; z-index: 10; box-shadow: 10px 0 30px rgba(0,0,0,0.3); }
        .sidebar-logo { padding: 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 20px; }
        .sidebar-logo h3 { background: linear-gradient(135deg, #60a5fa, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 700; font-size: 24px; margin: 0; }
        .sidebar-logo p { color: #64748b; font-size: 12px; margin-top: 5px; }
        .nav-link-custom { display: flex; align-items: center; padding: 12px 20px; margin: 4px 15px; border-radius: 12px; color: #94a3b8; transition: all 0.3s ease; text-decoration: none; font-weight: 500; }
        .nav-link-custom i { font-size: 20px; margin-right: 12px; width: 24px; }
        .nav-link-custom:hover { background: rgba(255,255,255,0.05); color: #fff; transform: translateX(5px); }
        .nav-link-custom.active { background: linear-gradient(135deg, #2563eb, #3b82f6); color: white; box-shadow: 0 10px 20px -10px #2563eb; }
        .glass-card { background: rgba(255,255,255,0.03); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; transition: all 0.3s ease; }
        .glass-card:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); transform: translateY(-2px); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        .metric-card { padding: 24px; position: relative; overflow: hidden; }
        .metric-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #3b82f6, #8b5cf6); }
        .metric-icon { width: 48px; height: 48px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 16px; }
        .metric-icon.temp { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .metric-icon.ph { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
        .metric-icon.do { background: rgba(34, 197, 94, 0.2); color: #22c55e; }
        .metric-icon.sal { background: rgba(250, 204, 21, 0.2); color: #facc15; }
        .metric-value { font-size: 36px; font-weight: 700; line-height: 1.2; margin-bottom: 4px; }
        .metric-label { color: #94a3b8; font-size: 14px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .metric-trend { font-size: 13px; margin-top: 10px; color: #64748b; }
        .status-badge { padding: 12px 32px; border-radius: 50px; font-weight: 600; font-size: 18px; letter-spacing: 0.5px; display: inline-block; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); }
        .status-badge.success { background: rgba(34, 197, 94, 0.2); border-color: rgba(34, 197, 94, 0.3); color: #4ade80; }
        .status-badge.warning { background: rgba(245, 158, 11, 0.2); border-color: rgba(245, 158, 11, 0.3); color: #fbbf24; }
        .status-badge.danger { background: rgba(239, 68, 68, 0.2); border-color: rgba(239, 68, 68, 0.3); color: #f87171; }
        .progress { height: 8px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden; margin: 10px 0; }
        .progress-bar { background: linear-gradient(90deg, #3b82f6, #8b5cf6); border-radius: 10px; }
        .chart-container { padding: 20px; height: 180px; position: relative; width: 100%; }
        .pulse { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); } 100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); } }
        /* .mini-stats dihapus karena tidak digunakan lagi */
        .skeleton { background: linear-gradient(90deg, rgba(255,255,255,0.03) 25%, rgba(255,255,255,0.06) 50%, rgba(255,255,255,0.03) 75%); background-size: 200% 100%; animation: loading 1.5s infinite; }
        @keyframes loading { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        @media (max-width: 768px) { .sidebar { width: 80px; } .sidebar-logo h3, .sidebar-logo p, .nav-link-custom span { display: none; } .nav-link-custom i { margin-right: 0; } }
        .badge { padding: 6px 12px; font-weight: 500; border-radius: 20px; }
        .list-unstyled li { transition: transform 0.2s; }
        .list-unstyled li:hover { transform: translateX(5px); }
        .glass-card { position: relative; overflow: hidden; }
        .glass-card::after { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%); opacity: 0; transition: opacity 0.5s; pointer-events: none; }
        .glass-card:hover::after { opacity: 1; }
        .chart-container { position: relative; height: 250px; width: 100%; padding: 10px; min-height: 250px; }
        canvas { display: block; width: 100% !important; height: 100% !important; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR (SAMA) -->
    <div class="sidebar">
        <div class="sidebar-logo text-center">
            <h3>AQ<span style="color: #3b82f6;">.</span></h3>
            <p>Smart Monitoring</p>
        </div>
        <nav class="mt-4">
            <a href="{{ route('dashboard') }}" class="nav-link-custom active">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('history') }}" class="nav-link-custom">
                <i class="bi bi-clock-history"></i>
                <span>History</span>
            </a>
            <a href="/settings" class="nav-link-custom">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </nav>
        <div class="mt-auto p-4" style="position: absolute; bottom: 0; width: 100%;">
            <div class="glass-card p-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-success" style="width: 8px; height: 8px;"></div>
                    <span class="ms-2" style="color: #94a3b8; font-size: 12px;">System Online</span>
                </div>
                <div style="color: #64748b; font-size: 11px; margin-top: 5px;">
                    Last sync: {{ now()->format('H:i:s') }}
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content" style="padding: 20px; background: rgba(10, 20, 35, 0.4); flex:1; min-height: 100vh;">
    @php
        $latest = $data->first();
    @endphp

    @if($latest)
        <!-- Mapping kategori dari database ke tampilan -->
        @php
            $categoryFromDb = $latest->category ?? null;

            if (empty($categoryFromDb)) {
                if($latest->temperature >= 25 && $latest->temperature <= 32
                    && $latest->ph >= 6.5 && $latest->ph <= 8.5
                    && $latest->do >= 5) {
                    $categoryFromDb = 'Very Good';
                } elseif($latest->temperature >= 24 && $latest->temperature <= 33
                        && $latest->ph >= 6 && $latest->ph <= 9
                        && $latest->do >= 4) {
                    $categoryFromDb = 'Good';
                } else {
                    $categoryFromDb = 'Warning';
                }
            }

            $statusMapping = [
                'Good' => ['text' => 'Good', 'color' => 'success', 'icon' => 'bi-check-circle-fill', 'score' => 98],
                'Medium'      => ['text' => 'Medium',      'color' => 'warning', 'icon' => 'bi-exclamation-circle-fill', 'score' => 75],
                'Bad'   => ['text' => 'Bad',   'color' => 'danger',  'icon' => 'bi-exclamation-triangle-fill', 'score' => 45],
                'Very_Bad'      => ['text' => 'Very_Bad',      'color' => 'danger',  'icon' => 'bi-x-circle-fill', 'score' => 30],
            ];

            $mapped = $statusMapping[$categoryFromDb] ?? [
                'text' => 'Unknown', 'color' => 'secondary', 'icon' => 'bi-question-circle-fill', 'score' => 0
            ];

            $status = $mapped['text'];
            $color = $mapped['color'];
            $icon = $mapped['icon'];
        @endphp

        <!-- HEADER SECTION -->
        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
            <div>
                <h1 class="display-6 fw-bold" style="background: linear-gradient(135deg, #fff, #94a3b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Water Quality Dashboard
                </h1>
                <p class="text-secondary">
                    <i class="bi bi-geo-alt-fill me-1" style="color: #3b82f6;"></i>
                    {{ $latest->location }} • Surabaya
                </p>
            </div>
            <div class="text-end">
                <div class="glass-card p-3">
                    <small class="text-secondary">Last Update</small>
                    <h5 class="mb-0">{{ $latest->created_at->format('d M Y H:i:s') }}</h5>
                    <small class="text-success">
                        <i class="bi bi-arrow-repeat me-1"></i>Auto refresh 30s
                    </small>
                </div>
            </div>
        </div>

        <!-- METRICS GRID -->
        <div class="row g-4 mb-4">
            <!-- Temperature Card -->
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="glass-card metric-card">
                    <div class="metric-icon temp"><i class="bi bi-thermometer-half"></i></div>
                    <div class="metric-value {{ $latest->temperature > 32 ? 'text-danger' : ($latest->temperature < 25 ? 'text-warning' : 'text-success') }}">
                        {{ number_format($latest->temperature, 1) }}°C
                    </div>
                    <div class="metric-label">Suhu</div>
                    <div class="progress"><div class="progress-bar" style="width: {{ ($latest->temperature / 40) * 100 }}%"></div></div>
                    <div class="metric-trend"><i class="bi bi-arrow-up-short text-success"></i> Optimal: 25-32°C</div>
                </div>
            </div>
            <!-- pH Card -->
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="glass-card metric-card">
                    <div class="metric-icon ph"><i class="bi bi-droplet"></i></div>
                    <div class="metric-value {{ $latest->ph < 6.5 ? 'text-danger' : ($latest->ph > 8.5 ? 'text-danger' : 'text-success') }}">
                        {{ number_format($latest->ph, 2) }}
                    </div>
                    <div class="metric-label">pH</div>
                    <div class="progress"><div class="progress-bar" style="width: {{ ($latest->ph / 14) * 100 }}%"></div></div>
                    <div class="metric-trend"><i class="bi bi-arrow-up-short text-warning"></i> Optimal: 6.5 - 8.5</div>
                </div>
            </div>
            <!-- DO Card -->
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="glass-card metric-card">
                    <div class="metric-icon do"><i class="bi bi-wind"></i></div>
                    <div class="metric-value {{ $latest->do < 5 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($latest->do, 1) }} mg/L
                    </div>
                    <div class="metric-label">Dissolved Oxygen</div>
                    <div class="progress"><div class="progress-bar" style="width: {{ ($latest->do / 10) * 100 }}%"></div></div>
                    <div class="metric-trend"><i class="bi bi-arrow-down-short text-info"></i> Min: 5 mg/L</div>
                </div>
            </div>
            <!-- Salinity Card -->
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                <div class="glass-card metric-card">
                    <div class="metric-icon sal"><i class="bi bi-water"></i></div>
                    <div class="metric-value text-success">{{ number_format($latest->salinity, 1) }} ppt</div>
                    <div class="metric-label">Salinitas</div>
                    <div class="progress"><div class="progress-bar" style="width: {{ ($latest->salinity / 35) * 100 }}%"></div></div>
                    <div class="metric-trend"><i class="bi bi-arrow-up-short text-info"></i> Optimal: 28 - 32 ppt</div>
                </div>
            </div>
        </div>

        <!-- STATUS & RECOMMENDATION (tanpa Overall & Trend) -->
        <div class="row g-4 mb-4 d-flex align-items-stretch">
            <div class="col-md-4" data-aos="fade-right">
                <div class="glass-card p-4 text-center h-100">
                    <h5 class="text-secondary mb-3">Water Quality Status</h5>
                    <div class="status-badge status-{{ $color }} mb-3">
                        <i class="bi {{ $icon }} me-2"></i>
                        {{ $status }}
                    </div>
                    <!-- Bagian Overall dan Trend TELAH DIHAPUS -->
                </div>
            </div>

            <div class="col-md-8" data-aos="fade-left">
                <div class="glass-card p-4 h-100">
                    <h5 class="mb-3">
                        <i class="bi bi-chat-text me-2" style="color: #3b82f6;"></i>
                        Smart Recommendations
                    </h5>
                    <div class="row">
                        @if($status === 'Very Good')
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Water conditions are optimal</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Maintain current aeration</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Continue regular monitoring</li>
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Document water parameters</li>
                                </ul>
                            </div>
                        @elseif($status === 'Good')
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-exclamation-circle-fill text-warning me-2"></i> Check aerator efficiency</li>
                                    <li class="mb-2"><i class="bi bi-exclamation-circle-fill text-warning me-2"></i> Monitor pH stability</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-exclamation-circle-fill text-warning me-2"></i> Prepare water treatment</li>
                                    <li class="mb-2"><i class="bi bi-exclamation-circle-fill text-warning me-2"></i> Increase monitoring frequency</li>
                                </ul>
                            </div>
                        @else
                            <!-- Untuk status Bad, Very_Bad, dll. Tampilkan rekomendasi dengan warna merah (danger) -->
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-x-circle-fill text-danger me-2"></i> Immediate action required</li>
                                    <li class="mb-2"><i class="bi bi-x-circle-fill text-danger me-2"></i> Check all aerators</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-x-circle-fill text-danger me-2"></i> Consider water exchange</li>
                                    <li class="mb-2"><i class="bi bi-x-circle-fill text-danger me-2"></i> Contact technician</li>
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS SECTION -->
        <h5 class="mb-3" data-aos="fade-right">
            <i class="bi bi-graph-up-arrow me-2" style="color: #3b82f6;"></i>
            Real-time Analytics (Last 10 Readings)
        </h5>
        <div class="row g-4">
            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="glass-card">
                    <div class="p-3 border-bottom border-secondary border-opacity-10"><span class="badge bg-danger bg-opacity-10 text-danger">Temperature Trend</span></div>
                    <div class="chart-container"><canvas id="chartTemperature"></canvas></div>
                </div>
            </div>
            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="glass-card">
                    <div class="p-3 border-bottom border-secondary border-opacity-10"><span class="badge bg-primary bg-opacity-10 text-primary">pH Trend</span></div>
                    <div class="chart-container"><canvas id="chartPH"></canvas></div>
                </div>
            </div>
            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="glass-card">
                    <div class="p-3 border-bottom border-secondary border-opacity-10"><span class="badge bg-success bg-opacity-10 text-success">Dissolved Oxygen Trend</span></div>
                    <div class="chart-container"><canvas id="chartDO"></canvas></div>
                </div>
            </div>
            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="glass-card">
                    <div class="p-3 border-bottom border-secondary border-opacity-10"><span class="badge bg-warning bg-opacity-10 text-warning">Salinity Trend</span></div>
                    <div class="chart-container"><canvas id="chartSalinity"></canvas></div>
                </div>
            </div>
        </div>

    @else
        <!-- Loading State -->
        <div class="text-center py-5" data-aos="fade-up">
            <div class="spinner-border text-primary mb-3" role="status"><span class="visually-hidden">Loading...</span></div>
            <h5 class="text-secondary">Loading monitoring data...</h5>
            <p class="text-secondary">Please wait while we fetch the latest readings</p>
        </div>
    @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
// Initialize AOS
AOS.init({ duration: 800, once: true, offset: 10 });

document.addEventListener('DOMContentLoaded', function () {
    @if(isset($data) && $data->count() > 0)
        const allData = {!! json_encode($data->take(10)->values()) !!};
        const rawData = allData.reverse();
        const labels = rawData.map(item => {
            if (item.created_at) {
                const date = new Date(item.created_at);
                return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
            }
            return 'Unknown';
        });
        const temperatures = rawData.map(item => parseFloat(item.temperature) || 0);
        const phs = rawData.map(item => parseFloat(item.ph) || 0);
        const dos = rawData.map(item => parseFloat(item.do) || 0);
        const salinities = rawData.map(item => parseFloat(item.salinity) || 0);

        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { backgroundColor: 'rgba(15, 25, 35, 0.9)', titleColor: '#f1f5f9', bodyColor: '#cbd5e1' } },
            scales: { x: { grid: { display: false }, ticks: { color: '#64748b' } }, y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' } } }
        };

        function createChart(canvasId, label, data, color, bgColor) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const existing = Chart.getChart(canvas);
            if (existing) existing.destroy();
            return new Chart(ctx, {
                type: 'line',
                data: { labels: labels, datasets: [{ label: label, data: data, borderColor: color, backgroundColor: bgColor || color + '20', borderWidth: 2, fill: true, tension: 0.3, pointBackgroundColor: color, pointBorderColor: '#fff', pointRadius: 3 }] },
                options: chartOptions
            });
        }

        setTimeout(() => {
            createChart('chartTemperature', 'Temperature (°C)', temperatures, '#ef4444', 'rgba(239, 68, 68, 0.1)');
            createChart('chartPH', 'pH Level', phs, '#3b82f6', 'rgba(59, 130, 246, 0.1)');
            createChart('chartDO', 'DO (mg/L)', dos, '#22c55e', 'rgba(34, 197, 94, 0.1)');
            createChart('chartSalinity', 'Salinity (ppt)', salinities, '#facc15', 'rgba(250, 204, 21, 0.1)');
        }, 100);
    @else
        const chartIds = ['chartTemperature', 'chartPH', 'chartDO', 'chartSalinity'];
        chartIds.forEach(id => {
            const canvas = document.getElementById(id);
            if (canvas) {
                const ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.font = '14px Inter';
                ctx.fillStyle = '#64748b';
                ctx.textAlign = 'center';
                ctx.fillText('Belum ada data', canvas.width/2, canvas.height/2);
            }
        });
    @endif
});

// Auto refresh indicator
let seconds = 30;
setInterval(() => {
    seconds--;
    if (seconds < 0) seconds = 30;
    const indicator = document.querySelector('.text-success small');
    if (indicator) indicator.innerHTML = `<i class="bi bi-arrow-repeat me-1"></i>Auto refresh ${seconds}s`;
}, 1000);
</script>

</body>
</html>