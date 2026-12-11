@extends('layouts.app')

@section('title', 'PT. TAISIR BARA LAKSANA – Produsen & Eksportir Arang Briket Kelapa Premium')
@section('meta_description', 'Produsen dan eksportir resmi arang briket tempurung kelapa alami (100% Coconut Shell Charcoal Briquettes) kualitas ekspor dunia. Panas stabil, abu putih minim, bebas bahan kimia untuk shisha & BBQ.')

@section('content')

<!-- ============================================
     HERO SECTION
     ============================================ -->
<section class="hero" id="beranda" style="position:relative; overflow:hidden; background:#0B0E14; min-height:92vh; display:flex; align-items:center;">
    <div class="hero-bg" style="position:absolute; inset:0; z-index:1; opacity:0.35;">
        <img
            src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1920&q=80"
            alt="Briket arang membara berkualitas tinggi"
            class="hero-bg-image"
            style="width:100%; height:100%; object-fit:cover; filter:brightness(0.6);"
            loading="eager"
        >
        <div class="hero-bg-overlay" style="position:absolute; inset:0; background:radial-gradient(circle at 30% 40%, rgba(249,115,22,0.18) 0%, rgba(11,14,20,0.92) 75%);"></div>
    </div>

    <div class="hero-particles" id="heroParticles"></div>

    <div class="hero-content" style="position:relative; z-index:2; width:100%; padding:6rem 0 4rem;">
        <div class="container">
            <div class="hero-inner" style="display:grid; grid-template-columns:1.2fr 0.8fr; gap:4rem; align-items:center;">
                <!-- Left Content -->
                <div class="hero-left">
                    <div class="hero-badge" style="display:inline-flex; align-items:center; gap:0.5rem; background:rgba(200,35,51,0.15); border:1px solid rgba(212,175,55,0.45); padding:0.4rem 1rem; border-radius:999px; color:#F3C966; font-size:0.8rem; font-weight:700; letter-spacing:0.04em; margin-bottom:1.5rem;">
                        <span class="hero-badge-dot" style="width:8px; height:8px; background:#C82333; border-radius:50%; box-shadow:0 0 10px #C82333;"></span>
                        100% Batok Kelapa Murni · Standar Ekspor Non-DG · 0% Bahan Kimia
                    </div>

                    <h1 class="hero-title" style="font-family:'Playfair Display',serif; font-size:clamp(2.5rem, 5vw, 3.8rem); line-height:1.15; color:#F8F6F0; margin-bottom:1.5rem; font-weight:800;">
                        Arang Briket Kelapa <br>
                        <span style="background:linear-gradient(135deg, #FFFDF7 0%, #D4AF37 55%, #C82333 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">Kualitas Ekspor Dunia</span>
                    </h1>

                    <p class="hero-desc" style="font-size:1.1rem; line-height:1.8; color:#94A3B8; margin-bottom:2.25rem; max-width:620px;">
                        <strong>PT. TAISIR BARA LAKSANA</strong> adalah produsen dan eksportir resmi arang briket kelapa (100% <em>Coconut Shell Charcoal Briquettes</em>). Kami memproduksi briket kualitas platinum untuk shisha/hookah dan barbeque premium dengan panas membara hingga 3 jam, abu putih minim (&lt;2.2%), tanpa asap, dan tanpa percikan.
                    </p>

                    <div class="hero-actions" style="display:flex; gap:1.25rem; flex-wrap:wrap; margin-bottom:3rem;">
                        <a href="{{ url('/katalog') }}" class="btn btn-primary btn-lg" style="display:inline-flex; align-items:center; gap:0.75rem; padding:0.9rem 2.2rem; font-weight:700;">
                            Lihat Katalog Briket
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ url('/contact') }}" class="btn btn-outline btn-lg" style="display:inline-flex; align-items:center; gap:0.75rem; padding:0.9rem 2.2rem; font-weight:700;">
                            Minta Sampel / RFQ
                        </a>
                    </div>

                    <div class="hero-stats" style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1.5rem; border-top:1px solid rgba(255,255,255,0.1); padding-top:2rem;">
                        <div class="hero-stat-item">
                            <span class="hero-stat-value" data-count="300" data-suffix=" MT+" style="font-size:1.85rem; font-weight:800; color:#F8F6F0; font-family:'Playfair Display',serif; display:block;">300 MT+</span>
                            <span class="hero-stat-label" style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:#94A3B8; font-weight:600;">Kapasitas / Bulan</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-value" data-count="20" data-suffix="+" style="font-size:1.85rem; font-weight:800; color:#F8F6F0; font-family:'Playfair Display',serif; display:block;">20+</span>
                            <span class="hero-stat-label" style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:#94A3B8; font-weight:600;">Negara Ekspor</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-value" data-count="7500" data-suffix=" kcal" style="font-size:1.85rem; font-weight:800; color:#F8F6F0; font-family:'Playfair Display',serif; display:block;">7.500 kcal</span>
                            <span class="hero-stat-label" style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:#94A3B8; font-weight:600;">Kalori Panas Tinggi</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-value" style="font-size:1.85rem; font-weight:800; color:#D4AF37; font-family:'Playfair Display',serif; display:block;">&lt; 2.2%</span>
                            <span class="hero-stat-label" style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; color:#94A3B8; font-weight:600;">Abu Putih Halus</span>
                        </div>
                    </div>
                </div>

                <!-- Right Card -->
                <div class="hero-right" style="position:relative;">
                    <div class="hero-card-main" style="background:#14171C; border:1px solid rgba(212,175,55,0.25); border-radius:24px; padding:1.25rem; box-shadow:0 30px 60px rgba(0,0,0,0.6);">
                        <img
                            src="https://images.unsplash.com/photo-1544025162-d76694265947?w=800&q=80"
                            alt="Premium Coconut Charcoal Briquettes"
                            class="hero-card-image"
                            style="width:100%; height:380px; object-fit:cover; border-radius:18px;"
                            loading="eager"
                        >
                        <div class="hero-card-footer" style="padding:1.25rem 0.5rem 0.5rem; display:flex; justify-content:space-between; align-items:center;">
                            <div class="hero-card-info">
                                <div class="hero-card-title" style="font-size:1.1rem; font-weight:700; color:#F8F6F0;">Platinum Cube 25mm / 26mm</div>
                                <div class="hero-card-sub" style="font-size:0.85rem; color:#94A3B8;">Pilihan Utama Shisha Lounge & Exportir Global</div>
                            </div>
                            <div class="badge" style="background:rgba(200,35,51,0.2); color:#F3C966; border:1px solid rgba(212,175,55,0.45); padding:0.4rem 0.8rem; border-radius:999px; font-size:0.75rem; font-weight:700;">
                                Ready Export
                            </div>
                        </div>
                    </div>

                    <!-- Floating Card 1 -->
                    <div class="hero-floating-card hero-floating-card-1" style="position:absolute; top:-20px; left:-20px; background:rgba(17,20,25,0.95); backdrop-filter:blur(14px); border:1px solid rgba(212,175,55,0.4); border-radius:16px; padding:1rem 1.4rem; box-shadow:0 15px 35px rgba(0,0,0,0.5); z-index:3;">
                        <div class="floating-card-label" style="font-size:0.7rem; color:#94A3B8; text-transform:uppercase; letter-spacing:0.06em; font-weight:700;">Durasi Bakar</div>
                        <div class="floating-card-value" style="font-size:1.4rem; font-weight:800; color:#F3C966; font-family:'Playfair Display',serif;">2.5 – 3 Jam</div>
                        <div class="floating-card-sub" style="font-size:0.75rem; color:#10B981; font-weight:600;">✓ Konsisten Tanpa Percikan</div>
                    </div>

                    <!-- Floating Card 2 -->
                    <div class="hero-floating-card hero-floating-card-2" style="position:absolute; bottom:-20px; right:-15px; background:rgba(17,20,25,0.95); backdrop-filter:blur(14px); border:1px solid rgba(200,35,51,0.35); border-radius:16px; padding:1rem 1.4rem; box-shadow:0 15px 35px rgba(0,0,0,0.5); z-index:3;">
                        <div class="floating-card-label" style="font-size:0.7rem; color:#94A3B8; text-transform:uppercase; letter-spacing:0.06em; font-weight:700;">Sertifikasi Pengapalan</div>
                        <div class="floating-card-value" style="font-size:1.1rem; font-weight:800; color:#FFFFFF; margin-top:2px;">SHTC & MSDS</div>
                        <div class="floating-card-sub" style="font-size:0.75rem; color:#D4AF37; font-weight:600;">Non-DG Safe Sea Shipping</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     TRUST STRIP / GLOBAL DESTINATIONS
     ============================================ -->
