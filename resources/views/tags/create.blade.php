<!DOCTYPE html>
<html>
<head>
    <title>Crea Tag</title>
    <style>body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; }</style>
</head>
<body>
    <h1>Crea nuovo tag</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('tags.store') }}">
        @csrf

        <p>
            <label>Nome del tag</label><br>
            <input type="text" name="name" value="{{ old('name') }}" style="width: 100%; padding: 8px;">
            @error('name') <span style="color:red">{{ $message }}</span> @enderror
        </p>

        <button type="submit">Crea Tag</button>
        <a href="{{ route('articles.index') }}">Torna agli articoli</a>
    </form>
</body>
</html>
