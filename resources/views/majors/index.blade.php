<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jurusan</title>
</head>
<body>
    <h1>Daftar Jurusan</h1>

    @foreach ($majors as $major)
        <div>
            <h2>
                <a href="{{ route('majors.show', $major) }}">{{ $major->mjr_name }}</a>
            </h2>
            <p>Singkatan: {{ $major->mjr_abreviation }}</p>
        </div>
    @endforeach
</body>
</html>