<section class="clients-strip" style="background:#11151C; border-top:1px solid rgba(255,255,255,0.08); border-bottom:1px solid rgba(255,255,255,0.08); padding:1.5rem 0;">
    <div class="container">
        <p class="clients-label" style="text-align:center; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.15em; color:#94A3B8; font-weight:700; margin-bottom:1rem;">
            Negara Tujuan Ekspor Utama Arang Briket TAISIR
        </p>
    </div>
    <div style="overflow:hidden;">
        <div class="clients-track" style="display:flex; gap:3rem; align-items:center; white-space:nowrap; animation:scrollTrack 25s linear infinite;">
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇸🇦 Arab Saudi</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇦🇪 Uni Emirat Arab (Dubai)</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇹🇷 Turki</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇩🇪 Jerman</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇫🇷 Prancis</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇺🇸 Amerika Serikat</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇯🇵 Jepang</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇰🇷 Korea Selatan</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇬🇷 Yunani</span>
            <span class="client-logo" style="color:#64748B;">•</span>
            <span class="client-logo" style="color:#FFFFFF; font-weight:700; font-size:1.05rem;">🇱🇧 Lebanon</span>
        </div>
    </div>
</section>

<!-- ============================================
     WHY CHOOSE OUR BRIQUETTES
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container">
        <div style="text-align:center; max-width:760px; margin:0 auto 4rem;" data-aos="fade-up">
            <span class="section-eyebrow">Keunggulan Mutu Internasional</span>
            <h2 class="section-title">Mengapa Arang Briket TAISIR Dipercaya Pasar Dunia?</h2>
            <p class="section-desc">
                Kami memadukan bahan baku tempurung kelapa matang nusantara terbaik dengan teknologi pengeringan oven presisi modern untuk menghasilkan briket tanpa kompromi.
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:2rem;">
            <!-- Feature 1 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="100">
                <div class="process-icon-wrap">🥥</div>
                <h3 style="font-size:1.25rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">100% Batok Kelapa Asli</h3>
                <p style="font-size:0.9rem; color:var(--color-gray-500); line-height:1.7;">
                    Dibuat murni dari batok kelapa tua pilihan asal Sulawesi dan Sumatera. Nol pencampuran arang kayu liar, ramah lingkungan dan 100% <em>zero-deforestation</em>.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="200">
                <div class="process-icon-wrap">🔥</div>
                <h3 style="font-size:1.25rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Panas Stabil & Tahan 3 Jam</h3>
                <p style="font-size:0.9rem; color:var(--color-gray-500); line-height:1.7;">
                    Kerapatan molekul tinggi (high density compaction) menghasilkan bara panas membara hingga 7.500 kcal/kg dengan durasi bakar stabil 2.5 hingga 3 jam.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="300">
                <div class="process-icon-wrap">✨</div>
                <h3 style="font-size:1.25rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Abu Putih Sangat Rendah (&lt;2.2%)</h3>
                <p style="font-size:0.9rem; color:var(--color-gray-500); line-height:1.7;">
                    Sisa pembakaran berupa abu putih salju/keperakan tipis. Abu tidak mudah rontok, menjaga kebersihan bowl shisha dan memelihara kelezatan aroma daging BBQ.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="400">
                <div class="process-icon-wrap">🌱</div>
                <h3 style="font-size:1.25rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Bebas Asap & Bau Kimia</h3>
                <p style="font-size:0.9rem; color:var(--color-gray-500); line-height:1.7;">
                    Hanya menggunakan perekat pati tapioka alami food-grade (3%). Tanpa bahan kimia, tanpa sulfur, dan tidak memicu bau menyengat atau pusing bagi penikmat shisha.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="500">
                <div class="process-icon-wrap">🛡️</div>
                <h3 style="font-size:1.25rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Kuat & Anti Pecah (Drop Tested)</h3>
                <p style="font-size:0.9rem; color:var(--color-gray-500); line-height:1.7;">
                    Lolos uji drop test dari ketinggian 1.5 meter sebanyak 3 kali tanpa retak atau hancur. Menjamin briket tetap utuh sempurna sampai ke tangan pembeli di luar negeri.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="600">
                <div class="process-icon-wrap">📦</div>
                <h3 style="font-size:1.25rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Layanan OEM / Private Label</h3>
                <p style="font-size:0.9rem; color:var(--color-gray-500); line-height:1.7;">
                    Kami siap memproduksi briket dengan kemasan merek Anda sendiri (Custom Inner Box 1kg, Master Carton 10kg/20kg) dengan standar packaging ekspor profesional.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     FEATURED CATALOG PREVIEW
     ============================================ -->
