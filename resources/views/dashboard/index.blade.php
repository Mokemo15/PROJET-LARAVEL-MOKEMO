<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Le Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

@include('dashboard._sidebar', ['active' => 'index'])

<div class="main">
    <div class="topbar">
        <div class="topbar-title">Dashboard</div>
        <a href="{{ route('home') }}" style="font-size:0.78rem;color:var(--muted);text-decoration:none;padding:0.45rem 1rem;border:1px solid var(--border)">↗ Voir le blog</a>
    </div>

    <div class="content">
        @if(session('success'))
        <div style="background:#1a2e1a;color:#4caf50;padding:0.8rem 1rem;border-radius:4px;margin-bottom:1rem">{{ session('success') }}</div>
        @endif

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon">✦</div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['published'] }}</div>
                    <div class="stat-lbl">Articles publiés</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">◎</div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['categories'] }}</div>
                    <div class="stat-lbl">Catégories</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">◇</div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['comments'] }}</div>
                    <div class="stat-lbl">Commentaires</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">○</div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['users'] }}</div>
                    <div class="stat-lbl">Utilisateurs</div>
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:1.5rem">
            <div class="panel">
                <div class="panel-header"><div class="panel-title">Derniers articles</div></div>
                <table>
                    <thead><tr><th>Titre</th><th>Catégorie</th><th>Statut</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach($recentPosts as $post)
                        <tr>
                            <td class="truncate">{{ Str::limit($post->title, 35) }}</td>
                            <td class="text-muted">{{ $post->category->name }}</td>
                            <td>
                                @if($post->isPublished())
                                    <span class="badge badge-published">Publié</span>
                                @else
                                    <span class="badge badge-draft">Brouillon</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $post->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding:0.8rem 1rem;border-top:1px solid var(--border)">
                    <a href="{{ route('dashboard.articles') }}" style="font-size:0.8rem;color:var(--muted)">Voir tous les articles →</a>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header"><div class="panel-title">Derniers commentaires</div></div>
                <table>
                    <thead><tr><th>Auteur</th><th>Article</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach($recentComments as $comment)
                        <tr>
                            <td>{{ $comment->user->name }}</td>
                            <td class="text-muted truncate">{{ Str::limit($comment->post->title, 30) }}</td>
                            <td class="text-muted">{{ $comment->created_at->format('d M') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding:0.8rem 1rem;border-top:1px solid var(--border)">
                    <a href="{{ route('dashboard.comments') }}" style="font-size:0.8rem;color:var(--muted)">Voir tous les commentaires →</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
