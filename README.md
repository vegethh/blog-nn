# blog-nn
Selfwork Many-to-Many: Blog con Article e Tag

## Funzionalità
- Article: index, create, store, show, edit, update
- Tag: create, store
- Relazione Many-to-Many Article ↔ Tag (pivot article_tag)

## Come usarlo
1. Crea un nuovo progetto Laravel:
   ```bash
   laravel new blog-nn-progetto
   cd blog-nn-progetto
   ```
2. Copia questi file dal repository:
   - app/Models/Article.php
   - app/Models/Tag.php
   - app/Http/Controllers/ArticleController.php
   - app/Http/Controllers/TagController.php
   - database/migrations/*
   - routes/web.php
   - resources/views/articles/*
   - resources/views/tags/*
3. Esegui:
   ```bash
   php artisan migrate
   php artisan serve
   ```
4. Vai su http://localhost:8000

## Note
Fortify non è richiesto per questo esercizio.
