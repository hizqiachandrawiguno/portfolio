@php
    $img = fn (string $file, string $ext = 'webp') => asset('assets/img/berries/'.$file.'.'.$ext).'?v=1';
    $hasMockup = file_exists(public_path('assets/img/berries/mockup-phone.webp'));
    $pageUrl = route('portfolio.berries');
    $pdfUrl = asset('assets/files/christmas-wrapped-in-berries-carousel.pdf');
    $system = [
        ['01-whole', '01', 'Dasar', 'Stroberi utama, lengkap dengan bijinya.', 'Ilustrasi stroberi utuh berwarna marun tua dengan biji krem di atas latar hijau tua'],
        ['02-closeup', '02', 'Close-up', 'Belahan buah dengan deretan biji.', 'Stroberi dibelah dua, memperlihatkan daging merah muda dengan lingkar biji kecil, di atas latar krem'],
        ['03-burst', '03', 'Letupan', 'Biji meletup untuk nuansa meriah.', 'Stroberi krem bermahkota daun putih dengan biji samar meletup ke luar di atas latar marun'],
        ['04-pattern', '04', 'Pola', 'Biji mengendap menjadi latar seamless untuk post dan story.', 'Pola seamless biji krem yang tersebar di atas latar hijau tua'],
    ];
    $colors = [
        ['Marun Beri', '#792928'], ['Hijau Pinus', '#203F35'], ['Hijau Tua', '#152E22'], ['Krem', '#F5ECD5'],
        ['Persik', '#E3B590'], ['Merah Muda Daging', '#E28D8D'], ['Merah Pita', '#B5303A'], ['Hijau Sage', '#A8B4A3'],
    ];
    $lines = [
        ['All I Want for Christmas Is Berries', 'Plesetan dari lagu yang semua orang kenal.'],
        ['Christmas, wrapped in Berries', 'Buahnya menjadi hadiah.'],
        ['Your cart looks better in red', 'Dorongan ringan untuk berbelanja.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Christmas, Wrapped in Berries | Hizqia Chandra Wiguno</title>
    <meta name="description" content="1 biji, 6 desain. Konsep kampanye Natal dari satu biji stroberi: ilustrasi, pola seamless, feed post, Instagram Story, dan copywriting yang menyatukannya.">
    <link rel="canonical" href="{{ $pageUrl }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="Christmas, Wrapped in Berries | Hizqia Chandra Wiguno">
    <meta property="og:description" content="1 biji, 6 desain. Bagaimana satu biji stroberi kecil menjadi kampanye Natal utuh.">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ $img('og', 'jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Feed post and Instagram Story from the Christmas, Wrapped in Berries campaign concept">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Christmas, Wrapped in Berries | Hizqia Chandra Wiguno">
    <meta name="twitter:description" content="1 biji, 6 desain. Bagaimana satu biji stroberi kecil menjadi kampanye Natal utuh.">
    <meta name="twitter:image" content="{{ $img('og', 'jpg') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/hizqia_logo_orange.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom-designer.css') }}?v=2.37.0">
    <style>
        /* palet proyek, hanya di halaman ini */
        .ber { --ber-ink: #1A1411; --ber-maroon: #792928; --ber-pine: #203F35; --ber-cream: #F5ECD5; --ber-peach: #E3B590; max-width: 1100px; color: var(--ber-ink); }
        .ber h1, .ber h2 { color: var(--ber-ink); }
        .ber h2 { font-size: clamp(1.3rem, 3vw, 1.75rem); font-weight: 700; margin-bottom: 1rem; }
        .ber section { margin-top: clamp(2.75rem, 7vw, 4.5rem); }
        .ber p { max-width: 62ch; line-height: 1.7; }
        .ber img { max-width: 100%; height: auto; display: block; }
        .ber figure { margin: 0; }
        .ber figcaption { font-size: .88rem; color: #5b4c42; margin-top: .75rem; }
        .ber-kicker { color: var(--ber-maroon); letter-spacing: .08em; }
        .ber-lede { font-size: 1.1rem; }

        .ber-hero { display: grid; gap: 2rem; align-items: center; }
        .ber-tilt { width: 100%; max-width: 420px; margin-inline: auto; transform: rotate(-2.5deg); border-radius: 14px; overflow: hidden; box-shadow: 0 22px 44px rgba(26, 20, 17, .22); }
        @media (min-width: 768px) { .ber-hero { grid-template-columns: 1.1fr .9fr; gap: 3rem; } }

        .ber-info { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1px; background: #cfc7ba; border: 1px solid #cfc7ba; border-radius: 16px; overflow: hidden; margin: 0; }
        .ber-info > div { background: var(--ber-cream); padding: 1rem 1.1rem; }
        .ber-info dt { font-size: .74rem; font-weight: 700; color: var(--ber-maroon); margin-bottom: .25rem; }
        .ber-info dd { margin: 0; font-weight: 600; font-size: .95rem; }
        @media (min-width: 768px) { .ber-info { grid-template-columns: 1.4fr .8fr 1.6fr .6fr; } }

        .ber-zoom { display: block; width: 100%; padding: 0; border: 0; background: var(--ber-cream); border-radius: 14px; overflow: hidden; cursor: zoom-in; }
        .ber-zoom img { width: 100%; }
        .ber-zoom:focus-visible { outline: 3px solid var(--ber-maroon); outline-offset: 3px; }

        .ber-seq { display: flex; align-items: center; justify-content: center; gap: clamp(.5rem, 2vw, 1.25rem); }
        .ber-seq figure { flex: 0 1 200px; min-width: 0; text-align: center; }
        .ber-seq i { color: var(--ber-maroon); font-size: 1rem; }

        .ber-grid { display: grid; gap: 1.5rem; grid-template-columns: 1fr; }
        @media (min-width: 768px) { .ber-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2rem; } }
        .ber-grid figcaption strong { display: block; color: var(--ber-ink); font-size: 1rem; }

        .ber-wide { margin-top: .75rem; }
        .ber-pair { display: grid; gap: 1.5rem; grid-template-columns: 1fr; }
        @media (min-width: 576px) { .ber-pair { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .ber-tag { display: inline-block; margin-bottom: .6rem; padding: .2rem .8rem; border-radius: 999px; background: var(--ber-cream); color: var(--ber-maroon); font-size: .78rem; font-weight: 700; }
        .ber-tag.is-final { background: var(--ber-maroon); color: var(--ber-cream); }

        .ber-swatches { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem 1rem; }
        @media (min-width: 576px) { .ber-swatches { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .ber-swatches li { text-align: center; }
        .ber-dot { display: block; width: clamp(72px, 16vw, 104px); aspect-ratio: 1; border-radius: 50%; margin: 0 auto .6rem; border: 1px solid rgba(26, 20, 17, .18); }
        .ber-swatches b { display: block; font-size: .9rem; }
        .ber-swatches code { font-size: .8rem; color: #5b4c42; }

        .ber .ber-center { text-align: center; }
        .ber .ber-motion { max-width: 320px; margin-left: auto; margin-right: auto; }
        .ber-motion video { display: block; width: 100%; height: auto; aspect-ratio: 9 / 16; border-radius: 14px; background: var(--ber-pine); }
        .ber-quotes { display: grid; gap: 1rem; grid-template-columns: 1fr; }
        @media (min-width: 768px) { .ber-quotes { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .ber-quote { background: var(--ber-cream); border-radius: 16px; padding: 1.4rem 1.3rem; border-top: 4px solid var(--ber-maroon); }
        .ber-quote q { display: block; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 1.15rem; line-height: 1.3; margin-bottom: .6rem; quotes: "\201C" "\201D"; }
        .ber-quote p { margin: 0; font-size: .92rem; color: #5b4c42; }

        .ber-finals { display: grid; gap: 1.5rem; grid-template-columns: 1fr; align-items: start; }
        .ber-finals figure { max-width: 520px; margin-inline: auto; width: 100%; }
        @media (min-width: 768px) { .ber-finals { grid-template-columns: 1.42fr 1fr; gap: 2rem; } .ber-finals figure { max-width: none; } }

        .ber-end { background: var(--ber-pine); color: var(--ber-cream); border-radius: 18px; padding: clamp(1.5rem, 5vw, 2.5rem); }
        .ber .ber-end h2 { color: var(--ber-cream) !important; }
        .ber-end p { margin: 0 0 1.25rem; font-size: 1.1rem; }
        .ber-credit { font-size: .8rem; color: #6c757d; margin-top: 1.5rem; }

        #berLightbox { position: fixed; inset: 0; margin: auto; width: fit-content; height: fit-content; max-width: 94vw; max-height: 94vh; border: 0; padding: 12px; background: #1A1411; border-radius: 12px; }
        #berLightbox::backdrop { background: rgba(26, 20, 17, .88); }
        #berLightbox img { max-width: 100%; max-height: 80vh; width: auto; height: auto; border-radius: 8px; display: block; margin: 0 auto; }
        #berLightbox button { display: block; margin: 10px auto 0; min-height: 44px; padding: 0 22px; border: 1px solid #F5ECD5; border-radius: 999px; background: transparent; color: #F5ECD5; font-weight: 600; }
    </style>
</head>
<body>
<main class="container py-5 ber">
    <a href="{{ route('portfolio.home') }}#proj-berries" class="btn-text-link d-inline-block mb-4">&larr; Kembali ke Portofolio</a>

    <header class="ber-hero">
        <div>
            <div class="font-mono small fw-bold text-uppercase mb-2 ber-kicker">A Christmas campaign concept</div>
            <h1 class="display-5 fw-bold mb-3">1 biji, 6 desain.</h1>
            <p class="ber-lede mb-0">Bagaimana satu biji stroberi kecil menjadi kampanye Natal utuh.</p>
        </div>
        <div class="ber-tilt">
            <button type="button" class="ber-zoom">
                <img src="{{ $img('05-post') }}" width="1440" height="1800" fetchpriority="high" alt="Feed Instagram bertuliskan All I Want for Christmas Is Berries, dengan stroberi krem berpita merah di atas latar marun">
            </button>
        </div>
    </header>

    <section aria-label="Info proyek">
        <dl class="ber-info">
            <div><dt>Peran</dt><dd>Ilustrasi, layout &amp; copywriting (solo)</dd></div>
            <div><dt>Alat</dt><dd>Adobe Illustrator</dd></div>
            <div><dt>Hasil kerja</dt><dd>3 ilustrasi, 1 pola seamless, 1 feed post (4:5), 1 Instagram Story (9:16)</dd></div>
            <div><dt>Tahun</dt><dd>2026</dd></div>
        </dl>
    </section>

    <section>
        <h2>Semua berawal dari satu biji.</h2>
        <p>Detail kecil yang nyaris tak terlihat, saya jadikan benang merah seluruh kampanye: dari buah utuh, ke close-up, ke biji yang meletup, lalu mengendap menjadi pola.</p>
        <div class="ber-seq mt-4">
            <figure>
                <img src="{{ $img('01-whole') }}" width="1200" height="1500" loading="lazy" decoding="async" alt="Ilustrasi stroberi utuh">
                <figcaption class="font-mono">01 Utuh</figcaption>
            </figure>
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            <figure>
                <img src="{{ $img('02-closeup') }}" width="1200" height="1500" loading="lazy" decoding="async" alt="Close-up stroberi yang dibelah dua">
                <figcaption class="font-mono">02 Close-up</figcaption>
            </figure>
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            <figure>
                <img src="{{ $img('03-burst') }}" width="1200" height="1500" loading="lazy" decoding="async" alt="Stroberi dengan biji yang meletup ke luar">
                <figcaption class="font-mono">03 Letupan</figcaption>
            </figure>
        </div>
    </section>

    <section>
        <h2>Dari luar ke dalam.</h2>
        <div class="ber-grid">
            @foreach($system as [$file, $num, $name, $note, $alt])
            <figure>
                <button type="button" class="ber-zoom">
                    <img src="{{ $img($file) }}" width="1200" height="1500" loading="lazy" decoding="async" alt="{{ $alt }}">
                </button>
                <figcaption><strong class="font-mono">{{ $num }} &mdash; {{ $name }}</strong>{{ $note }}</figcaption>
            </figure>
            @endforeach
        </div>
    </section>

    <section>
        <div class="font-mono small fw-bold mb-2 ber-kicker">Flat shapes + soft grain texture</div>
        <figure class="ber-wide">
            <button type="button" class="ber-zoom">
                <img src="{{ $img('01-detail') }}" width="1600" height="800" loading="lazy" decoding="async" alt="Close-up badan stroberi memperlihatkan bentuk biji krem yang flat dan tekstur grain lembut">
            </button>
        </figure>
    </section>

    <section>
        <h2>Ronde 1 vs Final</h2>
        <div class="ber-pair">
            <figure>
                <span class="ber-tag font-mono">Ronde 1</span>
                <button type="button" class="ber-zoom">
                    <img src="{{ $img('round1') }}" width="1200" height="1500" loading="lazy" decoding="async" alt="Ronde 1: stroberi dalam warna pastel merah muda dan sage di atas latar teal redup">
                </button>
            </figure>
            <figure>
                <span class="ber-tag is-final font-mono">Final</span>
                <button type="button" class="ber-zoom">
                    <img src="{{ $img('01-whole') }}" width="1200" height="1500" loading="lazy" decoding="async" alt="Final: stroberi marun tua dengan mahkota daun hijau di atas latar hijau tua">
                </button>
            </figure>
        </div>
        <p class="mt-4 mb-0">Pastel lembut terasa tenang, tapi terlalu sepi untuk Natal. Merah dan hijau yang lebih dalam lebih cepat terbaca di layar kecil dan langsung terasa meriah, sementara krem dan persik menjaga ilustrasi tetap hangat dan ramah.</p>
    </section>

    <section>
        <h2>Berani, dalam, dan meriah.</h2>
        <ul class="ber-swatches">
            @foreach($colors as [$name, $hex])
            <li><span class="ber-dot" style="background: {{ $hex }};" role="img" aria-label="Swatch {{ $name }}"></span><b>{{ $name }}</b><code>{{ $hex }}</code></li>
            @endforeach
        </ul>
    </section>

    <section>
        <h2>Kalimat pendek, dengan kedipan.</h2>
        <div class="ber-quotes">
            @foreach($lines as [$quote, $note])
            <div class="ber-quote"><q>{{ $quote }}</q><p>{{ $note }}</p></div>
            @endforeach
        </div>
    </section>

    <section>
        <h2>Desain akhir</h2>
        <div class="ber-finals">
            <figure>
                <button type="button" class="ber-zoom">
                    <img src="{{ $img('05-post') }}" width="1440" height="1800" loading="lazy" decoding="async" alt="Feed post final 4:5: All I Want for Christmas Is Berries di atas latar marun">
                </button>
                <figcaption class="font-mono">Feed post, 4:5</figcaption>
            </figure>
            <figure>
                <button type="button" class="ber-zoom">
                    <img src="{{ $img('06-story') }}" width="1080" height="1920" loading="lazy" decoding="async" alt="Instagram Story final 9:16: Christmas, wrapped in Berries di atas latar hijau tua dengan stroberi marun berpita persik">
                </button>
                <figcaption class="font-mono">Instagram Story, 9:16</figcaption>
            </figure>
        </div>
    </section>

    <section class="ber-center">
        <h2>Versi bergerak.</h2>
        <p>Story yang sama saya hidupkan menjadi motion berdurasi 9 detik.</p>
        <figure class="ber-motion">
            <video id="berMotion" muted loop playsinline preload="metadata" width="1080" height="1920" aria-label="Animasi Instagram Story Christmas, wrapped in Berries, 9 detik, tanpa suara">
                <source src="{{ asset('assets/video/christmas-wrapped-in-berries-motion.mp4') }}?v=1" type="video/mp4">
            </video>
            <figcaption class="font-mono">Motion Story, 9:16, 9 detik</figcaption>
        </figure>
    </section>

    @if($hasMockup)
    <section>
        <h2>Tampilannya di ponsel.</h2>
        <figure>
            <button type="button" class="ber-zoom">
                <img src="{{ $img('mockup-phone') }}" width="1600" height="900" loading="lazy" decoding="async" alt="Mockup ponsel yang menampilkan feed post di feed Instagram dan Story di layar story, dari akun fiktif seasonssweetest">
            </button>
        </figure>
    </section>
    @endif

    <section class="ber-end">
        <h2>Yang saya dapat</h2>
        <p>Proyek ini menunjukkan bagaimana satu ide kecil yang konsisten bisa menopang seluruh kampanye, dari ilustrasi, layout, sampai copywriting.</p>
        <a class="btn btn-accent" href="{{ $pdfUrl }}" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf me-1"></i> Lihat carousel lengkap (PDF)</a>
    </section>

    <p class="ber-credit">Proyek konsep pribadi. Tidak melibatkan brand atau klien; &ldquo;seasonssweetest&rdquo; adalah akun fiktif.</p>

    <nav class="d-flex flex-wrap justify-content-between gap-3 mt-3" aria-label="Navigasi proyek">
        <a href="{{ route('portfolio.home') }}#proj-berries" class="btn-text-link">&larr; Kembali ke Portofolio</a>
        <a href="{{ route('portfolio.othman') }}" class="btn-text-link">Proyek berikutnya: Othman &mdash; Trame: Behind the Weft &rarr;</a>
    </nav>
</main>

<dialog id="berLightbox" aria-label="Gambar diperbesar">
    <img src="data:," alt="" width="1" height="1" loading="lazy">
    <button type="button">Tutup</button>
</dialog>

<script>
    (function () {
        var box = document.getElementById('berLightbox');
        var big = box.querySelector('img');
        document.querySelectorAll('.ber-zoom').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var im = btn.querySelector('img');
                big.width = im.getAttribute('width');
                big.height = im.getAttribute('height');
                big.alt = im.alt;
                big.src = im.src;
                box.showModal();
            });
        });
        box.addEventListener('click', function () { box.close(); });
    })();
</script>
<script>
    (function () {
        var v = document.getElementById('berMotion');
        if (!v) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { v.controls = true; return; }
        v.addEventListener('click', function () { v.paused ? v.play() : v.pause(); });
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (e) { e[0].isIntersecting ? v.play().catch(function () { v.controls = true; }) : v.pause(); }, { threshold: .4 }).observe(v);
        } else { v.controls = true; }
    })();
</script>
</body>
</html>
