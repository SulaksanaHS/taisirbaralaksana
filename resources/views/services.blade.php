@extends('layouts.app')

@section('title', 'Katalog Produk Arang Briket – PT. TAISIR BARA LAKSANA')
@section('meta_description', 'Katalog lengkap arang briket tempurung kelapa kualitas ekspor: Shisha Cube 25mm/26mm, Kaloud Cut, Hexagonal BBQ, Finger Briquette, Sawdust Charcoal, dan layanan OEM Private Label.')

@section('content')

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="page-hero" style="background:linear-gradient(135deg, #0B0E14 0%, #161B22 100%); padding:5rem 0 3.5rem; border-bottom:1px solid rgba(255,255,255,0.08); position:relative; overflow:hidden;">
    <div style="position:absolute; inset:0; opacity:0.25;">
        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=1920&q=80" alt="Briket Arang Kelapa" style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div class="container" style="position:relative; z-index:2;">
        <div class="page-hero-eyebrow" style="color:#F59E0B; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; margin-bottom:0.75rem;">
            Katalog Produk Ekspor
        </div>
        <h1 class="page-hero-title" style="font-family:'Playfair Display',serif; font-size:clamp(2.4rem, 4.5vw, 3.5rem); color:#FFFFFF; margin-bottom:1rem; font-weight:800; line-height:1.2;">
            Katalog Arang Briket Kelapa & Biomassa
        </h1>
        <p class="page-hero-desc" style="color:#94A3B8; font-size:1.1rem; max-width:680px; line-height:1.7; margin-bottom:1.5rem;">
            Pilihan briket arang tempurung kelapa alami kualitas premium untuk shisha/hookah lounge internasional, restoran BBQ gourmet, serta layanan manufaktur kemasan merek sendiri (OEM/Private Label).
        </p>
        <div class="breadcrumb" style="display:flex; gap:0.5rem; align-items:center; font-size:0.875rem; color:#64748B;">
            <a href="{{ url('/') }}" style="color:#94A3B8; text-decoration:none;">Beranda</a>
            <span class="breadcrumb-sep">›</span>
            <span style="color:#F59E0B;">Katalog Produk</span>
        </div>
    </div>
</section>

<!-- ============================================
     FILTER & CATALOG SECTION
     ============================================ -->