<section class="section-pad" style="background:#F8FAFC;">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:3rem; flex-wrap:wrap; gap:1.5rem;">
            <div>
                <span class="section-eyebrow">Katalog Pilihan</span>
                <h2 class="section-title">Varian Produk Briket Unggulan</h2>
            </div>
            <a href="{{ url('/katalog') }}" class="btn btn-outline-dark" style="font-weight:700;">
                Lihat Semua Katalog &rarr;
            </a>
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:2rem;">
            <!-- Product 1 -->
            <div class="briquette-card">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=800&q=80" alt="Briket Shisha Cube 25mm" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Shisha / Hookah</div>
                    <div class="briquette-grade">Platinum Grade</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">Tempurung Kelapa Murni</div>
                    <h3 class="briquette-title">Shisha Platinum Cube 25×25×25 mm</h3>
                    <p class="briquette-desc">Ukuran standar terlaris untuk shisha lounge internasional. Panas merata, tidak merusak rasa shisha molasses, abu putih bersih.</p>

                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">1.8% – 2.2%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">2.5 Jam+</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Nilai Kalori</span>
                            <span class="spec-mini-val">&gt; 7.500 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Warna Abu</span>
                            <span class="spec-mini-val">Putih Salju</span>
                        </div>
                    </div>

                    <a href="{{ url('/contact') }}?product=Cube25" class="btn btn-primary btn-sm" style="width:100%; justify-content:center;">
                        Minta Penawaran (RFQ)
                    </a>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="briquette-card">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80" alt="Briket Shisha Cube 26mm" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Hookah Lounge</div>
                    <div class="briquette-grade">Super Premium</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">Tempurung Kelapa Murni</div>
                    <h3 class="briquette-title">Shisha Jumbo Cube 26×26×26 mm</h3>
                    <p class="briquette-desc">Ukuran ekstra tebal favorit di pasar Eropa dan Rusia. Durasi bakar hingga 3 jam dengan output panas maksimal stabil.</p>

                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">&lt; 2.0%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">3 Jam+</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Nilai Kalori</span>
                            <span class="spec-mini-val">&gt; 7.600 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Air</span>
                            <span class="spec-mini-val">&lt; 5.0%</span>
                        </div>
                    </div>

                    <a href="{{ url('/contact') }}?product=Cube26" class="btn btn-primary btn-sm" style="width:100%; justify-content:center;">
                        Minta Penawaran (RFQ)
                    </a>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="briquette-card">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=800&q=80" alt="Briket Hexagonal BBQ" class="briquette-thumb">
                    <div class="briquette-badge">🥩 Restaurant & BBQ</div>
                    <div class="briquette-grade">Gourmet BBQ</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">Hexagonal Coconut / Biomass</div>
                    <h3 class="briquette-title">Hexagonal BBQ 50×100 / 200 mm</h3>
                    <p class="briquette-desc">Briket segi enam berlubang tengah untuk sirkulasi udara optimal. Dirancang untuk steakhouse, yakiniku, dan pemanggangan profesional.</p>

                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">3.0% – 5.0%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">4 – 5 Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Nilai Kalori</span>
                            <span class="spec-mini-val">&gt; 7.200 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Asap & Percikan</span>
                            <span class="spec-mini-val">Nol (0%)</span>
                        </div>
                    </div>

                    <a href="{{ url('/contact') }}?product=HexagonalBBQ" class="btn btn-primary btn-sm" style="width:100%; justify-content:center;">
                        Minta Penawaran (RFQ)
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     TECHNICAL SPECIFICATION MATRIX
     ============================================ -->
