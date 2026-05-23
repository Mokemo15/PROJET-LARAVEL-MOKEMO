<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories — Le Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/index.css')); ?>">
</head>
<body>

<nav>
    <a href="<?php echo e(route('home')); ?>" class="nav-logo">Le Blog</a>
    <ul class="nav-links">
        <li><a href="<?php echo e(route('home')); ?>">Accueil</a></li>
        <li><a href="<?php echo e(route('posts.index')); ?>">Articles</a></li>
        <li><a href="<?php echo e(route('posts.categories')); ?>" class="active">Catégories</a></li>
        <li><a href="<?php echo e(route('posts.about')); ?>">À propos</a></li>
        <?php if(auth()->guard()->check()): ?> <li><a href="<?php echo e(route('dashboard.index')); ?>">Dashboard</a></li>
        <?php else: ?> <li><a href="<?php echo e(route('login')); ?>">Connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="page-header">
    <div class="page-tag">Explorer</div>
    <h1 class="page-title">Catégories</h1>
    <p class="page-desc">Parcourez notre contenu organisé en <?php echo e($categories->count()); ?> thématique(s) distincte(s).</p>
</div>

<div class="cats-hero">
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('posts.index', ['category' => $cat->slug])); ?>" class="cat-hero-card">
        <div class="ch-num"><?php echo e(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?></div>
        <div>
            <div class="ch-name"><?php echo e($cat->name); ?></div>
            <div class="ch-count"><?php echo e($cat->posts_count); ?> article(s)</div>
            <div class="ch-arrow">→</div>
        </div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<section class="section" id="<?php echo e($cat->slug); ?>">
    <div class="section-header">
        <h2 class="section-title"><?php echo e($cat->name); ?></h2>
        <a href="<?php echo e(route('posts.index', ['category' => $cat->slug])); ?>" class="section-link">Voir tout →</a>
    </div>
    <div class="articles-grid">
        <?php $__currentLoopData = $cat->posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="article-card">
            <div class="article-cat"><?php echo e($cat->name); ?></div>
            <h3 class="article-title"><?php echo e($post->title); ?></h3>
            <p class="article-excerpt"><?php echo e(Str::limit(strip_tags($post->content), 120)); ?></p>
            <div class="article-meta">
                <span><?php echo e($post->user->name); ?></span>
                <span><?php echo e($post->published_at->translatedFormat('j M Y')); ?></span>
                <span><?php echo e($post->comments->count()); ?> commentaire(s)</span>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<footer>
    <span>© <?php echo e(date('Y')); ?> Le Blog. Tous droits réservés.</span>
</footer>

</body>
</html>
<?php /**PATH C:\Users\Probook\Downloads\mini-blog-dynamic\mini-blog-dynamic\resources\views/posts/categories.blade.php ENDPATH**/ ?>