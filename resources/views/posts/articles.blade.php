<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles — Le Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="nav-logo">Le Blog</a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Accueil</a></li>
        <li><a href="{{ route('posts.index') }}" class="active">Articles</a></li>
        <li><a href="{{ route('posts.categories') }}">Catégories</a></li>
        <li><a href="{{ route('posts.about') }}">À propos</a></li>
        @auth
            <li><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
        @else
            <li><a href="{{ route('login') }}">Connexion</a></li>
        @endauth
    </ul>
</nav>

<div class="page-header">
    <div class="page-tag">Blog</div>
    <h1 class="page-title">Tous les articles</h1>
    <p class="page-count">{{ $totalPosts }} article(s) publié(s) dans {{ $categories->count() }} catégorie(s)</p>
</div>

<form method="GET" action="{{ route('posts.index') }}">
<div class="filters-bar">
    <div class="search-wrap">
        <input type="search" name="search" placeholder="Rechercher un article..." value="{{ request('search') }}">
    </div>
    <div class="filter-cats">
        <a href="{{ route('posts.index', array_filter(['sort' => request('sort'), 'search' => request('search')])) }}"
           class="cat-pill {{ !request('category') ? 'active' : '' }}">Tout</a>
        @foreach($categories as $cat)
            <a href="{{ route('posts.index', array_filter(['category' => $cat->slug, 'sort' => request('sort'), 'search' => request('search')])) }}"
               class="cat-pill {{ request('category') === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>
    <select class="sort-select" name="sort" onchange="this.form.submit()">
        <option value="recent" {{ $sort === 'recent' ? 'selected' : '' }}>Plus récents</option>
        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Plus anciens</option>
        <option value="comments" {{ $sort === 'comments' ? 'selected' : '' }}>Plus commentés</option>
    </select>
</div>
</form>

<div class="main-layout">
    <div class="articles-col">
        <div class="articles-list">
            @forelse($posts as $post)
            @php $colors = ['c1','c2','c3','c4','c5']; @endphp
            <a href="{{ route('posts.show', $post->slug) }}" class="article-item">
                <div>
                    <div class="ai-cat">{{ $post->category->name }}</div>
                    <div class="ai-title">{{ $post->title }}</div>
                    <div class="ai-excerpt">{{ Str::limit(strip_tags($post->content), 160) }}</div>
                    <div class="ai-meta">
                        <span>{{ $post->user->name }}</span>
                        <span>{{ $post->published_at->translatedFormat('j F Y') }}</span>
                        <span>{{ $post->comments->count() }} commentaire(s)</span>
                    </div>
                </div>
                <div class="ai-thumb {{ $colors[$loop->index % 5] }}">{{ $post->initial }}</div>
            </a>
            @empty
            <p style="padding:2rem;color:var(--muted)">Aucun article trouvé.</p>
            @endforelse
        </div>

        <div style="margin-top:2rem">
            {{ $posts->links() }}
        </div>
    </div>

    <aside class="sidebar-col">
        <div class="sidebar-widget">
            <div class="sidebar-label">Catégories</div>
            @foreach($categories as $cat)
            <a href="{{ route('posts.index', ['category' => $cat->slug]) }}"
               style="text-decoration:none;color:var(--ink);font-size:0.85rem;display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--border)">
                {{ $cat->name }}
                <span style="color:var(--muted)">{{ $cat->posts_count }}</span>
            </a>
            @endforeach
        </div>
    </aside>
</div>

<footer>
    <span>© {{ date('Y') }} Le Blog. Tous droits réservés.</span>
</footer>

</body>
</html>
