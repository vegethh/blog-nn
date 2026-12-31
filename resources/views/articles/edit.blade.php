<!DOCTYPE html>
<html>
<head>
    <title>Modifica Articolo</title>
    <style>body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; }</style>
</head>
<body>
    <h1>Modifica articolo</h1>

    <form method="POST" action="{{ route('articles.update', $article) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Titolo</label><br>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" style="width: 100%; padding: 8px;">
            @error('title') <span style="color:red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Descrizione</label><br>
            <textarea name="description" style="width: 100%; height: 100px;">{{ old('description', $article->description) }}</textarea>
            @error('description') <span style="color:red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Tag</label><br>
            @foreach($tags as $tag)
                <label>
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                        {{ $article->tags->contains($tag->id) ? 'checked' : '' }}>
                    {{ $tag->name }}
                </label><br>
            @endforeach
        </p>

        <button type="submit">Aggiorna</button>
        <a href="{{ route('articles.index') }}">Annulla</a>
    </form>
</body>
</html>
