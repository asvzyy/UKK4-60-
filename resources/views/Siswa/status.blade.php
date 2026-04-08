<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Status Peminjaman - ReadNest</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🕒 Riwayat & Status Peminjaman</h2>
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                    <tr>
                        <td><strong>{{ $loan->book->title }}</strong></td>
                        <td>{{ $loan->created_at->format('d M Y') }}</td>
                        <td>
                            @if($loan->status == 'dipinjam')
                                <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                            @else
                                <span class="badge bg-secondary">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            @if($loan->status == 'dipinjam')
                            <form action="{{ route('siswa.kembali.proses', $loan->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                            </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">Kamu belum meminjam buku apapun.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
