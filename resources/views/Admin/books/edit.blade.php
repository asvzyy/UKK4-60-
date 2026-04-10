<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - PusPin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0077ff; /* Electric Blue */
            --secondary: #0a192f; /* Deep Navy */
            --cyan-glow: #00f2ff;
            --dark-bg: #f8fafc;
        }

        body {
            background-color: var(--dark-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2d3436;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card-form {
            border: none;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 50px rgba(0, 119, 255, 0.08);
            padding: 25px;
            border: 1px solid rgba(0, 119, 255, 0.05);
        }

        .form-label {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--secondary);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group-text {
            background-color: #f0f7ff;
            border-right: none;
            color: var(--primary);
            border-radius: 14px 0 0 14px;
            border-color: #e2e8f0;
            padding-left: 18px;
            padding-right: 18px;
        }

        .form-control, .form-select {
            border-left: none;
            border-radius: 0 14px 14px 0;
            padding: 12px 15px;
            border-color: #e2e8f0;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: none;
            border-color: var(--primary);
            background-color: #fff;
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--primary);
            background-color: #fff;
        }

        .btn-update {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 14px 30px;
            border-radius: 15px;
            font-weight: 800;
            color: white;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            letter-spacing: 0.5px;
        }

        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 119, 255, 0.3);
            color: white;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
            border: none;
            padding: 14px 30px;
            border-radius: 15px;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .header-section {
            text-align: center;
            margin-bottom: 35px;
        }

        .current-cover-box {
            width: 90px;
            height: 130px;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border: 3px solid white;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(0, 119, 255, 0.1), rgba(0, 242, 255, 0.1));
            color: var(--primary);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 1.8rem;
        }

        .info-pill {
            background: #f0f7ff;
            color: var(--primary);
            padding: 6px 15px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-9">
            <div class="card card-form">
                <div class="card-body">
                    <div class="header-section">
                        <div class="icon-box shadow-sm">
                            <i class="fas fa-pen-to-square"></i>
                        </div>
                        <h4 class="fw-800 mb-1" style="color: var(--secondary);">Sinkronisasi Data</h4>
                        <p class="text-muted small">Memperbarui entitas: <span class="info-pill">{{ $book->title }}</span></p>
                    </div>

                    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Judul Publikasi</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-book"></i></span>
                                <input type="text" name="title" value="{{ $book->title }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Penulis / Kontributor</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-pen-nib"></i></span>
                                <input type="text" name="author" value="{{ $book->author }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Update Stok</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-boxes-stacked"></i></span>
                                    <input type="number" name="stock" value="{{ $book->stock }}" class="form-control" min="0" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Kategori Arsip</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-folder-tree"></i></span>
                                    <select name="category_id" class="form-select">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block">Visual Sampul</label>
                            <div class="d-flex align-items-center gap-4 p-3 rounded-4 border border-dashed" style="background: #fafcfe; border-color: #cbd5e1 !important;">
                                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://placehold.co/400x600?text=No+Cover' }}"
                                     class="current-cover-box shadow-sm" alt="Preview">
                                <div class="flex-grow-1">
                                    <input type="file" name="cover" class="form-control" style="border-left: 1px solid #e2e8f0; border-radius: 12px; font-size: 0.8rem;" accept="image/*">
                                    @error('cover')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                    <div class="mt-2 text-muted" style="font-size: 0.7rem;">
                                        <i class="fas fa-info-circle text-primary me-1"></i> Kosongkan jika tidak ada perubahan visual.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <a href="{{ route('admin.books.index') }}" class="btn btn-cancel flex-grow-1 text-center text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-update flex-grow-1">
                                <i class="fas fa-sync-alt me-2"></i> Update Koleksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="small text-muted fw-semibold">PusPin Management System • Security Verified</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
