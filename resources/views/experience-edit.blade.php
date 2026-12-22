<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portofolio</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 48px 20px;
            color: #242424;
            background: #f7f7f7;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .edit-page {
            width: min(100%, 720px);
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            margin-bottom: 20px;
            color: #315d8c;
            font-weight: 700;
            text-decoration: none;
        }

        .edit-panel {
            padding: 30px;
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin: 0;
            font-size: clamp(24px, 5vw, 32px);
            line-height: 1.2;
        }

        .intro {
            margin: 8px 0 24px;
            color: #666;
        }

        .portfolio-form {
            display: grid;
            gap: 18px;
        }

        .form-field {
            display: grid;
            gap: 7px;
        }

        .form-field label {
            font-size: 14px;
            font-weight: 600;
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            min-height: 46px;
            padding: 11px 13px;
            color: #242424;
            background: #fff;
            border: 1px solid #d8d8d8;
            border-radius: 9px;
            font: inherit;
            font-size: 14px;
        }

        .form-field textarea {
            min-height: 130px;
            resize: vertical;
        }

        .field-hint {
            color: #777;
            font-size: 12px;
        }

        .current-photo {
            display: block;
            width: min(100%, 300px);
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 12px;
        }

        .form-errors {
            margin-bottom: 18px;
            padding: 12px 16px;
            color: #842029;
            background: #fff1f1;
            border: 1px solid #f1cccc;
            border-radius: 10px;
            font-size: 14px;
        }

        .form-errors ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 4px;
        }

        .form-actions a,
        .form-actions button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 10px;
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .cancel-button {
            color: #444;
            background: #f1f1f1;
            border-color: #e5e5e5 !important;
        }

        .submit-button {
            color: #fff;
            background: #242424;
        }

        @media (max-width: 520px) {
            body {
                padding: 28px 16px;
            }

            .edit-panel {
                padding: 22px 18px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }
        }
    </style>
</head>
<body>
<main class="edit-page">
    <a class="back-link" href="{{ route('owner') }}">&larr; Kembali ke Owner</a>

    <section class="edit-panel" aria-labelledby="editTitle">
        <h1 id="editTitle">Edit Portofolio</h1>
        <p class="intro">Perbarui informasi portofolio Anda. Foto lama tetap digunakan jika tidak memilih foto baru.</p>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="portfolio-form" action="{{ route('experiences.update', $experience) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label for="judul">Judul</label>
                <input id="judul" type="text" name="judul" value="{{ old('judul', $experience->judul) }}" required>
            </div>

            <div class="form-field">
                <label for="title">Posisi &amp; Durasi</label>
                <input id="title" type="text" name="title" value="{{ old('title', $experience->title) }}" required>
            </div>

            <div class="form-field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="Pengalaman Kerja" @selected(old('kategori', $experience->kategori) === 'Pengalaman Kerja')>Pengalaman Kerja</option>
                    <option value="Prestasi" @selected(old('kategori', $experience->kategori) === 'Prestasi')>Prestasi</option>
                    <option value="Project" @selected(old('kategori', $experience->kategori) === 'Project')>Project</option>
                </select>
            </div>

            <div class="form-field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $experience->deskripsi) }}</textarea>
            </div>

            @if ($experience->foto)
                <div class="form-field">
                    <label>Foto saat ini</label>
                    <img class="current-photo" src="{{ asset('storage/' . $experience->foto) }}" alt="Foto {{ $experience->judul }}">
                </div>
            @endif

            <div class="form-field">
                <label for="foto">Ganti Foto</label>
                <input id="foto" type="file" name="foto" accept="image/*">
                <small class="field-hint">Opsional · JPG, PNG, atau GIF · Maksimal 100 MB</small>
            </div>

            <div class="form-actions">
                <a class="cancel-button" href="{{ route('owner') }}">Batal</a>
                <button class="submit-button" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
