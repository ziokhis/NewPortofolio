<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portofolio Fernanda Ziyad</title>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
<style>
    :root {
        --bg: #f7f8f7;
        --surface: #fff;
        --ink: #23302d;
        --muted: #56645f;
        --sage: #4d6a62;
        --soft: #dfe8e4;
        --line: #dce3e0;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: "Archivo",sans-serif;
        background: var(--bg);
        color: var(--ink);
        line-height: 1.7;
    }

    h1,
    h2 {
        font-family: "Newsreader",serif;
        font-weight: 500;
        line-height: 1.2;
    }

    a {
        color: inherit;
        text-decoration: none;
    }

    a:hover {
        color: var(--sage);
    }

    :focus-visible {
        outline: 2px solid var(--sage);
        outline-offset: 3px;
    }

    .wrap {
        max-width: 1060px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .navbar {
        border-bottom: 1px solid var(--line);
        background: var(--surface);
        position: sticky;
        top: 0;
        z-index: 5;
    }

    .navbar .wrap {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        padding-top: 18px;
        padding-bottom: 18px;
    }

    .brand {
        font-family: "Newsreader",serif;
        font-size: 22px;
    }

    .navbar ul {
        display: flex;
        gap: 28px;
        list-style: none;
        font-size: 14px;
        font-weight: 500;
    }

    .hero {
        display: grid;
        grid-template-columns: 1fr 280px;
        gap: 72px;
        align-items: center;
        padding-top: 88px;
        padding-bottom: 88px;
    }

    .hero h1 {
        font-size: clamp(40px,6vw,62px);
    }

    .hero p {
        margin-top: 22px;
        max-width: 58ch;
        color: var(--muted);
    }

    .hero img {
        display: block;
        width: 100%;
        aspect-ratio: 4/5;
        object-fit: cover;
        border: 6px solid var(--surface);
        border-radius: 24px;
        box-shadow: 0 18px 40px rgba(35, 48, 45, 0.14);
    }

    section {
        scroll-margin-top: 80px;
    }

    .row {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 48px;
        padding-top: 64px;
        padding-bottom: 64px;
        border-top: 1px solid var(--line);
    }

    .row h2,
    .work-head h2,
    .kontak h2 {
        font-size: 32px;
    }

    .row .text {
        max-width: 68ch;
        color: var(--muted);
    }

    .edu {
        list-style: none;
    }

    .edu li {
        display: grid;
        grid-template-columns: 120px 1fr;
        gap: 20px;
        padding: 18px 0;
        border-bottom: 1px solid var(--line);
    }

    .edu li:first-child {
        padding-top: 4px;
    }

    .edu time {
        color: var(--sage);
        font-weight: 600;
        font-size: 14px;
    }

    .edu span {
        display: block;
        color: var(--muted);
        font-size: 14px;
    }

    .work-head {
        border-top: 1px solid var(--line);
        padding-top: 64px;
        margin-bottom: 32px;
    }

    .semua-pengalaman {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 24px;
        padding-bottom: 88px;
        align-items: start;
    }

    .portfolio-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 8px;
        overflow: hidden;
    }

    .portfolio-card-media {
        display: grid;
        place-items: center;
        aspect-ratio: 16/10;
        background: var(--soft);
        color: var(--muted);
        font-size: 13px;
    }

    .portfolio-card-media {
        overflow: hidden;
        position: relative;
    }

    .photo-preview-button {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 0;
        border: 0;
        background: none;
        cursor: zoom-in;
        overflow: hidden;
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

    .photo-preview-button img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .portfolio-card-content {
        padding: 20px;
    }

    .portfolio-card-category {
        color: var(--sage);
        font-size: 13px;
        font-weight: 600;
    }

    .portfolio-card h3 {
        font-family: "Newsreader",serif;
        font-weight: 500;
        font-size: 23px;
        line-height: 1.3;
        margin-top: 4px;
    }

    .portfolio-card-subtitle {
        color: var(--muted);
        font-size: 14px;
    }

    details {
        margin-top: 16px;
        border-top: 1px solid var(--line);
        padding-top: 12px;
    }

    summary {
        cursor: pointer;
        color: var(--sage);
        font-size: 14px;
        font-weight: 600;
    }

    details p {
        margin-top: 10px;
        color: var(--muted);
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .empty-portfolio {
        grid-column: 1/-1;
        text-align: center;
        padding: 32px;
        border: 1px dashed var(--line);
        color: var(--muted);
    }

    .kontak {
        background: var(--soft);
        padding: 72px 0;
    }

    .kontak-list {
        list-style: none;
        display: grid;
        grid-template-columns: repeat(3,1fr);
        gap: 24px;
        margin-top: 28px;
    }

    .kontak-list a {
        display: block;
        border-top: 1px solid #b7c8c1;
        padding-top: 14px;
        overflow-wrap: anywhere;
    }

    .kontak-list small {
        display: block;
        color: var(--muted);
    }

    footer {
        display: flex;
        justify-content: space-between;
        padding-top: 20px;
        padding-bottom: 20px;
        font-size: 13px;
        color: var(--muted);
    }

    .photo-preview-modal {
        margin: auto;
        width: min(900px,calc(100vw - 32px));
        padding: 12px;
        border: 0;
        border-radius: 8px;
    }

    .photo-preview-modal::backdrop {
        background: rgba(35,48,45,.65);
    }

    .photo-preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        gap: 12px;
    }

    .photo-preview-header h2 {
        font-size: 20px;
    }

    .photo-preview-close {
        width: 40px;
        height: 40px;
        border: 1px solid var(--line);
        border-radius: 50%;
        background: var(--bg);
        font-size: 20px;
        cursor: pointer;
    }

    #photoPreviewImage {
        display: block;
        width: 100%;
        max-height: 75vh;
        object-fit: contain;
    }

    @media (max-width:820px) {
        .hero {
            grid-template-columns: 1fr;
            gap: 36px;
            padding-top: 48px;
            padding-bottom: 56px;
        }
        .hero img {
            max-width: 240px;
            justify-self: center;
        }
        .row {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .semua-pengalaman {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }
        .kontak-list {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width:560px) {
        .semua-pengalaman {
            grid-template-columns: 1fr;
        }
        .edu li {
            grid-template-columns: 1fr;
            gap: 4px;
        }
        .navbar {
            position: static;
        }
    }

    @media (prefers-reduced-motion:reduce) {
        html {
            scroll-behavior: auto;
        }
    }

    .brand-group {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .btn-owner {
        display: inline-block;
        padding: 6px 18px;
        background: var(--sage);
        color: #fff;
        border: 1px solid var(--sage);
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: transform .2s ease,box-shadow .2s ease,background-color .2s ease;
    }

    .btn-owner:hover {
        color: #fff;
        background: #3d554e;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(35,48,45,.2);
    }

    .btn-owner:active {
        transform: scale(.95);
        box-shadow: none;
    }

    .owner-pin-modal {
        width: min(420px, calc(100vw - 32px));
        margin: auto;
        padding: 0;
        border: 1px solid #e4e8e6;
        border-radius: 18px;
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.18);
    }

    .owner-pin-modal::backdrop {
        background: rgba(20, 20, 20, 0.48);
        backdrop-filter: blur(3px);
    }

    .owner-pin-header {
        padding: 24px 24px 8px;
    }

    .owner-pin-header h2 {
        margin: 0;
        color: #263530;
        font-size: 22px;
    }

    .owner-pin-header p {
        margin: 7px 0 0;
        color: #6b7471;
        font-size: 14px;
    }

    .owner-pin-form {
        display: grid;
        gap: 16px;
        padding: 16px 24px 24px;
    }

    .owner-pin-field {
        display: grid;
        gap: 7px;
    }

    .owner-pin-field label {
        color: #4c5a56;
        font-size: 13px;
        font-weight: 700;
    }

    .owner-pin-field input {
        width: 100%;
        box-sizing: border-box;
        min-height: 46px;
        padding: 10px 12px;
        border: 1px solid #d6ddda;
        border-radius: 10px;
        font-size: 16px;
        letter-spacing: 0.3em;
        text-align: center;
    }

    .owner-pin-error {
        margin: 0;
        padding: 10px 12px;
        color: #842029;
        background: #fff1f1;
        border: 1px solid #f1cccc;
        border-radius: 9px;
        font-size: 13px;
    }

    .owner-pin-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .owner-pin-actions button {
        min-height: 40px;
        padding: 8px 14px;
        border: 1px solid transparent;
        border-radius: 9px;
        cursor: pointer;
    }

    .owner-pin-cancel {
        color: #444;
        background: #f1f1f1;
    }

    .owner-pin-submit {
        color: #fff;
        background: var(--sage);
    }

    /* Animasi saat scroll */
    .reveal {
        opacity: 0;
        transform: translateY(36px);
        transition: opacity .7s ease, transform .7s ease;
        transition-delay: var(--delay, 0s);
    }

    .reveal.show {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion:reduce) {
        .btn-owner {
            transition: none;
        }
    }
</style>
</head>
<body>
<nav class="navbar">
  <div class="wrap">
    <div class="brand-group">
      <a class="brand" href="#">Fernanda Ziyad</a>
      <button class="btn-owner" id="openOwnerPinButton" type="button">Owner</button>
    </div>
    <ul>
      <li><a href="#tentang">Tentang</a></li>
      <li><a href="#proyek">Proyek & Pengalaman</a></li>
      <li><a href="#kontak">Kontak</a></li>
    </ul>
  </div>
</nav>

<header class="wrap hero">
  <div>
    <h1>Portofolio<br>Fernanda Ziyad</h1>
    <p>Kenali perjalanan profesional saya melalui latar belakang pendidikan, pengalaman kerja, serta berbagai karya dan proyek yang telah saya kembangkan.</p>
  </div>
  <img src="{{ asset('image/Pas-Foto.jpeg') }}" alt="Foto Fernanda Ziyad">
</header>

<section id="tentang" class="wrap row">
  <h2>Tentang Saya</h2>
  <p class="text">{{ $profileSetting->about_text }}</p>
</section>

<section class="wrap row">
  <h2>Pendidikan</h2>
  <ul class="edu">
    @forelse ($education as $item)
      <li>
        <time>{{ $item->period }}</time>
        <div>
          {{ $item->institution }}
          @if ($item->program)
            <span>{{ $item->program }}</span>
          @endif
        </div>
      </li>
    @empty
      <li><div>Informasi pendidikan belum tersedia.</div></li>
    @endforelse
  </ul>
</section>

<section id="proyek" class="wrap">
  <div class="work-head"><h2>Pengalaman & Prestasi</h2></div>
  <div class="semua-pengalaman">
    @forelse ($data as $item)
      <article class="portfolio-card">
        <div class="portfolio-card-media">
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
            <span>Foto belum tersedia</span>
          @endif
        </div>
        <div class="portfolio-card-content">
          <p class="portfolio-card-category">{{ $item->kategori }}</p>
          <h3>{{ $item->judul }}</h3>
          <p class="portfolio-card-subtitle">{{ $item->title }}</p>
          <details>
            <summary>Lihat detail</summary>
            <p>{{ $item->deskripsi }}</p>
          </details>
        </div>
      </article>
    @empty
      <p class="empty-portfolio">Belum ada data portofolio.</p>
    @endforelse
  </div>
</section>

<section id="kontak" class="kontak">
  <div class="wrap">
    <h2>Kontak</h2>
    <ul class="kontak-list">
      @if ($profileSetting->contact_email)
        <li><a href="mailto:{{ $profileSetting->contact_email }}"><small>Email</small>{{ $profileSetting->contact_email }}</a></li>
      @endif
      @if ($profileSetting->instagram_handle)
        <li><a href="https://instagram.com/{{ ltrim($profileSetting->instagram_handle, '@') }}" target="_blank" rel="noopener"><small>Instagram</small>{{ '@'.ltrim($profileSetting->instagram_handle, '@') }}</a></li>
      @endif
      @if ($profileSetting->whatsapp_number)
        <li><a href="https://wa.me/{{ preg_replace('/\D+/', '', $profileSetting->whatsapp_number) }}" target="_blank" rel="noopener"><small>WhatsApp</small>{{ $profileSetting->whatsapp_number }}</a></li>
      @endif
    </ul>
  </div>
</section>

<dialog id="photoPreviewModal" class="photo-preview-modal" aria-labelledby="photoPreviewTitle">
  <div class="photo-preview-header">
    <h2 id="photoPreviewTitle">Preview Foto</h2>
    <button class="photo-preview-close" type="button" aria-label="Tutup preview foto">&times;</button>
  </div>
  <img id="photoPreviewImage" src="" alt="">
</dialog>

<dialog id="ownerPinModal" class="owner-pin-modal" aria-labelledby="ownerPinTitle">
  <div class="owner-pin-header">
    <h2 id="ownerPinTitle">Masukkan PIN Owner</h2>
    <p id="ownerPinDescription">Verifikasi PIN untuk masuk ke halaman Owner.</p>
  </div>
  <form class="owner-pin-form" id="ownerPinForm" action="{{ route('owner.pin.verify') }}" method="post">
    @csrf
    <div class="owner-pin-field">
      <label for="ownerPin">PIN (4–6 digit)</label>
      <input id="ownerPin" type="password" name="pin" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="current-password" required>
    </div>
    <p class="owner-pin-error" id="ownerPinError" role="alert" hidden></p>
    <div class="owner-pin-actions">
      <button class="owner-pin-cancel" type="button" id="cancelOwnerPin">Batal</button>
      <button class="owner-pin-submit" type="submit">Masuk</button>
    </div>
  </form>
</dialog>

<script>
  const modal = document.getElementById('photoPreviewModal');
  const image = document.getElementById('photoPreviewImage');
  const title = document.getElementById('photoPreviewTitle');

  document.querySelectorAll('[data-photo-preview]').forEach((button) => {
    button.addEventListener('click', () => {
      image.src = button.dataset.photoPreview;
      image.alt = `Foto ${button.dataset.photoTitle}`;
      title.textContent = button.dataset.photoTitle;
      modal.showModal();
    });
  });

  document.querySelector('.photo-preview-close').addEventListener('click', () => modal.close());
  modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
  modal.addEventListener('close', () => { image.src = ''; image.alt = ''; });

  const ownerPinModal = document.getElementById('ownerPinModal');
  const ownerPinForm = document.getElementById('ownerPinForm');
  const ownerPinInput = document.getElementById('ownerPin');
  const ownerPinError = document.getElementById('ownerPinError');

  document.getElementById('openOwnerPinButton').addEventListener('click', () => {
    ownerPinError.hidden = true;
    ownerPinError.textContent = '';
    ownerPinForm.reset();
    ownerPinModal.showModal();
    ownerPinInput.focus();
  });

  document.getElementById('cancelOwnerPin').addEventListener('click', () => {
    ownerPinModal.close();
  });

  ownerPinModal.addEventListener('click', (event) => {
    if (event.target === ownerPinModal) {
      ownerPinModal.close();
    }
  });

  ownerPinForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    ownerPinError.hidden = true;

    try {
      const response = await fetch(ownerPinForm.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': ownerPinForm.querySelector('[name="_token"]').value,
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: new FormData(ownerPinForm),
      });
      const result = await response.json();

      if (!response.ok) {
        ownerPinError.textContent = result.message || 'PIN tidak berhasil diverifikasi.';
        ownerPinError.hidden = false;
        return;
      }

      window.location.href = @json(route('owner'));
    } catch (error) {
      ownerPinError.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
      ownerPinError.hidden = false;
    }
  });
</script>

<script>
  const motionOk = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (motionOk && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
        } else if (entry.boundingClientRect.top > 0) {
          entry.target.classList.remove('show');
        }
      });
    }, { threshold: 0.1 });

    const targets = '.brand, .hero h1, .hero p, .hero img, .row h2, .row .text, .edu li, .work-head h2, .portfolio-card, .empty-portfolio, .kontak h2, .kontak-list li';

    document.querySelectorAll(targets).forEach((element) => {
      const index = Array.from(element.parentElement.children).indexOf(element);
      element.style.setProperty('--delay', `${(index % 3) * 0.12}s`);
      element.classList.add('reveal');
      observer.observe(element);
    });
  }
</script>
</body>
</html>