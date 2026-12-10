@extends('layout.admin')

@section('content')
    <!-- START: Dashboard Header Banner -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">An easy way to manage sales with care and precision.</p>
      </div>
      <button class="btn-date-picker" type="button" id="date-picker-trigger">
        <i class="bi bi-calendar4-event"></i>
        <span id="selected-date-range">January 12, 2026 - January 23, 2026</span>
        <i class="bi bi-chevron-down ms-1"></i>
      </button>
    </div>
    <!-- END: Dashboard Header Banner -->

    <!-- START: Main Layout Grid (2 Columns: Dashboard + Performance Pane) -->
    <div class="row g-4">

      <!-- TOP AREA: Quick Info Stat Cards Row (Full Width) -->
      <div class="col-12">
        <div class="row g-4">
          <!-- Stat Card 1: Green Alert Banner -->
          <div class="col-md-4">
            <div class="card alert-green-card">
              <div class="position-relative z-index-2">
                <span class="alert-green-badge">Update</span>
                <div class="alert-green-date">Feb 14th 2026</div>
                <div class="alert-green-text">Sales revenue increased 40% in 1 week</div>
              </div>
              <a href="/admin/produk" class="alert-green-link z-index-2" id="alert-link-statistics">
                <span>See Statistics</span>
                <i class="bi bi-arrow-right"></i>
              </a>

              <!-- Inline SVG geometric decoration (Lime green 6-pointed star/asterisk with rounded caps) -->
              <svg class="alert-green-bg-shape" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g transform="translate(50,50)">
                  <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" />
                  <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(60)" />
                  <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(120)" />
                </g>
              </svg>
            </div>
          </div>

          <!-- Stat Card 2: Net Income -->
          <div class="col-md-4">
            <div class="card card-stat d-flex flex-column justify-content-between">
              <div>
                <div class="card-header">
                  <span class="stat-label">Net Income</span>
                  <div class="dropdown">
                    <button class="card-more-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                      aria-label="More Options" id="btn-more-income">
                      <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                      <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-repeat"></i> Refresh</a></li>
                      <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-arrow-down"></i> Export
                          Report</a></li>
                      <li>
                        <hr class="dropdown-divider">
                      </li>
                      <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-eye-slash"></i> Hide Details</a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="stat-value">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</div>
                <div class="trend-badge trend-up">
                  <i class="bi bi-arrow-up-right"></i>
                  <span>+35% from last month</span>
                </div>
              </div>
              <div class="sparkline-container sparkline-card-footer">
                <div id="income-sparkline"></div>
              </div>
            </div>
          </div>

          <!-- Stat Card 3: Total Return -->
          <div class="col-md-4">
            <div class="card card-stat d-flex flex-column justify-content-between">
              <div>
                <div class="card-header">
                  <span class="stat-label">Total Return</span>
                  <div class="dropdown">
                    <button class="card-more-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                      aria-label="More Options" id="btn-more-return">
                      <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                      <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-repeat"></i> Refresh</a></li>
                      <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-arrow-down"></i> Export
                          Report</a></li>
                      <li>
                        <hr class="dropdown-divider">
                      </li>
                      <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-eye-slash"></i> Hide Details</a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="stat-value">Rp {{ number_format($totalHarga, 0, ',', '.') }}</div>
                <div class="trend-badge trend-down">
                  <i class="bi bi-arrow-down-left"></i>
                  <span>-24% from last month</span>
                </div>
              </div>
              <div class="sparkline-container sparkline-card-footer">
                <div id="return-sparkline"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END: TOP AREA -->

      <!-- LEFT AREA: Primary Dashboard Stats & Tables -->
      <div class="col-xl-9 col-lg-8 d-flex flex-column">

        <!-- START: Details Area (Transactions + Performance Charts) -->
        <div class="row g-4">
          <!-- Column: Revenue Chart (Full Width / Wider) -->
          <div class="col-12">
            <div class="card mb-0">
              <div class="card-header mb-2">
                <h2 class="card-title">Revenue</h2>
                <!-- Custom Static Legends -->
                <div class="d-flex gap-3 align-items-center">
                  <div class="chart-legend-item">
                    <span class="legend-dot bg-forest-medium"></span>
                    <span class="chart-legend-label">Income</span>
                  </div>
                  <div class="chart-legend-item">
                    <span class="legend-dot bg-lime-accent"></span>
                    <span class="chart-legend-label">Expenses</span>
                  </div>
                </div>
              </div>
              <div class="d-flex align-items-baseline gap-2 mb-3">
                <span class="stat-value-amount">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</span>
                <span class="trend-badge trend-up fs-xs">+35% from last month</span>
              </div>
              <div id="revenue-chart"></div>
            </div>
          </div>

          <!-- Column: Product Overview Progress -->
          <div class="col-md-12 d-flex flex-column">
            <div class="card h-100 flex-grow-1">
          <div class="card-header">
            <h2 class="card-title">Product Overview</h2>
            <div class="dropdown">
              <button class="card-more-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                aria-label="More Options" id="btn-more-products">
                <i class="bi bi-three-dots"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                <li><a class="dropdown-item" href="{{ route('admin.produk.create') }}"><i class="bi bi-plus-lg"></i> Add Product</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.produk.index') }}"><i class="bi bi-gear"></i> Manage</a></li>
              </ul>
            </div>
          </div>

          @php
            $produkCount = (int) ($totalProduk ?? 0);
            $stokCount = (int) ($totalStok ?? 0);
            $kategoriCount = count($kategoriLabels ?? []);
            $stokBarWidth = $stokCount > 0 ? min(100, max(15, (int) round(($stokCount / max($stokCount, 100)) * 100))) : 0;
            $kategoriBarWidth = $kategoriCount > 0 ? min(100, max(15, $kategoriCount * 20)) : 0;
          @endphp

          <div class="progress-container">
            <div class="progress-label-row">
              <span class="progress-label">Total Produk</span>
              <span class="progress-value">{{ number_format($produkCount, 0, ',', '.') }}</span>
            </div>
            <div class="progress" role="progressbar" aria-label="Total Produk Progress" aria-valuenow="{{ $produkCount > 0 ? 75 : 0 }}"
              aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar bg-lime-accent" style="width: {{ $produkCount > 0 ? '75%' : '0%' }};"></div>
            </div>
          </div>

          <div class="progress-container">
            <div class="progress-label-row">
              <span class="progress-label">Product In Stock</span>
              <span class="progress-value">{{ number_format($stokCount, 0, ',', '.') }}</span>
            </div>
            <div class="progress" role="progressbar" aria-label="Product In Stock Progress" aria-valuenow="{{ $stokBarWidth }}"
              aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar bg-lime-accent" style="width: {{ $stokBarWidth }}%;"></div>
            </div>
          </div>

          <div class="progress-container">
            <div class="progress-label-row">
              <span class="progress-label">Kategori Terdaftar</span>
              <span class="progress-value">{{ number_format($kategoriCount, 0, ',', '.') }}</span>
            </div>
            <div class="progress" role="progressbar" aria-label="Kategori Terdaftar Progress" aria-valuenow="{{ $kategoriBarWidth }}"
              aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar bg-lime-accent opacity-50" style="width: {{ $kategoriBarWidth }}%;"></div>
            </div>
          </div>
        </div>
      </div>
      </div>
        <!-- END: Details Area -->

      </div>

      <!-- RIGHT AREA: Performance Details Sidebar Panel -->
      <div class="col-xl-3 col-lg-4">
        <div class="right-panel-wrapper d-flex flex-column gap-4 h-100">

          <!-- Performance Donut Chart card -->
          <div class="card flex-grow-1 d-flex flex-column justify-content-between mb-0">
            <div class="card-header mb-1">
              <h2 class="card-title">Total View Performance</h2>
            </div>

            <div id="views-chart"></div>

            <!-- Custom Legends below the chart -->
            <!-- Custom Legends below the chart -->
          <div class="chart-legends-container">
            @php
              $legendColors = ['#B4F105', '#051C12', '#F97316', '#0EA5E9', '#8B5CF6', '#EC4899'];
            @endphp
            @forelse ($kategoriLabels as $index => $label)
              <div class="chart-legend-item">
                <span class="legend-dot" style="background-color: {{ $legendColors[$index % count($legendColors)] }};"></span>
                <span class="text-muted-green">{{ $label }} ({{ $kategoriCounts[$index] ?? 0 }})</span>
              </div>
            @empty
              <div class="chart-legend-item">
                <span class="legend-dot bg-lime-accent"></span>
                <span class="text-muted-green">Belum ada data</span>
              </div>
            @endforelse
          </div>
          </div>
        </div>
      </div>
      <!-- END: RIGHT AREA -->

    </div>
    <!-- END: Main Layout Grid -->

    <script>
      window.tokoCampingChartData = {
        labels: @json($kategoriLabels ?? []),
        series: @json($kategoriCounts ?? [])
      };
    </script>
@endsection