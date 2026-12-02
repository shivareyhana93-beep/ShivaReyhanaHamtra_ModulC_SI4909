<!DOCTYPE html>
<html>
<head>
    <title>Data Tiket</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

{{-- menu bersama semua modul (file: resources/views/menu-modul.blade.php) --}}
@include('menu-modul')

<div class="isi">
    {{-- pesan setelah beli tiket --}}
    @if (session('sukses'))
        <p style="background:#e6f4ea;color:#1e7e34;padding:10px">{{ session('sukses') }}</p>
    @endif
    @if (session('gagal'))
        <p style="background:#fdecea;color:#8b1a2b;padding:10px">{{ session('gagal') }}</p>
    @endif

    {{-- judul berbeda sesuai role --}}
    @if (Auth::user()->role == 'admin')
        <h1>Kelola Data Tiket (Admin)</h1>
        <p><a class="tombol" href="{{ route('tiket.create') }}">Tambah Tiket</a></p>
    @else
        <h1>Daftar Tiket Tersedia</h1>
        <p>Halo {{ Auth::user()->name }}, silakan pilih tiket yang ingin kamu ikuti.</p>
    @endif

    <table>
        <tr>
            <th>No</th><th>Event</th><th>Nama Tiket</th><th>Tipe</th>
            <th>Harga</th><th>Kuota</th><th>Benefit</th><th>Aksi</th>
        </tr>
        @foreach ($semua as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->event }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->tipe }}</td>
            <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
            <td>{{ $row->kuota }}</td>
            <td>{{ $row->benefit }}</td>
            <td>
                <a href="{{ route('tiket.show', $row->id) }}">Detail</a>
                {{-- tombol Edit & Hapus hanya muncul untuk admin --}}
                @if (Auth::user()->role == 'admin')
                 | <a href="{{ route('tiket.edit', $row->id) }}">Edit</a> |
                <form method="POST" action="{{ route('tiket.destroy', $row->id) }}" style="display:inline"
                      onsubmit="return confirm('Hapus tiket ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:none;border:none;color:#8b1a2b;cursor:pointer;padding:0;font-size:inherit;text-decoration:underline">Hapus</button>
                </form>
                @else
                    {{-- tombol Beli hanya untuk peserta --}}
                    @if ($row->kuota > 0)
                     | <form method="POST" action="{{ route('tiket.beli', $row->id) }}" style="display:inline"
                           onsubmit="return confirm('Beli tiket ini?')">
                        @csrf
                        <button type="submit" style="background:none;border:none;color:#8b1a2b;cursor:pointer;padding:0;font-weight:bold;font-size:inherit">Beli</button>
                    </form>
                    @else
                     | <span style="color:gray">Habis</span>
                    @endif
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
