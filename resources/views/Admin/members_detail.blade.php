<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Anggota - ReadNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Profil Anggota</h5>
                    <a href="{{ route('admin.members') }}" class="btn btn-sm btn-light">Kembali</a>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="display-1">👤</div>
                        <h3 class="fw-bold">{{ $member->name }}</h3>
                        <span class="badge {{ $member->status == 'aktif' ? 'bg-success' : 'bg-danger' }}">
                            Status: {{ ucfirst($member->status) }}
                        </span>
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <th class="bg-light" width="30%">Email</th>
                            <td>{{ $member->email }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Role</th>
                            <td>{{ ucfirst($member->role) }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Terdaftar Pada</th>
                            <td>{{ $member->created_at->format('d F Y') }}</td>
                        </tr>
                    </table>

                    <div class="mt-5">
                        <h5 class="fw-bold mb-3">Riwayat Peminjaman Buku</h5>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Judul Buku</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Tgl Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($member->loans as $loan)
                                    <tr>
                                        <td class="fw-semibold">{{ $loan->book->title }}</td>
                                        <td>{{ \Carbon\Carbon::parse($loan->loan_date)->format('d/m/Y') }}</td>
                                        <td>
                                            @if($loan->return_date)
                                                {{ \Carbon\Carbon::parse($loan->return_date)->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted italic">Belum Dikembalikan</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $loan->status == 'borrowed' ? 'bg-warning text-dark' : 'bg-success' }}">
                                                {{ $loan->status == 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            Anggota ini belum memiliki riwayat peminjaman.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
