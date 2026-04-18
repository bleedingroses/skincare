<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Luminea Skin</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="topbar">
            <div class="container nav-wrap">
                <a href="#hero" class="brand">Luminea Skin</a>
                <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-menu-toggle>
                    ☰
                </button>
                <nav class="nav" data-nav-menu>
                    <a href="#katalog">Katalog</a>
                    <a href="#testimoni">Testimoni</a>
                    <a href="#konsultasi">Konsultasi</a>
                </nav>
            </div>
        </header>

        <main>
            <section class="hero" id="hero">
                <div class="container hero-grid">
                    <div>
                        <p class="eyebrow">Premium skincare harian</p>
                        <h1>Kulit Cerah &amp; Sehat dalam 7 Hari ✨</h1>
                        <p class="subtitle">
                            Formula lembut untuk mencerahkan, merawat jerawat, dan menjaga kulit tetap lembap tanpa rasa lengket.
                        </p>
                        <a class="btn btn-primary" href="#konsultasi">Beli Sekarang</a>
                    </div>
                    <div class="product-slot" aria-label="Slot gambar produk">
                        <p>Slot gambar produk</p>
                    </div>
                </div>
            </section>

            <section class="section" id="katalog">
                <div class="container">
                    <h2>Masalah Umum Kulit</h2>
                    <div class="grid three-col">
                        <article class="card">
                            <h3>Kulit Kusam</h3>
                            <p>Wajah terlihat lelah dan kurang bercahaya karena penumpukan sel kulit mati serta paparan polusi harian.</p>
                        </article>
                        <article class="card">
                            <h3>Bekas Jerawat</h3>
                            <p>Noda kemerahan atau kehitaman yang membuat warna kulit tampak tidak merata dan sulit tersamarkan.</p>
                        </article>
                        <article class="card">
                            <h3>Nggak Pede</h3>
                            <p>Masalah kulit sering menurunkan rasa percaya diri saat bertemu orang baru atau tampil di depan kamera.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section section-alt">
                <div class="container">
                    <h2>Solusi Luminea Skin</h2>
                    <div class="grid three-col">
                        <article class="card product-card">
                            <h3>Brightening Serum</h3>
                            <p>Membantu mencerahkan kulit dan menyamarkan tampilan noda kusam dengan tekstur ringan.</p>
                        </article>
                        <article class="card product-card">
                            <h3>Acne Treatment</h3>
                            <p>Merawat kulit berjerawat dengan formula menenangkan agar kemerahan terlihat lebih terkontrol.</p>
                        </article>
                        <article class="card product-card">
                            <h3>Moisturizer</h3>
                            <p>Mengunci kelembapan kulit agar tetap halus, kenyal, dan nyaman dipakai sepanjang hari.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section" id="testimoni">
                <div class="container">
                    <h2>Review Pelanggan</h2>
                    <div class="grid three-col">
                        <article class="card review-card">
                            <p class="stars" aria-label="5 bintang">★★★★★</p>
                            <p>"Baru seminggu pakai Brightening Serum, kulit jadi lebih glowing dan makeup nempel banget."</p>
                            <p class="reviewer">— Nadia, 26</p>
                        </article>
                        <article class="card review-card">
                            <p class="stars" aria-label="4 bintang">★★★★☆</p>
                            <p>"Acne Treatment-nya cocok di aku, jerawat meradang cepat kalem dan bekasnya perlahan memudar."</p>
                            <p class="reviewer">— Rani, 24</p>
                        </article>
                        <article class="card review-card">
                            <p class="stars" aria-label="5 bintang">★★★★★</p>
                            <p>"Moisturizer-nya ringan tapi lembapnya tahan lama. Sekarang lebih pede tampil tanpa filter!"</p>
                            <p class="reviewer">— Siska, 29</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section promo" id="konsultasi">
                <div class="container promo-wrap">
                    <div>
                        <p class="eyebrow">Promo Terbatas</p>
                        <h2>Diskon 30% + Free Ongkir Hari Ini</h2>
                        <p>Konsultasi cepat via WhatsApp untuk rekomendasi produk yang paling sesuai dengan kondisi kulitmu.</p>
                    </div>
                    <div class="cta-group">
                        <a class="btn btn-whatsapp" href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer">
                            Chat WhatsApp
                        </a>
                        <a class="btn btn-primary" href="https://wa.me/6281234567890?text=Halo%20Luminea%20Skin%2C%20saya%20ingin%20pesan%20sekarang" target="_blank" rel="noopener noreferrer">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