<section class="section-pad" style="background:#0D1117; color:#FFFFFF;">
    <div class="container">
        <div style="text-align:center; max-width:760px; margin:0 auto 3.5rem;" data-aos="fade-up">
            <span class="section-eyebrow" style="color:#F59E0B;">Standar Uji Laboratorium</span>
            <h2 class="section-title" style="color:#FFFFFF;">Lembar Spesifikasi Teknis (Certificate of Analysis)</h2>
            <p class="section-desc" style="color:#94A3B8;">
                Seluruh produk kami melalui uji laboratorium independen terakreditasi (Sucofindo / SGS / Intertek) sebelum dikirim ke pelabuhan tujuan.
            </p>
        </div>

        <div class="spec-table-container">
            <table class="spec-table">
                <thead>
                    <tr>
                        <th>Parameter Uji</th>
                        <th>Metode Analisis</th>
                        <th>Platinum Shisha Grade</th>
                        <th>Gold Shisha Grade</th>
                        <th>Hexagonal BBQ Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Bahan Baku (Raw Material)</strong></td>
                        <td>Visual Sourcing</td>
                        <td><span style="color:#10B981; font-weight:700;">100% Batok Kelapa Murni</span></td>
                        <td>100% Batok Kelapa Murni</td>
                        <td>Batok Kelapa / Kayu Keras Alami</td>
                    </tr>
                    <tr>
                        <td><strong>Kadar Air (Moisture Content)</strong></td>
                        <td>ASTM D3173</td>
                        <td><strong>&lt; 5.0%</strong></td>
                        <td>&lt; 6.0%</td>
                        <td>&lt; 7.0%</td>
                    </tr>
                    <tr>
                        <td><strong>Kadar Abu (Ash Content)</strong></td>
                        <td>ASTM D3174</td>
                        <td><strong style="color:#F59E0B;">1.8% – 2.2%</strong></td>
                        <td>2.3% – 2.8%</td>
                        <td>3.5% – 5.0%</td>
                    </tr>
                    <tr>
                        <td><strong>Warna Abu (Ash Color)</strong></td>
                        <td>Visual Inspection</td>
                        <td>Putih Salju (Snow White)</td>
                        <td>Putih Keperakan (Light Grey)</td>
                        <td>Abu Terang (Light Cream)</td>
                    </tr>
                    <tr>
                        <td><strong>Zat Terbang (Volatile Matter)</strong></td>
                        <td>ASTM D3175</td>
                        <td>12.0% – 14.0%</td>
                        <td>13.0% – 15.0%</td>
                        <td>14.0% – 18.0%</td>
                    </tr>
                    <tr>
                        <td><strong>Karbon Terikat (Fixed Carbon)</strong></td>
                        <td>By Difference</td>
                        <td><strong>&gt; 82.0%</strong></td>
                        <td>&gt; 80.0%</td>
                        <td>&gt; 75.0%</td>
                    </tr>
                    <tr>
                        <td><strong>Nilai Kalori (Gross Caloric Value)</strong></td>
                        <td>ASTM D5865</td>
                        <td><strong style="color:#10B981;">7.400 – 7.650 kcal/kg</strong></td>
                        <td>7.200 – 7.400 kcal/kg</td>
                        <td>7.000 – 7.300 kcal/kg</td>
                    </tr>
                    <tr>
                        <td><strong>Durasi Bakar (Burning Time)</strong></td>
                        <td>Laboratory Burn Test</td>
                        <td><strong>2.5 – 3.0 Jam</strong></td>
                        <td>2.0 – 2.5 Jam</td>
                        <td>4.0 – 5.0 Jam</td>
                    </tr>
                    <tr>
                        <td><strong>Ketahanan Jatuh (Drop Test 1.5m)</strong></td>
                        <td>Drop Resistance Test</td>
                        <td>100% Utuh (3x Jatuh)</td>
                        <td>100% Utuh (3x Jatuh)</td>
                        <td>Kuat & Kokoh</td>
                    </tr>
                    <tr>
                        <td><strong>Asap & Percikan (Smoke & Spark)</strong></td>
                        <td>Combustion Inspection</td>
                        <td>Nol Asap & Nol Percikan</td>
                        <td>Nol Asap & Nol Percikan</td>
                        <td>Sangat Minim Asap</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="display:flex; justify-content:center; gap:1.5rem; margin-top:2.5rem; flex-wrap:wrap;">
            <div class="cert-pill">📄 Sertifikat Sucofindo Terlampir</div>
            <div class="cert-pill">📄 MSDS (Material Safety Data Sheet)</div>
            <div class="cert-pill">📄 SHTC Non-DG (Aman Pengapalan Laut)</div>
            <div class="cert-pill">📄 V-Legal & COO (Certificate of Origin)</div>
        </div>
    </div>
