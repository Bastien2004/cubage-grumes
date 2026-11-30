<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#2f5d3a">
    <title>Connexion – Cubage grumes</title>
    <style>
        :root { --fond:#eef1e8; --foret:#2f5d3a; --coupe:#e0a526; --encre:#1c271c; --doux:#5b6a58; --trait:#c9d2c0; --danger:#a33a2a; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100dvh; display:grid; place-items:center; padding:20px;
            background:radial-gradient(circle at 50% -10%, #dbe5d0 0, var(--fond) 60%);
            color:var(--encre); font-family:"Trebuchet MS","Segoe UI",system-ui,sans-serif; }
        .carte { width:100%; max-width:380px; background:#fff; border-radius:24px; padding:28px 22px 24px;
            box-shadow:0 12px 40px rgba(28,39,28,.14); text-align:center; }
        svg { width:96px; height:96px; }
        h1 { font-size:1.5rem; margin:10px 0 4px; }
        p.sous { margin:0 0 20px; color:var(--doux); }
        form { display:grid; gap:14px; text-align:left; }
        label { font-weight:700; }
        .champ { position:relative; margin-top:6px; }
        input { width:100%; font:inherit; font-size:1.2rem; padding:0 92px 0 14px; min-height:58px;
            border:2px solid var(--trait); border-radius:14px; background:#f8faf5; color:var(--encre); }
        input:focus-visible { outline:3px solid var(--coupe); outline-offset:1px; border-color:var(--foret); }
        input::placeholder { font-size:1rem; font-weight:400; color:#7d8a7a; }
        .voir { position:absolute; right:6px; top:6px; height:46px; padding:0 12px; border:0; border-radius:10px;
            background:transparent; color:var(--foret); font:inherit; font-weight:700; cursor:pointer; }
        .envoyer { min-height:58px; border:0; border-radius:14px; background:var(--foret); color:#fff;
            font:inherit; font-size:1.1rem; font-weight:700; cursor:pointer; border-bottom:4px solid var(--coupe); }
        .envoyer:active { transform:scale(.98); }
        .voir:focus-visible, .envoyer:focus-visible { outline:3px solid var(--coupe); outline-offset:2px; }
        .erreur { margin:0; padding:10px 12px; border-radius:12px; background:#fbe9e5; color:var(--danger); font-weight:700; }
    </style>
</head>
<body>
<main class="carte">
    <svg viewBox="0 0 100 100" role="img" aria-label="Coupe d'un tronc">
        <circle cx="50" cy="50" r="48" fill="#5a4026"/>
        <circle cx="50" cy="50" r="44" fill="#e8c987"/>
        <g fill="none" stroke="#b98a3e" stroke-width="1.6">
            <circle cx="50" cy="50" r="37"/><circle cx="50.5" cy="49.5" r="30"/>
            <circle cx="49.5" cy="50.5" r="23"/><circle cx="50" cy="50" r="16"/><circle cx="50.5" cy="50" r="9"/>
        </g>
        <circle cx="50" cy="50" r="3" fill="#8a5f25"/>
    </svg>
    <h1>Cubage de grumes</h1>
    <p class="sous">Entrez le mot de passe pour continuer.</p>

    <form method="POST" action="/connexion">
        @csrf
        @error('mot_de_passe')
        <p class="erreur" role="alert">{{ $message }}</p>
        @enderror
        <div>
            <div class="champ">
                <input id="mdp" name="mot_de_passe" type="password" autocomplete="current-password" placeholder="Mot de passe" aria-label="Mot de passe" required autofocus>
                <button type="button" class="voir" id="voir" aria-pressed="false">Afficher</button>
            </div>
        </div>
        <button class="envoyer">Se connecter</button>
    </form>
</main>
<script>
    const mdp = document.getElementById('mdp'), voir = document.getElementById('voir');
    voir.addEventListener('click', () => {
        const cache = mdp.type === 'password';
        mdp.type = cache ? 'text' : 'password';
        voir.textContent = cache ? 'Masquer' : 'Afficher';
        voir.setAttribute('aria-pressed', cache);
    });
</script>
</body>
</html>
