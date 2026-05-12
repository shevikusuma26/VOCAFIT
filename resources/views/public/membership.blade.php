@extends('public.layouts.app')
@section('title', 'Membership')
@section('content')

{{-- HERO --}}
<section style="background:var(--gradient);padding:90px 0 70px;position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1920&q=80') center/cover;opacity:0.1;"></div>
    <div class="container text-center text-white position-relative" data-aos="fade-up">
        <h1 class="display-5" style="font-weight:900;">Pilih Paket Membership</h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.8);max-width:560px;margin:1rem auto 0;font-size:1.05rem;">Harga disesuaikan dengan status Anda di lingkungan UNESA – terjangkau, fleksibel, dan penuh manfaat.</p>
    </div>
</section>

{{-- PRICING CARDS --}}
<section class="section-py">
    <div class="container">

        {{-- PAYMENT INFO BANNER --}}
        <div class="mb-5 p-4 rounded-4" style="background:linear-gradient(135deg,rgba(21,101,192,0.04),rgba(21,101,192,0.08));border:1px solid rgba(21,101,192,0.15);" data-aos="fade-up">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;border-radius:12px;background:var(--gradient);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-credit-card-2-front-fill text-white fs-5"></i>
                </div>
                <div>
                    <h5 style="font-weight:800;margin:0;color:var(--primary-dark);">Metode Pembayaran</h5>
                    <p style="margin:0;color:var(--muted);font-size:0.85rem;">Kami menyediakan berbagai metode pembayaran yang aman dan mudah</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-white text-center h-100" style="border:1px solid var(--border);">
                        <i class="bi bi-bank2" style="font-size:1.8rem;color:var(--primary);"></i>
                        <div style="font-weight:700;margin-top:8px;">Bank BTN</div>
                        <div style="font-weight:800;color:var(--primary);font-size:1.05rem;">0037701500177047</div>
                        <div style="font-size:0.8rem;color:var(--muted);">a.n. VOCAFIT UNESA</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-white text-center h-100" style="border:1px solid var(--border);">
                        <i class="bi bi-bank" style="font-size:1.8rem;color:var(--accent);"></i>
                        <div style="font-weight:700;margin-top:8px;">SEABANK</div>
                        <div style="font-weight:800;color:var(--accent);font-size:1.05rem;">901519510705</div>
                        <div style="font-size:0.8rem;color:var(--muted);">a.n. VOCAFIT UNESA</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 text-center h-100 cursor-pointer" style="border:2px dashed var(--accent);background:rgba(255,107,53,0.04);" onclick="openQrisModal(null,'Scan QRIS')">
                        <i class="bi bi-qr-code" style="font-size:1.8rem;color:var(--accent);"></i>
                        <div style="font-weight:700;margin-top:8px;">QRIS</div>
                        <div style="font-size:0.85rem;color:var(--accent);font-weight:600;">Klik untuk lihat QR</div>
                        <div style="font-size:0.8rem;color:var(--muted);">Semua e-wallet & m-banking</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PRICING CARDS --}}
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="badge-pill badge-accent-pill mb-3">🎯 Paket Tersedia</span>
            <h2 class="section-title">Pilih Sesuai Kategori Anda</h2>
            <p class="section-sub">Setiap paket memberikan akses penuh ke semua fasilitas VOCAFIT</p>
        </div>

        <div class="row g-4 justify-content-center mb-5">
            @foreach($prices as $i => $price)
            @php
                $featured = $price->category === 'mahasiswa_vokasi';
                $icons = ['mahasiswa_vokasi'=>'bi-mortarboard-fill','mahasiswa_unesa'=>'bi-book-half','dosen_karyawan'=>'bi-briefcase-fill','umum'=>'bi-people-fill'];
                $colors = ['mahasiswa_vokasi'=>'var(--gradient-accent)','mahasiswa_unesa'=>'var(--gradient)','dosen_karyawan'=>'linear-gradient(135deg,#7C3AED,#8B5CF6)','umum'=>'linear-gradient(135deg,#059669,#10B981)'];
                $gradient = $colors[$price->category] ?? 'var(--gradient)';
            @endphp
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i*80 }}">
                <div class="p-4 rounded-4 h-100 d-flex flex-column text-center position-relative" style="background:white;border:2px solid {{ $featured ? 'var(--accent)' : 'var(--border)' }};transition:all 0.3s;{{ $featured ? 'box-shadow:0 20px 60px rgba(255,107,53,0.15)' : '' }}" onmouseover="this.style.boxShadow='0 20px 60px rgba(21,101,192,0.12)';this.style.transform='translateY(-6px)'" onmouseout="this.style.boxShadow='{{ $featured ? '0 20px 60px rgba(255,107,53,0.15)' : '' }}';this.style.transform=''">
                    @if($featured)
                    <div class="position-absolute start-50 translate-middle-x" style="top:-16px;">
                        <span class="badge px-4 py-2 rounded-pill" style="background:var(--gradient-accent);font-size:0.78rem;">⭐ TERPOPULER</span>
                    </div>
                    @endif

                    <div class="mx-auto mb-3 mt-2" style="width:68px;height:68px;border-radius:20px;background:{{ $gradient }};display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(0,0,0,0.15);">
                        <i class="{{ $icons[$price->category] ?? 'bi-person' }} text-white fs-2"></i>
                    </div>
                    <h5 style="font-weight:800;font-size:0.95rem;margin-bottom:0.5rem;">{{ $price->category_label }}</h5>
                    <div class="mb-3">
                        <div style="font-size:2.4rem;font-weight:900;color:{{ $featured ? 'var(--accent)' : 'var(--primary-dark)' }};line-height:1;">
                            Rp {{ number_format($price->price,0,',','.') }}
                        </div>
                        <div style="font-size:0.83rem;color:var(--muted);">per {{ $price->duration_days }} hari</div>
                    </div>
                    <ul class="list-unstyled text-start flex-grow-1 mb-4" style="font-size:0.84rem;">
                        @foreach(['✅ Akses gym semua jam','✅ QR Code absensi unik','✅ Booking kelas (boxing, senam)','✅ Dashboard member personal','✅ Riwayat kehadiran digital','✅ Notifikasi aktif membership'] as $f)
                        <li class="mb-2" style="color:{{ $featured ? 'var(--text)' : '#374151' }};">{{ $f }}</li>
                        @endforeach
                    </ul>
                    <div class="d-flex flex-column gap-2">
                        {{-- DAFTAR SEKARANG - trigger QRIS modal --}}
                        <button onclick="openQrisModal({{ $price->price }}, '{{ $price->category_label }}')"
                            class="btn w-100 fw-700 rounded-pill py-2"
                            style="background:{{ $gradient }};color:white;border:none;font-weight:700;box-shadow:0 4px 16px rgba(0,0,0,0.15);">
                            <i class="bi bi-qr-code me-2"></i>Bayar Sekarang
                        </button>
                        @guest
                        <a href="{{ route('register') }}" class="btn w-100 btn-outline-v rounded-pill py-2" style="font-size:0.85rem;">
                            <i class="bi bi-person-plus me-1"></i>Daftar Akun Dulu
                        </a>
                        @endguest
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- FAQ --}}
        <div class="row g-4 mb-5">
            <div class="col-lg-6 mx-auto">
                <div data-aos="fade-up">
                    <h4 class="text-center section-title mb-4">❓ Pertanyaan Umum</h4>
                    <div class="accordion" id="faqAcc">
                        @foreach([
                            ['Apakah harga bisa berubah?','Harga dapat berubah sewaktu-waktu mengikuti kebijakan Fakultas Vokasi UNESA. Harga yang tertera saat ini berlaku hingga ada pemberitahuan resmi.'],
                            ['Bolehkah datang tanpa membership?','Kunjungan pertama bisa dilakukan sebelum memiliki membership untuk melihat fasilitas. Namun untuk akses reguler, diperlukan membership aktif.'],
                            ['Apa yang terjadi jika membership habis?','QR Code absensi tidak akan berfungsi. Anda perlu memperpanjang membership melalui dashboard member.'],
                            ['Bagaimana cara pembayaran QRIS?','Scan QR Code yang ditampilkan menggunakan aplikasi GoPay, OVO, Dana, ShopeePay, atau m-banking manapun.'],
                        ] as $j => $faq)
                        <div class="accordion-item border rounded-3 mb-2" style="border-color:var(--border)!important;">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $j > 0 ? 'collapsed' : '' }} rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $j }}" style="font-weight:600;font-size:0.9rem;background:transparent;">
                                    {{ $faq[0] }}
                                </button>
                            </h2>
                            <div id="faq{{ $j }}" class="accordion-collapse collapse {{ $j === 0 ? 'show' : '' }}" data-bs-parent="#faqAcc">
                                <div class="accordion-body" style="color:var(--muted);font-size:0.87rem;line-height:1.7;">{{ $faq[1] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- CARA BERGABUNG --}}
        <div class="text-center mb-5 mt-3" data-aos="fade-up">
            <h3 class="section-title mb-1">Cara Bergabung VOCAFIT</h3>
        </div>
        <div class="row g-4 text-center">
            @foreach([
                ['01','bi-person-plus-fill','var(--gradient)','Daftar Akun','Isi data lengkap, pilih kategori, dan upload KTM/KTP di halaman registrasi.'],
                ['02','bi-shield-check','linear-gradient(135deg,#7C3AED,#8B5CF6)','Verifikasi Admin','Admin VOCAFIT memverifikasi identitas Anda dalam 1×24 jam kerja.'],
                ['03','bi-qr-code','var(--gradient-accent)','Bayar via QRIS','Scan QRIS dan bayar sesuai nominal kategori Anda. Upload bukti di dashboard.'],
                ['04','bi-stars','linear-gradient(135deg,#059669,#10B981)','Aktif & Nikmati!','Dapatkan QR Code unik dan akses penuh ke semua fasilitas VOCAFIT!'],
            ] as $i => $step)
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="{{ $i*80 }}">
                <div class="mb-3 mx-auto" style="width:68px;height:68px;border-radius:50%;background:{{ $step[2] }};display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:900;color:white;box-shadow:0 8px 24px rgba(0,0,0,0.15);">
                    <i class="{{ $step[1] }}"></i>
                </div>
                <span class="badge-pill badge-accent-pill mb-2" style="font-size:0.7rem;">Langkah {{ $step[0] }}</span>
                <h6 style="font-weight:800;">{{ $step[3] }}</h6>
                <p style="color:var(--muted);font-size:0.84rem;line-height:1.6;">{{ $step[4] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- QRIS MODAL --}}
