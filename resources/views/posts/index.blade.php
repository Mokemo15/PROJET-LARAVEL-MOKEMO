<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Blog — Accueil</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-logo">Le Blog</a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="active">Accueil</a></li>
        <li><a href="{{ route('posts.index') }}">Articles</a></li>
        <li><a href="{{ route('posts.categories') }}">Catégories</a></li>
        <li><a href="{{ route('posts.about') }}">À propos</a></li>
        @auth
            <li><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
        @else
            <li><a href="{{ route('login') }}">Connexion</a></li>
        @endauth
    </ul>
</nav>

<section class="hero">
    <div>
        <p class="hero-tag">Bienvenue sur notre blog</p>
        <h1 class="hero-title">Des idées qui valent la peine d'être lues</h1>
        <p class="hero-desc">Un espace de réflexion, d'exploration et de partage. Nous publions des articles soignés sur des sujets qui comptent vraiment.</p>
        <div class="hero-stats">
            <div>
                <div class="stat-num">{{ $stats['posts'] }}</div>
                <div class="stat-label">Articles publiés</div>
            </div>
            <div>
                <div class="stat-num">{{ $stats['categories'] }}</div>
                <div class="stat-label">Catégories</div>
            </div>
            <div>
                <div class="stat-num">{{ $stats['comments'] }}</div>
                <div class="stat-label">Commentaires</div>
            </div>
        </div>
    </div>
    <div class="hero-visual">
        @foreach($posts->take(3) as $i => $p)
        <div class="stack-card">
            <div class="card-label" @if($i === 2) style="color:var(--accent)" @endif>{{ $p->category->name }}</div>
            <div class="card-title-sm" @if($i === 2) style="color:#F5F0E8" @endif>{{ Str::limit($p->title, 50) }}</div>
            <div class="card-excerpt-sm" @if($i === 2) style="color:#8C7B6B" @endif>{{ Str::limit(strip_tags($p->content), 80) }}</div>
        </div>
        @endforeach
    </div>
</section>

<section class="section" style="padding-bottom:0">
    <div class="section-header">
        <h2 class="section-title">Catégories</h2>
        <a href="{{ route('posts.categories') }}" class="section-link">Voir toutes →</a>
    </div>
    <div class="categories-row">
        <a href="{{ route('posts.index') }}" class="cat-pill {{ !request('category') ? 'active' : '' }}">Tout</a>
        @foreach($categories as $cat)
            <a href="{{ route('posts.index', ['category' => $cat->slug]) }}" class="cat-pill">{{ $cat->name }}</a>
        @endforeach
    </div>
</section>

<section class="section">
    <div class="section-header">
        <h2 class="section-title">Derniers articles</h2>
        <a href="{{ route('posts.index') }}" class="section-link">Voir tout →</a>
    </div>
    <div class="articles-grid">
        @if($featuredPost)
        <a href="{{ route('posts.show', $featuredPost->slug) }}" class="article-card featured">
            <div class="article-cat">{{ $featuredPost->category->name }} &bull; À la une</div>
            <h2 class="article-title">{{ $featuredPost->title }}</h2>
            <p class="article-excerpt">{{ Str::limit(strip_tags($featuredPost->content), 250) }}</p>
            <div class="article-meta">
                <span>{{ $featuredPost->user->name }}</span>
                <span>{{ $featuredPost->published_at->translatedFormat('j F Y') }}</span>
                <span>{{ $featuredPost->comments->count() }} commentaire(s)</span>
            </div>
        </a>
        @endif
        @foreach($recentPosts as $post)
        <a href="{{ route('posts.show', $post->slug) }}" class="article-card">
            <div class="article-cat">{{ $post->category->name }}</div>
            <h3 class="article-title">{{ $post->title }}</h3>
            <p class="article-excerpt">{{ Str::limit(strip_tags($post->content), 120) }}</p>
            <div class="article-meta">
                <span>{{ $post->user->name }}</span>
                <span>{{ $post->published_at->translatedFormat('j M Y') }}</span>
            </div>
        </a>
        @endforeach
    </div>
</section>

<div class="newsletter">
    <div>
        <h2 class="newsletter-title">Ne manquez aucun <em>article</em></h2>
        <p class="newsletter-sub">Inscrivez-vous et recevez nos meilleurs articles directement dans votre boîte mail.</p>
    </div>
    <div>
        <div class="newsletter-form">
            <input type="email" class="newsletter-input" placeholder="votre@email.com">
            <button class="newsletter-btn">S'inscrire</button>
        </div>
        <p style="color:#5A4A38;font-size:0.72rem;margin-top:0.7rem">Pas de spam. Désabonnement en un clic.</p>
    </div>
</div>

<footer>
    <span>© {{ date('Y') }} Le Blog. Tous droits réservés.</span>
    <div>
        <a href="#">Mentions légales</a>
        <a href="#">Confidentialité</a>
        @auth <a href="{{ route('dashboard.index') }}">Admin</a> @endauth
    </div>
</footer>

</body>
</html>
