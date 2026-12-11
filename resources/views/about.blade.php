@extends('layouts.app')

@section('title', 'Tentang Kami – PT. TAISIR BARA LAKSANA')
@section('meta_description', 'Profil PT. TAISIR BARA LAKSANA: produsen dan eksportir arang briket tempurung kelapa alami Indonesia. Sejarah, visi keberlanjutan, fasilitas pabrik, dan komitmen mutu ekspor.')

@section('content')

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="page-hero" style="background:linear-gradient(135deg, #0B0E14 0%, #161B22 100%); padding:5rem 0 3.5rem; border-bottom:1px solid rgba(255,255,255,0.08); position:relative; overflow:hidden;">
    <div style="position:absolute; inset:0; opacity:0.25;">
        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=1920&q=80" alt="Tentang PT. TAISIR BARA LAKSANA" style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div class="container" style="position:relative; z-index:2;">
        <div class="page-hero-eyebrow" style="color:#F59E0B; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; margin-bottom:0.75rem;">
            Tentang Perusahaan
        </div>
        <h1 class="page-hero-title" style="font-family:'Playfair Display',serif; font-size:clamp(2.4rem, 4.5vw, 3.5rem); color:#FFFFFF; margin-bottom:1rem; font-weight:800; line-height:1.2;">
            Energi Bersih Nusantara untuk Dunia
        </h1>
        <p class="page-hero-desc" style="color:#94A3B8; font-size:1.1rem; max-width:680px; line-height:1.7; margin-bottom:1.5rem;">
            Mengenal lebih dekat PT. TAISIR BARA LAKSANA – produsen dan eksportir arang briket kelapa alami berkualitas platinum yang mengedepankan keberlanjutan lingkungan dan kemitraan jangka panjang.
        </p>
        <div class="breadcrumb" style="display:flex; gap:0.5rem; align-items:center; font-size:0.875rem; color:#64748B;">
            <a href="{{ url('/') }}" style="color:#94A3B8; text-decoration:none;">Beranda</a>
            <span class="breadcrumb-sep">›</span>
            <span style="color:#F59E0B;">Tentang Kami</span>
        </div>
    </div>
</section>

<!-- ============================================
     COMPANY STORY
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:4.5rem; align-items:center;">
            <div>
                <span class="section-eyebrow">Dedikasi & Perjalanan</span>
                <h2 class="section-title">Mengolah Potensi Kelapa Indonesia Menjadi Komoditas Berkelas Dunia</h2>
                <p class="section-desc">
                    Indonesia dianugerahi sebagai produsen kelapa terbesar di dunia dengan garis pantai tropis terpanjang. Berawal dari kepedulian terhadap limbah tempurung kelapa yang terbuang percuma, <strong>PT. TAISIR BARA LAKSANA</strong> didirikan untuk mentransformasikan biomassa kelapa nusantara menjadi arang briket bernilai ekonomi tinggi.
                </p>
                <p class="section-desc" style="margin-top:1rem;">
                    Dengan menerapkan sistem pirolisis ramah lingkungan dan teknologi pengeringan continuous oven berkapasitas besar, kami memproduksi briket arang batok kelapa (<em>Coconut Shell Charcoal Briquettes</em>) yang higienis, berkalori tinggi (>7.500 kcal/kg), dan bebas dari bahan kimia sintetik.
                </p>
                <p class="section-desc" style="margin-top:1rem;">
                    Kini, produk briket kami telah diekspor secara rutin ke lebih dari 20 negara di kawasan Timur Tengah (Arab Saudi, UAE, Turki, Lebanon), Eropa (Jerman, Prancis, Yunani), Amerika Serikat, serta Asia Timur (Jepang dan Korea Selatan).
                </p>

                <div style="display:flex; gap:1.25rem; margin-top:2.25rem; flex-wrap:wrap;">
                    <a href="{{ url('/katalog') }}" class="btn btn-primary" style="font-weight:700;">Lihat Katalog Produk</a>
                    <a href="{{ url('/contact') }}" class="btn btn-outline-dark" style="font-weight:700;">Hubungi Kami</a>
                </div>
            </div>

            <div>
                <div style="position:relative;">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80" alt="Fasilitas Pabrik Briket TAISIR" style="width:100%; height:460px; object-fit:cover; border-radius:24px; box-shadow:0 25px 50px rgba(0,0,0,0.12);" loading="lazy">
                    
                    <div style="position:absolute; bottom:-25px; left:-25px; background:linear-gradient(135deg, #111827, #1F2937); color:#FFFFFF; border:1px solid rgba(255,255,255,0.15); border-radius:18px; padding:1.5rem; box-shadow:0 15px 35px rgba(0,0,0,0.3); max-width:260px;">
                        <div style="font-size:2rem; font-weight:800; color:#FCD34D; font-family:'Playfair Display',serif;">300+ MT</div>
                        <div style="font-size:0.85rem; color:#94A3B8; font-weight:600;">Kapasitas Produksi Ekspor Bulanan Pabrik</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     VISION & MISSION
     ============================================ -->