<div class="modal fade" id="qrisModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div style="background:var(--gradient);padding:1.5rem 1.5rem 1rem;">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-white">
                        <div style="font-size:0.78rem;opacity:0.75;">Metode Pembayaran</div>
                        <h5 style="font-weight:900;margin:0;">QRIS VOCAFIT</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-4 text-center">
                {{-- NOMINAL BADGE --}}
                <div class="p-3 rounded-3 mb-3" style="background:rgba(21,101,192,0.06);border:1px solid rgba(21,101,192,0.15);">
                    <div style="font-size:0.82rem;color:var(--muted);">Nominal Pembayaran untuk</div>
                    <div id="qrisCategoryLabel" style="font-weight:700;color:var(--primary);font-size:0.95rem;"></div>
                    <div id="qrisNominal" style="font-size:2rem;font-weight:900;color:var(--primary-dark);line-height:1.2;"></div>
                    <div style="font-size:0.78rem;color:var(--muted);">per 30 hari akses penuh</div>
                </div>

                {{-- QR CODE --}}
                <div class="d-inline-flex p-3 rounded-3 mb-3" style="background:#F8FAFF;border:2px solid var(--border);">
                    <img id="qrisImg" src="" width="220" height="220" alt="QRIS VOCAFIT" style="border-radius:8px;">
                </div>

                <p style="font-size:0.83rem;color:var(--muted);margin-bottom:1rem;line-height:1.6;">
                    Scan QR di atas menggunakan <strong>GoPay, OVO, Dana, ShopeePay, LinkAja</strong>, atau aplikasi <strong>m-banking</strong> manapun yang mendukung QRIS.
                </p>

                <div class="p-3 rounded-3 text-start" style="background:rgba(5,150,105,0.06);border:1px solid rgba(5,150,105,0.2);">
                    <div style="font-size:0.82rem;color:#065F46;font-weight:600;margin-bottom:6px;"><i class="bi bi-info-circle me-1"></i>Langkah Selanjutnya:</div>
                    <ol style="font-size:0.8rem;color:#064E3B;margin:0;padding-left:1.2rem;line-height:1.8;">
                        <li>Bayar sesuai nominal di atas</li>
                        <li>Screenshot bukti pembayaran</li>
                        @auth
                        <li><a href="{{ route('member.membership') }}" style="color:#059669;font-weight:600;">Upload bukti di dashboard member →</a></li>
                        @else
                        <li><a href="{{ route('register') }}" style="color:#059669;font-weight:600;">Daftar akun VOCAFIT →</a></li>
                        @endauth
                    </ol>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                <button type="button" class="btn btn-sm flex-fill rounded-pill" style="border:1px solid var(--border);font-size:0.85rem;" onclick="printQRIS()">
                    <i class="bi bi-printer me-1"></i>Cetak QR
                </button>
                <button type="button" class="btn btn-sm flex-fill rounded-pill" style="background:var(--gradient);color:white;border:none;font-size:0.85rem;" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const prices = @json($prices->map(fn($p)=>['category'=>$p->category,'label'=>$p->category_label,'price'=>$p->price]));

