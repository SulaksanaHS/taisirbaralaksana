@extends('layouts.app')

@section('title', 'Proses Produksi & Informasi Kualitas Arang Briket – PT. TAISIR BARA LAKSANA')
@section('meta_description', 'Pusat informasi teknis arang briket: alur produksi higienis, uji laboratorium (SGS/Sucofindo), sertifikasi pengapalan SHTC Non-DG, serta panduan memilih briket berkualitas tinggi.')

@section('content')

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="page-hero" style="background:linear-gradient(135deg, #0B0E14 0%, #161B22 100%); padding:5rem 0 3.5rem; border-bottom:1px solid rgba(255,255,255,0.08); position:relative; overflow:hidden;">
    <div style="position:absolute; inset:0; opacity:0.25;">
        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1920&q=80" alt="Proses Kualitas Briket" style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div class="container" style="position:relative; z-index:2;">
        <div class="page-hero-eyebrow" style="color:#F59E0B; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; margin-bottom:0.75rem;">
            Pusat Informasi & Standar Kualitas
        </div>
        <h1 class="page-hero-title" style="font-family:'Playfair Display',serif; font-size:clamp(2.4rem, 4.5vw, 3.5rem); color:#FFFFFF; margin-bottom:1rem; font-weight:800; line-height:1.2;">
            Standar Produksi & Kontrol Kualitas Ekspor
        </h1>
        <p class="page-hero-desc" style="color:#94A3B8; font-size:1.1rem; max-width:680px; line-height:1.7; margin-bottom:1.5rem;">
            Pelajari alur pembuatan arang briket tempurung kelapa alami kami, metode pengujian laboratorium independen, dan regulasi sertifikasi keselamatan pengapalan kargo laut dunia.
        </p>
        <div class="breadcrumb" style="display:flex; gap:0.5rem; align-items:center; font-size:0.875rem; color:#64748B;">
            <a href="{{ url('/') }}" style="color:#94A3B8; text-decoration:none;">Beranda</a>
            <span class="breadcrumb-sep">›</span>
            <span style="color:#F59E0B;">Proses & Informasi Kualitas</span>
        </div>
    </div>
</section>

<!-- ============================================
     PRODUCTION PROCESS DEEP-DIVE
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container">
        <div style="text-align:center; max-width:760px; margin:0 auto 4rem;">
            <span class="section-eyebrow">Alur Produksi Terpadu</span>
            <h2 class="section-title">6 Tahapan Manufaktur Briket Berstandar Global</h2>
            <p class="section-desc">
                Setiap kilogram briket yang kami produksi melewati serangkaian proses presisi untuk memastikan kepadatan maksimal, kadar abu minimal, dan keamanan bagi konsumen.
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:2rem;">
            <!-- Step 1 -->
            <div class="process-step-card">
                <div class="process-number">01</div>
                <div class="process-icon-wrap">🥥</div>
                <h3 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Seleksi Batok Kelapa Matang</h3>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Hanya tempurung kelapa tua kering dari perkebunan pilihan di Sulawesi dan Sumatera yang kami gunakan. Batok kelapa tua memiliki densitas lignin tinggi yang menjamin pembakaran panas dan abu putih bersih.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="process-step-card">
                <div class="process-number">02</div>
                <div class="process-icon-wrap">🔥</div>
                <h3 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Karbonisasi Pirolisis Bersih</h3>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Batok kelapa dikarbonisasi dalam tungku pirolisis kedap udara bersuhu 450°C - 500°C tanpa kobaran api liar. Metode ini mempertahankan kadar fixed carbon di atas 80% dan membuang zat volatil pengotor.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="process-step-card">
                <div class="process-number">03</div>
                <div class="process-icon-wrap">⚙️</div>
                <h3 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Crushing & Mikro-Milling 80 Mesh</h3>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Arang kelapa dihancurkan dan digiling hingga tingkat kehalusan mikro (60-80 mesh). Serbuk arang kemudian disaring dengan magnet separator untuk memastikan bebas dari partikel logam atau kerikil.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="process-step-card">
                <div class="process-number">04</div>
                <div class="process-icon-wrap">🥣</div>
                <h3 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Pencampuran Pati Tapioka Alami (3%)</h3>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Serbuk arang dicampur secara merata dengan 3% pati tapioka alami food-grade sebagai perekat alami. Kami menjamin 0% bahan kimia sintetis, 0% belerang, dan 0% sodium nitrat pembakar instan.
                </p>
            </div>

            <!-- Step 5 -->
            <div class="process-step-card">
                <div class="process-number">05</div>
                <div class="process-icon-wrap">🏗️</div>
                <h3 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Ekstrusi Hidrolik Bertekanan Ekstra</h3>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Adonan arang dimasukkan ke dalam mesin ekstrusi silinder bertekanan ribuan PSI. Menghasilkan briket padat berdensitas tinggi (1.25 g/cm³) yang dipotong presisi menggunakan pisau guillotine otomatis.
                </p>
            </div>

            <!-- Step 6 -->
            <div class="process-step-card">
                <div class="process-number">06</div>
                <div class="process-icon-wrap">☀️</div>
                <h3 style="font-size:1.2rem; font-weight:700; color:var(--color-primary); margin-bottom:0.75rem;">Pengeringan Oven Kontinu (72 Jam)</h3>
                <p style="font-size:0.875rem; color:var(--color-gray-500); line-height:1.7;">
                    Briket dikeringkan secara bertahap dalam continuous oven tunnel pada temperatur 80°C selama 48 hingga 72 jam. Menjamin kadar air kering tuntas di bawah 5% sehingga mudah dinyalakan dan tidak meletup.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     QUALITY CONTROL & LAB TESTING
     ============================================ -->