<section class="section-pad" style="background:#F8FAFC; border-top:1px solid #E2E8F0; border-bottom:1px solid #E2E8F0;">
    <div class="container">
        <div style="text-align:center; max-width:700px; margin:0 auto 3.5rem;">
            <span class="section-eyebrow">Prinsip & Panduan</span>
            <h2 class="section-title">Visi & Misi Kami</h2>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2.5rem;">
            <!-- Vision -->
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:20px; padding:3rem; position:relative; overflow:hidden;">
                <div style="font-size:2.5rem; margin-bottom:1rem;">🎯</div>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.6rem; color:var(--color-primary); margin-bottom:1rem; font-weight:700;">Visi Perusahaan</h3>
                <p style="color:var(--color-gray-600); line-height:1.8; font-size:1rem;">
                    Menjadi produsen dan eksportir arang briket tempurung kelapa alami terdepan dari Indonesia yang diakui secara global atas integritas mutu, abu putih minim, dan komitmen pelestarian lingkungan hidup berkelanjutan.
                </p>
            </div>

            <!-- Mission -->
            <div style="background:var(--color-primary); border-radius:20px; padding:3rem; color:#FFFFFF; position:relative; overflow:hidden;">
                <div style="font-size:2.5rem; margin-bottom:1rem;">🚀</div>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.6rem; color:#FCD34D; margin-bottom:1rem; font-weight:700;">Misi Utama</h3>
                <ul style="display:flex; flex-direction:column; gap:0.75rem; color:#CBD5E1; font-size:0.95rem; line-height:1.7;">
                    <li>✓ Menghasilkan briket 100% alami tanpa bahan kimia berbahaya untuk shisha dan gourmet BBQ.</li>
                    <li>✓ Menjaga konsistensi standar uji laboratorium (COA) pada setiap kontainer yang dikirim.</li>
                    <li>✓ Mendukung kesejahteraan petani kelapa nusantara melalui rantai pasok bahan baku yang adil.</li>
                    <li>✓ Memberikan kemudahan layanan cetak merek kustom (OEM/Private Label) bagi mitra internasional.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     SUSTAINABILITY & VALUES
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container">
        <div style="text-align:center; max-width:760px; margin:0 auto 3.5rem;">
            <span class="section-eyebrow">Keberlanjutan Lingkungan</span>
            <h2 class="section-title">Komitmen Zero-Deforestation & Sirkular Hijau</h2>
            <p class="section-desc">
                Berbeda dengan arang kayu konvensional yang menebang pohon hutan hujan, arang briket batok kelapa kami memanfaatkan 100% limbah sisa pengolahan buah kelapa.
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:2rem;">
            <div class="process-step-card">
                <div class="process-icon-wrap">🌴</div>
                <h4 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Tanpa Penebangan Pohon</h4>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Bahan baku kami adalah tempurung kelapa yang merupakan hasil sampingan dari industri santan dan kopra. Pohon kelapa tetap tumbuh subur menghasilkan buah setiap musim.
                </p>
            </div>

            <div class="process-step-card">
                <div class="process-icon-wrap">🤝</div>
                <h4 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Pemberdayaan Petani Lokal</h4>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Bekerja sama langsung dengan ribuan petani kelapa dan pengrajin arang lokal di pelosok nusantara, memberikan nilai tambah pendapatan bagi keluarga petani.
                </p>
            </div>

            <div class="process-step-card">
                <div class="process-icon-wrap">🌿</div>
                <h4 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.5rem;">Abu Pembakaran Ramah Tanah</h4>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Abu sisa pembakaran briket kelapa alami murni kaya akan mineral kalium (K) dan kalsium yang dapat dikembalikan ke tanah sebagai pupuk organik penyubur tanaman.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     FACTORY & PRODUCTION INFRASTRUCTURE
     ============================================ -->
