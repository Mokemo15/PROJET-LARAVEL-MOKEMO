<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Blog — Accueil</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/index.css')); ?>">
</head>
<body>

<nav>
    <a href="<?php echo e(route('home')); ?>" class="nav-logo">Le Blog</a>
    <ul class="nav-links">
        <li><a href="<?php echo e(route('home')); ?>" class="active">Accueil</a></li>
        <li><a href="<?php echo e(route('posts.index')); ?>">Articles</a></li>
        <li><a href="<?php echo e(route('posts.categories')); ?>">Catégories</a></li>
        <li><a href="<?php echo e(route('posts.about')); ?>">À propos</a></li>
        <?php if(auth()->guard()->check()): ?>
            <li><a href="<?php echo e(route('dashboard.index')); ?>">Dashboard</a></li>
        <?php else: ?>
            <li><a href="<?php echo e(route('login')); ?>">Connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>

<section class="hero">
    <div>
        <p class="hero-tag">Bienvenue sur notre blog</p>
        <h1 class="hero-title">Des idées qui valent la peine d'être lues</h1>
        <p class="hero-desc">Un espace de réflexion, d'exploration et de partage. Nous publions des articles soignés sur des sujets qui comptent vraiment.</p>
        <div class="hero-stats">
            <div>
                <div class="stat-num"><?php echo e($stats['posts']); ?></div>
                <div class="stat-label">Articles publiés</div>
            </div>
            <div>
                <div class="stat-num"><?php echo e($stats['categories']); ?></div>
                <div class="stat-label">Catégories</div>
            </div>
            <div>
                <div class="stat-num"><?php echo e($stats['comments']); ?></div>
                <div class="stat-label">Commentaires</div>
            </div>
        </div>
    </div>
    <div class="hero-visual">
        <?php $__currentLoopData = $posts->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="stack-card">
            <div class="card-label" <?php if($i === 2): ?> style="color:var(--accent)" <?php endif; ?>><?php echo e($p->category->name); ?></div>
            <div class="card-title-sm" <?php if($i === 2): ?> style="color:#F5F0E8" <?php endif; ?>><?php echo e(Str::limit($p->title, 50)); ?></div>
            <div class="card-excerpt-sm" <?php if($i === 2): ?> style="color:#8C7B6B" <?php endif; ?>><?php echo e(Str::limit(strip_tags($p->content), 80)); ?></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="section" style="padding-bottom:0">
    <div class="section-header">
        <h2 class="section-title">Catégories</h2>
        <a href="<?php echo e(route('posts.categories')); ?>" class="section-link">Voir toutes →</a>
    </div>
    <div class="categories-row">
        <a href="<?php echo e(route('posts.index')); ?>" class="cat-pill <?php echo e(!request('category') ? 'active' : ''); ?>">Tout</a>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('posts.index', ['category' => $cat->slug])); ?>" class="cat-pill"><?php echo e($cat->name); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="section">
    <div class="section-header">
        <h2 class="section-title">Derniers articles</h2>
        <a href="<?php echo e(route('posts.index')); ?>" class="section-link">Voir tout →</a>
    </div>
    <div class="articles-grid">
        <?php if($featuredPost): ?>
        <a href="<?php echo e(route('posts.show', $featuredPost->slug)); ?>" class="article-card featured">
            <div class="article-cat"><?php echo e($featuredPost->category->name); ?> &bull; À la une</div>
            <h2 class="article-title"><?php echo e($featuredPost->title); ?></h2>
            <p class="article-excerpt"><?php echo e(Str::limit(strip_tags($featuredPost->content), 250)); ?></p>
            <div class="article-meta">
                <span><?php echo e($featuredPost->user->name); ?></span>
                <span><?php echo e($featuredPost->published_at->translatedFormat('j F Y')); ?></span>
                <span><?php echo e($featuredPost->comments->count()); ?> commentaire(s)</span>
            </div>
        </a>
        <?php endif; ?>
        <?php $__currentLoopData = $recentPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="article-card">
            <div class="article-cat"><?php echo e($post->category->name); ?></div>
            <h3 class="article-title"><?php echo e($post->title); ?></h3>
            <p class="article-excerpt"><?php echo e(Str::limit(strip_tags($post->content), 120)); ?></p>
            <div class="article-meta">
                <span><?php echo e($post->user->name); ?></span>
                <span><?php echo e($post->published_at->translatedFormat('j M Y')); ?></span>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    <span>© <?php echo e(date('Y')); ?> Le Blog. Tous droits réservés.</span>
    <div>
        <a href="#">Mentions légales</a>
        <a href="#">Confidentialité</a>
        <?php if(auth()->guard()->check()): ?> <a href="<?php echo e(route('dashboard.index')); ?>">Admin</a> <?php endif; ?>
    </div>
</footer>

</body>
</html>
<?php /**PATH C:\Users\Probook\Downloads\mini-blog-dynamic\mini-blog-dynamic\resources\views/posts/index.blade.php ENDPATH**/ ?>