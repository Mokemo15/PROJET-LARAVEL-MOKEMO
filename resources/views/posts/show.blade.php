<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — Le Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-logo">Le Blog</a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Accueil</a></li>
        <li><a href="{{ route('posts.index') }}">Articles</a></li>
        <li><a href="{{ route('posts.categories') }}">Catégories</a></li>
        @auth <li><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
        @else <li><a href="{{ route('login') }}">Connexion</a></li>
        @endauth
    </ul>
</nav>

<div class="article-hero">
    <div class="breadcrumb">
        <a href="{{ route('home') }}">Accueil</a>
        <span>/</span>
        <a href="{{ route('posts.index') }}">Articles</a>
        <span>/</span>
        <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a>
        <span>/</span>
        <span>{{ Str::limit($post->title, 40) }}</span>
    </div>
    <div class="article-cat">{{ $post->category->name }}</div>
    <h1 class="article-title">{{ $post->title }}</h1>
    <div class="article-meta-bar">
        <div class="author-block">
            <div class="author-avatar">{{ strtoupper(substr($post->user->name, 0, 2)) }}</div>
            <div>
                <div class="author-name">{{ $post->user->name }}</div>
                <div class="author-sub">Auteur</div>
            </div>
        </div>
        <div class="meta-item"><strong>Publié le</strong> {{ $post->published_at->translatedFormat('j F Y') }}</div>
        <div class="meta-item"><strong>{{ $post->comments->count() }}</strong> commentaire(s)</div>
        <div class="meta-item"><strong>Catégorie :</strong> {{ $post->category->name }}</div>
    </div>
</div>

<div class="article-layout">
    <main class="article-body">
        <div class="article-content">
            {!! nl2br(e($post->content)) !!}
        </div>
    </main>

    <aside class="article-sidebar">
        <div>
            <div class="sidebar-label">Catégories</div>
            @foreach($categories as $cat)
            <a href="{{ route('posts.index', ['category' => $cat->slug]) }}"
               style="text-decoration:none;color:var(--ink);font-size:0.85rem;display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--border)">
                {{ $cat->name }}
                <span style="color:var(--muted)">{{ $cat->posts_count }}</span>
            </a>
            @endforeach
        </div>

        @if($relatedPosts->count())
        <div style="margin-top:2rem">
            <div class="sidebar-label">Articles similaires</div>
            @foreach($relatedPosts as $related)
            <a href="{{ route('posts.show', $related->slug) }}"
               style="display:block;text-decoration:none;color:var(--ink);padding:0.6rem 0;border-bottom:1px solid var(--border)">
                <div style="font-size:0.85rem;font-weight:500">{{ Str::limit($related->title, 60) }}</div>
                <div style="font-size:0.75rem;color:var(--muted);margin-top:0.2rem">{{ $related->published_at->translatedFormat('j M Y') }}</div>
            </a>
            @endforeach
        </div>
        @endif

        <div style="margin-top:2rem">
            <div class="sidebar-label">À propos de l'auteur</div>
            <div style="display:flex;gap:1rem;align-items:flex-start">
                <div class="author-avatar" style="width:52px;height:52px;font-size:1rem;flex-shrink:0">
                    {{ strtoupper(substr($post->user->name, 0, 2)) }}
                </div>
                <div>
                    <div style="font-weight:500;font-size:0.9rem;margin-bottom:0.3rem">{{ $post->user->name }}</div>
                    <div style="font-size:0.8rem;color:var(--muted);line-height:1.6">Rédacteur passionné sur Le Blog.</div>
                </div>
            </div>
        </div>
    </aside>
</div>

<!-- COMMENTS -->
<div class="comments-section">
    <h2 class="comments-title">{{ $post->comments->count() }} Commentaire(s)</h2>

    @session('success')
        <div style="background:#e8f5e9;color:#2e7d32;padding:0.8rem 1rem;border-radius:4px;margin-bottom:1rem">
            {{ $value }}
        </div>
    @endsession

    @foreach($post->comments as $comment)
    <div class="comment">
        <div class="comment-avatar">{{ strtoupper(substr($comment->user->name, 0, 2)) }}</div>
        <div>
            <div class="comment-author">{{ $comment->user->name }}</div>
            <div class="comment-date">{{ $comment->created_at->translatedFormat('j F Y \à H:i') }}</div>
            <div class="comment-text">{{ $comment->content }}</div>
            @auth
                @if(auth()->id() === $comment->user_id || auth()->user()->is_admin ?? false)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}" style="margin-top:0.4rem">
                    @csrf @method('DELETE')
                    <button type="submit" style="font-size:0.75rem;color:#c0392b;background:none;border:none;cursor:pointer"
                            onclick="return confirm('Supprimer ce commentaire ?')">Supprimer</button>
                </form>
                @endif
            @endauth
        </div>
    </div>
    @endforeach

    @auth
    <div class="comment-form">
        <h3>Laisser un commentaire</h3>
        @if($errors->any())
            <div style="color:#c0392b;margin-bottom:1rem">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('comments.store', $post->slug) }}">
            @csrf
            <div class="form-group">
                <label for="c-content">Commentaire *</label>
                <textarea id="c-content" name="content" placeholder="Votre commentaire..." required>{{ old('content') }}</textarea>
            </div>
            <button type="submit" class="btn-primary">Publier le commentaire</button>
        </form>
    </div>
    @else
    <div class="comment-form">
        <p style="color:var(--muted)">
            <a href="{{ route('login') }}">Connectez-vous</a> pour laisser un commentaire.
        </p>
    </div>
    @endauth
</div>

</body>
</html>
