<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Login</title>

    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .card-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        .card {
            border: 2px solid #000;
            padding: 15px;
            border-radius: 10px;
            page-break-inside: avoid;
        }
        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
        }
        table {
            width: 100%;
            font-size: 13px;
        }
        td { padding: 4px; }
        .password-box {
            margin-top: 10px;
            padding: 5px;
            background: #eee;
            text-align: center;
            font-weight: bold;
        }
        .small {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Kartu Login Pengguna</h2>
<p style="text-align:center; margin-bottom:20px;">Total: {{ count($cards) }} kartu</p>

<div class="card-container">
@foreach ($cards as $card)
    <div class="card">
        <div class="title">KARTU LOGIN</div>

        <table>
            <tr><td>Nama</td><td>: {{ $card['name'] }}</td></tr>
            @if($card['nis'])
            <tr><td>NIS</td><td>: {{ $card['nis'] }}</td></tr>
            @endif
            <tr><td>Email</td><td>: {{ $card['email'] }}</td></tr>
            <tr><td>Role</td><td>: {{ strtoupper($card['role']) }}</td></tr>
        </table>

        <div class="password-box">
            Password: {{ $card['password'] }}
        </div>

        <div class="small">
            Gunakan akun ini untuk login<br>
            URL: {{ url('/login') }}
        </div>
    </div>
@endforeach
</div>

</body>
</html>
