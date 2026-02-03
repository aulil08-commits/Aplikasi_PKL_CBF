<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengajuan PKL</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        h2 { text-align: center; color: #333; }
        .header { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENGAJUAN PKL YANG DITERIMA</h2>
        <p style="text-align: center;">Tanggal: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Jurusan</th>
                <th>Perusahaan</th>
                <th>Posisi</th>
                <th>Tanggal Diterima</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->siswaProfile->nama_lengkap ?? $item->siswaProfile->user->name ?? '-' }}</td>
                <td>{{ $item->siswaProfile->jurusan ?? '-' }}</td>
                <td>{{ $item->lowongan->dudi->dudiProfile->nama_perusahaan ?? $item->lowongan->dudi->name ?? '-' }}</td>
                <td>{{ $item->lowongan->posisi ?? '-' }}</td>
                <td>{{ $item->tanggal_diterima ? date('d/m/Y', strtotime($item->tanggal_diterima)) : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Total Pengajuan: <strong>{{ count($data) }}</strong></p>
    </div>
</body>
</html>

