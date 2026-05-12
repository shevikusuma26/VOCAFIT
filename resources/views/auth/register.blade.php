<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member – VOCAFIT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #1565C0;
            --accent: #FF6B35;
            --gradient: linear-gradient(135deg, #0D47A1, #1565C0, #1E88E5);
            --gradient-accent: linear-gradient(135deg, #E64E1A, #FF6B35);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient);
            min-height: 100vh;
            padding: 2rem 1rem;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80') center/cover;
            opacity: 0.06;
        }

        .auth-card {
            background: white;
            border-radius: 28px;
            padding: 2.5rem;
            max-width: 720px;
            margin: 0 auto;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .vocafit-logo {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .logo-box span {
            color: white;
            font-weight: 900;
            font-size: 1.3rem;
        }

        .logo-text {
            font-size: 1.6rem;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: var(--primary);
        }

        .logo-text .acc {
            color: var(--accent);
        }

        .form-control,
        .form-select {
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.08);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }

        .btn-daftar {
            background: var(--gradient-accent);
            border: none;
            border-radius: 50px;
            padding: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 16px rgba(255, 107, 53, 0.35);
        }

        .btn-daftar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(255, 107, 53, 0.45);
        }

        .section-label {
            font-weight: 700;
            font-size: 0.8rem;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 0 8px;
            border-bottom: 2px solid rgba(21, 101, 192, 0.1);
            margin-bottom: 1.2rem;
        }

        .price-preview {
            background: rgba(21, 101, 192, 0.06);
            border: 1px solid rgba(21, 101, 192, 0.15);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            margin-top: 0.75rem;
            display: none;
        }

        .upload-zone {
            border: 2px dashed #D1D5DB;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-zone:hover {
            border-color: var(--primary);
            background: rgba(21, 101, 192, 0.03);
        }

        .upload-zone.has-file {
            border-color: #059669;
            background: rgba(5, 150, 105, 0.04);
        }

        .input-rel {
            position: relative;
        }

        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #9CA3AF;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="auth-card">
        {{-- HEADER --}}
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="vocafit-logo d-inline-flex">
                <div class="logo-box"><span>V</span></div>
                <span class="logo-text">VOCA<span class="acc">FIT</span></span>
            </a>
            <p style="color:#9CA3AF;font-size:0.85rem;margin-top:6px;">Daftar sebagai Member VOCAFIT</p>
        </div>

        @if($errors->any())
            <div class="alert"
                style="background:rgba(220,38,38,0.08);border:1px solid rgba(220,38,38,0.2);border-radius:12px;color:#991B1B;padding:1rem 1.25rem;margin-bottom:1.5rem;font-size:0.85rem;">
                <strong><i class="bi bi-exclamation-triangle me-1"></i>Terdapat kesalahan:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">

                {{-- SECTION 1: DATA PRIBADI --}}
                <div class="col-12">
                    <div class="section-label"><i class="bi bi-person-fill me-2"></i>Data Pribadi</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror" placeholder="Sesuai KTP/KTM" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"
                            style="border:2px solid #E2E8F0;border-right:none;border-radius:12px 0 0 12px;background:#F8FAFF;font-size:0.85rem;font-weight:600;">+62</span>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="form-control @error('phone') is-invalid @enderror" placeholder="8xxx-xxxx-xxxx"
                            style="border-left:none;border-radius:0 12px 12px 0;" required>
                    </div>
                    @error('phone')<div class="text-danger" style="font-size:0.8rem;margin-top:4px;">{{ $message }}
                    </div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" placeholder="email@example.com"
                        required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">Pilih...</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- SECTION 2: KATEGORI --}}
                <div class="col-12 mt-2">
                    <div class="section-label"><i class="bi bi-tags-fill me-2"></i>Kategori & Membership</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Kategori Pengguna <span class="text-danger">*</span></label>
                    <select name="category" id="catSelect" class="form-select @error('category') is-invalid @enderror"
                        required>
                        <option value="">-- Pilih Kategori Anda --</option>
                        @foreach($prices as $price)
                            <option value="{{ $price->category }}" data-price="{{ $price->price }}"
                                data-label="{{ $price->category_label }}" {{ old('category') === $price->category ? 'selected' : '' }}>
                                {{ $price->category_label }} – Rp {{ number_format($price->price, 0, ',', '.') }}/bulan
                            </option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="price-preview" id="pricePreview">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-info-circle-fill fs-4" style="color:var(--primary)"></i>
                            <div>
                                <div style="font-size:0.8rem;color:#64748B;">Biaya membership untuk kategori Anda:</div>
                                <div style="font-size:1.4rem;font-weight:900;color:var(--primary);" id="priceShow">-
                                </div>
                                <div style="font-size:0.75rem;color:#9CA3AF;">per 30 hari akses penuh gym</div>
                            </div>
                        </div>
                    </div>
                    <p style="font-size:0.78rem;color:#9CA3AF;margin-top:6px;"><i
                            class="bi bi-info-circle me-1"></i>Harga akan otomatis disesuaikan dengan kategori yang
                        dipilih</p>
                </div>

                {{-- SECTION 3: AKUN --}}
                <div class="col-12 mt-2">
                    <div class="section-label"><i class="bi bi-shield-lock-fill me-2"></i>Keamanan Akun</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <div class="input-rel">
                        <input type="password" name="password" id="pw1"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter" required>
                        <button type="button" class="toggle-pw" onclick="togglePw('pw1','e1')"><i id="e1"
                                class="bi bi-eye"></i></button>
                    </div>
                    @error('password')<div class="text-danger" style="font-size:0.8rem;margin-top:4px;">{{ $message }}
                    </div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                    <div class="input-rel">
                        <input type="password" name="password_confirmation" id="pw2" class="form-control"
                            placeholder="Ulangi password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw('pw2','e2')"><i id="e2"
                                class="bi bi-eye"></i></button>
                    </div>
                </div>

                {{-- SECTION 4: VERIFIKASI IDENTITAS --}}
                <div class="col-12 mt-2">
                    <div class="section-label"><i class="bi bi-file-earmark-person-fill me-2"></i>Verifikasi Identitas
                    </div>
                    <p style="font-size:0.83rem;color:#64748B;margin-bottom:1rem;">
                        Upload <strong>KTM</strong> (Mahasiswa), <strong>KTD</strong> (Dosen/Karyawan),
                        <strong>KTP</strong> (MasyarakatUmum). Jika
                        ada bukti status internal UNESA, sertakan juga. Format: JPG, PNG, PDF – Maks 2MB.
                    </p>
                </div>
                <div class="col-12">
                    <label class="form-label">KTM / KTD / KTP <span class="text-danger">*</span></label>
                    <div class="upload-zone" id="uploadZone" onclick="document.getElementById('identFile').click()">
                        <i class="bi bi-cloud-arrow-up-fill" style="font-size:2.5rem;color:#D1D5DB;"></i>
                        <div style="font-weight:700;margin-top:8px;color:#374151;">Klik atau drag file ke sini</div>
                        <div id="fileInfo" style="font-size:0.82rem;color:#9CA3AF;margin-top:4px;">JPG, PNG, PDF – Maks
                            2MB</div>
                    </div>
                    <input type="file" name="identity_file" id="identFile"
                        class="d-none @error('identity_file') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf"
                        required>
                    @error('identity_file')<div class="text-danger" style="font-size:0.8rem;margin-top:6px;">
                        {{ $message }}
                    </div>@enderror
                </div>

                {{-- TERMS --}}
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="terms" value="1"
                            class="form-check-input @error('terms') is-invalid @enderror" id="terms" {{ old('terms') ? 'checked' : '' }} required>
                        <label class="form-check-label" for="terms"
                            style="font-size:0.85rem;color:#374151;line-height:1.5;">
                            Saya menyetujui <a href="#" style="color:var(--primary);font-weight:600;">syarat &
                                ketentuan</a> VOCAFIT dan bersedia data saya digunakan untuk keperluan administrasi gym
                            Fakultas Vokasi UNESA.
                        </label>
                        @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- NOTE --}}
                <div class="col-12">
                    <div class="p-3 rounded-3"
                        style="background:rgba(21,101,192,0.05);border-left:4px solid var(--primary);">
                        <div style="font-size:0.82rem;color:#1E3A5F;line-height:1.6;">
                            <strong>ℹ️ Proses Verifikasi:</strong> Setelah mendaftar, akun Anda akan dalam status
                            <em>Menunggu Verifikasi</em>. Admin VOCAFIT akan memverifikasi identitas Anda dalam 1×24 jam
                            kerja. Setelah diverifikasi, Anda dapat login dan membeli membership.
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn-daftar">
                        <i class="bi bi-person-check-fill me-2"></i>Daftar Sekarang
                    </button>
                </div>
            </div>
        </form>

        <div class="text-center mt-4">
            <p style="font-size:0.9rem;color:#64748B;">Sudah punya akun? <a href="{{ route('login') }}"
                    style="color:var(--primary);font-weight:700;">Masuk di sini</a></p>
            <a href="{{ route('home') }}" style="font-size:0.83rem;color:#9CA3AF;text-decoration:none;"><i
                    class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
        </div>
    </div>

    <script>
        // Category price preview
        document.getElementById('catSelect').addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const preview = document.getElementById('pricePreview');
            if (opt.dataset.price) {
                document.getElementById('priceShow').textContent = 'Rp ' + parseInt(opt.dataset.price).toLocaleString('id-ID') + '/bulan';
                preview.style.display = 'flex';
            } else {
                preview.style.display = 'none';
            }
        });
        // Trigger on load if value pre-selected
        if (document.getElementById('catSelect').value) document.getElementById('catSelect').dispatchEvent(new Event('change'));

        // File upload
        const fileInput = document.getElementById('identFile');
        const zone = document.getElementById('uploadZone');
        const fileInfo = document.getElementById('fileInfo');
        fileInput.addEventListener('change', function () {
            if (this.files[0]) {
                fileInfo.textContent = '✅ ' + this.files[0].name + ' (' + (this.files[0].size / 1024 / 1024).toFixed(2) + ' MB)';
                zone.classList.add('has-file');
                zone.querySelector('i').style.color = '#059669';
            }
        });
        zone.addEventListener('dragover', e => { e.preventDefault(); zone.style.borderColor = 'var(--primary)'; });
        zone.addEventListener('dragleave', () => { zone.style.borderColor = ''; });
        zone.addEventListener('drop', e => {
            e.preventDefault();
            const f = e.dataTransfer.files;
            if (f.length) {
                fileInput.files = f;
                fileInfo.textContent = '✅ ' + f[0].name;
                zone.classList.add('has-file');
            }
        });

        // Toggle password
        function togglePw(id, eyeId) {
            const i = document.getElementById(id);
            const e = document.getElementById(eyeId);
            i.type = i.type === 'password' ? 'text' : 'password';
            e.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    </script>
</body>

</html>