</section>

<!-- ============================================
     PRODUCTION PROCESS STEP-BY-STEP
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container">
        <div style="text-align:center; max-width:760px; margin:0 auto 4rem;" data-aos="fade-up">
            <span class="section-eyebrow">Alur Kerja Standar Pabrik</span>
            <h2 class="section-title">Dari Batok Kelapa Pilihan Hingga Menjadi Briket Berkualitas</h2>
            <p class="section-desc">
                Setiap tahap produksi kami jalankan dengan kontrol ketat dan higienis untuk menjaga konsistensi kalori, kebersihan abu, dan kerapatan briket.
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:1.5rem;">
            <!-- Step 1 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="100">
                <div class="process-number">01</div>
                <h4 style="font-size:1.1rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Seleksi Batok</h4>
                <p style="font-size:0.85rem; color:var(--color-gray-500); line-height:1.6;">
                    Sortir tempurung kelapa tua matang dengan kadar minyak rendah untuk hasil abu putih bersih.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="200">
                <div class="process-number">02</div>
                <h4 style="font-size:1.1rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Karbonisasi Bersih</h4>
                <p style="font-size:0.85rem; color:var(--color-gray-500); line-height:1.6;">
                    Pengarangan melalui pirolisis terkontrol tanpa polusi udara liar menghasilkan arang berkarbon tinggi.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="300">
                <div class="process-number">03</div>
                <h4 style="font-size:1.1rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Milling & Mixing</h4>
                <p style="font-size:0.85rem; color:var(--color-gray-500); line-height:1.6;">
                    Penggilingan mikro mesh super halus dan pencampuran dengan 3% tepung tapioka alami food-grade.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="400">
                <div class="process-number">04</div>
                <h4 style="font-size:1.1rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Ekstrusi Hidrolik</h4>
                <p style="font-size:0.85rem; color:var(--color-gray-500); line-height:1.6;">
                    Pencetakan bertekanan tinggi (high density extrusion) menghasilkan bentuk presisi tanpa rongga udara.
                </p>
            </div>

            <!-- Step 5 -->
            <div class="process-step-card" data-aos="fade-up" data-delay="500">
                <div class="process-number">05</div>
                <h4 style="font-size:1.1rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Oven Slow-Drying</h4>
                <p style="font-size:0.85rem; color:var(--color-gray-500); line-height:1.6;">
                    Pengeringan continuous oven 72 jam suhu 80°C memastikan kadar air kering optimal di bawah 5%.
                </p>
            </div>
        </div>

        <div style="text-align:center; margin-top:3rem;">
            <a href="{{ url('/informasi') }}" class="btn btn-outline-dark" style="font-weight:700;">
                Pelajari Proses & Kontrol Kualitas Lebih Lanjut &rarr;
            </a>
        </div>
    </div>
