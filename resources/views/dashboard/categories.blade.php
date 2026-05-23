<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories — Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

@include('dashboard._sidebar', ['active' => 'categories'])

<div class="main">
    <div class="topbar">
        <div class="topbar-title">Catégories</div>
        <button class="btn btn-primary" onclick="document.getElementById('createModal').classList.add('open')">+ Nouvelle catégorie</button>
    </div>

    <div class="content">
        @if(session('success'))
        <div style="background:#1a2e1a;color:#4caf50;padding:0.8rem 1rem;border-radius:4px;margin-bottom:1rem">{{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div style="background:#2e1a1a;color:#f44336;padding:0.8rem 1rem;border-radius:4px;margin-bottom:1rem">{{ $errors->first() }}</div>
        @endif

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Toutes les catégories ({{ $categories->count() }})</div>
            </div>
            <table>
                <thead>
                    <tr><th>#</th><th>Nom</th><th>Slug</th><th>Articles</th><th>Créée le</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td class="text-muted">{{ $cat->id }}</td>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td class="text-muted">{{ $cat->slug }}</td>
                        <td><span class="cat-count">{{ $cat->posts_count }} article(s)</span></td>
                        <td class="text-muted">{{ $cat->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-edit" onclick="openEditCat({{ $cat->id }}, {{ json_encode($cat->name) }})">Éditer</button>
                                <form method="POST" action="{{ route('dashboard.categories.destroy', $cat) }}" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:2rem">Aucune catégorie.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL CRÉER -->
<div class="modal-overlay" id="createModal">
<div class="modal modal--sm">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Nouvelle catégorie</div>
            <button onclick="document.getElementById('createModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" action="{{ route('dashboard.categories.store') }}">
            @csrf
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="name" required placeholder="Nom de la catégorie">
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
<div class="modal modal--sm">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Modifier la catégorie</div>
            <button onclick="document.getElementById('editModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="name" id="edit-name" required>
            </div>
            <div style="display:flex;gap:0.8rem;justify-content:flex-end">
                <button type="button" class="btn btn-edit" onclick="document.getElementById('editModal').classList.remove('open')">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditCat(id, name) {
    document.getElementById('editForm').action = '/dashboard/categories/' + id;
    document.getElementById('edit-name').value = name;
    document.getElementById('editModal').classList.add('open');
}
</script>

</body>
</html>
