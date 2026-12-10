<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Spark Admin - Toko Camping</title>

  <!-- SEO Optimization -->
  <meta name="description" content="Spark Admin - Premium Bootstrap 5 Admin Dashboard Template">
  <meta name="author" content="Spark Admin Team">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="/admin/assets/images/favicon.ico">

  <!-- Local Third-Party Libraries (100% Offline Compatible) -->
  <link rel="stylesheet" href="/admin/assets/libs/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="/admin/assets/libs/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="/admin/assets/libs/apexcharts/apexcharts.css">
  <link rel="stylesheet" href="/admin/assets/libs/flatpickr/flatpickr.min.css">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="/admin/assets/css/main.css">
</head>

<body>
@php
    $authUser = \Illuminate\Support\Facades\Auth::user();
    $adminAvatarUrl = ($authUser && !empty($authUser->avatar))
        ? asset('storage/' . ltrim($authUser->avatar, '/'))
        : asset('admin/assets/images/avatar.png');
    $adminDisplayName = $authUser->name ?? 'Administrator';
    $adminDisplayEmail = $authUser->email ?? 'admin@email.com';
@endphp

  <!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green sticky navigation
         ========================================== -->
  <div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>Spark Admin</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.dashboard') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
              id="menu-overview" title="Dashboard">
              <i class="bi bi-grid-fill"></i>
              <span>Dashboard</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.produk.index') }}"
              class="sidebar-menu-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}"
              id="menu-produk" title="Data Produk">
              <i class="bi bi-box-seam"></i>
              <span>Data Produk</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
      <img src="{{ $adminAvatarUrl }}" alt="{{ $adminDisplayName }}" class="sidebar-profile-img"
        onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
      <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">{{ $adminDisplayName }}</div>
        <div class="sidebar-profile-email">{{ $adminDisplayEmail }}</div>
      </div>
    </div>
  </div>
  <!-- ==========================================
         END: Sidebar Component
         ========================================== -->

  <!-- Local Third-Party Libraries Script dependencies -->
  <script src="/admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="/admin/assets/libs/apexcharts/apexcharts.min.js"></script>
  <script src="/admin/assets/libs/flatpickr/flatpickr.min.js"></script>

  <!-- Local dashboard interactions controller -->
  <script src="/admin/assets/js/dashboard.js"></script>
</body>

</html>