<section class="section-pad" style="background:#F8FAFC;">
    <div class="container">

        <!-- Category Filter Tabs -->
        <div class="catalog-filter-bar" id="catalogFilter">
            <button class="filter-pill active" data-filter="all">Semua Varian (8)</button>
            <button class="filter-pill" data-filter="shisha">Shisha & Hookah Grade</button>
            <button class="filter-pill" data-filter="bbq">BBQ & Grilling</button>
            <button class="filter-pill" data-filter="biomass">Sawdust & Biomassa</button>
            <button class="filter-pill" data-filter="oem">OEM / Private Label</button>
        </div>

        <!-- Products Grid -->
        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:2rem;" id="catalogGrid">

            <!-- Item 1: Cube 25mm -->
            <div class="briquette-card product-item" data-category="shisha">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=800&q=80" alt="Cube Briquette 25mm" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Shisha / Hookah</div>
                    <div class="briquette-grade">Best Seller</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">100% Batok Kelapa Murni</div>
                    <h3 class="briquette-title">Platinum Cube 25×25×25 mm</h3>
                    <p class="briquette-desc">Ukuran briket shisha standar dunia terpopuler. 72 pcs per 1kg box. Pembakaran stabil, tanpa percikan dan tidak menghasilkan bau sulfur.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">1.8% – 2.2%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">2.5 Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kalori Panas</span>
                            <span class="spec-mini-val">&gt; 7.500 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Isi / 1 Kg</span>
                            <span class="spec-mini-val">72 Pieces</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=Cube25mm" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20dan%20sampel%20Briket%20Cube%2025mm." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 2: Cube 26mm -->
            <div class="briquette-card product-item" data-category="shisha">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80" alt="Cube Briquette 26mm" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Hookah Lounge</div>
                    <div class="briquette-grade">Super Premium</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">100% Batok Kelapa Murni</div>
                    <h3 class="briquette-title">Jumbo Cube 26×26×26 mm</h3>
                    <p class="briquette-desc">Ukuran ekstra padat favorit di pasar shisha Eropa, Turki, dan Rusia. 64 pcs per 1kg box. Menghasilkan panas mantap lebih lama.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">&lt; 2.0%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">3 Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kalori Panas</span>
                            <span class="spec-mini-val">&gt; 7.600 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Isi / 1 Kg</span>
                            <span class="spec-mini-val">64 Pieces</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=Cube26mm" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20dan%20sampel%20Briket%20Jumbo%20Cube%2026mm." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 3: Cube 27 & 28mm -->
            <div class="briquette-card product-item" data-category="shisha">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&q=80" alt="Cube Briquette 28mm" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Extra Heavy</div>
                    <div class="briquette-grade">High Output</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">100% Batok Kelapa Murni</div>
                    <h3 class="briquette-title">Mega Cube 27mm & 28×28×28 mm</h3>
                    <p class="briquette-desc">Briket kubus ukuran besar (54-56 pcs/kg) untuk sesi shisha panjang tanpa perlu sering mengganti arang. Abu putih super halus.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">&lt; 2.2%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">3+ Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kalori Panas</span>
                            <span class="spec-mini-val">&gt; 7.600 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Isi / 1 Kg</span>
                            <span class="spec-mini-val">54-56 Pieces</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=Cube28mm" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20dan%20sampel%20Briket%20Mega%20Cube%2028mm." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 4: Kaloud / Flat Cut -->
            <div class="briquette-card product-item" data-category="shisha">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=800&q=80" alt="Kaloud Briquettes" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Lotus Kaloud HMD</div>
                    <div class="briquette-grade">Special Cut</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">Shisha Heat Management</div>
                    <h3 class="briquette-title">Kaloud Lotus Cut (1/3 Circle)</h3>
                    <p class="briquette-desc">Bentuk segmen melingkar yang dirancang presisi untuk perangkat pengatur panas (HMD Kaloud/Lotus). 3 pcs pas membentuk lingkaran penuh.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">&lt; 2.2%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">2.5 Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kalori Panas</span>
                            <span class="spec-mini-val">&gt; 7.450 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Isi / 1 Kg</span>
                            <span class="spec-mini-val">72 Pieces</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=KaloudCut" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20Briket%20Kaloud%20Cut." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 5: Finger / Cylinder -->
            <div class="briquette-card product-item" data-category="shisha">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80" alt="Finger Briquettes" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Hookah Finger</div>
                    <div class="briquette-grade">Cylinder Cut</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">100% Batok Kelapa Murni</div>
                    <h3 class="briquette-title">Finger / Cylinder 20×35 & 20×50 mm</h3>
                    <p class="briquette-desc">Briket silinder stik ramping favorit pasar Mediterania, Timur Tengah, dan Yunani. Cepat menyala dan memancarkan panas terpusat.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">2.0% – 2.4%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">2.0 – 2.5 Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kalori Panas</span>
                            <span class="spec-mini-val">&gt; 7.400 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Asap & Bau</span>
                            <span class="spec-mini-val">Nol (0%)</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=FingerCylinder" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20Briket%20Finger%20Cylinder." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 6: Hexagonal BBQ -->
            <div class="briquette-card product-item" data-category="bbq">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=800&q=80" alt="Hexagonal BBQ Briquette" class="briquette-thumb">
                    <div class="briquette-badge">🥩 Gourmet BBQ</div>
                    <div class="briquette-grade">Restaurant Grade</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">Coconut / Hardwood Mix</div>
                    <h3 class="briquette-title">Hexagonal BBQ 50×100 / 50×200 mm</h3>
                    <p class="briquette-desc">Bentuk segi enam berlubang tengah untuk ventilasi oksigen optimal. Membara 4 hingga 5 jam tanpa henti, abu padat tidak berterbangan ke makanan.</p>
                    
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
                            <span class="spec-mini-label">Kalori Panas</span>
                            <span class="spec-mini-val">&gt; 7.200 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kemasan</span>
                            <span class="spec-mini-val">10kg / 20kg Box</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=HexagonalBBQ" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20Briket%20Hexagonal%20BBQ." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 7: Sawdust Charcoal Briquette -->
            <div class="briquette-card product-item" data-category="biomass">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&q=80" alt="Sawdust Charcoal Briquette" class="briquette-thumb">
                    <div class="briquette-badge">🥢 Japanese & Korean BBQ</div>
                    <div class="briquette-grade">Grade A Export</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">100% Serbuk Kayu Alami</div>
                    <h3 class="briquette-title">Sawdust Charcoal Hexagonal Grade A</h3>
                    <p class="briquette-desc">Arang briket serbuk kayu ramah lingkungan tanpa perekat kimia. Karbon terikat tinggi (&gt;85%), panas stabil sangat tinggi mirip Binchotan.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">2.5% – 3.5%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">4 – 6 Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Karbon Terikat</span>
                            <span class="spec-mini-val">&gt; 85%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Standar Ekspor</span>
                            <span class="spec-mini-val">Jepang & Korea</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=SawdustGradeA" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20Sawdust%20Charcoal%20Briquette." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 8: Pillow / Oval Briquette -->
            <div class="briquette-card product-item" data-category="bbq">
                <div class="briquette-thumb-wrapper">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80" alt="Pillow Charcoal Briquette" class="briquette-thumb">
                    <div class="briquette-badge">🔥 Outdoor Grilling</div>
                    <div class="briquette-grade">Quick Ignition</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">Coconut Biomass Briquette</div>
                    <h3 class="briquette-title">Pillow / Oval Charcoal Briquettes</h3>
                    <p class="briquette-desc">Briket bentuk bantal bulat padat untuk barbecue luar ruangan dan kebutuhan industri rumah tangga. Praktis, panas stabil, dan mudah ditumpuk.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kadar Abu</span>
                            <span class="spec-mini-val">4.0% – 6.0%</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Durasi Bakar</span>
                            <span class="spec-mini-val">2.5 – 3.5 Jam</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kalori Panas</span>
                            <span class="spec-mini-val">&gt; 7.000 kcal</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Kemasan</span>
                            <span class="spec-mini-val">Karung 20kg / Box</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=PillowOval" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Minta Penawaran
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20tanya%20harga%20Briket%20Pillow%20Oval." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

            <!-- Item 9: OEM Private Label -->
            <div class="briquette-card product-item" data-category="oem">
                <div class="briquette-thumb-wrapper" style="background:linear-gradient(135deg, #1A1D20, #0E1116); display:flex; align-items:center; justify-content:center;">
                    <div style="text-align:center; padding:2rem;">
                        <div style="font-size:3.5rem; margin-bottom:0.5rem;">🏷️</div>
                        <div style="color:#FCD34D; font-weight:700; font-size:1.1rem; font-family:'Playfair Display',serif;">Custom Brand Packaging</div>
                    </div>
                    <div class="briquette-badge">✨ Custom Branding</div>
                    <div class="briquette-grade">OEM Service</div>
                </div>
                <div class="briquette-body">
                    <div class="briquette-category">Private Label Solution</div>
                    <h3 class="briquette-title">Layanan OEM & Cetak Merek Sendiri</h3>
                    <p class="briquette-desc">Produksi briket dengan packaging eksklusif brand Anda. Kami bantu proses desain kemasan, laminasi glossy/doff, gold hot-stamp, hingga paletisasi ekspor.</p>
                    
                    <div class="spec-mini-grid">
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Inner Box</span>
                            <span class="spec-mini-val">1 Kg / 2 Kg Custom</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Master Box</span>
                            <span class="spec-mini-val">10 Kg / 20 Kg Kraft</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Inner Plastic</span>
                            <span class="spec-mini-val">Sealed Anti Lembab</span>
                        </div>
                        <div class="spec-mini-item">
                            <span class="spec-mini-label">Minimum Order</span>
                            <span class="spec-mini-val">1 FCL (20ft)</span>
                        </div>
                    </div>

                    <div style="margin-top:auto; display:flex; gap:0.75rem;">
                        <a href="{{ url('/contact') }}?product=OEMPrivateLabel" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
                            Konsultasi Desain OEM
                        </a>
                        <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20tertarik%20dengan%20layanan%20OEM%20Private%20Label%20Briket." target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="padding:0.6rem 0.9rem;" title="Chat WhatsApp">
                            💬
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ============================================
     OEM & PACKAGING EXCELLENCE SHOWCASE
     ============================================ -->
