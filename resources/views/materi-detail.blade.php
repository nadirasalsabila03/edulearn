<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Materi - EduLearn</title>
</head>
<body>

    <h1>Detail Materi</h1>

    <a href="{{ route('pelajaran') }}">Kembali ke Pelajaran</a>

    <hr>

    <h2>{{ $material->title }}</h2>

    <p>
        <strong>Pelajaran:</strong>
        {{ $material->subject->name ?? '-' }}
    </p>

    <h3>Isi Materi</h3>

    <p>{!! nl2br(e($material->content)) !!}</p>

</body>
</html>