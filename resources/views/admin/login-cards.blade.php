<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Login - Si-PKL</title>
    <style>
        @media print {
            .no-print { display: none; }
            .page-break { page-break-after: always; }
        }
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .card-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        .login-card {
            background: white;
            border: 2px solid #333;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card-header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .card-header h3 {
            margin: 0;
            color: #333;
            font-size: 18px;
        }
        .card-body {
            font-size: 14px;
        }
        .card-body table {
            width: 100%;
        }
        .card-body td {
            padding: 5px 0;
        }
        .card-body td:first-child {
            font-weight: bold;
            width: 40%;
        }
        .password-box {
            background: #f0f0f0;
            padding: 8px;
            border-radius: 5px;
            font-family: monospace;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <h2>Kartu Login Pengguna</h2>
        <p>Total: {{ count($cards) }} kartu</p>
        <button onclick="window.print()" class="btn">Print Kartu</button>
        <a href="{{ route('admin.users') }}" class="btn" style="background: #6c757d;">Kembali</a>
    </div>

    <div class="card-container">
        @foreach($cards as $index => $card)
        <div class="login-card {{ ($index + 1) % 9 == 0 ? 'page-break' : '' }}">
            <div class="card-header">
                <h3>KARTU LOGIN</h3>
                <small>Sistem Informasi PKL</small>
            </div>
            <div class="card-body">
                <table>
                    <tr>
                        <td>Nama:</td>
                        <td>{{ $card['name'] }}</td>
                    </tr>
                    @if($card['nis'])
                    <tr>
                        <td>NIS:</td>
                        <td>{{ $card['nis'] }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td>Email/Username:</td>
                        <td>{{ $card['email'] }}</td>
                    </tr>
                    <tr>
                        <td>Role:</td>
                        <td>{{ strtoupper($card['role']) }}</td>
                    </tr>
                </table>
                <div class="password-box">
                    Password: {{ $card['password'] }}
                </div>
                <div style="margin-top: 15px; font-size: 11px; text-align: center; color: #666;">
                    <p>Gunakan email dan password di atas untuk login ke sistem</p>
                    <p><strong>URL:</strong> {{ url('/login') }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="no-print">
        <p style="text-align: center; color: #666;">
            <small>Kartu ini dapat dicetak dan dibagikan kepada pengguna</small>
        </p>
    </div>
</body>
</html>

