<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs — Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

@include('dashboard._sidebar', ['active' => 'users'])

<div class="main">
    <div class="topbar">
        <div class="topbar-title">Utilisateurs</div>
        <a href="{{ route('home') }}" style="font-size:0.78rem;color:var(--muted);text-decoration:none;padding:0.45rem 1rem;border:1px solid var(--border)">↗ Voir le blog</a>
    </div>

    <div class="content">
        @if(session('success'))
        <div style="background:#1a2e1a;color:#4caf50;padding:0.8rem 1rem;border-radius:4px;margin-bottom:1rem">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('dashboard.users') }}" style="margin-bottom:1rem">
        <div class="toolbar">
            <input type="search" name="search" class="search-input" placeholder="Rechercher un utilisateur..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-edit">Filtrer</button>
        </div>
        </form>

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Tous les utilisateurs ({{ $users->total() }})</div>
            </div>
            <table>
                <thead>
                    <tr><th>#</th><th>Nom</th><th>Email</th><th>Articles</th><th>Commentaires</th><th>Inscrit le</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="text-muted">{{ $user->id }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.6rem">
                                <div style="width:28px;height:28px;border-radius:50%;background:var(--surface2);display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:600">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                {{ $user->name }}
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td class="text-muted">{{ $user->posts_count }}</td>
                        <td class="text-muted">{{ $user->comments_count }}</td>
                        <td class="text-muted">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            @if(auth()->id() !== $user->id)
                            <form method="POST" action="{{ route('dashboard.users.destroy', $user) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer cet utilisateur et tout son contenu ?')">Supprimer</button>
                            </form>
                            @else
                            <span class="text-muted" style="font-size:0.75rem">Vous</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:2rem">Aucun utilisateur.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="padding:1rem">{{ $users->links() }}</div>
        </div>
    </div>
</div>

</body>
</html>
