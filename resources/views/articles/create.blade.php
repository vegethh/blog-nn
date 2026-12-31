<!DOCTYPE html>
<html>
<head>
    <title>Crea Articolo</title>
    <style>body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; }</style>
</head>
<body>
    <h1>Crea nuovo articolo</h1>

    <form method="POST" action="{{ route('articles.store') }}">
        @csrf

        <p>
            <label>Titolo</label><br>
            <input type="text" name="title" value="{{ old('title') }}" style="width: 100%; padding: 8px;">
            @error('title') <span style="color:red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Descrizione</label><br>
            <textarea name="description" style="width: 100%; height: 100px;">{{ old('description') }}</textarea>
            @error('description') <span style="color:red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Tag</label><br>
            @foreach($tags as $tag)
                <label>
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }}
                </label><br>
            @endforeach
        </p>

        <button type="submit">Salva</button>
        <a href="{{ route('articles.index') }}">Annulla</a>
    </form>
</body>
</html>
