
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SIG Tsunami Bengkulu</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:#f8fafc; color:#172033; font-family:Inter,Arial,Helvetica,sans-serif; display:grid; place-items:center; padding:24px; }
        .box { width:min(760px,100%); background:#ffffff; border:1px solid #bfdbfe; border-radius:12px; box-shadow:0 8px 30px rgba(37,99,235,.06); padding:56px 80px 60px; }
        h1 { text-align:center; font-size:30px; margin:0 0 14px; font-weight:800; }
        .sub { text-align:center; color:#475569; font-size:17px; margin:0 0 44px; }
        label { display:block; font-weight:700; font-size:17px; margin-bottom:12px; }
        input[type=text], input[type=password] { width:100%; background:#f8fafc; border:1px solid #cbd5e1; border-radius:10px; padding:20px 24px; font-size:17px; color:#172033; margin-bottom:26px; font-family:inherit; }
        input:focus { outline:none; border-color:#3b82d6; }
        .remember { display:flex; gap:8px; align-items:center; font-size:14px; color:#475569; margin:-8px 0 22px; }
        button { width:100%; background:#e8222f; color:#fff; border:0; border-radius:10px; padding:20px; font-size:20px; font-weight:800; cursor:pointer; margin-top:6px; font-family:inherit; }
        button:hover { background:#f2444f; }
        .note { text-align:center; color:#475569; font-weight:700; font-size:15px; margin:20px 0 0; }
        .err { background:rgba(232,34,47,.14); border:1px solid #e8222f; color:#be123c; border-radius:10px; padding:12px 16px; font-size:14px; margin-bottom:24px; }
        .back { display:block; text-align:center; margin-top:18px; font-size:13px; color:#1d4ed8; text-decoration:none; }
        .back:hover { color:#1e40af; }
        @media (max-width:640px) { .box { padding:34px 22px 38px; } h1 { font-size:23px; } .sub { font-size:14px; margin-bottom:28px; } }
    </style>
</head>
<body>
    <div class="box">
        <h1>LOGIN ADMINISTRATOR</h1>
        <p class="sub">Sistem Informasi Geografis Jalur Evakuasi Tsunami Bengkulu</p>

        @if ($errors->any())
            <div class="err" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <label for="username">Username atau Email Admin</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus placeholder="Masukkan Username atau Email Admin">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required placeholder="Masukkan Password">

            <label class="remember" style="font-weight:400"><input type="checkbox" name="remember" value="1"> Ingat saya</label>

            <button type="submit">MASUK</button>
        </form>

        <p class="note">Akses khusus administrator</p>
        <a class="back" href="{{ route('admin.beranda') }}">&larr; Kembali ke Beranda</a>
    </div>
</body>
</html>