function openQrisModal(price, label) {
    // If null, use a generic message
    const nominal = price ? 'Rp ' + price.toLocaleString('id-ID') : 'Lihat paket di atas';
    const cat     = label || 'VOCAFIT';
    const qrData  = price
        ? 'VOCAFIT-UNESA-KETINTANG-' + price + '-' + cat.replace(/\s+/g, '_').toUpperCase()
        : 'VOCAFIT-UNESA-KETINTANG-GYM';

    document.getElementById('qrisCategoryLabel').textContent = cat;
    document.getElementById('qrisNominal').textContent       = nominal;
    document.getElementById('qrisImg').src =
        'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' +
        encodeURIComponent(qrData) +
        '&bgcolor=F8FAFF&color=1565C0&margin=10&qzone=2';

    new bootstrap.Modal(document.getElementById('qrisModal')).show();
}

function printQRIS() {
    const img = document.getElementById('qrisImg').src;
    const nom = document.getElementById('qrisNominal').textContent;
    const cat = document.getElementById('qrisCategoryLabel').textContent;
    const w = window.open('', '_blank', 'width=400,height=600');
    w.document.write(`<html><head><title>QRIS VOCAFIT</title>
    <style>body{font-family:sans-serif;text-align:center;padding:2rem;} h3{color:#1565C0;} .nom{font-size:1.8rem;font-weight:900;color:#0D47A1;} .sub{color:#64748B;font-size:0.85rem;}</style>
    </head><body>
    <h3>VOCAFIT – Gym Vokasi UNESA</h3>
    <p class="sub">${cat}</p>
    <p class="nom">${nom}</p>
    <img src="${img}" width="240" style="border-radius:12px;border:2px solid #E2E8F0;padding:8px;">
    <p class="sub" style="margin-top:12px;">Scan dengan GoPay, OVO, Dana, ShopeePay, m-banking</p>
    <p class="sub">Gedung K1 Lt.1&2, UNESA Ketintang – @vocafit_unesa</p>
    </body></html>`);
    w.document.close();
    setTimeout(() => w.print(), 500);
}
</script>
@endpush
