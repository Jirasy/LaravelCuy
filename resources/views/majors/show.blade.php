<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $major->mjr_name }}</title>
</head>
<body>
    <h1>{{ $major->mjr_name }}</h1>
    <p>Singkatan: {{ $major->mjr_abreviation }}</p>

    <h2>Daftar Kelas</h2>
    @foreach ($major->classes as $kelas)
        <p>
            Kelas {{ $kelas->cls_level }}-{{ $kelas->cls_number }}
            <a href="{{ route('kelas.show', $kelas) }}">Lihat detail</a>
        </p>
    @endforeach
</body>
</html>
