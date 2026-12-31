<!DOCTYPE html>
<html>
<head>
    <title>{{ $article->title }}</title>
    <style>body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; }</style>
</head>
<body>
    <h1>{{ $article->title }}</h1>

    <p>{{ $article->description }}</p>

    <p><strong>Tag:</strong>
        @foreach($article->tags as $tag)
            {{ $tag->name }}@if(!$loop->last), @endif
        @endforeach
    </p>

    <p>
        <a href="{{ route('articles.edit', $article) }}">Modifica</a> |
        <a href="{{ route('articles.index') }}">Torna alla lista</a>
    </p>
</body>
</html>
