<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commentaires — Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

@include('dashboard._sidebar', ['active' => 'comments'])

<div class="main">
    <div class="topbar">
        <div class="topbar-title">Commentaires</div>
        <a href="{{ route('home') }}" style="font-size:0.78rem;color:var(--muted);text-decoration:none;padding:0.45rem 1rem;border:1px solid var(--border)">↗ Voir le blog</a>
    </div>

    <div class="content">
        @if(session('success'))
        <div style="background:#1a2e1a;color:#4caf50;padding:0.8rem 1rem;border-radius:4px;margin-bottom:1rem">{{ session('success') }}</div>
        @endif

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon">◇</div>
                <div class="stat-info">
                    <div class="stat-num">{{ $stats['total'] }}</div>
                    <div class="stat-lbl">Total</div>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('dashboard.comments') }}" style="margin:1.5rem 0 1rem">
        <div class="toolbar">
            <input type="search" name="search" class="search-input" placeholder="Rechercher dans les commentaires..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-edit">Filtrer</button>
        </div>
        </form>

        <div class="panel">
            <table>
                <thead>
                    <tr><th>#</th><th>Auteur</th><th>Commentaire</th><th>Article</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($comments as $comment)
                    <tr>
                        <td class="text-muted">{{ $comment->id }}</td>
                        <td>{{ $comment->user->name }}</td>
                        <td>{{ Str::limit($comment->content, 60) }}</td>
                        <td class="text-muted">
                            <a href="{{ route('posts.show', $comment->post->slug) }}" style="color:var(--muted)" target="_blank">
                                {{ Str::limit($comment->post->title, 30) }}
                            </a>
                        </td>
                        <td class="text-muted">{{ $comment->created_at->format('d M Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('dashboard.comments.destroy', $comment) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2rem">Aucun commentaire.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="padding:1rem">{{ $comments->links() }}</div>
        </div>
    </div>
</div>

</body>
</html>
