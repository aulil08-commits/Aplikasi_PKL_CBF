<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #2196F3; color: white; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>
    <h2>DATA SISWA</h2>
    <p style="text-align: center;">Tanggal: {{ date('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jurusan</th>
                <th>Kelas</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->siswaProfile->nis ?? '-' }}</td>
                <td>{{ $user->siswaProfile->nama_lengkap ?? $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->siswaProfile->jurusan ?? '-' }}</td>
                <td>{{ $user->siswaProfile->kelas ?? '-' }}</td>
                <td>{{ $user->siswaProfile->alamat ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

