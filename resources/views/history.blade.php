<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History & Analytics - Water Quality</title>
    
    <!-- Bootstrap Icons & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a1120 0%, #0f1a2f 100%);
            min-height: 100vh;
            color: #fff;
            overflow-x: hidden;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }

        /* SIDEBAR STYLES */
        .sidebar {
            background: rgba(10, 20, 35, 0.95);
            backdrop-filter: blur(20px);
            width: 300px;
            min-height: 100vh;
            border-right: 1px solid rgba(255,255,255,0.08);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            box-shadow: 10px 0 30px rgba(0,0,0,0.3);
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 20px;
        }

        .sidebar-logo h3 {
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            font-size: 24px;
            margin: 0;
        }

        .sidebar-logo p {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            margin: 4px 15px;
            border-radius: 12px;
            color: #94a3b8;
            transition: all 0.3s ease;
            text-decoration: none;
            font-weight: 500;
        }

        .nav-link-custom i {
            font-size: 20px;
            margin-right: 12px;
            width: 24px;
        }

        .nav-link-custom:hover {
            background: rgba(255,255,255,0.05);
            color: #fff;
            transform: translateX(5px);
        }

        .nav-link-custom.active {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            box-shadow: 0 10px 20px -10px #2563eb;
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 300px;
            padding: 20px;
            background: rgba(10, 20, 35, 0.4);
            min-height: 100vh;
            width: calc(100% - 300px);
        }

        /* GLASS CARD */
        .glass-card {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 24px;
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.1);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        /* STATS CARD */
        .stats-card {
            padding: 20px;
            text-align: center;
        }

        .stats-value {
            font-size: 28px;
            font-weight: 700;
            color: #fff;
        }

        .stats-label {
            color: #94a3b8;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* TABLE STYLES */
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table-custom th {
            color: #94a3b8;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .table-custom td {
            padding: 15px 12px;
            background: rgba(255,255,255,0.02);
            border-radius: 16px;
            color: #f1f5f9;
            font-size: 14px;
        }

        .table-custom tr:hover td {
            background: rgba(255,255,255,0.05);
        }

        /* STATUS BADGE */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-badge.good { background: rgba(34, 197, 94, 0.2); color: #4ade80; }
        .status-badge.warning { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
        .status-badge.danger { background: rgba(239, 68, 68, 0.2); color: #f87171; }

        /* FILTER SECTION */
        .filter-section {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-input {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 10px 15px;
            color: #fff;
            font-size: 14px;
            min-width: 120px;
        }

        .filter-input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .filter-input option {
            background: #1e293b;
        }

        .btn-filter {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-filter:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .btn-reset {
            background: rgba(255,255,255,0.1);
            color: #94a3b8;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
        }

        .btn-reset:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        .btn-export {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-export:hover {
            background: #10b981;
            color: white;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: none;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        /* CHART CONTAINER */
        .chart-container {
            position: relative;
            height: 350px;
            width: 100%;
            padding: 15px;
        }

        canvas {
            display: block;
            width: 100% !important;
            height: 100% !important;
        }

        /* TAB NAVIGATION */
        .nav-tabs-custom {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .nav-tabs-custom .nav-link {
            color: #94a3b8;
            border: none;
            padding: 12px 20px;
            font-weight: 500;
        }

        .nav-tabs-custom .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
        }

        .nav-tabs-custom .nav-link.active {
            color: #fff;
            background: none;
            border-bottom: 2px solid #3b82f6;
        }

        /* ALERT */
        .alert-success {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
            padding: 15px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 20px;
            justify-content: center;
        }

        .page-link {
            background: rgba(255,255,255,0.05);
            border: none;
            color: #94a3b8;
            margin: 0 5px;
            border-radius: 8px;
            padding: 8px 14px;
        }

        .page-link:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .page-item.active .page-link {
            background: #2563eb;
            color: white;
        }
        /* ========================================= */
/* FILTER SECTION - TAMBAHAN AGAR LEBIH RAPI */
/* ========================================= */

/* Atur jarak antar elemen */
.filter-section .d-flex {
    gap: 12px !important;
}

/* Tinggi seragam untuk semua input dan tombol */
.filter-section .filter-input,
.filter-section .btn-filter,
.filter-section .btn-reset {
    height: 45px;
    box-sizing: border-box;
}

/* Lebar minimal untuk input tanggal */
#dateInputContainer input[type="date"] {
    min-width: 150px;
}

/* Jarak antara "s/d" dengan input */
#dateInputContainer .d-flex {
    gap: 8px;
}

/* Perbaikan tampilan dropdown */
.filter-input {
    background: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    color: #fff !important;
    border-radius: 12px !important;
    padding: 0 16px !important;
    font-size: 14px !important;
    transition: all 0.3s !important;
}

.filter-input:focus {
    border-color: #3b82f6 !important;
    outline: none !important;
    background: rgba(255, 255, 255, 0.1) !important;
}

/* Perbaikan tombol Terapkan */
.btn-filter {
    background: #2563eb !important;
    color: white !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 0 24px !important;
    font-weight: 500 !important;
    transition: all 0.3s !important;
}

.btn-filter:hover {
    background: #1d4ed8 !important;
    transform: translateY(-2px);
}

/* Perbaikan tombol Reset */
.btn-reset {
    background: rgba(255, 255, 255, 0.1) !important;
    color: #94a3b8 !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 0 24px !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.3s !important;
}

.btn-reset:hover {
    background: rgba(255, 255, 255, 0.15) !important;
    color: #fff !important;
}

/* Perbaikan teks "s/d" */
.text-secondary {
    color: #94a3b8 !important;
    font-weight: 400;
}
/* Cara 2: Menggunakan text-align */
.filter-section {
    text-align: center !important;
}

#filterForm .d-flex {
    display: inline-flex !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    max-width: 100%;
}
/* PAGINATION CUSTOM - DIPAKSA PAKAI THEMA GELAP */
.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 25px;
    padding-left: 0;
    list-style: none;
}

.page-item {
    display: inline-block;
}

.page-link {
    background: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    color: #94a3b8 !important;
    border-radius: 12px !important;
    padding: 8px 16px !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
}

.page-link:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    border-color: rgba(255, 255, 255, 0.2) !important;
    color: #fff !important;
    transform: translateY(-2px);
}

.page-item.active .page-link {
    background: #2563eb !important;
    border-color: #2563eb !important;
    color: white !important;
}

.page-item.disabled .page-link {
    opacity: 0.5 !important;
    pointer-events: none !important;
}

/* Info hasil (Showing 1 to 15 of 16 results) */
.text-secondary.mt-2.small {
    color: #64748b !important;
    font-size: 13px !important;
    text-align: center !important;
    margin-top: 15px !important;
}
        /* RANGE BADGE */
        .range-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .range-badge.harian { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
        .range-badge.mingguan { background: rgba(139, 92, 246, 0.2); color: #a78bfa; }
        .range-badge.bulanan { background: rgba(236, 72, 153, 0.2); color: #f472b6; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-logo text-center">
            <h3>AQ<span style="color: #3b82f6;">.</span></h3>
            <p>Smart Monitoring</p>
        </div>
        
        <nav class="mt-4">
            <a href="{{ route('dashboard') }}" class="nav-link-custom">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('history') }}" class="nav-link-custom active">
                <i class="bi bi-clock-history"></i>
                <span>History</span>
            </a>
            
            <a href="/settings" class="nav-link-custom">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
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
    <div class="main-content">
        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
            <div>
                <h1 class="display-6 fw-bold" style="background: linear-gradient(135deg, #fff, #94a3b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    History & Analytics
                </h1>
                <p class="text-secondary">
                    <i class="bi bi-database me-1" style="color: #3b82f6;"></i>
                    Total {{ $stats['total_data'] }} records • 
                    <span class="range-badge {{ $filterType }}">{{ ucfirst($filterType) }}</span>
                </p>
            </div>
            
            <!-- EXPORT BUTTONS -->
            <div class="d-flex gap-2">
                <button class="btn-export" onclick="exportCSV()">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> CSV
                </button>
                <button class="btn-export" onclick="exportPDF()">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                </button>
            </div>
        </div>

        <!-- ALERT SUKSES -->
        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- STATS CARDS - Lebih lengkap -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="glass-card stats-card">
                    <div class="stats-value text-info">{{ number_format($stats['avg_temp'], 1) }}°C</div>
                    <div class="stats-label">Rata-rata Suhu</div>
                    <div class="small text-secondary mt-2">
                        Min: {{ number_format($stats['min_temp'] ?? 0, 1) }}°C • Max: {{ number_format($stats['max_temp'] ?? 0, 1) }}°C
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card stats-card">
                    <div class="stats-value text-success">{{ number_format($stats['avg_ph'], 1) }}</div>
                    <div class="stats-label">Rata-rata pH</div>
                    <div class="small text-secondary mt-2">
                        Min: {{ number_format($stats['min_ph'] ?? 0, 1) }} • Max: {{ number_format($stats['max_ph'] ?? 0, 1) }}
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card stats-card">
                    <div class="stats-value text-warning">{{ number_format($stats['avg_do'], 1) }} mg/L</div>
                    <div class="stats-label">Rata-rata DO</div>
                    <div class="small text-secondary mt-2">
                        Min: {{ number_format($stats['min_do'] ?? 0, 1) }} • Max: {{ number_format($stats['max_do'] ?? 0, 1) }}
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card stats-card">
                    <div class="stats-value text-primary">{{ number_format($stats['avg_salinity'], 1) }} ppt</div>
                    <div class="stats-label">Rata-rata Salinity</div>
                    <div class="small text-secondary mt-2">
                        Min: {{ number_format($stats['min_salinity'] ?? 0, 1) }} • Max: {{ number_format($stats['max_salinity'] ?? 0, 1) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- FILTER SECTION - Lebih rapi -->
      <!-- FILTER SECTION - MUNCUL SESUAI PILIHAN -->
<div class="glass-card p-4 mb-4">
    <form method="GET" action="{{ route('history') }}" class="filter-section" id="filterForm">
        <div class="d-flex gap-2 align-items-center flex-wrap w-100">
            <!-- Dropdown Filter Type -->
            <select name="filter_type" id="filterType" class="filter-input" style="width: 160px;">
                <option value="harian" {{ $filterType == 'harian' ? 'selected' : '' }}>📅 Harian</option>
                <option value="mingguan" {{ $filterType == 'mingguan' ? 'selected' : '' }}>📆 Mingguan</option>
                <option value="bulanan" {{ $filterType == 'bulanan' ? 'selected' : '' }}>🗓️ Bulanan</option>
                <option value="custom" {{ $filterType == 'custom' ? 'selected' : '' }}>⚙️ Custom</option>
            </select>
            
            <!-- TEMPAT UNTUK INPUT TANGGAL (AKAN DIISI JAVASCRIPT) -->
            <div id="dateInputContainer" class="d-flex align-items-center gap-2">
                <!-- Konten akan diubah oleh JavaScript -->
            </div>
            
            <!-- Dropdown Lokasi -->
            <select name="location" class="filter-input" style="width: 160px;">
                <option value="">Semua Lokasi</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc }}" {{ $location == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                @endforeach
            </select>
            
            <!-- Tombol Aksi -->
            <button type="submit" class="btn-filter">
                <i class="bi bi-filter me-1"></i> Terapkan
            </button>
            
            <a href="{{ route('history') }}" class="btn-reset">
                <i class="bi bi-x-circle me-1"></i> Reset
            </a>
        </div>
    </form>
</div>
        <!-- GRAFIK UTAMA - INTERAKTIF -->
        <!-- 4 GRAFIK LANGSUNG TAMPIL -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="glass-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-danger mb-0">
                    <i class="bi bi-thermometer-half me-2"></i>Tren Suhu
                </h6>
                <span class="badge bg-danger bg-opacity-10 text-danger">°C</span>
            </div>
            <div class="chart-container" style="height: 200px;">
                <canvas id="chartTemperature"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="glass-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-primary mb-0">
                    <i class="bi bi-droplet me-2"></i>Tren pH
                </h6>
                <span class="badge bg-primary bg-opacity-10 text-primary">pH</span>
            </div>
            <div class="chart-container" style="height: 200px;">
                <canvas id="chartPH"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="glass-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-success mb-0">
                    <i class="bi bi-wind me-2"></i>Tren DO
                </h6>
                <span class="badge bg-success bg-opacity-10 text-success">mg/L</span>
            </div>
            <div class="chart-container" style="height: 200px;">
                <canvas id="chartDO"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="glass-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-warning mb-0">
                    <i class="bi bi-water me-2"></i>Tren Salinity
                </h6>
                <span class="badge bg-warning bg-opacity-10 text-warning">ppt</span>
            </div>
            <div class="chart-container" style="height: 200px;">
                <canvas id="chartSalinity"></canvas>
            </div>
        </div>
    </div>
</div>

        <!-- TABEL DATA -->
        <div class="glass-card p-4 mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <i class="bi bi-table me-2" style="color: #3b82f6;"></i>
                    Detail Data
                </h5>
                <span class="text-secondary">Total {{ $tableData->total() }} data</span>
            </div>
            
            @if($tableData->count() > 0)
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Waktu</th>
                                <th>Lokasi</th>
                                <th>Suhu (°C)</th>
                                <th>pH</th>
                                <th>DO (mg/L)</th>
                                <th>Salinity (ppt)</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tableData as $index => $item)
                                @php
                                    if($item->temperature >= 25 && $item->temperature <= 32
                                        && $item->ph >= 6.5 && $item->ph <= 8.5
                                        && $item->do >= 5) {
                                        $statusClass = 'good';
                                        $statusText = 'Good';
                                    } elseif($item->temperature >= 24 && $item->temperature <= 33
                                            && $item->ph >= 6 && $item->ph <= 9
                                            && $item->do >= 4) {
                                        $statusClass = 'warning';
                                        $statusText = 'Warning';
                                    } else {
                                        $statusClass = 'danger';
                                        $statusText = 'Danger';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $tableData->firstItem() + $index }}</td>
                                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $item->location }}</td>
                                    <td class="{{ $item->temperature > 32 || $item->temperature < 25 ? 'text-warning' : 'text-success' }}">
                                        {{ number_format($item->temperature, 1) }}
                                    </td>
                                    <td class="{{ $item->ph < 6.5 || $item->ph > 8.5 ? 'text-warning' : 'text-success' }}">
                                        {{ number_format($item->ph, 1) }}
                                    </td>
                                    <td class="{{ $item->do < 5 ? 'text-danger' : 'text-success' }}">
                                        {{ number_format($item->do, 1) }}
                                    </td>
                                    <td class="text-info">{{ number_format($item->salinity, 1) }}</td>
                                    <td>
                                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('history.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- PAGINATION -->
               <div class="mt-4">
    {{ $tableData->links('vendor.pagination.bootstrap-5') }}
</div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-database-x" style="font-size: 48px; color: #64748b;"></i>
                    <h5 class="mt-3 text-secondary">Tidak ada data</h5>
                    <p class="text-secondary">Belum ada data yang tersimpan di database</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
AOS.init({
    duration: 800,
    once: true,
    offset: 10
});

document.addEventListener('DOMContentLoaded', function () {
    // ==========================================
    // DATA DARI CONTROLLER
    // ==========================================
    const labels = @json($labels);
    const temperatures = @json($temperatures);
    const phs = @json($phs);
    const dos = @json($dos);
    const salinities = @json($salinities);
    
    // ⚠️ PASTIKAN $chartData ADA DI CONTROLLER!
    const rawData = @json($chartData ?? []);
    
    console.log("Data grafik:", {labels, temperatures, phs, dos, salinities});
    console.log("Raw data:", rawData);
    
    // ==========================================
    // FILTER LOGIC - MUNCUL SESUAI PILIHAN
    // ==========================================
    const filterType = document.getElementById('filterType');
    const dateContainer = document.getElementById('dateInputContainer');
    
    const selectedSingleDate = "{{ $singleDate ?? '' }}";
    const selectedStartDate = "{{ $startDate ?? '' }}";
    const selectedEndDate = "{{ $endDate ?? '' }}";
    
    function updateDateInputs() {
        const selected = filterType.value;
        let html = '';
        
        if (selected === 'harian') {
            html = `
                <input type="date" name="single_date" class="filter-input" value="${selectedSingleDate}" placeholder="Pilih Tanggal" style="width: 180px;">
            `;
        } else {
            html = `
                <input type="date" name="start_date" class="filter-input" value="${selectedStartDate}" placeholder="Dari" style="width: 150px;">
                <span class="text-secondary">s/d</span>
                <input type="date" name="end_date" class="filter-input" value="${selectedEndDate}" placeholder="Sampai" style="width: 150px;">
            `;
        }
        
        dateContainer.innerHTML = html;
    }
    
    updateDateInputs();
    filterType.addEventListener('change', updateDateInputs);
    
    // ==========================================
    // FUNGSI UNTUK FORMAT LABEL SUMBU X
    // ==========================================
    function getXAxisLabels() {
        const filterTypeValue = "{{ $filterType ?? 'harian' }}";
        
        return labels.map((label, index) => {
            if (rawData && rawData[index] && rawData[index].created_at) {
                const originalDate = new Date(rawData[index].created_at);
                
                if (filterTypeValue === 'harian') {
                    // Harian: tampilkan jam saja
                    return originalDate.toLocaleTimeString('id-ID', { 
                        hour: '2-digit', 
                        minute: '2-digit',
                        hour12: false 
                    });
                } else {
                    // Mingguan/Bulanan: tampilkan tanggal saja
                    return originalDate.toLocaleDateString('id-ID', { 
                        day: '2-digit', 
                        month: '2-digit'
                    });
                }
            }
            return label; // fallback
        });
    }
    
    // ==========================================
    // FUNGSI UNTUK TOOLTIP (TAMPIL LENGKAP)
    // ==========================================
    const tooltipTitleCallback = function(context) {
        if (context.length > 0) {
            const index = context[0].dataIndex;
            if (rawData && rawData[index] && rawData[index].created_at) {
                const originalDate = new Date(rawData[index].created_at);
                return originalDate.toLocaleDateString('id-ID', { 
                    day: '2-digit', 
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false 
                }).replace(',', '');
            }
        }
        return '';
    };
    
    // ==========================================
    // CHART OPTIONS
    // ==========================================
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15, 25, 35, 0.9)',
                titleColor: '#f1f5f9',
                bodyColor: '#cbd5e1',
                titleFont: { size: 12, weight: 'bold' },
                bodyFont: { size: 11 },
                callbacks: {
                    title: tooltipTitleCallback
                }
            }
        },
        scales: {
            x: { 
                grid: { display: false },
                ticks: { 
                    color: '#64748b', 
                    maxRotation: 0,
                    maxTicksLimit: 6,
                    font: { size: 10 },
                    callback: function(value, index) {
                        const xAxisLabels = getXAxisLabels();
                        return xAxisLabels[index] || '';
                    }
                }
            },
            y: { 
                grid: { color: 'rgba(255,255,255,0.05)' },
                ticks: { 
                    color: '#64748b',
                    maxTicksLimit: 5,
                    font: { size: 10 },
                    callback: function(value) {
                        return value.toFixed(1);
                    }
                }
            }
        }
    };
    
    // ==========================================
    // FUNGSI BUAT CHART
    // ==========================================
    function createChart(canvasId, label, data, color, bgColor) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) {
            console.error("Canvas '" + canvasId + "' tidak ditemukan!");
            return;
        }
        
        const ctx = canvas.getContext('2d');
        
        // Hapus chart lama
        const existingChart = Chart.getChart(canvas);
        if (existingChart) {
            existingChart.destroy();
        }
        
        // Dapatkan label sumbu X yang sudah diformat
        const xAxisLabels = getXAxisLabels();
        
        // Buat chart baru
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels: xAxisLabels,
                datasets: [{
                    label: label,
                    data: data,
                    borderColor: color,
                    backgroundColor: bgColor || color + '20',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: color,
                    pointBorderColor: '#fff',
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: chartOptions
        });
    }
    
    // ==========================================
    // BUAT 4 CHART SEKALIGUS
    // ==========================================
    setTimeout(() => {
        try {
            createChart('chartTemperature', 'Suhu (°C)', temperatures, '#ef4444', 'rgba(239, 68, 68, 0.1)');
            createChart('chartPH', 'pH', phs, '#3b82f6', 'rgba(59, 130, 246, 0.1)');
            createChart('chartDO', 'DO (mg/L)', dos, '#22c55e', 'rgba(34, 197, 94, 0.1)');
            createChart('chartSalinity', 'Salinity (ppt)', salinities, '#facc15', 'rgba(250, 204, 21, 0.1)');
            console.log("✅ 4 grafik berhasil dibuat!");
        } catch (e) {
            console.error("Error bikin chart:", e);
        }
    }, 100);
});

// Fungsi export (placeholder)
function exportCSV() {
    alert('Fitur export CSV akan segera tersedia!');
}

function exportPDF() {
    alert('Fitur export PDF akan segera tersedia!');
}
</script>
</body>
</html>