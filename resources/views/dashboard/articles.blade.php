<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles — Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

@include('dashboard._sidebar', ['active' => 'articles'])

<div class="main">
    <div class="topbar">
        <div class="topbar-title">Articles</div>
        <div style="display:flex;gap:0.8rem">
            <a href="{{ route('home') }}" style="font-size:0.78rem;color:var(--muted);text-decoration:none;padding:0.45rem 1rem;border:1px solid var(--border)">↗ Voir le blog</a>
            <button class="btn btn-primary" onclick="document.getElementById('createModal').classList.add('open')">+ Nouvel article</button>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
        <div style="background:#1a2e1a;color:#4caf50;padding:0.8rem 1rem;border-radius:4px;margin-bottom:1rem">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('dashboard.articles') }}">
        <div class="toolbar">
            <input type="search" name="search" class="search-input" placeholder="Rechercher un article..." value="{{ request('search') }}">
            <select class="filter" name="category" onchange="this.form.submit()">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select class="filter" name="status" onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Publié</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Brouillon</option>
            </select>
            <button type="submit" class="btn btn-edit">Filtrer</button>
        </div>
        </form>

        <div class="panel">
            <table>
                <thead>
                    <tr><th>#</th><th>Titre</th><th>Catégorie</th><th>Auteur</th><th>Statut</th><th>Publié le</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td class="text-muted">{{ $post->id }}</td>
                        <td class="truncate">
                            <a href="{{ route('posts.show', $post->slug) }}" style="color:var(--ink);text-decoration:none" target="_blank">
                                {{ Str::limit($post->title, 45) }}
                            </a>
                        </td>
                        <td class="text-muted">{{ $post->category->name }}</td>
                        <td class="text-muted">{{ $post->user->name }}</td>
                        <td>
                            @if($post->isPublished())
                                <span class="badge badge-published">Publié</span>
                            @else
                                <span class="badge badge-draft">Brouillon</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $post->published_at ? $post->published_at->format('d M Y') : '—' }}</td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-edit"
                                    onclick="openEditPost({{ $post->id }}, {{ json_encode($post->title) }}, {{ json_encode($post->content) }}, {{ $post->category_id }}, {{ json_encode($post->published_at?->format('Y-m-d\TH:i') ?? '') }})">
                                    Éditer
                                </button>
                                <form method="POST" action="{{ route('dashboard.articles.destroy', $post) }}" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer cet article ?')">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:2rem">Aucun article trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="padding:1rem">{{ $posts->links() }}</div>
        </div>
    </div>
</div>

<!-- MODAL CRÉER -->
<div class="modal-overlay" id="createModal">
<div class="modal modal--xl">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Nouvel article</div>
            <button onclick="document.getElementById('createModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" action="{{ route('dashboard.articles.store') }}">
            @csrf
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="title" required placeholder="Titre de l'article">
            </div>
            <div class="form-group">
                <label>Catégorie *</label>
                <select name="category_id" required>
                    <option value="">Choisir...</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Contenu *</label>
                <textarea name="content" required rows="6" placeholder="Contenu de l'article..."></textarea>
            </div>
            <div class="form-group">
                <label>Date de publication (laisser vide = brouillon)</label>
                <input type="datetime-local" name="published_at">
            </div>
            <div style="display:flex;gap:0.8rem;justify-content:flex-end">
                <button type="button" class="btn btn-edit" onclick="document.getElementById('createModal').classList.remove('open')">Annuler</button>
                <button type="submit" class="btn btn-primary">Créer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ÉDITER -->
<div class="modal-overlay" id="editModal">
<div class="modal modal--xl">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Modifier l'article</div>
            <button onclick="document.getElementById('editModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="title" id="edit-title" required>
            </div>
            <div class="form-group">
                <label>Catégorie *</label>
                <select name="category_id" id="edit-category" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Contenu *</label>
                <textarea name="content" id="edit-content" required rows="6"></textarea>
            </div>
            <div class="form-group">
                <label>Date de publication</label>
                <input type="datetime-local" name="published_at" id="edit-published">
            </div>
            <div style="display:flex;gap:0.8rem;justify-content:flex-end">
                <button type="button" class="btn btn-edit" onclick="document.getElementById('editModal').classList.remove('open')">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditPost(id, title, content, categoryId, publishedAt) {
    document.getElementById('editForm').action = '/dashboard/articles/' + id;
    document.getElementById('edit-title').value = title;
    document.getElementById('edit-content').value = content;
    document.getElementById('edit-category').value = categoryId;
    document.getElementById('edit-published').value = publishedAt;
    document.getElementById('editModal').classList.add('open');
}
</script>

</body>
</html>
