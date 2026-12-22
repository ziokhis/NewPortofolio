<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Portofolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f8f7;
            --surface: #ffffff;
            --ink: #23302d;
            --muted: #56645f;
            --sage: #4d6a62;
            --sage-dark: #3d554e;
            --soft: #dfe8e4;
            --line: #dce3e0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 48px 20px;
            color: var(--ink);
            background: var(--bg);
            font-family: "Archivo", sans-serif;
            line-height: 1.7;
        }

        h1,
        h2,
        h3 {
            font-family: "Newsreader", serif;
            font-weight: 500;
        }

        .owner-page {
            width: min(100%, 1060px);
            margin: 0 auto;
        }

        .owner-page h1 {
            margin-bottom: 8px;
            font-size: clamp(30px, 5vw, 42px);
            line-height: 1.2;
        }

        .owner-page > p {
            margin: 0 0 24px;
            color: var(--muted);
        }

        .owner-page > p.success-message,
        .success-message {
            margin-bottom: 20px;
            padding: 12px 16px;
            color: var(--ink);
            background: var(--soft);
            border: 1px solid #c5d6cf;
            border-radius: 8px;
        }

        .owner-page > p.pin-notice {
            margin: 0 0 20px;
            padding: 12px 16px;
            color: #6f5a2c;
            background: #f8f3e6;
            border: 1px solid #e8dcbc;
            border-radius: 8px;
        }

        .owner-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 36px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--line);
        }

        button {
            min-height: 44px;
            padding: 10px 20px;
            border: 1px solid transparent;
            border-radius: 999px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:active {
            transform: scale(0.97);
        }

        .home-link {
            padding: 9px 18px;
            color: var(--sage);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .manage-pin-button {
            color: var(--sage);
            background: var(--surface);
            border-color: var(--line);
        }

        .home-link:hover,
        .manage-pin-button:hover {
            background: var(--soft);
        }

        .open-modal-button,
        .submit-button,
        .show-all-button {
            color: #fff;
            background: var(--sage);
        }

        .open-modal-button:hover,
        .submit-button:hover,
        .show-all-button:hover {
            background: var(--sage-dark);
        }

        .home-link:hover,
        .manage-pin-button:hover,
        .open-modal-button:hover,
        .submit-button:hover,
        .show-all-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(35, 48, 45, 0.18);
        }

        .portfolio-modal {
            width: min(560px, calc(100vw - 32px));
            max-height: min(88vh, 760px);
            margin: auto;
            padding: 0;
            overflow: auto;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.18);
        }

        .portfolio-modal[open] {
            animation: modal-enter 220ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .portfolio-modal::backdrop {
            background: rgba(35, 48, 45, 0.6);
            backdrop-filter: blur(3px);
        }

        .portfolio-modal[open]::backdrop {
            animation: backdrop-enter 220ms ease-out both;
        }

        .modal-header {
            padding: 26px 28px 8px;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 28px;
            line-height: 1.3;
        }

        .modal-header p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .portfolio-form {
            display: grid;
            gap: 18px;
            padding: 16px 28px 28px;
        }

        .owner-content-management {
            display: grid;
            gap: 24px;
            margin: 36px 0;
        }

        .owner-content-section {
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
        }

        .owner-content-section h2 {
            margin: 0;
            font-size: 26px;
        }

        .owner-content-section > p {
            margin: 4px 0 20px;
            color: var(--muted);
        }

        .owner-content-form {
            display: grid;
            gap: 16px;
        }

        .education-list {
            display: grid;
            gap: 14px;
            margin: 20px 0 28px;
        }

        .education-item {
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .education-item h3,
        .education-create-heading {
            margin: 0 0 12px;
            font-size: 20px;
        }

        .education-edit-form {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .education-form-actions {
            display: flex;
            grid-column: 1 / -1;
            justify-content: flex-end;
            gap: 10px;
        }

        .delete-education-button {
            color: #9c2f35;
            background: #fff1f1;
            border-color: #f1cccc;
        }

        .delete-education-button:hover {
            background: #ffe4e4;
        }

        .field-error {
            color: #842029;
            font-size: 12px;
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
            color: var(--ink);
            background: var(--surface);
            border: 1px solid #cdd7d3;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
        }

        .form-field textarea {
            min-height: 112px;
            resize: vertical;
        }

        .form-field input:focus,
        .form-field select:focus,
        .form-field textarea:focus {
            border-color: var(--sage);
            outline: none;
            box-shadow: 0 0 0 3px var(--soft);
        }

        .form-field input[type="file"] {
            padding: 8px;
        }

        .field-hint {
            color: var(--muted);
            font-size: 12px;
        }

        .portfolio-list {
            margin-top: 48px;
            padding-top: 40px;
            border-top: 1px solid var(--line);
        }

        .portfolio-list-header {
            margin-bottom: 22px;
        }

        .portfolio-list-header h2 {
            margin: 0;
            font-size: clamp(26px, 4vw, 32px);
            line-height: 1.25;
        }

        .portfolio-list-header p {
            margin: 6px 0 0;
            color: var(--muted);
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .card-item {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            transition: box-shadow 0.2s ease;
        }

        .card-item:hover {
            box-shadow: 0 10px 24px rgba(35, 48, 45, 0.08);
        }

        .card-media {
            display: grid;
            width: 100%;
            aspect-ratio: 16 / 10;
            place-items: center;
            overflow: hidden;
            position: relative;
            background: var(--soft);
        }

        .card-media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-preview-button {
            position: relative;
            display: block;
            width: 100%;
            height: 100%;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            cursor: zoom-in;
            overflow: hidden;
        }

        .photo-preview-button:focus-visible {
            outline: 3px solid var(--sage);
            outline-offset: -3px;
        }

        .photo-preview-hint {
            position: absolute;
            right: 12px;
            bottom: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            color: #fff;
            background: rgba(35, 48, 45, 0.88);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            pointer-events: none;
        }

        .photo-preview-hint svg {
            width: 15px;
            height: 15px;
            flex: 0 0 15px;
        }

        .photo-preview-button:hover .photo-preview-hint {
            background: var(--sage);
        }

        .photo-preview-modal {
            width: min(900px, calc(100vw - 32px));
            max-height: calc(100vh - 32px);
            padding: 12px;
            overflow: hidden;
        }

        .photo-preview-modal img {
            display: block;
            width: 100%;
            max-height: calc(100vh - 96px);
            border-radius: 8px;
            object-fit: contain;
            background: #111;
        }

        .photo-preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 4px 4px 12px;
        }

        .photo-preview-header h2 {
            margin: 0;
            font-size: 20px;
        }

        .photo-preview-close {
            flex: 0 0 auto;
            min-width: 42px;
            min-height: 42px;
            padding: 0;
            color: var(--ink);
            background: var(--bg);
            border-color: var(--line);
            border-radius: 50%;
            font-size: 20px;
        }

        .photo-placeholder {
            color: var(--muted);
            font-size: 13px;
        }

        .card-content {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
        }

        .card-category {
            margin: 0 0 4px;
            color: var(--sage);
            font-size: 13px;
            font-weight: 600;
        }

        .card-content h3 {
            width: 100%;
            margin: 0;
            overflow-wrap: anywhere;
            font-size: 22px;
            line-height: 1.35;
        }

        .card-subtitle {
            width: 100%;
            margin: 4px 0 16px;
            overflow-wrap: anywhere;
            color: var(--muted);
            font-size: 14px;
        }

        .card-details {
            width: 100%;
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--line);
        }

        .card-details summary {
            color: var(--sage);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .card-details p {
            margin: 12px 0 0;
            color: var(--muted);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .card-actions {
            display: flex;
            width: 100%;
            gap: 10px;
            margin-top: 18px;
        }

        .card-actions a,
        .card-actions button {
            display: inline-flex;
            min-height: 40px;
            flex: 1;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .edit-card-button {
            color: var(--sage);
            background: var(--soft);
        }

        .delete-card-form {
            display: flex;
            flex: 1;
        }

        .delete-card-button {
            width: 100%;
            color: #8a4a4a;
            background: #f8eeee;
        }

        .delete-card-button:hover {
            background: #f1e0e0;
        }

        .pin-error,
        .form-errors {
            padding: 12px 16px;
            color: #842029;
            background: #f8eeee;
            border: 1px solid #ead8d8;
            border-radius: 8px;
            font-size: 14px;
        }

        .pin-error {
            margin: 0;
        }

        .pin-error:empty {
            display: none;
        }

        .pin-modal-copy {
            margin: 0;
        }

        .pin-input {
            letter-spacing: 0.3em;
            text-align: center;
        }

        .show-all-button {
            display: block;
            margin: 26px auto 0;
        }

        .empty-portfolio {
            grid-column: 1 / -1;
            margin: 0;
            padding: 24px;
            color: var(--muted);
            text-align: center;
            background: var(--surface);
            border: 1px dashed var(--line);
            border-radius: 8px;
        }

        [hidden] {
            display: none !important;
        }

        .form-errors {
            margin: 8px 28px 0;
        }

        .form-errors ul {
            margin: 0;
            padding-left: 20px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 4px;
        }

        .close-modal-button {
            color: var(--ink);
            background: var(--bg);
            border-color: var(--line);
        }

        .close-modal-button:hover {
            background: var(--soft);
        }

        @keyframes modal-enter {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes backdrop-enter {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 32px 16px;
            }

            .owner-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .card-container {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .modal-header {
                padding: 22px 20px 8px;
            }

            .portfolio-form {
                gap: 15px;
                padding: 14px 20px 22px;
            }

            .owner-content-section {
                padding: 18px;
            }

            .education-edit-form {
                grid-template-columns: 1fr;
            }

            .form-errors {
                margin-right: 20px;
                margin-left: 20px;
            }
        }

        @media (min-width: 521px) and (max-width: 900px) {
            .card-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            button,
            .home-link,
            .card-item,
            .portfolio-modal[open],
            .portfolio-modal[open]::backdrop {
                animation: none;
                transition: none;
            }
        }
    </style>
</head>
<body>
<main class="owner-page">
    <div class="owner-toolbar">
        <a class="home-link" href="{{ route('home') }}">&larr; Kembali ke Home</a>
        <button class="manage-pin-button" id="managePinButton" type="button">
            {{ $pinConfigured ? 'Ubah PIN Owner' : 'Atur PIN Owner' }}
        </button>
    </div>

    <h1>Selamat Datang di Halaman Pemilik</h1>
    <p>Di halaman ini, Anda bisa menambahkan dan menghapus pengalaman kerja, prestasi, dan project yang telah Anda lakukan.</p>

    @unless ($pinConfigured)
        <p class="pin-notice" role="status">Atur PIN owner terlebih dahulu sebelum menambah, mengedit, atau menghapus portofolio.</p>
    @endunless

    @if (session('success'))
        <p class="success-message" role="status">{{ session('success') }}</p>
    @endif

    <div class="owner-content-management">
        <section class="owner-content-section" aria-labelledby="profileSettingsTitle">
            <h2 id="profileSettingsTitle">Tentang Saya & Kontak</h2>
            <p>Perubahan di sini akan langsung ditampilkan di halaman Home.</p>

            <form class="owner-content-form" action="{{ route('owner.profile-settings.update') }}" method="post" data-pin-protected>
                @csrf
                @method('PUT')

                <div class="form-field">
                    <label for="aboutText">Tentang Saya</label>
                    <textarea id="aboutText" name="about_text" rows="5" maxlength="5000">{{ old('about_text', $profileSetting->about_text) }}</textarea>
                    @if ($errors->has('about_text'))
                        <small class="field-error" role="alert">{{ $errors->first('about_text') }}</small>
                    @endif
                </div>

                <div class="form-field">
                    <label for="contactEmail">Email</label>
                    <input id="contactEmail" type="email" name="contact_email" value="{{ old('contact_email', $profileSetting->contact_email) }}" maxlength="255">
                    @if ($errors->has('contact_email'))
                        <small class="field-error" role="alert">{{ $errors->first('contact_email') }}</small>
                    @endif
                </div>

                <div class="form-field">
                    <label for="instagramHandle">Username Instagram</label>
                    <input id="instagramHandle" type="text" name="instagram_handle" value="{{ old('instagram_handle', $profileSetting->instagram_handle) }}" maxlength="30" placeholder="contoh: frnziyad_">
                    @if ($errors->has('instagram_handle'))
                        <small class="field-error" role="alert">{{ $errors->first('instagram_handle') }}</small>
                    @endif
                </div>

                <div class="form-field">
                    <label for="whatsappNumber">Nomor WhatsApp</label>
                    <input id="whatsappNumber" type="tel" name="whatsapp_number" value="{{ old('whatsapp_number', $profileSetting->whatsapp_number) }}" maxlength="40" placeholder="contoh: +62 831-6311-4474">
                    <small class="field-hint">Gunakan kode negara agar tautan WhatsApp berfungsi, misalnya +62.</small>
                    @if ($errors->has('whatsapp_number'))
                        <small class="field-error" role="alert">{{ $errors->first('whatsapp_number') }}</small>
                    @endif
                </div>

                <div>
                    <button class="submit-button" type="submit">Simpan Profil & Kontak</button>
                </div>
            </form>
        </section>

        <section class="owner-content-section" aria-labelledby="educationTitle">
            <h2 id="educationTitle">Pendidikan</h2>
            <p>Tambah, ubah, atau hapus riwayat pendidikan yang tampil di Home.</p>

            <div class="education-list">
                @forelse ($education as $item)
                    <article class="education-item">
                        <form class="education-edit-form" action="{{ route('owner.education.update', $item) }}" method="post" data-pin-protected>
                            @csrf
                            @method('PUT')

                            <div class="form-field">
                                <label for="educationInstitution{{ $item->id }}">Institusi</label>
                                <input id="educationInstitution{{ $item->id }}" type="text" name="education[{{ $item->id }}][institution]" value="{{ old('education.'.$item->id.'.institution', $item->institution) }}" maxlength="255" required>
                                @if ($errors->has('education.'.$item->id.'.institution'))
                                    <small class="field-error" role="alert">{{ $errors->first('education.'.$item->id.'.institution') }}</small>
                                @endif
                            </div>

                            <div class="form-field">
                                <label for="educationProgram{{ $item->id }}">Jurusan / Program</label>
                                <input id="educationProgram{{ $item->id }}" type="text" name="education[{{ $item->id }}][program]" value="{{ old('education.'.$item->id.'.program', $item->program) }}" maxlength="255">
                                @if ($errors->has('education.'.$item->id.'.program'))
                                    <small class="field-error" role="alert">{{ $errors->first('education.'.$item->id.'.program') }}</small>
                                @endif
                            </div>

                            <div class="form-field">
                                <label for="educationPeriod{{ $item->id }}">Tahun</label>
                                <input id="educationPeriod{{ $item->id }}" type="text" name="education[{{ $item->id }}][period]" value="{{ old('education.'.$item->id.'.period', $item->period) }}" maxlength="100" required>
                                @if ($errors->has('education.'.$item->id.'.period'))
                                    <small class="field-error" role="alert">{{ $errors->first('education.'.$item->id.'.period') }}</small>
                                @endif
                            </div>

                            <div class="education-form-actions">
                                <button class="submit-button" type="submit">Simpan Pendidikan</button>
                            </div>
                        </form>

                        <form action="{{ route('owner.education.destroy', $item) }}" method="post" data-pin-protected onsubmit="return confirm('Yakin ingin menghapus data pendidikan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="delete-education-button" type="submit">Hapus Pendidikan</button>
                        </form>
                    </article>
                @empty
                    <p class="empty-portfolio">Belum ada data pendidikan.</p>
                @endforelse
            </div>

            <h3 class="education-create-heading">Tambah Pendidikan</h3>
            <form class="owner-content-form" action="{{ route('owner.education.store') }}" method="post" data-pin-protected>
                @csrf

                <div class="form-field">
                    <label for="newEducationInstitution">Institusi</label>
                    <input id="newEducationInstitution" type="text" name="institution" value="{{ old('institution') }}" maxlength="255" required>
                    @if ($errors->has('institution'))
                        <small class="field-error" role="alert">{{ $errors->first('institution') }}</small>
                    @endif
                </div>

                <div class="form-field">
                    <label for="newEducationProgram">Jurusan / Program</label>
                    <input id="newEducationProgram" type="text" name="program" value="{{ old('program') }}" maxlength="255">
                    @if ($errors->has('program'))
                        <small class="field-error" role="alert">{{ $errors->first('program') }}</small>
                    @endif
                </div>

                <div class="form-field">
                    <label for="newEducationPeriod">Tahun</label>
                    <input id="newEducationPeriod" type="text" name="period" value="{{ old('period') }}" maxlength="100" placeholder="Contoh: 2023–2026" required>
                    @if ($errors->has('period'))
                        <small class="field-error" role="alert">{{ $errors->first('period') }}</small>
                    @endif
                </div>

                <div>
                    <button class="submit-button" type="submit">Tambah Pendidikan</button>
                </div>
            </form>
        </section>
    </div>

<button class="open-modal-button" type="button" onclick="document.getElementById('modalCreate').showModal()">
    + Tambah Data
</button>

<dialog id="modalCreate" class="portfolio-modal" aria-labelledby="modalCreateTitle" data-reopen="{{ $errors->has('judul') || $errors->has('title') || $errors->has('kategori') || $errors->has('deskripsi') || $errors->has('foto') ? 'true' : 'false' }}">
    <div class="modal-header">
        <h2 id="modalCreateTitle">Tambah Portofolio</h2>
        <p>Isi detail pengalaman, prestasi, atau project Anda.</p>
    </div>

    @if ($errors->has('judul') || $errors->has('title') || $errors->has('kategori') || $errors->has('deskripsi') || $errors->has('foto'))
        <div class="form-errors" role="alert">
            <ul>
                @foreach (['judul', 'title', 'kategori', 'deskripsi', 'foto'] as $field)
                    @foreach ($errors->get($field) as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    @endif

    <form class="portfolio-form" action="{{ route('store-owner') }}" method="post" enctype="multipart/form-data" data-pin-protected>
        @csrf

        <div class="form-field">
            <label for="judul">Judul</label>
            <input id="judul" type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: PT ABC / Juara 1 Makan" required>
        </div>

        <div class="form-field">
            <label for="title">Posisi & Durasi</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Crew Store | 2023 - Sekarang" required>
        </div>

        <div class="form-field">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="" disabled @selected(old('kategori') === null)>Pilih kategori</option>
                <option value="Pengalaman Kerja" @selected(old('kategori') === 'Pengalaman Kerja')>Pengalaman Kerja</option>
                <option value="Prestasi" @selected(old('kategori') === 'Prestasi')>Prestasi</option>
                <option value="Project" @selected(old('kategori') === 'Project')>Project</option>
            </select>
        </div>

        <div class="form-field">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Ceritakan pengalaman atau project Anda secara singkat..." required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-field">
            <label for="foto">Foto</label>
            <input id="foto" type="file" name="foto" accept="image/*">
            <small class="field-hint">Opsional · JPG, PNG, atau GIF · Maksimal 100 MB</small>
        </div>

        <div class="modal-actions">
            <button class="close-modal-button" type="button" onclick="document.getElementById('modalCreate').close()">
                Tutup
            </button>

            <button class="submit-button" type="submit">Simpan</button>
        </div>
    </form>
</dialog>

<section class="portfolio-list" aria-labelledby="portfolioListTitle">
    <div class="portfolio-list-header">
        <h2 id="portfolioListTitle">Portofolio Saya</h2>
        <p>{{ $data->count() }} data portofolio</p>
    </div>

    <div class="card-container" id="portfolioCards">
        @forelse ($data as $item)
            <article class="card-item" @if ($loop->iteration > 6) hidden @endif>
                <div class="card-media">
                    @if ($item->foto)
                        <button class="photo-preview-button" type="button" data-photo-preview="{{ asset('storage/' . $item->foto) }}" data-photo-title="{{ $item->judul }}" aria-label="Lihat foto {{ $item->judul }} secara besar">
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->judul }}" loading="lazy">
                            <span class="photo-preview-hint" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="10.8" cy="10.8" r="6.8"></circle>
                                    <path d="m16 16 5 5"></path>
                                </svg>
                                Perbesar foto
                            </span>
                        </button>
                    @else
                        <span class="photo-placeholder">Foto belum tersedia</span>
                    @endif
                </div>

                <div class="card-content">
                    <p class="card-category">{{ $item->kategori }}</p>
                    <h3>{{ $item->judul }}</h3>
                    <p class="card-subtitle">{{ $item->title }}</p>

                    <details class="card-details">
                        <summary>Lihat detail</summary>
                        <p>{{ $item->deskripsi }}</p>
                    </details>

                    <div class="card-actions">
                        <a class="edit-card-button" href="{{ route('experiences.edit', $item) }}" data-pin-protected>Edit</a>
                        <form class="delete-card-form" action="{{ route('experiences.destroy', $item) }}" method="post" data-pin-protected onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="delete-card-button" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="empty-portfolio">Belum ada data portofolio. Tambahkan data pertama Anda.</p>
        @endforelse
    </div>

    @if ($data->count() > 6)
        <button class="show-all-button" id="showAllCards" type="button" aria-expanded="false" aria-controls="portfolioCards">
            Lihat semuanya
        </button>
    @endif
</section>

<dialog id="photoPreviewModal" class="portfolio-modal photo-preview-modal" aria-labelledby="photoPreviewTitle">
    <div class="photo-preview-header">
        <h2 id="photoPreviewTitle">Preview Foto</h2>
        <button class="photo-preview-close" type="button" aria-label="Tutup preview foto" data-close-dialog="photoPreviewModal">&times;</button>
    </div>
    <img id="photoPreviewImage" src="" alt="">
</dialog>

<dialog id="pinVerificationModal" class="portfolio-modal" aria-labelledby="pinVerificationTitle" data-reopen="{{ session('pin_required') ? 'true' : 'false' }}">
    <div class="modal-header">
        <h2 id="pinVerificationTitle">Masukkan PIN Owner</h2>
        <p class="pin-modal-copy">PIN hanya diminta sekali selama sesi aktif.</p>
    </div>

    <form class="portfolio-form" id="pinVerificationForm" action="{{ route('owner.pin.verify') }}" method="post">
        @csrf
        <div class="form-field">
            <label for="verificationPin">PIN (4–6 digit)</label>
            <input class="pin-input" id="verificationPin" type="password" name="pin" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="one-time-code" required>
        </div>
        <p class="pin-error" data-pin-error role="alert" hidden></p>
        <div class="modal-actions">
            <button class="close-modal-button" type="button" data-close-dialog="pinVerificationModal">Batal</button>
            <button class="submit-button" type="submit">Lanjutkan</button>
        </div>
    </form>
</dialog>

<dialog id="pinSetupModal" class="portfolio-modal" aria-labelledby="pinSetupTitle">
    <div class="modal-header">
        <h2 id="pinSetupTitle">Atur PIN Owner</h2>
        <p class="pin-modal-copy">Buat PIN owner 4–6 digit. Pengaturan PIN pertama hanya tersedia dari localhost.</p>
    </div>

    <form class="portfolio-form" id="pinSetupForm" action="{{ route('owner.pin.setup') }}" method="post">
        @csrf
        <div class="form-field">
            <label for="newOwnerPin">PIN Baru</label>
            <input class="pin-input" id="newOwnerPin" type="password" name="pin" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="new-password" required>
        </div>
        <div class="form-field">
            <label for="confirmOwnerPin">Ulangi PIN Baru</label>
            <input class="pin-input" id="confirmOwnerPin" type="password" name="pin_confirmation" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="new-password" required>
        </div>
        <p class="pin-error" data-pin-error role="alert" hidden></p>
        <div class="modal-actions">
            <button class="close-modal-button" type="button" data-close-dialog="pinSetupModal">Batal</button>
            <button class="submit-button" type="submit">Simpan PIN</button>
        </div>
    </form>
</dialog>

<dialog id="pinChangeModal" class="portfolio-modal" aria-labelledby="pinChangeTitle">
    <div class="modal-header">
        <h2 id="pinChangeTitle">Ubah PIN Owner</h2>
        <p class="pin-modal-copy">Masukkan PIN baru (4–6 digit). PIN lama telah diverifikasi untuk sesi ini.</p>
    </div>

    <form class="portfolio-form" id="pinChangeForm" action="{{ route('owner.pin.update') }}" method="post">
        @csrf
        <div class="form-field">
            <label for="replacementOwnerPin">PIN Baru</label>
            <input class="pin-input" id="replacementOwnerPin" type="password" name="pin" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="new-password" required>
        </div>
        <div class="form-field">
            <label for="confirmReplacementPin">Ulangi PIN Baru</label>
            <input class="pin-input" id="confirmReplacementPin" type="password" name="pin_confirmation" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="new-password" required>
        </div>
        <p class="pin-error" data-pin-error role="alert" hidden></p>
        <div class="modal-actions">
            <button class="close-modal-button" type="button" data-close-dialog="pinChangeModal">Batal</button>
            <button class="submit-button" type="submit">Ubah PIN</button>
        </div>
    </form>
</dialog>
</main>

<script>
    const modalCreate = document.getElementById('modalCreate');
    const pinVerificationModal = document.getElementById('pinVerificationModal');
    const pinSetupModal = document.getElementById('pinSetupModal');
    const pinChangeModal = document.getElementById('pinChangeModal');
    const photoPreviewModal = document.getElementById('photoPreviewModal');
    const photoPreviewImage = document.getElementById('photoPreviewImage');
    const photoPreviewTitle = document.getElementById('photoPreviewTitle');
    const pinVerificationForm = document.getElementById('pinVerificationForm');
    const pinSetupForm = document.getElementById('pinSetupForm');
    const pinChangeForm = document.getElementById('pinChangeForm');
    const managePinButton = document.getElementById('managePinButton');
    let pinConfigured = @json($pinConfigured);
    let pinVerified = @json((bool) session('owner_pin_verified', false));
    let pendingAction = null;

    if (modalCreate.dataset.reopen === 'true') {
        modalCreate.showModal();
    }

    function openPinDialog(dialog, inputId) {
        if (!dialog.open) {
            dialog.showModal();
        }

        const input = document.getElementById(inputId);

        if (input) {
            input.focus();
        }
    }

    function requestPin(action) {
        if (pinVerified) {
            action();
            return;
        }

        pendingAction = action;

        if (pinConfigured) {
            openPinDialog(pinVerificationModal, 'verificationPin');
        } else {
            openPinDialog(pinSetupModal, 'newOwnerPin');
        }
    }

    managePinButton.addEventListener('click', () => {
        if (pinConfigured) {
            requestPin(() => openPinDialog(pinChangeModal, 'replacementOwnerPin'));
            return;
        }

        openPinDialog(pinSetupModal, 'newOwnerPin');
    });

    document.querySelectorAll('a[data-pin-protected]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (pinVerified) {
                return;
            }

            event.preventDefault();
            requestPin(() => {
                window.location.href = link.href;
            });
        });
    });

    document.querySelectorAll('form[data-pin-protected]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (pinVerified) {
                return;
            }

            event.preventDefault();
            requestPin(() => form.submit());
        });
    });

    document.querySelectorAll('[data-close-dialog]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById(button.dataset.closeDialog).close();
        });
    });

    document.querySelectorAll('[data-photo-preview]').forEach((button) => {
        button.addEventListener('click', () => {
            photoPreviewImage.src = button.dataset.photoPreview;
            photoPreviewImage.alt = `Foto ${button.dataset.photoTitle}`;
            photoPreviewTitle.textContent = button.dataset.photoTitle;
            photoPreviewModal.showModal();
        });
    });

    photoPreviewModal.addEventListener('click', (event) => {
        if (event.target === photoPreviewModal) {
            photoPreviewModal.close();
        }
    });

    photoPreviewModal.addEventListener('close', () => {
        photoPreviewImage.src = '';
        photoPreviewImage.alt = '';
    });

    [pinVerificationModal, pinSetupModal].forEach((dialog) => {
        dialog.addEventListener('close', () => {
            if (!pinVerified) {
                pendingAction = null;
            }
        });
    });

    function showStatusMessage(message) {
        let statusMessage = document.querySelector('.success-message');

        if (!statusMessage) {
            statusMessage = document.createElement('p');
            statusMessage.className = 'success-message';
            statusMessage.setAttribute('role', 'status');
            document.querySelector('.owner-page h1').after(statusMessage);
        }

        statusMessage.textContent = message;
    }

    function updateCsrfTokens(token) {
        document.querySelectorAll('input[name="_token"]').forEach((input) => {
            input.value = token;
        });
    }

    [pinVerificationForm, pinSetupForm, pinChangeForm].forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const errorMessage = form.querySelector('[data-pin-error]');
            const submitButton = form.querySelector('button[type="submit"]');

            errorMessage.hidden = true;
            errorMessage.textContent = '';
            submitButton.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                    },
                    body: new FormData(form),
                });
                const result = await response.json();

                if (!response.ok) {
                    errorMessage.textContent = result.message || 'PIN tidak dapat diproses.';
                    errorMessage.hidden = false;
                    return;
                }

                if (result.csrf_token) {
                    updateCsrfTokens(result.csrf_token);
                }

                if (form === pinVerificationForm) {
                    pinVerified = true;
                    pinVerificationModal.close();
                } else if (form === pinSetupForm) {
                    pinConfigured = true;
                    pinVerified = true;
                    const pinNotice = document.querySelector('.pin-notice');

                    if (pinNotice) {
                        pinNotice.remove();
                    }

                    managePinButton.textContent = 'Ubah PIN Owner';
                    pinSetupModal.close();
                } else {
                    pinChangeModal.close();
                }

                form.querySelectorAll('input[type="password"]').forEach((input) => {
                    input.value = '';
                });

                showStatusMessage(result.message);

                if (pendingAction) {
                    const action = pendingAction;
                    pendingAction = null;
                    action();
                }
            } catch (error) {
                errorMessage.textContent = 'Tidak dapat menghubungi server. Silakan coba lagi.';
                errorMessage.hidden = false;
            } finally {
                submitButton.disabled = false;
            }
        });
    });

    if (pinVerificationModal.dataset.reopen === 'true') {
        if (pinConfigured) {
            openPinDialog(pinVerificationModal, 'verificationPin');
        } else {
            openPinDialog(pinSetupModal, 'newOwnerPin');
        }
    }

    const showAllCardsButton = document.getElementById('showAllCards');

    if (showAllCardsButton) {
        showAllCardsButton.addEventListener('click', () => {
            const isExpanded = showAllCardsButton.getAttribute('aria-expanded') === 'true';

            document.querySelectorAll('#portfolioCards .card-item').forEach((card, index) => {
                if (index >= 6) {
                    card.hidden = isExpanded;
                }
            });

            showAllCardsButton.setAttribute('aria-expanded', String(!isExpanded));
            showAllCardsButton.textContent = isExpanded ? 'Lihat semuanya' : 'Tampilkan lebih sedikit';
        });
    }
</script>
</body>
</html>