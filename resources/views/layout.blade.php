<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>KasirKu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
  <style>
    html { scroll-behavior: smooth; }
    @media (max-width: 640px) {
      nav a, nav button { font-size: .8rem; }
      main { padding: .75rem; }
      table { font-size: .8rem; }
      input, select { font-size: 16px; }  /* cegah HP otomatis zoom saat ngetik */
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

@auth
<nav class="bg-emerald-600 text-white print:hidden">
  <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-3">
    <b class="text-lg">🧾 KasirKu</b>
    @if(auth()->user()->isAdmin())
      <a href="{{ route('pengaturan.index') }}"
         aria-label="Pengaturan"
         title="Pengaturan"
         class="inline-flex items-center justify-center w-9 h-9 rounded-lg {{ request()->routeIs('pengaturan.*') ? 'bg-white/25' : 'hover:bg-white/10' }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10.3 2.8h3.4l.5 2.1a7.8 7.8 0 0 1 1.6.9l2-.7 1.7 2.9-1.5 1.5a7.2 7.2 0 0 1 0 1.9l1.5 1.5-1.7 2.9-2-.7a7.8 7.8 0 0 1-1.6.9l-.5 2.1h-3.4l-.5-2.1a7.8 7.8 0 0 1-1.6-.9l-2 .7-1.7-2.9L6 13.3a7.2 7.2 0 0 1 0-1.9L4.5 9.9l1.7-2.9 2 .7a7.8 7.8 0 0 1 1.6-.9l.5-2.1Z" />
          <circle cx="12" cy="12.3" r="2.5" />
        </svg>
      </a>
    @endif
    <a href="{{ route('kasir') }}" class="font-medium px-3 py-1 rounded-lg {{ request()->routeIs('kasir') ? 'bg-white/25' : 'hover:bg-white/10' }}">Kasir</a>
    <a href="{{ route('produk.index') }}" class="font-medium px-3 py-1 rounded-lg {{ request()->routeIs('produk.*') ? 'bg-white/25' : 'hover:bg-white/10' }}">Produk</a>
    @if(auth()->user()->isAdmin())
      <a href="{{ route('laporan.index') }}" class="font-medium px-3 py-1 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-white/25' : 'hover:bg-white/10' }}">Laporan &amp; Grafik</a>
    @endif

    <div class="ml-auto flex items-center gap-3 text-sm">
      <span id="jam" class="hidden sm:inline-block px-2 py-0.5 rounded-lg bg-white/15 font-mono"></span>
      <span>{{ auth()->user()->name }}
        <span class="ml-1 px-2 py-0.5 rounded-full bg-white/20 text-xs">{{ auth()->user()->role }}</span>
      </span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="px-3 py-1 rounded-lg bg-white/15 hover:bg-white/25">Keluar</button>
      </form>
    </div>
  </div>
</nav>
@endauth

<main class="max-w-6xl mx-auto p-4 space-y-4">
  @if(session('ok'))
    <div class="bg-green-100 text-green-800 rounded-lg p-3 text-sm">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="bg-red-100 text-red-800 rounded-lg p-3 text-sm">
      @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
  @endif

  @yield('content')
</main>

<script>
  function updateJam() {
    const el = document.getElementById('jam');
    if (!el) return;
    el.textContent = new Date().toLocaleString('id-ID', {
      timeZone: 'Asia/Jakarta',
      weekday: 'short', day: '2-digit', month: 'short', year: 'numeric',
      hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
    }).replace(/\./g, ':') + ' WIB';
  }
  updateJam();
  setInterval(updateJam, 1000);
</script>
</body>
</html>