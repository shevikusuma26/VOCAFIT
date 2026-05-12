@extends('public.layouts.app')
@section('title', 'Kontak')
@section('content')

<section style="background:var(--gradient);padding:90px 0 70px;position:relative;">
    <div class="container position-relative text-center text-white" data-aos="fade-up">
        <span class="badge-pill mb-3" style="background:rgba(255,107,53,0.2);color:#FFB347;border:1px solid rgba(255,107,53,0.4);">📬 Kontak</span>
        <h1 class="display-5" style="font-weight:900;">Hubungi VOCAFIT</h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.75);">Ada pertanyaan? Kami siap membantu Anda</p>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <h3 style="font-weight:800;margin-bottom:1.5rem;">Informasi Kontak</h3>
                @foreach([
                    ['bi-geo-alt-fill','var(--primary)','Alamat','Gedung A5 Lt.1, Kampus UNESA Lidah Wetan, Surabaya, Jawa Timur 60213'],
                    ['bi-whatsapp','#25D366','WhatsApp','085385561496'],
                    ['bi-envelope-fill','var(--accent)','Email','vocafit.vokasi@unesa.ac.id'],
                    ['bi-instagram','#E1306C','Instagram','@vocafit_unesa'],
                    ['bi-clock-fill','var(--primary)','Jam Buka','Sen–Jum: 06:00–21:00 | Sab: 07:00–18:00'],
                ] as $info)
                <div class="d-flex gap-3 mb-4">
                    <div style="width:44px;height:44px;border-radius:12px;background:{{ $info[1] }}15;border:1px solid {{ $info[1] }}30;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="{{ $info[0] }}" style="color:{{ $info[1] }};font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.75rem;font-weight:600;color:var(--muted);">{{ $info[2] }}</div>
                        <div style="font-weight:500;color:var(--text);">{{ $info[3] }}</div>
                    </div>
                </div>
                @endforeach

                {{-- Quick Contact --}}
                <div class="mt-4 p-4 rounded-4" style="background:rgba(21,101,192,0.05);border:1px solid rgba(21,101,192,0.12);">
                    <h6 style="font-weight:700;color:var(--primary-dark);margin-bottom:1rem;">Hubungi Langsung</h6>
                    <div class="d-flex gap-2">
                        <a href="https://wa.me/6285385561496?text=Halo+VOCAFIT+saya+ingin+bertanya" target="_blank" class="btn btn-sm flex-fill d-flex align-items-center justify-content-center gap-1" style="background:#25D366;color:white;border:none;border-radius:50px;">
    <i class="bi bi-whatsapp"></i>WhatsApp
</a>
                        <a href="mailto:vocafit.vokasi@unesa.ac.id" class="btn btn-sm flex-fill btn-primary-v">
                            <i class="bi bi-envelope me-1"></i>Email
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="p-5 rounded-4 shadow-sm" style="background:white;border:1px solid var(--border);">
                    <h4 style="font-weight:800;margin-bottom:1.5rem;">Kirim Pesan</h4>
                    @if(session('success'))
                    <div class="alert alert-success rounded-3 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
                    </div>
                    @endif
                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" style="font-weight:600;font-size:0.85rem;">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-3 @error('name') is-invalid @enderror" placeholder="Nama Anda" style="border:2px solid var(--border);padding:11px 15px;">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" style="font-weight:600;font-size:0.85rem;">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control rounded-3 @error('phone') is-invalid @enderror" placeholder="08xx-xxxx-xxxx" style="border:2px solid var(--border);padding:11px 15px;">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" style="font-weight:600;font-size:0.85rem;">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 @error('email') is-invalid @enderror" placeholder="email@example.com" style="border:2px solid var(--border);padding:11px 15px;">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" style="font-weight:600;font-size:0.85rem;">Subjek <span class="text-danger">*</span></label>
                                <select name="subject" class="form-select rounded-3 @error('subject') is-invalid @enderror" style="border:2px solid var(--border);padding:11px 15px;">
                                    <option value="">Pilih subjek...</option>
                                    <option value="Info Membership" {{ old('subject')==='Info Membership'?'selected':'' }}>Informasi Membership</option>
                                    <option value="Jadwal Kelas" {{ old('subject')==='Jadwal Kelas'?'selected':'' }}>Jadwal Kelas</option>
                                    <option value="Fasilitas" {{ old('subject')==='Fasilitas'?'selected':'' }}>Fasilitas Gym</option>
                                    <option value="Pembayaran" {{ old('subject')==='Pembayaran'?'selected':'' }}>Pembayaran</option>
                                    <option value="Lainnya" {{ old('subject')==='Lainnya'?'selected':'' }}>Lainnya</option>
                                </select>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" style="font-weight:600;font-size:0.85rem;">Pesan <span class="text-danger">*</span></label>
                                <textarea name="message" rows="5" class="form-control rounded-3 @error('message') is-invalid @enderror" placeholder="Tuliskan pesan Anda..." style="border:2px solid var(--border);padding:11px 15px;resize:none;">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-v px-5">
                                    <i class="bi bi-send me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
