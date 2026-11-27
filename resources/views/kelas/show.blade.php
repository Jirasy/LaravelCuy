<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas {{ $kelas->cls_level }}-{{ $kelas->cls_number }}</title>
</head>
<body>
    <h1>Kelas {{ $kelas->cls_level }}-{{ $kelas->cls_number }}</h1>
    <p>Jurusan: {{ $kelas->major?->mjr_name ?? '-' }}</p>
    <p>Nama singkat jurusan: {{ $kelas->major?->mjr_abreviation ?? '-' }}</p>
</body>
</html>