</section>

<!-- ============================================
     CONTAINER & EXPORT LOGISTICS GUIDE
     ============================================ -->
<section class="section-pad" style="background:#F1F5F9;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center;">
            <div data-aos="fade-right">
                <span class="section-eyebrow">Logistik & Pengiriman FCL</span>
                <h2 class="section-title">Kalkulasi Muatan Kontainer Ekspor</h2>
                <p class="section-desc">
                    Kami berpengalaman mengatur pengiriman kontainer penuh (FCL - Full Container Load) dengan paletisasi profesional, desiccant gel anti-lembab laut, dan dokumen kelengkapan ekspor resmi (SHTC, MSDS, COO).
                </p>

                <div style="margin-top:2rem; display:flex; flex-direction:column; gap:1.25rem;">
                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:36px; height:36px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-weight:700;">✓</div>
                        <div>
                            <strong style="color:var(--color-primary); font-size:1rem;">Kemasan Inner Box 1kg + Master Carton 10kg</strong>
                            <p style="font-size:0.875rem; color:var(--color-gray-500); margin-top:2px;">Karton ganda anti-lembab lengkap dengan plastik shrink wrap kedap udara.</p>
                        </div>
                    </div>

                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:36px; height:36px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-weight:700;">✓</div>
                        <div>
                            <strong style="color:var(--color-primary); font-size:1rem;">Palet Kayu Fumigasi Standar ISPM-15</strong>
                            <p style="font-size:0.875rem; color:var(--color-gray-500); margin-top:2px;">Kemudahan bongkar muat forklift di pelabuhan tujuan dengan pallet shrink wrap.</p>
                        </div>
                    </div>

                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:36px; height:36px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-weight:700;">✓</div>
                        <div>
                            <strong style="color:var(--color-primary); font-size:1rem;">Sertifikasi SHTC (Self-Heating Test Certificate)</strong>
                            <p style="font-size:0.875rem; color:var(--color-gray-500); margin-top:2px;">Briket dinyatakan Non-DG sehingga diterima oleh seluruh pelayaran kargo laut utama.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cargo Visualizer -->
            <div data-aos="fade-left">
                <div class="cargo-card">
                    <h3 style="font-size:1.4rem; font-weight:700; margin-bottom:1.5rem; color:#FFFFFF; font-family:'Playfair Display',serif;">
                        Estimasi Kapasitas Kontainer
                    </h3>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:2rem;">
                        <div class="cargo-stat-box">
                            <div class="cargo-stat-num">~18 MT</div>
                            <div class="cargo-stat-text">Kontainer 20ft FCL</div>
                            <div style="font-size:0.75rem; color:#94A3B8; margin-top:6px;">± 1.800 Master Carton (10kg)</div>
                        </div>

                        <div class="cargo-stat-box">
                            <div class="cargo-stat-num">~25-26 MT</div>
                            <div class="cargo-stat-text">Kontainer 40ft HC</div>
                            <div style="font-size:0.75rem; color:#94A3B8; margin-top:6px;">± 2.550 Master Carton (10kg)</div>
                        </div>
                    </div>

                    <div style="background:rgba(249,115,22,0.12); border:1px solid rgba(249,115,22,0.3); border-radius:14px; padding:1.25rem; font-size:0.875rem; color:#FCD34D; line-height:1.6; margin-bottom:1.5rem;">
                        💡 <strong>Butuh Sampel Gratis?</strong> Kami dapat mengirimkan paket tester sampel (1-2 kg) langsung ke kantor Anda via DHL / FedEx.
                    </div>

                    <a href="{{ url('/contact') }}" class="btn btn-primary" style="width:100%; justify-content:center; font-weight:700;">
                        Konsultasikan Jadwal & Kapasitas Pengapalan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     TESTIMONIALS / CLIENT FEEDBACK
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container">
        <div style="text-align:center; max-width:700px; margin:0 auto 3.5rem;">
            <span class="section-eyebrow">Reputasi Internasional</span>
            <h2 class="section-title">Apa Kata Mitra Dagang Kami</h2>
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:2rem;">
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:18px; padding:2rem;">
                <div style="color:#F59E0B; margin-bottom:1rem; font-size:1.1rem;">★★★★★</div>
                <p style="font-size:0.95rem; color:var(--color-gray-700); line-height:1.7; font-style:italic; margin-bottom:1.5rem;">
                    "We have been importing 40ft containers of Taisir 26mm Cube to Dubai for 2 years. The white ash quality and consistency of burning heat is exceptional. Very reliable OEM packaging."
                </p>
                <div style="font-weight:700; color:var(--color-primary);">Tariq Al-Mansoor</div>
                <div style="font-size:0.8rem; color:var(--color-gray-500);">Shisha Lounge Supplier · Dubai, UAE</div>
            </div>

            <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:18px; padding:2rem;">
                <div style="color:#F59E0B; margin-bottom:1rem; font-size:1.1rem;">★★★★★</div>
                <p style="font-size:0.95rem; color:var(--color-gray-700); line-height:1.7; font-style:italic; margin-bottom:1.5rem;">
                    "The hexagonal BBQ charcoal has outstanding burn duration without any smell. Our Korean barbecue restaurant chain in Seoul is extremely satisfied with the heat stability."
                </p>
                <div style="font-weight:700; color:var(--color-primary);">Min-Jun Park</div>
                <div style="font-size:0.8rem; color:var(--color-gray-500);">Restaurant Chain Operator · Seoul, South Korea</div>
            </div>

            <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:18px; padding:2rem;">
                <div style="color:#F59E0B; margin-bottom:1rem; font-size:1.1rem;">★★★★★</div>
                <p style="font-size:0.95rem; color:var(--color-gray-700); line-height:1.7; font-style:italic; margin-bottom:1.5rem;">
                    "Fast shipping documentation with SHTC and Sucofindo test results. Customs clearance in Hamburg was very smooth. One of the best Indonesian briquette manufacturers."
                </p>
                <div style="font-weight:700; color:var(--color-primary);">Lukas Weber</div>
                <div style="font-size:0.8rem; color:var(--color-gray-500);">Biomass & Charcoal Importer · Hamburg, Germany</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     FAQ SECTION
     ============================================ -->
