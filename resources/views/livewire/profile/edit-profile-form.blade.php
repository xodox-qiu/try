<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Profil — {{ config('app.name') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- CSS lokal sederhana (tidak tergantung layouts) -->
    <style>
        :root{
            --bg:#f7fafc;
            --card:#ffffff;
            --muted:#6b7280;
            --primary:#2563eb;
            --danger:#ef4444;
            --success:#16a34a;
            --input-border:#e5e7eb;
            --shadow: 0 6px 18px rgba(15,23,42,0.06);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }

        html,body{height:100%;}
        body{
            margin:0;
            background:linear-gradient(180deg,#f8fafc 0%, #eef2ff 100%);
            color:#111827;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        .wrap{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:32px;
        }

        .card{
            width:100%;
            max-width:760px;
            background:var(--card);
            border-radius:12px;
            box-shadow:var(--shadow);
            padding:28px;
            border:1px solid rgba(15,23,42,0.03);
        }

        .header{
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:16px;
            margin-bottom:18px;
        }

        .title{
            font-size:20px;
            font-weight:700;
            margin:0;
            color:#0f172a;
        }

        .subtitle{
            margin:4px 0 0 0;
            color:var(--muted);
            font-size:13px;
        }

        form .field{
            margin-top:14px;
        }

        label{
            display:block;
            font-size:13px;
            font-weight:600;
            color:#111827;
            margin-bottom:6px;
        }

        input[type="text"],
        input[type="password"]{
            width:100%;
            padding:10px 12px;
            border-radius:8px;
            border:1px solid var(--input-border);
            background:#fff;
            outline:none;
            font-size:14px;
            transition:box-shadow .12s, border-color .12s;
        }

        input:focus{
            border-color:var(--primary);
            box-shadow:0 0 0 4px rgba(37,99,235,0.06);
        }

        .error{
            margin-top:6px;
            color:var(--danger);
            font-size:13px;
        }

        .actions{
            margin-top:18px;
            display:flex;
            gap:12px;
            align-items:center;
        }

        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:10px 14px;
            border-radius:10px;
            font-weight:600;
            cursor:pointer;
            border:none;
            text-decoration:none;
            color:#fff;
        }

        .btn-primary{ background:var(--primary); }
        .btn-ghost{
            background:transparent;
            color:#111827;
            border:1px solid rgba(15,23,42,0.06);
            box-shadow:none;
        }

        .note{
            font-size:13px;
            color:var(--muted);
        }

        .alert{
            padding:10px 12px;
            border-radius:8px;
            font-weight:600;
            display:inline-block;
            margin-bottom:12px;
        }

        .alert-success{
            background:rgba(22,163,74,0.08);
            color:var(--success);
            border:1px solid rgba(16,185,129,0.08);
        }

        .alert-error{
            background:rgba(239,68,68,0.06);
            color:var(--danger);
            border:1px solid rgba(239,68,68,0.06);
        }

        /* responsive */
        @media (max-width:640px){
            .card{ padding:18px; border-radius:10px; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <main class="card" role="main" aria-labelledby="page-title">
        <div class="header">
            <div>
                <h1 id="page-title" class="title">Edit Profil</h1>
                <p class="subtitle">Perbarui nama, alamat, atau password akun kamu di sini.</p>
            </div>
            <div class="note">Akun: <strong>{{ Auth::user()->email }}</strong></div>
        </div>

        {{-- Flash sukses --}}
        @if(session('success'))
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#0077B6', // warna tombol OK
                background: '#f0f9ff', // warna background popup
                color: '#333', // warna teks
                iconColor: '#28a745', // warna icon success
                customClass: {
                    popup: 'swal-wide', // class tambahan untuk styling custom
                },
            });
        </script>

        <style>
            .swal-wide {
                border-radius: 20px !important;
                padding: 2rem !important;
                width: 400px !important;
                font-family: 'Poppins', sans-serif;
            }
        </style>
        @endif

        {{-- Jika ada error validasi global --}}
        @if ($errors->any() && !session('success'))
            <div class="alert alert-error" role="alert" style="margin-bottom:12px;">
                Terdapat beberapa error — periksa kembali input.
            </div>
        @endif

        {{-- FORM: kirim ke route profile.update (PUT) --}}
        <form action="{{ route('profile.update') }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" type="text"
                       value="{{ old('name', isset($user) ? $user->name : Auth::user()->name) }}"
                       autocomplete="name" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Alamat --}}
            <div class="field">
                <label for="alamat">Alamat</label>
                <input id="alamat" name="alamat" type="text"
                       value="{{ old('alamat', isset($user) ? $user->alamat : Auth::user()->alamat) }}"
                       autocomplete="street-address" required>
                @error('alamat')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password Baru --}}
            <div class="field">
                <label for="password">Password Baru (opsional)</label>
                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengganti">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi password baru">
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary" aria-label="Simpan Perubahan">
                    Simpan Perubahan
                </button>

                <a href="{{ route('profile') }}" class="btn btn-ghost" role="button">Kembali</a>

                {{-- indikator kecil --}}
                <div class="note" style="margin-left:auto;">
                    <small>Perubahan akan disimpan ke database.</small>
                </div>
            </div>
        </form>
    </main>
</div>

<!-- JS kecil: auto-hide flash -->
<script>
    (function(){
        const flash = document.getElementById('flash');
        if(!flash) return;
        setTimeout(()=> {
            flash.style.transition = 'opacity .35s, transform .35s';
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-6px)';
            setTimeout(()=> flash.remove(), 400);
        }, 3000);
    })();
</script>
</body>
</html>
