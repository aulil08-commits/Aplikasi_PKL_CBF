<!DOCTYPE html>
<html>
<head>
    <title>Login Si-PKL SMK Pemkab Ponorogo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom right, #0d6efd, #1a73e8);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .login-card {
            background: #fff;
            color: #000;
            border-radius: 12px;
            padding: 35px;
            width: 380px;
            box-shadow: 0px 0px 20px rgba(0,0,0,0.2);
        }

        .role-btn {
            border: 2px solid #e0e0e0;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            width: 31%;
            text-align: center;
            background: #f8f9fa;
        }

        .role-btn.active {
            border-color: #0d6efd;
            background: #e7f1ff;
        }

        .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .system-title {
            font-weight: bold;
            font-size: 22px;
            margin-top: 10px;
        }

        .system-sub {
            margin-top: -5px;
            font-size: 14px;
            color: #555;
        }
    </style>

    <script>
        function selectRole(role) {
            document.getElementById('role').value = role;

            document.getElementById('btn-siswa').classList.remove('active');
            document.getElementById('btn-guru').classList.remove('active');
            document.getElementById('btn-admin').classList.remove('active');
            document.getElementById('btn-dudi').classList.remove('active');

            document.getElementById('btn-' + role).classList.add('active');
        }
    </script>

</head>
<body>

<div class="login-card text-center">

    <!-- LOGO + TITLE -->
    <img src="/logo/smk.png" class="logo" alt="Logo Si-PKL">
    <div class="system-title">Si-PKL</div>
    <div class="system-sub">SMK PEMKAB PONOROGO</div>

    <hr>

    @if($errors->any())
        <div class="alert alert-danger p-2">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger p-2">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <input type="hidden" name="role" id="role" value="siswa">


        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password">
        </div>

        <button class="btn btn-primary w-100 mb-2">Masuk</button>

    </form>
</div>

</body>
</html>
