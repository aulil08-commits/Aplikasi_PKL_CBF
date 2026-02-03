<!DOCTYPE html>
<html>
<head>
    <title>Data DUDI</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #FF9800; color: white; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>
    <h2>DATA DUDI (Dunia Usaha Dunia Industri)</h2>
    <p style="text-align: center;">Tanggal: {{ date('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perusahaan</th>
                <th>Email</th>
                <th>Bidang Kerja</th>
                <th>Alamat</th>
                <th>Kontak</th>
                <th>Status Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->dudiProfile->nama_perusahaan ?? $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->dudiProfile->bidang_kerja ?? '-' }}</td>
                <td>{{ $user->dudiProfile->alamat ?? '-' }}</td>
                <td>{{ $user->dudiProfile->kontak ?? '-' }}</td>
                <td>
                    @if($user->dudiProfile && $user->dudiProfile->status_verifikasi == 'verified')
                        Terverifikasi
                    @else
                        Belum Terverifikasi
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

