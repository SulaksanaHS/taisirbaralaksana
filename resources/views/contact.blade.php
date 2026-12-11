@extends('layouts.app')

@section('title', 'Kontak & Permintaan Penawaran Ekspor Briket – PT. TAISIR BARA LAKSANA')
@section('meta_description', 'Hubungi tim ekspor PT. TAISIR BARA LAKSANA untuk pemesanan arang briket tempurung kelapa, permintaan sampel gratis (1-2 kg), atau konsultasi private label OEM.')

@section('content')

<!-- ============================================
     PAGE HERO
     ============================================ -->
<section class="page-hero" style="background:linear-gradient(135deg, #0B0E14 0%, #161B22 100%); padding:5rem 0 3.5rem; border-bottom:1px solid rgba(255,255,255,0.08); position:relative; overflow:hidden;">
    <div style="position:absolute; inset:0; opacity:0.25;">
        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=1920&q=80" alt="Kontak Ekspor Briket" style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div class="container" style="position:relative; z-index:2;">
        <div class="page-hero-eyebrow" style="color:#F59E0B; font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; margin-bottom:0.75rem;">
            Kontak & Kemitraan Ekspor
        </div>
        <h1 class="page-hero-title" style="font-family:'Playfair Display',serif; font-size:clamp(2.4rem, 4.5vw, 3.5rem); color:#FFFFFF; margin-bottom:1rem; font-weight:800; line-height:1.2;">
            Permintaan Penawaran & Sampel Briket
        </h1>
        <p class="page-hero-desc" style="color:#94A3B8; font-size:1.1rem; max-width:680px; line-height:1.7; margin-bottom:1.5rem;">
            Diskusikan kebutuhan arang briket kelapa, jadwal pengapalan FCL, atau pengiriman sampel tester ke negara Anda bersama tim spesialis ekspor PT. TAISIR BARA LAKSANA.
        </p>
        <div class="breadcrumb" style="display:flex; gap:0.5rem; align-items:center; font-size:0.875rem; color:#64748B;">
            <a href="{{ url('/') }}" style="color:#94A3B8; text-decoration:none;">Beranda</a>
            <span class="breadcrumb-sep">›</span>
            <span style="color:#F59E0B;">Kontak & RFQ</span>
        </div>
    </div>
</section>

<!-- ============================================
     CONTACT & RFQ SECTION
     ============================================ -->
