<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories — Le Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-logo">Le Blog</a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Accueil</a></li>
        <li><a href="{{ route('posts.index') }}">Articles</a></li>
        <li><a href="{{ route('posts.categories') }}" class="active">Catégories</a></li>
        <li><a href="{{ route('posts.about') }}">À propos</a></li>
        @auth <li><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
        @else <li><a href="{{ route('login') }}">Connexion</a></li>
        @endauth
    </ul>
</nav>

<div class="page-header">
    <div class="page-tag">Explorer</div>
    <h1 class="page-title">Catégories</h1>
    <p class="page-desc">Parcourez notre contenu organisé en {{ $categories->count() }} thématique(s) distincte(s).</p>
</div>

<div class="cats-hero">
    @foreach($categories as $i => $cat)
    <a href="{{ route('posts.index', ['category' => $cat->slug]) }}" class="cat-hero-card">
        <div class="ch-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
        <div>
            <div class="ch-name">{{ $cat->name }}</div>
            <div class="ch-count">{{ $cat->posts_count }} article(s)</div>
            <div class="ch-arrow">→</div>
        </div>
    </a>
    @endforeach
</div>

@foreach($categories as $cat)
<section class="section" id="{{ $cat->slug }}">
    <div class="section-header">
        <h2 class="section-title">{{ $cat->name }}</h2>
        <a href="{{ route('posts.index', ['category' => $cat->slug]) }}" class="section-link">Voir tout →</a>
    </div>
    <div class="articles-grid">
        @foreach($cat->posts as $post)
        <a href="{{ route('posts.show', $post->slug) }}" class="article-card">
            <div class="article-cat">{{ $cat->name }}</div>
            <h3 class="article-title">{{ $post->title }}</h3>
            <p class="article-excerpt">{{ Str::limit(strip_tags($post->content), 120) }}</p>
            <div class="article-meta">
                <span>{{ $post->user->name }}</span>
                <span>{{ $post->published_at->translatedFormat('j M Y') }}</span>
                <span>{{ $post->comments->count() }} commentaire(s)</span>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endforeach

<footer>
    <span>© {{ date('Y') }} Le Blog. Tous droits réservés.</span>
</footer>

</body>
</html>