<section class="section-pad" style="background:#F8FAFC; border-top:1px solid #E2E8F0; border-bottom:1px solid #E2E8F0;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center;">
            <div>
                <span class="section-eyebrow">Laboratorium Mutu Internal</span>
                <h2 class="section-title">4 Pengujian Fisik Ketat Sebelum Pengepakan</h2>
                <p class="section-desc">
                    Setiap batch produksi wajib lolos uji laboratorium internal sebelum diberi stempel *Passed Quality Control* dan dikemas ke dalam inner box.
                </p>

                <div style="margin-top:2rem; display:flex; flex-direction:column; gap:1.25rem;">
                    <!-- Test 1 -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:1.25rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                            <strong style="font-size:1rem; color:var(--color-primary);">1. Drop Resistance Test (Uji Jatuh 1.5 Meter)</strong>
                            <span style="background:#DCFCE7; color:#166534; font-size:0.75rem; font-weight:700; padding:0.25rem 0.6rem; border-radius:6px;">Lulus 100%</span>
                        </div>
                        <p style="font-size:0.85rem; color:var(--color-gray-600); line-height:1.6;">
                            Briket dijatuhkan dari ketinggian 1.5 meter sebanyak 3 kali berturut-turut ke lantai beton padat. Briket tidak boleh pecah, retak, ataupun hancur sudut-sudutnya.
                        </p>
                    </div>

                    <!-- Test 2 -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:1.25rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                            <strong style="font-size:1rem; color:var(--color-primary);">2. Ash Color & Whiteness Check</strong>
                            <span style="background:#DCFCE7; color:#166534; font-size:0.75rem; font-weight:700; padding:0.25rem 0.6rem; border-radius:6px;">Putih Salju (&lt;2.2%)</span>
                        </div>
                        <p style="font-size:0.85rem; color:var(--color-gray-600); line-height:1.6;">
                            Uji bakar sampel secara komprehensif untuk memastikan warna abu yang dihasilkan adalah putih salju atau abu keperakan sangat tipis, tidak kemerahan atau kecokelatan.
                        </p>
                    </div>

                    <!-- Test 3 -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:1.25rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                            <strong style="font-size:1rem; color:var(--color-primary);">3. Odorless & Spark-Free Combustion</strong>
                            <span style="background:#DCFCE7; color:#166534; font-size:0.75rem; font-weight:700; padding:0.25rem 0.6rem; border-radius:6px;">0% Asap & Bau</span>
                        </div>
                        <p style="font-size:0.85rem; color:var(--color-gray-600); line-height:1.6;">
                            Pengujian nyala di ruang tertutup tanpa ventilasi buatan. Terbukti tidak memicu percikan bara yang membahayakan karpet lounge dan tidak mengeluarkan bau kimia pengganggu.
                        </p>
                    </div>

                    <!-- Test 4 -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:1.25rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                            <strong style="font-size:1rem; color:var(--color-primary);">4. Digital Moisture & Calorie Meter</strong>
                            <span style="background:#DCFCE7; color:#166534; font-size:0.75rem; font-weight:700; padding:0.25rem 0.6rem; border-radius:6px;">&gt; 7.500 kcal/kg</span>
                        </div>
                        <p style="font-size:0.85rem; color:var(--color-gray-600); line-height:1.6;">
                            Pengukuran kelembaban dengan moisture analyzer digital memastikan kadar air &lt;5%, dan kalorimeter memastikan output kalori selalu melampaui 7.500 kcal/kg.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Visual Info Card -->
            <div>
                <div style="background:linear-gradient(135deg, #111827, #1E293B); border-radius:24px; padding:2.5rem; color:#FFFFFF; border:1px solid rgba(255,255,255,0.1);">
                    <div style="display:inline-block; padding:0.35rem 0.85rem; border-radius:999px; background:rgba(245,158,11,0.2); border:1px solid rgba(245,158,11,0.4); color:#FCD34D; font-size:0.75rem; font-weight:700; margin-bottom:1rem;">
                        Sertifikasi Laboratorium Ekspor
                    </div>
                    <h3 style="font-family:'Playfair Display',serif; font-size:1.6rem; color:#FFFFFF; margin-bottom:1.25rem;">
                        Didukung Hasil Uji Lembaga Terakreditasi
                    </h3>
                    <p style="color:#94A3B8; font-size:0.95rem; line-height:1.7; margin-bottom:2rem;">
                        Untuk setiap pengiriman kontainer ekspor, pembeli menerima bundel dokumen kualitas resmi:
                    </p>

                    <div style="display:flex; flex-direction:column; gap:1.25rem; margin-bottom:2rem;">
                        <div style="display:flex; gap:1rem; align-items:center;">
                            <div style="width:40px; height:40px; border-radius:10px; background:rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; font-size:1.2rem;">📊</div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Certificate of Analysis (COA)</div>
                                <div style="font-size:0.8rem; color:#94A3B8;">Analisis proksimat ASTM resmi dari PT Sucofindo / SGS.</div>
                            </div>
                        </div>

                        <div style="display:flex; gap:1rem; align-items:center;">
                            <div style="width:40px; height:40px; border-radius:10px; background:rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; font-size:1.2rem;">🛡️</div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">SHTC (Self-Heating Test Certificate)</div>
                                <div style="font-size:0.8rem; color:#94A3B8;">Uji panas 140°C 24 jam untuk penetapan Non-Dangerous Goods.</div>
                            </div>
                        </div>

                        <div style="display:flex; gap:1rem; align-items:center;">
                            <div style="width:40px; height:40px; border-radius:10px; background:rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; font-size:1.2rem;">📑</div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">MSDS (Material Safety Data Sheet)</div>
                                <div style="font-size:0.8rem; color:#94A3B8;">Dokumen lembar data keselamatan internasional 16 klausul.</div>
                            </div>
                        </div>

                        <div style="display:flex; gap:1rem; align-items:center;">
                            <div style="width:40px; height:40px; border-radius:10px; background:rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; font-size:1.2rem;">🚢</div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">COO (Certificate of Origin) & V-Legal</div>
                                <div style="font-size:0.8rem; color:#94A3B8;">Keringanan tarif bea masuk (Form AK, Form E, Form D).</div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ url('/contact') }}" class="btn btn-primary" style="width:100%; justify-content:center; font-weight:700;">
                        Minta Salinan Contoh Dokumen COA & SHTC
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     BUYER'S GUIDE: MEMILIH BRIKET BERKUALITAS
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container" style="max-width:960px;">
        <div style="text-align:center; margin-bottom:3.5rem;">
            <span class="section-eyebrow">Panduan Pembeli Cerdas</span>
            <h2 class="section-title">Cara Membedakan Briket Kelapa Asli vs Tiruan</h2>
            <p class="section-desc">
                Banyak briket beredar di pasaran yang dicampur dengan serbuk kayu hutan liar atau tanah lempung untuk menekan biaya. Berikut cara mudah membedakannya:
            </p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
            <!-- Premium Side -->
            <div style="background:#F0FDF4; border:1px solid #BBF7D0; border-radius:18px; padding:2rem;">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:1.25rem;">
                    <span style="font-size:1.5rem;">✅</span>
                    <h3 style="font-size:1.25rem; font-weight:700; color:#166534;">Briket Kelapa Premium (TAISIR)</h3>
                </div>

                <ul style="display:flex; flex-direction:column; gap:1rem; font-size:0.9rem; color:#14532D; line-height:1.6;">
                    <li><strong>Warna Abu:</strong> Abu putih salju atau perak terang, menandakan batok kelapa tua berkualitas tanpa pasir.</li>
                    <li><strong>Ketahanan Abu:</strong> Abu menempel rapi pada briket dan tidak mudah rontok ke dalam tembakau shisha.</li>
                    <li><strong>Aroma:</strong> Bersih tanpa bau sama sekali, rasa tembakau shisha tetap murni 100%.</li>
                    <li><strong>Durasi Bakar:</strong> Konsisten membara 2.5 hingga 3 jam tanpa kehilangan panas.</li>
                    <li><strong>Fisik:</strong> Sudut tajam presisi, tidak berminyak, dan tidak rontok saat dipegang.</li>
                </ul>
            </div>

            <!-- Inferior Side -->
            <div style="background:#FEF2F2; border:1px solid #FECACA; border-radius:18px; padding:2rem;">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:1.25rem;">
                    <span style="font-size:1.5rem;">❌</span>
                    <h3 style="font-size:1.25rem; font-weight:700; color:#991B1B;">Briket Campuran / Murahan</h3>
                </div>

                <ul style="display:flex; flex-direction:column; gap:1rem; font-size:0.9rem; color:#7F1D1D; line-height:1.6;">
                    <li><strong>Warna Abu:</strong> Abu kecokelatan, abu hitam, atau kemerahan akibat kontaminasi tanah dan kulit kayu.</li>
                    <li><strong>Ketahanan Abu:</strong> Abu sangat tebal dan cepat rontok, mengotori pemanggang atau bowl shisha.</li>
                    <li><strong>Aroma:</strong> Mengeluarkan asap pedih di mata dan bau bahan kimia atau belerang sintetis.</li>
                    <li><strong>Durasi Bakar:</strong> Cepat habis dalam 45-60 menit dan panas tidak stabil naik-turun.</li>
                    <li><strong>Fisik:</strong> Mudah retak saat terbakar, mengeluarkan percikan api berbahaya (sparking).</li>
                </ul>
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
            Konsultasikan Kebutuhan Spesifikasi Briket Anda
        </h2>
        <p style="color:#94A3B8; font-size:1.05rem; max-width:620px; margin:0 auto 2.5rem; line-height:1.7;">
            Kami dapat menyesuaikan spesifikasi kadar abu, ukuran cube, dan jenis packaging sesuai preferensi pasar di negara Anda. Hubungi spesialis teknis kami sekarang.
        </p>
        <div style="display:flex; justify-content:center; gap:1.25rem; flex-wrap:wrap;">
            <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20berkonsultasi%20mengenai%20spesifikasi%20dan%20sertifikasi%20briket." target="_blank" rel="noopener" class="btn btn-primary btn-lg" style="font-weight:700;">
                💬 Hubungi WhatsApp Teknis
            </a>
            <a href="{{ url('/contact') }}" class="btn btn-outline btn-lg" style="font-weight:700;">
                Kirim Pertanyaan / RFQ
            </a>
        </div>
    </div>
</section>

@endsection
