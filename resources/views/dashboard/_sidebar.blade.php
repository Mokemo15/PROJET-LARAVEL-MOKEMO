<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('home') }}" class="sidebar-logo">Le Blog</a>
        <div class="sidebar-sub">Administration</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Vue d'ensemble</div>
        <a href="{{ route('dashboard.index') }}" class="nav-item {{ $active === 'index' ? 'active' : '' }}">
            <span>◈</span> Dashboard
        </a>
        <div class="nav-section-label">Contenu</div>
        <a href="{{ route('dashboard.articles') }}" class="nav-item {{ $active === 'articles' ? 'active' : '' }}">
            <span>✦</span> Articles
        </a>
        <a href="{{ route('dashboard.categories') }}" class="nav-item {{ $active === 'categories' ? 'active' : '' }}">
            <span>◎</span> Catégories
        </a>
        <a href="{{ route('dashboard.comments') }}" class="nav-item {{ $active === 'comments' ? 'active' : '' }}">
            <span>◇</span> Commentaires
        </a>
        <div class="nav-section-label">Utilisateurs</div>
        <a href="{{ route('dashboard.users') }}" class="nav-item {{ $active === 'users' ? 'active' : '' }}">
            <span>○</span> Utilisateurs
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="user-role">Administrateur</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:0.5rem">
            @csrf
            <button type="submit" style="font-size:0.72rem;color:var(--muted);background:none;border:none;cursor:pointer;width:100%;text-align:left">
                Se déconnecter
            </button>
        </form>
    </div>
</aside>
