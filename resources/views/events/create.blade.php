<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Event</title>
</head>

<body>
    <h1>Buat Event Baru</h1>

    <form action="{{ url('/events') }}" method="POST">
        @csrf

        <p>
            <label for="title">Judul</label><br>
            <input id="title" type="text" name="title" value="{{ old('title') }}" minlength="3" maxlength="80" required>
        </p>

        <p>
            <label for="quota">Kuota</label><br>
            <input id="quota" type="number" name="quota" value="{{ old('quota') }}" min="1" max="1000" required>
        </p>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
