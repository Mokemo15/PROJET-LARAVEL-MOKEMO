<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles — Le Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/index.css')); ?>">
</head>
<body>

<nav>
    <a href="<?php echo e(route('home')); ?>" class="nav-logo">Le Blog</a>
    <ul class="nav-links">
        <li><a href="<?php echo e(route('home')); ?>">Accueil</a></li>
        <li><a href="<?php echo e(route('posts.index')); ?>" class="active">Articles</a></li>
        <li><a href="<?php echo e(route('posts.categories')); ?>">Catégories</a></li>
        <li><a href="<?php echo e(route('posts.about')); ?>">À propos</a></li>
        <?php if(auth()->guard()->check()): ?>
            <li><a href="<?php echo e(route('dashboard.index')); ?>">Dashboard</a></li>
        <?php else: ?>
            <li><a href="<?php echo e(route('login')); ?>">Connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="page-header">
    <div class="page-tag">Blog</div>
    <h1 class="page-title">Tous les articles</h1>
    <p class="page-count"><?php echo e($totalPosts); ?> article(s) publié(s) dans <?php echo e($categories->count()); ?> catégorie(s)</p>
</div>

<form method="GET" action="<?php echo e(route('posts.index')); ?>">
<div class="filters-bar">
    <div class="search-wrap">
        <input type="search" name="search" placeholder="Rechercher un article..." value="<?php echo e(request('search')); ?>">
    </div>
    <div class="filter-cats">
        <a href="<?php echo e(route('posts.index', array_filter(['sort' => request('sort'), 'search' => request('search')]))); ?>"
           class="cat-pill <?php echo e(!request('category') ? 'active' : ''); ?>">Tout</a>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('posts.index', array_filter(['category' => $cat->slug, 'sort' => request('sort'), 'search' => request('search')]))); ?>"
               class="cat-pill <?php echo e(request('category') === $cat->slug ? 'active' : ''); ?>"><?php echo e($cat->name); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <select class="sort-select" name="sort" onchange="this.form.submit()">
        <option value="recent" <?php echo e($sort === 'recent' ? 'selected' : ''); ?>>Plus récents</option>
        <option value="oldest" <?php echo e($sort === 'oldest' ? 'selected' : ''); ?>>Plus anciens</option>
        <option value="comments" <?php echo e($sort === 'comments' ? 'selected' : ''); ?>>Plus commentés</option>
    </select>
</div>
</form>

<div class="main-layout">
    <div class="articles-col">
        <div class="articles-list">
            <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $colors = ['c1','c2','c3','c4','c5']; ?>
            <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="article-item">
                <div>
                    <div class="ai-cat"><?php echo e($post->category->name); ?></div>
                    <div class="ai-title"><?php echo e($post->title); ?></div>
                    <div class="ai-excerpt"><?php echo e(Str::limit(strip_tags($post->content), 160)); ?></div>
                    <div class="ai-meta">
                        <span><?php echo e($post->user->name); ?></span>
                        <span><?php echo e($post->published_at->translatedFormat('j F Y')); ?></span>
                        <span><?php echo e($post->comments->count()); ?> commentaire(s)</span>
                    </div>
                </div>
                <div class="ai-thumb <?php echo e($colors[$loop->index % 5]); ?>"><?php echo e($post->initial); ?></div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="padding:2rem;color:var(--muted)">Aucun article trouvé.</p>
            <?php endif; ?>
        </div>

        <div style="margin-top:2rem">
            <?php echo e($posts->links()); ?>

        </div>
    </div>

    <aside class="sidebar-col">
        <div class="sidebar-widget">
            <div class="sidebar-label">Catégories</div>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('posts.index', ['category' => $cat->slug])); ?>"
               style="text-decoration:none;color:var(--ink);font-size:0.85rem;display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--border)">
                <?php echo e($cat->name); ?>

                <span style="color:var(--muted)"><?php echo e($cat->posts_count); ?></span>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </aside>
</div>

<footer>
    <span>© <?php echo e(date('Y')); ?> Le Blog. Tous droits réservés.</span>
</footer>

</body>
</html>
<?php /**PATH C:\Users\Probook\Downloads\mini-blog-dynamic\mini-blog-dynamic\resources\views/posts/articles.blade.php ENDPATH**/ ?>