<section class="section-pad" style="background:#F8FAFC;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1.6fr; gap:4rem; align-items:start;">

            <!-- Left: Contact Details & Quick Links -->
            <div>
                <span class="section-eyebrow">Layanan Pelanggan Ekspor</span>
                <h2 class="section-title" style="font-size:2rem; margin-bottom:1rem;">Terhubung Langsung dengan Tim Pabrik</h2>
                <p class="section-desc" style="margin-bottom:2rem;">
                    Kami siap melayani korespondensi dalam Bahasa Indonesia dan Bahasa Inggris untuk menanggapi pertanyaan penawaran harga FOB/CIF serta dokumen pengapalan.
                </p>

                <!-- Info Cards -->
                <div style="display:flex; flex-direction:column; gap:1.25rem;">
                    <!-- Factory Address -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:1.25rem; display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:12px; background:rgba(249,115,22,0.1); color:var(--color-accent); display:flex; align-items:center; justify-content:center; font-size:1.25rem; flex-shrink:0;">🏭</div>
                        <div>
                            <div style="font-size:0.75rem; color:var(--color-gray-400); text-transform:uppercase; font-weight:700; letter-spacing:0.05em; margin-bottom:2px;">Fasilitas Pabrik & Warehouse</div>
                            <div style="font-size:0.95rem; font-weight:700; color:var(--color-primary);">Kawasan Industri Agro Terpadu</div>
                            <div style="font-size:0.85rem; color:var(--color-gray-500); margin-top:2px;">Jawa Timur, Indonesia (Akses Pelabuhan Tanjung Perak)</div>
                        </div>
                    </div>

                    <!-- Marketing Office -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:1.25rem; display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:12px; background:rgba(249,115,22,0.1); color:var(--color-accent); display:flex; align-items:center; justify-content:center; font-size:1.25rem; flex-shrink:0;">🏢</div>
                        <div>
                            <div style="font-size:0.75rem; color:var(--color-gray-400); text-transform:uppercase; font-weight:700; letter-spacing:0.05em; margin-bottom:2px;">Kantor Pemasaran & Ekspor</div>
                            <div style="font-size:0.95rem; font-weight:700; color:var(--color-primary);">Gedung Sentral Ekspor Lt. 18</div>
                            <div style="font-size:0.85rem; color:var(--color-gray-500); margin-top:2px;">Jakarta Pusat 10220, DKI Jakarta, Indonesia</div>
                        </div>
                    </div>

                    <!-- WhatsApp Hotline -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:1.25rem; display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:12px; background:rgba(37,211,102,0.1); color:#25D366; display:flex; align-items:center; justify-content:center; font-size:1.25rem; flex-shrink:0;">💬</div>
                        <div>
                            <div style="font-size:0.75rem; color:var(--color-gray-400); text-transform:uppercase; font-weight:700; letter-spacing:0.05em; margin-bottom:2px;">WhatsApp Hotline Ekspor (Fast Response)</div>
                            <a href="https://wa.me/6281288997700" target="_blank" rel="noopener" style="font-size:1rem; font-weight:700; color:#128C7E; text-decoration:none;">+62 82322449753</a>
                            <div style="font-size:0.8rem; color:var(--color-gray-500); margin-top:2px;">Aktif setiap hari (08.00 – 21.00 WIB)</div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:1.25rem; display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:12px; background:rgba(249,115,22,0.1); color:var(--color-accent); display:flex; align-items:center; justify-content:center; font-size:1.25rem; flex-shrink:0;">✉️</div>
                        <div>
                            <div style="font-size:0.75rem; color:var(--color-gray-400); text-transform:uppercase; font-weight:700; letter-spacing:0.05em; margin-bottom:2px;">Email Resmi Ekspor</div>
                            <a href="mailto:taisirbaralaksana@gmail.com" style="font-size:0.95rem; font-weight:700; color:var(--color-primary); text-decoration:none;">taisirbaralaksana@gmail.com</a>
                            <div style="font-size:0.8rem; color:var(--color-gray-500); margin-top:2px;">sales@taisirbriket.com</div>
                        </div>
                    </div>
                </div>

                <!-- Fast WhatsApp Card -->
                <div style="background:linear-gradient(135deg, #111827, #1F2937); border-radius:18px; padding:1.75rem; margin-top:2rem; color:#FFFFFF; border:1px solid rgba(255,255,255,0.1);">
                    <h4 style="font-family:'Playfair Display',serif; font-size:1.2rem; color:#FCD34D; margin-bottom:0.5rem;">Butuh Respons Kilat?</h4>
                    <p style="font-size:0.875rem; color:#94A3B8; line-height:1.6; margin-bottom:1.25rem;">
                        Tim sales kami siap menjawab rincian harga per ton (FOB Surabaya / Jakarta) dan estimasi freight laut dalam hitungan menit via WhatsApp.
                    </p>
                    <a href="https://wa.me/6281288997700?text=Halo%20PT%20TAISIR,%20saya%20ingin%20meminta%20price%20list%20briket%20ekspor%20terbaru." target="_blank" rel="noopener" class="btn btn-primary btn-sm" style="width:100%; justify-content:center; font-weight:700;">
                        Chat Langsung ke WhatsApp Ekspor
                    </a>
                </div>
            </div>

            <!-- Right: RFQ Form -->
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:24px; padding:2.5rem; box-shadow:0 15px 40px rgba(0,0,0,0.04);">
                <div style="margin-bottom:2rem;">
                    <h3 style="font-family:'Playfair Display',serif; font-size:1.75rem; color:var(--color-primary); font-weight:700; margin-bottom:0.5rem;">
                        Formulir Permintaan Penawaran (RFQ)
                    </h3>
                    <p style="font-size:0.9rem; color:var(--color-gray-500); line-height:1.6;">
                        Isi formulir di bawah ini dengan lengkap. Tim ekspor kami akan mengirimkan surat penawaran resmi (Official Quotation) dalam waktu 1×24 jam.
                    </p>
                </div>

                @if(session('success'))
                    <div style="background:#DCFCE7; border:1px solid #86EFAC; color:#166534; padding:1rem 1.25rem; border-radius:12px; margin-bottom:1.5rem; font-size:0.95rem; font-weight:600;">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" id="rfqForm">
                    @csrf

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Nama Lengkap *</label>
                            <input type="text" name="nama" required placeholder="Contoh: Ahmad Fauzan" style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Nama Perusahaan / Brand</label>
                            <input type="text" name="perusahaan" placeholder="Contoh: Al-Bara Hookah Trading" style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Email Bisnis *</label>
                            <input type="email" name="email" required placeholder="name@company.com" style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">No. WhatsApp / Telepon *</label>
                            <input type="text" name="telepon" required placeholder="+62 / +966 / +971 ..." style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Negara / Pelabuhan Tujuan *</label>
                            <input type="text" name="port" required placeholder="Contoh: Jeddah Port, Saudi Arabia" style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Produk yang Diminati *</label>
                            <select name="produk" required style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; background:#fff; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                                <option value="Platinum Cube 25mm">Platinum Cube 25×25×25 mm (Shisha)</option>
                                <option value="Jumbo Cube 26mm">Jumbo Cube 26×26×26 mm (Shisha)</option>
                                <option value="Mega Cube 28mm">Mega Cube 27mm / 28mm (Hookah)</option>
                                <option value="Kaloud Cut 1/3 Circle">Kaloud Cut 1/3 Circle (HMD Lotus)</option>
                                <option value="Finger / Cylinder">Finger / Cylinder (20×35 & 20×50 mm)</option>
                                <option value="Hexagonal BBQ">Hexagonal BBQ 50×100 / 200 mm</option>
                                <option value="Sawdust Charcoal Hexagonal">Sawdust Charcoal Hexagonal Grade A</option>
                                <option value="Pillow / Oval">Pillow / Oval Briquettes</option>
                                <option value="OEM / Custom Formula">Layanan OEM / Cetak Merek Sendiri</option>
                            </select>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Perkiraan Volume Pesanan *</label>
                            <select name="volume" required style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; background:#fff; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                                <option value="Sample Tester (1-2 kg)">Paket Sampel Tester (1 - 2 kg)</option>
                                <option value="1 Kontainer 20ft FCL (~18 MT)">1 Kontainer 20ft FCL (~18 MT)</option>
                                <option value="1 Kontainer 40ft HC (~25-26 MT)">1 Kontainer 40ft HC (~25-26 MT)</option>
                                <option value="Multi-Kontainer Reguler Bulanan">Multi-Kontainer Reguler Bulanan</option>
                                <option value="Distribusi Domestik Indonesia">Distribusi Domestik Indonesia</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Pilihan Kemasan</label>
                            <select name="kemasan" style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; background:#fff; transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';">
                                <option value="Standard Inner Box 1kg + Master 10kg">Standard Inner Box 1kg + Master 10kg</option>
                                <option value="Custom OEM Brand Box 1kg">Custom OEM Brand Box 1kg (Merek Sendiri)</option>
                                <option value="Master Box 10kg Polos (Bulk)">Master Box 10kg Polos (Bulk)</option>
                                <option value="Karung PP 20kg">Karung PP 20kg</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom:1.75rem;">
                        <label style="display:block; font-size:0.825rem; font-weight:700; color:var(--color-gray-700); margin-bottom:0.4rem;">Catatan Khusus / Spesifikasi Tambahan *</label>
                        <textarea name="pesan" required rows="4" placeholder="Tuliskan detail kebutuhan Anda (misal: syarat kadar abu tertentu, alamat pengiriman kurir sampel, rencana waktu pemesanan, atau ketentuan FOB/CIF)..." style="width:100%; padding:0.8rem 1rem; border:1px solid #CBD5E1; border-radius:10px; font-size:0.9rem; outline:none; transition:border-color 0.2s; resize:vertical;" onfocus="this.style.borderColor='var(--color-accent)';" onblur="this.style.borderColor='#CBD5E1';"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%; justify-content:center; font-weight:700; font-size:1rem; padding:1rem;" id="submitBtn">
                        Kirim Permintaan Penawaran (RFQ)
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
    // URL Query pre-filler
    const urlParams = new URLSearchParams(window.location.search);
    const productParam = urlParams.get('product');
    if (productParam) {
        const select = document.querySelector('select[name="produk"]');
        if (select) {
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].value.toLowerCase().includes(productParam.toLowerCase())) {
                    select.selectedIndex = i;
                    break;
                }
            }
        }
    }
</script>
@endpush

@endsection
