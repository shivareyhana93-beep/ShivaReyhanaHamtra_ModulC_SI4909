<!DOCTYPE html>
<html>
<head>
    <title>Detail Tiket</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

{{-- menu bersama semua modul (file: resources/views/menu-modul.blade.php) --}}
@include('menu-modul')

<div class="isi">
    <h1>Detail Tiket</h1>

    <table>
        <tr><th width="25%">Event</th><td>{{ $tiket->event }}</td></tr>
        <tr><th>Nama Tiket</th><td>{{ $tiket->nama }}</td></tr>
        <tr><th>Tipe Tiket</th><td>{{ $tiket->tipe }}</td></tr>
        <tr><th>Harga</th><td>Rp {{ number_format($tiket->harga, 0, ',', '.') }}</td></tr>
        <tr><th>Kuota</th><td>{{ $tiket->kuota }}</td></tr>
        <tr><th>Benefit</th><td>{{ $tiket->benefit }}</td></tr>
    </table>

    <br>
    {{-- tombol Edit & Hapus hanya untuk admin --}}
    @if (Auth::user()->role == 'admin')
    <a class="tombol" href="{{ route('tiket.edit', $tiket->id) }}">Edit</a>

    <form method="POST" action="{{ route('tiket.destroy', $tiket->id) }}" style="display:inline"
          onsubmit="return confirm('Hapus tiket ini?')">
        @csrf
        @method('DELETE')
        <button class="tombol" type="submit">Hapus</button>
    </form>
    @endif

    <a class="tombol tombol-abu" href="{{ route('tiket.index') }}">Kembali</a>
</div>

</body>
</html>
