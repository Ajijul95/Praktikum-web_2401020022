<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <p>Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    @if ($errors->any())
        <div role="alert">
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('buku.index') }}">
        <p>
            <label for="cari">Cari judul</label>
            <input id="cari" name="cari" maxlength="100" value="{{ $cari }}">
        </p>
        <p>
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        @selected((string) $kategoriId === (string) $kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>
        <button type="submit">Terapkan</button>
        <a href="{{ route('buku.index') }}">Reset</a>
    </form>

    @can('kelola-buku')
        <p><a href="{{ route('buku.create') }}">Tambah Buku</a></p>
    @endcan

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <table border="1">
        <thead>
            <tr>
                <th>Kode</th><th>Judul</th><th>Kategori</th>
                @can('kelola-buku')
                    <th>Aksi</th>
                @endcan
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $buku)
                <tr>
                    <td>{{ $buku->kode }}</td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->kategori->nama }}</td>
                    @can('kelola-buku')
                        <td>
                            <a href="{{ route('buku.edit', $buku) }}">Ubah</a>
                            <form action="{{ route('buku.destroy', $buku) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus buku ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->can('kelola-buku') ? 4 : 3 }}">
                        Buku tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
