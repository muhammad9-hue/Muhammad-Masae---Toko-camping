<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Camping - Perlengkapan Outdoor')</title>
    <link rel="stylesheet" href="{{ asset('assetsUser/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
    <style>
        .emp-auth-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .emp-nav-pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: var(--r-pill);
            font-size: .88rem;
            font-weight: 700;
            border: 1.5px solid var(--line);
            color: var(--ink);
            background: #fff;
            transition: all .18s var(--ease);
        }
        .emp-nav-pill:hover {
            border-color: var(--brand);
            color: var(--brand);
            background: var(--brand-050);
        }
        .emp-nav-pill--brand {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .emp-nav-pill--brand:hover {
            background: var(--brand-600);
            border-color: var(--brand-600);
            color: #fff;
        }
        .emp-nav-pill--admin {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .emp-nav-pill--admin:hover {
            background: var(--accent-600);
            border-color: var(--accent-600);
            color: #fff;
        }
        .emp-user-chip {
            font-size: .86rem;
            color: var(--ink-2);
            padding: 0 6px;
            white-space: nowrap;
        }
        .emp-logout-btn {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: var(--r-pill);
            font-size: .88rem;
            font-weight: 700;
            border: 1.5px solid var(--line);
            background: #fff;
            color: var(--accent-600);
            cursor: pointer;
            transition: all .18s var(--ease);
        }
        .emp-logout-btn:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
    </style>
    @stack('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <nav class="emp-nav justify-content-between" aria-label="Primary navigation">
                <a class="emp-brand" href="{{ route('user.beranda') }}" aria-label="Toko Camping home">
                    <span class="emp-brand__mark" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 26 26" fill="none">
                            <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="emp-brand__name">Toko Camping</span>
                </a>

                <div class="emp-auth-group">
                    <a href="{{ route('user.beranda') }}" class="emp-nav-pill">Beranda</a>
                    <a href="{{ route('user.beranda') }}#products" class="emp-nav-pill">Produk</a>
                    <button type="button" class="emp-nav-pill" data-bs-toggle="modal" data-bs-target="#cartModal" id="openCartBtn">
                        Keranjang (<span id="cartCount">0</span>)
                    </button>

                    @auth
                        @if (strtolower((string) (Auth::user()->role ?? 'pengunjung')) === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="emp-nav-pill emp-nav-pill--admin">Dashboard Admin</a>
                        @endif
                        <a href="{{ route('profil.edit') }}" class="emp-nav-pill {{ request()->routeIs('profil.*') ? 'emp-nav-pill--brand' : '' }}">Profil</a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="emp-logout-btn">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="emp-nav-pill">Login</a>
                        <a href="{{ route('register') }}" class="emp-nav-pill emp-nav-pill--brand">Register</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    @if (session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <main id="main">
        @yield('content')
    </main>

    <footer class="foot">
        <div class="container">
            <div class="foot__bottom">
                <p>&copy; {{ date('Y') }} Toko Camping. All rights reserved.</p>
                <span class="small text-muted">Perlengkapan Camping &amp; Outdoor</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assetsUser/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsUser/js/main.js') }}"></script>
    @stack('scripts')

    <!-- Modal Keranjang -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="cartModalLabel">Keranjang Belanja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="cartModalBody">
                    <p class="text-muted mb-0">Keranjang masih kosong.</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="clearCartBtn">Kosongkan</button>
                    <div class="d-flex align-items-center gap-3">
                        <strong>Total: <span id="cartTotal">Rp 0</span></strong>
                        <button type="button" class="btn btn-success btn-sm" id="openCheckoutBtn">Checkout</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
      const KEY = "toko_camping_cart";
      function getCart() {
        try { return JSON.parse(localStorage.getItem(KEY) || "[]"); } catch (e) { return []; }
      }
      function saveCart(items) {
        localStorage.setItem(KEY, JSON.stringify(items));
        renderCart();
      }
      function rp(n) {
        return "Rp " + Number(n || 0).toLocaleString("id-ID");
      }
      function renderCart() {
        const items = getCart();
        const countEl = document.getElementById("cartCount");
        const bodyEl = document.getElementById("cartModalBody");
        const totalEl = document.getElementById("cartTotal");
        const qtyTotal = items.reduce((a, b) => a + Number(b.qty || 1), 0);
        if (countEl) countEl.textContent = qtyTotal;
        if (!bodyEl || !totalEl) return;
        if (!items.length) {
          bodyEl.innerHTML = '<p class="text-muted mb-0">Keranjang masih kosong.</p>';
          totalEl.textContent = rp(0);
          return;
        }
        let sum = 0;
        bodyEl.innerHTML = items.map(function (it, i) {
          const sub = Number(it.harga) * Number(it.qty || 1);
          sum += sub;
          return '<div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">' +
            '<div><div class="fw-semibold">' + it.nama_produk + '</div><small class="text-muted">' + rp(it.harga) + ' x ' + it.qty + '</small></div>' +
            '<div class="d-flex align-items-center gap-2"><span class="fw-semibold">' + rp(sub) + '</span>' +
            '<button type="button" class="btn btn-sm btn-outline-danger rm-cart" data-i="' + i + '">&times;</button></div></div>';
        }).join("");
        totalEl.textContent = rp(sum);
        bodyEl.querySelectorAll(".rm-cart").forEach(function (b) {
          b.addEventListener("click", function () {
            const list = getCart();
            list.splice(Number(this.getAttribute("data-i")), 1);
            saveCart(list);
          });
        });
      }
      window.addToTokoCampingCart = function (p) {
        const list = getCart();
        const found = list.find(function (x) { return String(x.id) === String(p.id); });
        if (found) {
          found.qty = Number(found.qty || 1) + 1;
        } else {
          list.push({ id: p.id, nama_produk: p.nama_produk, harga: Number(p.harga || 0), qty: 1 });
        }
        saveCart(list);
      };
      const clr = document.getElementById("clearCartBtn");
      if (clr) clr.addEventListener("click", function () { saveCart([]); });
      document.addEventListener("DOMContentLoaded", renderCart);
      renderCart();
    })();
    </script>

    <!-- Modal Pembayaran / Checkout -->
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="checkoutModalLabel">Pembayaran (Checkout)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="checkoutSummary" class="mb-3 small"></div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Penerima</label>
                        <input type="text" class="form-control form-control-sm" id="checkoutName" value="{{ Auth::check() ? Auth::user()->name : '' }}" placeholder="Masukkan nama">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select class="form-select form-select-sm" id="checkoutMethod">
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="QRIS">QRIS</option>
                            <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                        </select>
                    </div>
                    <div id="checkoutAlert" class="alert alert-success d-none mt-3 mb-0 py-2 small"></div>
                </div>
                <div class="modal-footer justify-content-between">
                    <strong>Total Bayar: <span id="checkoutTotal">Rp 0</span></strong>
                    <button type="button" class="btn btn-primary btn-sm" id="confirmPayBtn">Bayar Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
      const KEY = "toko_camping_cart";
      function getItems() {
        try { return JSON.parse(localStorage.getItem(KEY) || "[]"); } catch (e) { return []; }
      }
      function rp(n) {
        return "Rp " + Number(n || 0).toLocaleString("id-ID");
      }
      document.addEventListener("click", function (e) {
        if (e.target && e.target.id === "openCheckoutBtn") {
          const items = getItems();
          if (!items.length) {
            alert("Keranjang masih kosong!");
            return;
          }
          const sumEl = document.getElementById("checkoutSummary");
          const totEl = document.getElementById("checkoutTotal");
          const alertEl = document.getElementById("checkoutAlert");
          if (alertEl) alertEl.classList.add("d-none");
          let total = 0;
          if (sumEl) {
            sumEl.innerHTML = items.map(function (it) {
              const sub = Number(it.harga) * Number(it.qty || 1);
              total += sub;
              return '<div class="d-flex justify-content-between border-bottom py-1"><span>' + it.nama_produk + ' x' + it.qty + '</span><span>' + rp(sub) + '</span></div>';
            }).join("");
          }
          if (totEl) totEl.textContent = rp(total);
          const cartModalEl = document.getElementById("cartModal");
          if (cartModalEl && window.bootstrap && window.bootstrap.Modal) {
            const inst = window.bootstrap.Modal.getInstance(cartModalEl);
            if (inst) inst.hide();
          }
          const payModalEl = document.getElementById("checkoutModal");
          if (payModalEl && window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(payModalEl).show();
          }
        }
        if (e.target && e.target.id === "confirmPayBtn") {
          const payBtn = e.target;
          const nameInput = document.getElementById("checkoutName");
          const methodSelect = document.getElementById("checkoutMethod");
          const alertEl = document.getElementById("checkoutAlert");
          const items = getItems();

          if (!items.length) {
            if (alertEl) {
              alertEl.className = "alert alert-warning mt-3 mb-0 py-2 small";
              alertEl.textContent = "Keranjang masih kosong!";
            }
            return;
          }

          const buyer = (nameInput && nameInput.value.trim()) ? nameInput.value.trim() : "Pelanggan";
          const method = methodSelect ? methodSelect.value : "Transfer Bank";
          const metaCsrf = document.querySelector('meta[name="csrf-token"]');
          const csrfToken = metaCsrf ? metaCsrf.getAttribute("content") : "{{ csrf_token() }}";

          payBtn.disabled = true;
          payBtn.textContent = "Memproses...";

          fetch("{{ route('checkout.store') }}", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "Accept": "application/json",
              "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
              nama_penerima: buyer,
              metode_pembayaran: method,
              items: items.map(function (it) {
                return {
                  id: Number(it.id),
                  qty: Number(it.qty || 1)
                };
              })
            })
          })
          .then(function (res) {
            return res.json().then(function (data) {
              return { ok: res.ok, data: data };
            });
          })
          .then(function (result) {
            if (!result.ok) {
              if (alertEl) {
                alertEl.className = "alert alert-danger mt-3 mb-0 py-2 small";
                alertEl.textContent = (result.data && result.data.message) ? result.data.message : "Gagal memproses pesanan.";
              }
              return;
            }

            localStorage.removeItem(KEY);
            const countEl = document.getElementById("cartCount");
            const bodyEl = document.getElementById("cartModalBody");
            const totalEl = document.getElementById("cartTotal");
            const sumEl = document.getElementById("checkoutSummary");
            const payTotEl = document.getElementById("checkoutTotal");

            if (countEl) countEl.textContent = "0";
            if (bodyEl) bodyEl.innerHTML = '<p class="text-muted mb-0">Keranjang masih kosong.</p>';
            if (totalEl) totalEl.textContent = rp(0);
            if (sumEl) sumEl.innerHTML = "";
            if (payTotEl) payTotEl.textContent = rp(0);

            if (alertEl) {
              alertEl.className = "alert alert-success mt-3 mb-0 py-2 small";
              alertEl.textContent = (result.data && result.data.message) ? result.data.message : "Pesanan berhasil diproses!";
            }

            setTimeout(function () {
              window.location.reload();
            }, 1200);
          })
          .catch(function () {
            if (alertEl) {
              alertEl.className = "alert alert-danger mt-3 mb-0 py-2 small";
              alertEl.textContent = "Terjadi kesalahan jaringan saat checkout.";
            }
          })
          .finally(function () {
            payBtn.disabled = false;
            payBtn.textContent = "Bayar Sekarang";
          });
        }
      });
    })();
    </script>

    <!-- Toast Notifikasi Keranjang -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
        <div id="cartToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="cartToastBody">Produk ditambahkan ke keranjang.</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <div id="tcFloatingAlert" style="position:fixed;right:20px;bottom:20px;z-index:2000;background:#111827;color:#fff;padding:10px 16px;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.25);font-size:14px;display:none;max-width:340px;">
        <span id="tcFloatingAlertText">Ditambahkan ke keranjang.</span>
    </div>
    <script>
    (function () {
      var timer = null;
      window.showTokoCampingCartNotice = function (msg) {
        var box = document.getElementById("tcFloatingAlert");
        var txt = document.getElementById("tcFloatingAlertText");
        if (!box || !txt) return;
        txt.textContent = msg || "Ditambahkan ke keranjang.";
        box.style.display = "block";
        if (timer) clearTimeout(timer);
        timer = setTimeout(function () { box.style.display = "none"; }, 1800);
      };
      document.addEventListener("click", function (e) {
        var btn = e.target.closest ? e.target.closest(".add-to-cart-btn") : null;
        if (!btn) return;
        var nama = btn.getAttribute("data-nama") || "Produk";
        window.showTokoCampingCartNotice("Ditambahkan ke keranjang: " + nama);
      });
    })();
    </script>
</body>
</html>