<section class="section-pad" style="background:#0F172A; color:#FFFFFF;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center;">
            <div>
                <span class="section-eyebrow" style="color:#F59E0B;">Fasilitas Manufaktur</span>
                <h2 class="section-title" style="color:#FFFFFF;">Kapasitas Pabrik & Infrastruktur Pengolahan</h2>
                <p class="section-desc" style="color:#94A3B8;">
                    Fasilitas pabrik pengolahan kami berlokasi strategis di kawasan industri terpadu dengan akses langsung ke pelabuhan ekspor peti kemas internasional (Tanjung Perak & Tanjung Priok).
                </p>

                <div style="margin-top:2rem; display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                    <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:1.25rem;">
                        <div style="font-size:1.8rem; font-weight:800; color:#FCD34D; font-family:'Playfair Display',serif;">4 Unit</div>
                        <div style="font-size:0.85rem; color:#CBD5E1; margin-top:4px;">Continuous Oven Tunnel Otomatis</div>
                    </div>

                    <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:1.25rem;">
                        <div style="font-size:1.8rem; font-weight:800; color:#FCD34D; font-family:'Playfair Display',serif;">300+ MT</div>
                        <div style="font-size:0.85rem; color:#CBD5E1; margin-top:4px;">Kapasitas Output Briket / Bulan</div>
                    </div>

                    <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:1.25rem;">
                        <div style="font-size:1.8rem; font-weight:800; color:#FCD34D; font-family:'Playfair Display',serif;">8.000 m²</div>
                        <div style="font-size:0.85rem; color:#CBD5E1; margin-top:4px;">Luas Pabrik & Gudang Kering</div>
                    </div>

                    <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:1.25rem;">
                        <div style="font-size:1.8rem; font-weight:800; color:#FCD34D; font-family:'Playfair Display',serif;">100% QC</div>
                        <div style="font-size:0.85rem; color:#CBD5E1; margin-top:4px;">Drop Test & Lab Inspection Per Batch</div>
                    </div>
                </div>
            </div>

            <div>
                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&q=80" alt="Gudang dan fasilitas ekspor TAISIR" style="width:100%; height:420px; object-fit:cover; border-radius:20px; border:1px solid rgba(255,255,255,0.15);" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     CALL TO ACTION BAR
     ============================================ -->
<section style="background:#0B0E14; padding:4.5rem 0; border-top:1px solid rgba(255,255,255,0.08); text-align:center;">
    <div class="container">
        <h2 style="font-family:'Playfair Display',serif; font-size:2.4rem; color:#FFFFFF; margin-bottom:1rem;">
            Membangun Kemitraan Pasokan Berkelanjutan
        </h2>
        <p style="color:#94A3B8; font-size:1.05rem; max-width:620px; margin:0 auto 2.5rem; line-height:1.7;">
            Kami membuka pintu bagi distributor arang internasional, pemilik shisha lounge, dan jaringan supermarket dunia untuk berkunjung ke pabrik kami atau memesan sampel produk.
        </p>
        <div style="display:flex; justify-content:center; gap:1.25rem; flex-wrap:wrap;">
            <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20tertarik%20untuk%20menjalin%20kemitraan%20ekspor%20briket." target="_blank" rel="noopener" class="btn btn-primary btn-lg" style="font-weight:700;">
                💬 Hubungi Kami via WhatsApp
            </a>
            <a href="{{ url('/contact') }}" class="btn btn-outline btn-lg" style="font-weight:700;">
                Kirim Pertanyaan / RFQ
            </a>
        </div>
    </div>
</section>

@endsection