<section class="section-pad" style="background:#F8FAFC; border-top:1px solid #E2E8F0;">
    <div class="container" style="max-width:900px;">
        <div style="text-align:center; margin-bottom:3rem;">
            <span class="section-eyebrow">Pertanyaan Umum</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>

        <div style="display:flex; flex-direction:column; gap:1.25rem;">
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:1.5rem;">
                <h4 style="font-size:1.05rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Berapa Minimum Order Quantity (MOQ) untuk ekspor?</h4>
                <p style="font-size:0.9rem; color:var(--color-gray-600); line-height:1.6;">
                    MOQ standar ekspor kami adalah 1 Kontainer 20ft (sekitar 18 Metric Ton). Namun untuk sampel uji kualitas, kami dapat menyediakan paket sampel tester 1–2 kg bebas biaya produk (buyer hanya menanggung ongkir kurir ekspres).
                </p>
            </div>

            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:1.5rem;">
                <h4 style="font-size:1.05rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Apakah PT TAISIR melayani pencetakan kemasan dengan merek sendiri (OEM/Private Label)?</h4>
                <p style="font-size:0.9rem; color:var(--color-gray-600); line-height:1.6;">
                    Ya, lebih dari 80% pesanan kami adalah pesanan Private Label OEM. Kami mencetak inner box 1kg dan master carton 10kg/20kg sesuai desain logo dan brand Anda dengan finishing doff, glossy, atau hot stamp foil.
                </p>
            </div>

            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:1.5rem;">
                <h4 style="font-size:1.05rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Bagaimana dengan dokumen keselamatan pengapalan arang (SHTC / Non-DG)?</h4>
                <p style="font-size:0.9rem; color:var(--color-gray-600); line-height:1.6;">
                    Setiap batch pengiriman briket kami disertai sertifikat SHTC (<em>Self-Heating Test Certificate</em>) resmi dan MSDS terbaru. Sertifikat ini membuktikan bahwa briket kami aman dan tidak mudah terbakar sendiri, sehingga dikategorikan Non-DG (<em>Non-Dangerous Goods</em>) dan diterima seluruh maskapai pelayaran internasional (Maersk, MSC, CMA CGM, ONE).
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     CALL TO ACTION BANNER
     ============================================ -->
