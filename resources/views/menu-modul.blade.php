{{-- =========================================================
     MENU BERSAMA SEMUA MODUL
     Cara pakai: tulis @include('menu-modul') tepat di bawah <body>
     Link modul hanya muncul kalau route modul itu sudah ada.
     ========================================================= --}}
<style>
    .menu-bersama {
        background-color: #8b1a2b;
        padding: 10px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        font-family: Arial, sans-serif;
    }
    .menu-bersama .mb-kiri,
    .menu-bersama .mb-kanan {
        width: auto;
        background: none;
        padding: 0;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }
    .menu-bersama .merek {
        display: flex;
        flex-direction: column;
        line-height: 1.15;
        margin-right: 24px;
        color: white;
    }
    .menu-bersama .merek b {
        font-size: 18px;
    }
    .menu-bersama .merek small {
        font-size: 11px;
    }
    .menu-bersama a {
        color: white;
        text-decoration: none;
        font-size: 16px;
        padding-bottom: 3px;
        border-bottom: 2px solid transparent;
    }
    .menu-bersama a:hover,
    .menu-bersama a.aktif {
        border-bottom: 2px solid white;
    }
    .menu-bersama .info {
        color: white;
        font-size: 14px;
    }
    .menu-bersama form { margin: 0; }
    .menu-bersama button {
        background: white;
        color: #8b1a2b;
        border: none;
        padding: 5px 12px;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        border-radius: 4px;
    }
</style>

<div class="menu-bersama">
    <div class="mb-kiri">
        <div class="merek">
            <b>Telkom University</b>
            <small>Manajemen Event</small>
        </div>

        {{-- Modul A: Event --}}
        @if (Route::has('events.index'))
            <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'aktif' : '' }}">Event</a>
        @elseif (Route::has('event.index'))
            <a href="{{ route('event.index') }}" class="{{ request()->routeIs('event.*') ? 'aktif' : '' }}">Event</a>
        @endif

        {{-- Modul B: Pembicara --}}
        @if (Route::has('pembicara.index'))
            <a href="{{ route('pembicara.index') }}" class="{{ request()->routeIs('pembicara.*') ? 'aktif' : '' }}">Pembicara</a>
        @endif

        {{-- Modul C: Tiket --}}
        @if (Route::has('tiket.index'))
            <a href="{{ route('tiket.index') }}" class="{{ request()->routeIs('tiket.*') ? 'aktif' : '' }}">Tiket</a>
        @endif

        {{-- Modul D: Peserta --}}
        @if (Route::has('peserta.index') && auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('peserta.index') }}" class="{{ request()->routeIs('peserta.*') ? 'aktif' : '' }}">Peserta</a>
        @endif
    </div>

    <div class="mb-kanan">
        @auth
            <span class="info">Login sebagai: {{ Auth::user()->name }} ({{ Auth::user()->role ?? 'user' }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </div>
</div>
