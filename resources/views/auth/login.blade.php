<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Le Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <style>
        body { display:flex; align-items:center; justify-content:center; min-height:100vh; background:var(--paper); }
        .auth-box { background:#fff; border:1px solid var(--border); padding:2.5rem; width:100%; max-width:400px; border-radius:4px; }
        .auth-title { font-family:'Playfair Display',serif; font-size:1.8rem; margin-bottom:0.3rem; }
        .auth-sub { color:var(--muted); font-size:0.85rem; margin-bottom:2rem; }
        .form-group { margin-bottom:1.2rem; }
        .form-group label { display:block; font-size:0.82rem; font-weight:500; margin-bottom:0.4rem; }
        .form-group input { width:100%; padding:0.6rem 0.8rem; border:1px solid var(--border); font-family:inherit; font-size:0.9rem; border-radius:3px; box-sizing:border-box; }
        .btn-submit { width:100%; padding:0.75rem; background:var(--ink); color:var(--paper); border:none; cursor:pointer; font-family:inherit; font-size:0.9rem; border-radius:3px; margin-top:0.5rem; }
        .error-msg { color:#c0392b; font-size:0.8rem; background:#fdf2f2; padding:0.6rem 0.8rem; border-radius:3px; margin-bottom:1rem; }
    </style>
</head>
<body>
<div class="auth-box">
    <div class="auth-title">Le Blog</div>
    <div class="auth-sub">Connectez-vous à votre compte</div>

    @if($errors->any())
    <div class="error-msg">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-submit">Se connecter</button>
    </form>
    <p style="text-align:center;margin-top:1.2rem;font-size:0.82rem;color:var(--muted)">
        Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a>
    </p>
    <p style="text-align:center;margin-top:0.5rem;font-size:0.82rem">
        <a href="{{ route('home') }}" style="color:var(--muted)">← Retour au blog</a>
    </p>
</div>
</body>
</html>