<section style="background:linear-gradient(135deg, #0B0E14 0%, #161B22 100%); padding:5rem 0; border-top:1px solid rgba(255,255,255,0.08); position:relative; overflow:hidden;">
    <div style="position:absolute; top:-50px; right:-50px; width:300px; height:300px; border-radius:50%; background:radial-gradient(circle, rgba(249,115,22,0.15) 0%, transparent 70%);"></div>
    <div class="container" style="position:relative; z-index:2; text-align:center;">
        <span class="hero-badge" style="display:inline-block; margin-bottom:1.25rem;">Kemitraan Pasokan Global</span>
        <h2 style="font-family:'Playfair Display',serif; font-size:clamp(2rem, 4vw, 3rem); color:#FFFFFF; margin-bottom:1rem; font-weight:800;">
            Siap Memasok Kebutuhan Arang Briket Anda
        </h2>
        <p style="font-size:1.05rem; color:#94A3B8; max-width:640px; margin:0 auto 2.5rem; line-height:1.8;">
            Hubungi tim ekspor PT. TAISIR BARA LAKSANA hari ini untuk mendapatkan katalog lengkap, penawaran harga FOB/CIF terbaru, dan pengiriman sampel ke alamat Anda.
        </p>
        <div style="display:flex; justify-content:center; gap:1.25rem; flex-wrap:wrap;">
            <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR%20Bara%20Laksana,%20saya%20tertarik%20dengan%20katalog%20briket%20dan%20ingin%20meminta%20penawaran%20harga." target="_blank" rel="noopener" class="btn btn-primary btn-lg" style="font-weight:700;">
                💬 Hubungi WhatsApp Ekspor
            </a>
            <a href="{{ url('/contact') }}" class="btn btn-outline btn-lg" style="font-weight:700;">
                Kirim Permintaan Penawaran (RFQ)
            </a>
        </div>
    </div>
</section>

@endsection
