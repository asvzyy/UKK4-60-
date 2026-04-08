<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - ReadNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --warning-amber: #f59e0b;
            --dark-bg: #f4f7fe;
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
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            padding: 20px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #4a5568;
            margin-bottom: 8px;
        }

        .input-group-text {
            background-color: transparent;
            border-right: none;
            color: var(--warning-amber);
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
            padding: 12px;
            border-color: #e2e8f0;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: var(--warning-amber);
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--warning-amber);
        }

        .btn-update {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
            color: white;
        }

        .btn-cancel {
            background: #edf2f7;
            color: #718096;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .current-cover-box {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-amber);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card card-form">
                <div class="card-body">
                    <div class="header-section">
                        <div class="icon-box">
                            <i class="fas fa-edit"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Edit Informasi Buku</h4>
                        <p class="text-muted small">Perbarui data buku <strong>{{ $book->title }}</strong></p>
                    </div>

                    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Judul Buku</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-bookmark"></i></span>
                                <input type="text" name="title" value="{{ $book->title }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Penulis</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-edit"></i></span>
                                <input type="text" name="author" value="{{ $book->author }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Stok Tersedia</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                    <input type="number" name="stock" value="{{ $book->stock }}" class="form-control" min="0" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Kategori</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                    <select name="category_id" class="form-control" style="border-left: none;">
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
                            <label class="form-label d-block">Sampul Buku</label>
                            <div class="d-flex align-items-start gap-3">
                                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://placehold.co/400x600?text=No+Cover' }}"
                                     class="current-cover-box" alt="Current Cover">
                                <div class="flex-grow-1">
                                    <input type="file" name="cover" class="form-control shadow-sm" style="border-left: 1px solid #e2e8f0; border-radius: 12px;" accept="image/*">
                                    @error('cover')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                    <p class="small text-muted mt-2">
                                        <i class="fas fa-info-circle"></i> Biarkan kosong jika tidak ingin mengganti sampul.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <a href="{{ route('admin.books.index') }}" class="btn btn-cancel flex-grow-1 text-center text-decoration-none">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-update flex-grow-1">
                                <i class="fas fa-check-circle me-2"></i> Perbarui Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
