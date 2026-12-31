<!DOCTYPE html>
<html>
<head>
    <title>Articoli</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; }
        .success { color: green; }
        a { margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Elenco Articoli</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <p><a href="{{ route('articles.create') }}">Crea nuovo articolo</a> | <a href="{{ route('tags.create') }}">Crea nuovo tag</a></p>

    @forelse($articles as $article)
        <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px;">
            <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
            <p>{{ Str::limit($article->description, 100) }}</p>
            <p>Tag: 
                @foreach($article->tags as $tag)
                    <span>{{ $tag->name }}</span>@if(!$loop->last), @endif
                @endforeach
            </p>
            <a href="{{ route('articles.edit', $article) }}">Modifica</a>
        </div>
    @empty
        <p>Nessun articolo ancora.</p>
    @endforelse
</body>
</html>
