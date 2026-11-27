<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
            color: #1f2937;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 0.75rem;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        a {
            color: #2563eb;
        }

        .table-wrapper {
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>Daftar Kelas</h1>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kelas</th>
                    <th>Level</th>
                    <th>Nomor</th>
                    <th>Jurusan</th>
                    <th>Singkatan Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kelas as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->cls_level }}-{{ $item->cls_number }}</td>
                        <td>{{ $item->cls_level }}</td>
                        <td>{{ $item->cls_number }}</td>
                        <td>{{ $item->major?->mjr_name ?? '-' }}</td>
                        <td>{{ $item->major?->mjr_abreviation ?? '-' }}</td>
                        <td><a href="{{ route('kelas.show', $item) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