<section class="section-pad" style="background:#FFFFFF;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center;">
            <div>
                <span class="section-eyebrow">Standar Pengemasan Ekspor</span>
                <h2 class="section-title">Proteksi Maksimal Melintasi Samudra</h2>
                <p class="section-desc">
                    Kelembaban udara di laut lepas dapat menurunkan kualitas briket jika tidak dikemas secara benar. PT. TAISIR BARA LAKSANA menerapkan standar 3 lapis perlindungan (*triple-layer protection*) untuk setiap pengiriman kargo ekspor.
                </p>

                <div style="margin-top:2rem; display:flex; flex-direction:column; gap:1.25rem;">
                    <div style="padding:1.25rem; background:#F8FAFC; border-radius:14px; border-left:4px solid var(--color-accent);">
                        <strong style="color:var(--color-primary); font-size:1.05rem;">1. Lapisan Plastik Kedap Udara (Inner Shrink Bag)</strong>
                        <p style="font-size:0.875rem; color:var(--color-gray-600); margin-top:4px;">Setiap 1kg briket dibungkus plastik tahan air dengan segel panas untuk mengunci kadar air tetap &lt;5%.</p>
                    </div>

                    <div style="padding:1.25rem; background:#F8FAFC; border-radius:14px; border-left:4px solid var(--color-accent);">
                        <strong style="color:var(--color-primary); font-size:1.05rem;">2. Inner Box 1kg Full Color (Duplex Coated)</strong>
                        <p style="font-size:0.875rem; color:var(--color-gray-600); margin-top:4px;">Karton duplex tebal 250-300 gsm dengan cetakan warna tajam, barcode EAN-13, dan teks multibahasa (Inggris, Arab, Jerman, Prancis).</p>
                    </div>

                    <div style="padding:1.25rem; background:#F8FAFC; border-radius:14px; border-left:4px solid var(--color-accent);">
                        <strong style="color:var(--color-primary); font-size:1.05rem;">3. Master Carton 10kg/20kg Double-Wall Corrugated</strong>
                        <p style="font-size:0.875rem; color:var(--color-gray-600); margin-top:4px;">Karton luar ekstra kuat (K/M/K flute 5 lapis) yang tahan tumpuk hingga 10 tingkat dalam kontainer.</p>
                    </div>
                </div>
            </div>

            <div>
                <div style="background:linear-gradient(135deg, #0F172A, #1E293B); border-radius:24px; padding:2.5rem; color:#FFFFFF; border:1px solid rgba(255,255,255,0.1);">
                    <h3 style="font-family:'Playfair Display',serif; font-size:1.6rem; margin-bottom:1.25rem; color:#FCD34D;">
                        Layanan Cetak Merek Sendiri (OEM)
                    </h3>
                    <p style="font-size:0.95rem; color:#CBD5E1; line-height:1.7; margin-bottom:2rem;">
                        Apakah Anda pemilik merek shisha, distributor rokok elektrik, atau pemilik restoran BBQ di luar negeri? Kami dapat mencetak merek dan logo Anda pada seluruh kemasan.
                    </p>

                    <div style="display:flex; flex-direction:column; gap:1rem; margin-bottom:2rem;">
                        <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.9rem;">
                            <span style="color:#10B981; font-weight:700;">✓</span> Bantuan desain kemasan profesional gratis
                        </div>
                        <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.9rem;">
                            <span style="color:#10B981; font-weight:700;">✓</span> Pilihan finishing: Matte, Glossy, Foil Emas, Spot UV
                        </div>
                        <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.9rem;">
                            <span style="color:#10B981; font-weight:700;">✓</span> Kerahasiaan formula & hak merek terjamin (NDA)
                        </div>
                        <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.9rem;">
                            <span style="color:#10B981; font-weight:700;">✓</span> Lead time produksi cepat (15-20 hari per kontainer)
                        </div>
                    </div>

                    <a href="{{ url('/contact') }}?service=OEM" class="btn btn-primary" style="width:100%; justify-content:center; font-weight:700;">
                        Konsultasikan Merek OEM Anda
                    </a>
                </div>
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
            Butuh Sampel Tester Briket ke Negara Anda?
        </h2>
        <p style="color:#94A3B8; font-size:1.05rem; max-width:620px; margin:0 auto 2.5rem; line-height:1.7;">
            Kami siap mengirimkan sampel gratis (1-2 kg) untuk Anda uji di laboratorium atau shisha lounge Anda. Hubungi kami melalui WhatsApp atau form RFQ.
        </p>
        <div style="display:flex; justify-content:center; gap:1.25rem; flex-wrap:wrap;">
            <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20meminta%20sampel%20briket%20arang%20kelapa%20untuk%20diuji." target="_blank" rel="noopener" class="btn btn-primary btn-lg" style="font-weight:700;">
                💬 Hubungi WhatsApp Ekspor
            </a>
            <a href="{{ url('/contact') }}" class="btn btn-outline btn-lg" style="font-weight:700;">
                Formulir Permintaan Sampel / RFQ
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Interactive Catalog Filter
    const filterButtons = document.querySelectorAll('.filter-pill');
    const productItems = document.querySelectorAll('.product-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const filterValue = button.dataset.filter;

            productItems.forEach(item => {
                if (filterValue === 'all' || item.dataset.category === filterValue) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush

@endsection
