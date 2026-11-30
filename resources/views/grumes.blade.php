<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#2f5d3a">
    <title>Cubage grumes</title>
    <style>
        :root { --fond:#e8ece1; --carte:#fff; --encre:#1c271c; --doux:#5b6a58; --foret:#2f5d3a; --coupe:#e0a526; --trait:#c9d2c0; --danger:#a33a2a; }
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin:0; background:var(--fond); color:var(--encre); font-family:"Trebuchet MS","Segoe UI",system-ui,sans-serif;
            padding:max(16px,env(safe-area-inset-top)) 16px max(28px,env(safe-area-inset-bottom)); }
        main { max-width:480px; margin:0 auto; display:grid; gap:14px; }
        section[hidden] { display:none; }
        h1 { font-size:1.5rem; margin:4px 0 0; }
        h2 { font-size:1.1rem; margin:0 0 8px; }
        p { margin:0; }
        .doux { color:var(--doux); font-size:.95rem; }
        .carte { background:var(--carte); border-radius:14px; padding:16px; border:1px solid var(--trait); }
        .vue { display:grid; gap:14px; }

        input { width:100%; font:inherit; font-size:1.3rem; font-weight:700; padding:12px; min-height:56px;
            border:2px solid var(--trait); border-radius:10px; background:#fafbf8; color:var(--encre); }
        input:focus-visible { outline:3px solid var(--coupe); outline-offset:1px; border-color:var(--foret); }
        label { display:block; font-weight:700; margin-bottom:6px; }
        button { font:inherit; font-weight:700; cursor:pointer; min-height:52px; border-radius:12px; border:0; width:100%; font-size:1.05rem; }
        button:focus-visible { outline:3px solid var(--coupe); outline-offset:2px; }
        button:active:not(:disabled) { transform:scale(.98); }
        .principal { background:var(--foret); color:#fff; }
        .jaune { background:var(--coupe); color:var(--encre); }
        .jaune:disabled { opacity:.45; cursor:not-allowed; }
        .discret { background:transparent; color:var(--encre); border:1px solid var(--trait); min-height:46px; }
        .danger { color:var(--danger); }
        .rang { display:grid; grid-template-columns:1fr 1fr; gap:10px; }

        /* Accueil */
        .nouveau { display:grid; gap:10px; }
        .dossier { display:flex; justify-content:space-between; align-items:center; gap:10px; text-align:left;
            background:var(--carte); color:var(--encre); border:1px solid var(--trait); border-left:8px solid var(--foret);
            padding:14px; min-height:76px; border-radius:12px; }
        .dossier b { font-size:1.15rem; display:block; overflow-wrap:anywhere; }
        .dossier small { color:var(--doux); font-weight:400; font-size:.92rem; }
        .dossier .m3 { font-size:1.2rem; white-space:nowrap; font-variant-numeric:tabular-nums; }
        #liste-dossiers { display:grid; gap:10px; }

        /* Dossier */
        .haut { display:flex; align-items:center; gap:10px; }
        .haut button { width:auto; padding:0 16px; }
        .champs { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .saisie { position:relative; }
        .saisie input { padding-right:46px; font-size:1.6rem; }
        .unite { position:absolute; right:12px; top:50%; transform:translateY(-50%); color:var(--doux); font-weight:700; pointer-events:none; }
        .resultat { background:var(--foret); color:#fff; border-radius:14px; padding:16px; text-align:center; border-bottom:6px solid var(--coupe); margin-top:12px; }
        .resultat strong { display:block; font-size:2.8rem; line-height:1.15; font-variant-numeric:tabular-nums; }
        .modif { background:#fff6dc; border:2px solid var(--coupe); border-radius:10px; padding:8px 12px; margin-bottom:12px; font-weight:700; }

        table { width:100%; border-collapse:collapse; font-variant-numeric:tabular-nums; }
        th { text-align:right; font-size:.85rem; color:var(--doux); padding:4px 6px 8px; }
        th:first-child, td:first-child { text-align:left; }
        td { text-align:right; padding:0 6px; height:52px; border-top:1px solid var(--trait); }
        tbody tr { cursor:pointer; }
        tr.edition td { background:#fff6dc; }
        td.x { padding:0; width:48px; }
        td.x button { width:44px; min-height:44px; background:transparent; color:var(--danger); border:1px solid var(--trait); font-size:1.3rem; }
        tfoot td { font-weight:700; font-size:1.1rem; border-top:2px solid var(--encre); height:56px; }

        /* Look moderne */
        :root { --fond:#eef1e8; --trait:#dde3d5; }
        body { background:radial-gradient(circle at 50% -10%, #dbe5d0 0, var(--fond) 60%) fixed; }
        .carte { border:0; border-radius:22px; box-shadow:0 8px 28px rgba(28,39,28,.09); padding:18px; }
        input { border-radius:14px; }
        button { border-radius:16px; }
        .resultat { border-radius:20px; }
        .dossier { border:0; border-left:8px solid var(--foret); border-radius:18px; box-shadow:0 6px 20px rgba(28,39,28,.08); }
        h1 { font-size:1.6rem; letter-spacing:-.01em; }
        table { font-size:.95rem; }
        th, td { padding-left:4px; padding-right:4px; }
        tfoot td { font-size:1rem; }
        input::placeholder { font-size:1rem; font-weight:400; color:#7d8a7a; }
        .deco { display:block; margin:14px auto 0; }
    </style>
</head>
<body>
<main>

    <!-- ACCUEIL : la liste des dossiers -->
    <section class="vue" id="accueil">
        <header>
            <h1>Mes dossiers de grumes</h1>
            <p class="doux">Faites un dossier par chantier ou par lot.</p>
        </header>
        <div class="carte nouveau">
            <input id="nom-dossier" type="text" placeholder="Nom du dossier (ex : Dupont)" aria-label="Nom du nouveau dossier" autocomplete="off" maxlength="60">
            <button class="principal" id="creer">+ Créer le dossier</button>
        </div>
        <div id="liste-dossiers"></div>
        <p class="doux" id="aucun-dossier">Aucun dossier pour l'instant. Tapez un nom ci-dessus pour commencer.</p>
        <form method="POST" action="/deconnexion">@csrf<button class="discret deco">Se déconnecter</button></form>
    </section>

    <!-- DOSSIER : les grumes -->
    <section class="vue" id="dossier" hidden>
        <div class="haut">
            <button class="discret" id="retour">‹ Retour</button>
            <h1 id="titre" style="overflow-wrap:anywhere"></h1>
        </div>
        <div class="rang">
            <button class="discret" id="renommer">Renommer</button>
            <button class="discret danger" id="suppr-dossier">Supprimer le dossier</button>
        </div>

        <div class="carte">
            <div class="modif" id="bandeau" hidden>Vous modifiez la grume n° <span id="num-modif"></span></div>
            <div class="champs">
                <div>
                    <div class="saisie"><input id="diametre" type="text" inputmode="decimal" autocomplete="off" placeholder="Diamètre" aria-label="Diamètre en centimètres"><span class="unite">cm</span></div>
                </div>
                <div>
                    <div class="saisie"><input id="longueur" type="text" inputmode="decimal" autocomplete="off" placeholder="Longueur" aria-label="Longueur en mètres"><span class="unite">m</span></div>
                </div>
            </div>
            <div class="resultat" aria-live="polite"><span>Volume de cette grume</span><strong id="volume">0,000 m³</strong><span id="prix-grume" style="font-size:1.4rem;font-weight:700">0,00 €</span></div>
            <div style="display:grid;gap:10px;margin-top:12px">
                <button class="jaune" id="ajouter" disabled>Ajouter la grume</button>
                <button class="discret" id="annuler" hidden>Annuler la modification</button>
            </div>
        </div>

        <div class="carte">
            <h2>Grumes du dossier (<span id="nb">0</span>)</h2>
            <p class="doux" id="aucune" style="margin-bottom:4px">Aucune grume. Entrez un diamètre et une longueur, puis touchez « Ajouter la grume ».</p>
            <table id="tableau" hidden>
                <thead><tr><th>N°</th><th>Ø cm</th><th>Long. m</th><th>m³</th><th>Prix</th><th></th></tr></thead>
                <tbody id="lignes"></tbody>
                <tfoot><tr><td colspan="3">Total</td><td id="total"></td><td id="total-prix"></td><td></td></tr></tfoot>
            </table>
            <p class="doux" id="astuce" style="margin-top:10px" hidden>Touchez une ligne pour la modifier.</p>
        </div>
    </section>

</main>

<script>
    (function () {
        const $ = (id) => document.getElementById(id);
        const KEY = 'grumes-dossiers';
        let data = [], cur = null, edit = null, venuDeAccueil = false;

        try { data = JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { data = []; }
        const save = () => { try { localStorage.setItem(KEY, JSON.stringify(data)); } catch (e) {} };
        const uid = () => Date.now().toString(36) + Math.random().toString(36).slice(2, 6);
        const num = (s) => parseFloat(String(s).replace(',', '.'));
        const fmt = (n, d = 3) => n.toLocaleString('fr-FR', { minimumFractionDigits: d, maximumFractionDigits: d });
        const brut = (n) => String(n).replace('.', ',');
        const PRIX = 40; // € le m³ (à changer ici si besoin)
        const vol = (g) => Math.round(Math.PI * Math.pow(g.d / 200, 2) * g.l * 1000) / 1000;
        const fmtE = (n) => fmt(n, 2) + ' €';
        const total = (ds) => ds.grumes.reduce((s, g) => s + vol(g), 0);
        const dos = () => data.find((x) => x.id === cur);
        const pluriel = (n) => n + (n > 1 ? ' grumes' : ' grume');

        /* ---------- Navigation (le bouton « retour » du téléphone marche) ---------- */
        function route() {
            const m = location.hash.match(/^#d-(.+)$/);
            cur = m && data.some((x) => x.id === m[1]) ? m[1] : null;
            edit = null;
            $('accueil').hidden = cur !== null;
            $('dossier').hidden = cur === null;
            if (cur === null) { afficherAccueil(); } else { $('diametre').value = ''; $('longueur').value = ''; afficherDossier(); }
            window.scrollTo(0, 0);
        }
        window.addEventListener('hashchange', route);

        /* ---------- Accueil ---------- */
        function afficherAccueil() {
            const box = $('liste-dossiers');
            box.innerHTML = '';
            data.forEach((d) => {
                const b = document.createElement('button');
                b.className = 'dossier';
                b.innerHTML = '<span><b></b><small></small></span><span class="m3"></span>';
                b.querySelector('b').textContent = d.nom;
                b.querySelector('small').textContent = pluriel(d.grumes.length);
                b.querySelector('.m3').innerHTML = fmt(total(d)) + ' m³<small style="display:block;text-align:right">' + fmtE(total(d) * PRIX) + '</small>';
                b.addEventListener('click', () => { venuDeAccueil = true; location.hash = '#d-' + d.id; });
                box.appendChild(b);
            });
            $('aucun-dossier').hidden = data.length > 0;
        }

        $('creer').addEventListener('click', () => {
            const nom = $('nom-dossier').value.trim() || 'Dossier ' + (data.length + 1);
            const d = { id: uid(), nom, grumes: [] };
            data.unshift(d); save();
            $('nom-dossier').value = '';
            venuDeAccueil = true;
            location.hash = '#d-' + d.id;
        });
        $('nom-dossier').addEventListener('keydown', (e) => { if (e.key === 'Enter') $('creer').click(); });

        /* ---------- Dossier ---------- */
        function afficherDossier() {
            const d = dos();
            $('titre').textContent = d.nom;
            $('nb').textContent = d.grumes.length;
            const corps = $('lignes');
            corps.innerHTML = '';
            d.grumes.forEach((g, i) => {
                const tr = document.createElement('tr');
                if (g.id === edit) tr.className = 'edition';
                tr.innerHTML = '<td></td><td></td><td></td><td></td><td></td><td class="x"><button aria-label="Supprimer cette grume">×</button></td>';
                const c = tr.children;
                c[0].textContent = i + 1;
                c[1].textContent = brut(g.d);
                c[2].textContent = brut(g.l);
                c[3].textContent = fmt(vol(g));
                c[4].textContent = fmtE(vol(g) * PRIX);
                tr.addEventListener('click', () => commencerModif(g.id));
                c[5].firstChild.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (confirm('Supprimer la grume n° ' + (i + 1) + ' ?')) {
                        d.grumes.splice(i, 1);
                        if (edit === g.id) finirModif();
                        save(); afficherDossier();
                    }
                });
                corps.appendChild(tr);
            });
            const vide = d.grumes.length === 0;
            $('tableau').hidden = vide;
            $('aucune').hidden = !vide;
            $('astuce').hidden = vide;
            $('total').textContent = fmt(total(d));
            $('total-prix').textContent = fmtE(total(d) * PRIX);
            calculer();
        }

        function calculer() {
            const dd = num($('diametre').value), l = num($('longueur').value);
            const ok = dd > 0 && l > 0;
            const v = ok ? vol({ d: dd, l }) : 0;
            $('volume').textContent = fmt(v) + ' m³';
            $('prix-grume').textContent = fmtE(v * PRIX);
            $('ajouter').disabled = !ok;
            $('ajouter').textContent = edit ? 'Enregistrer la modification' : 'Ajouter la grume';
            $('annuler').hidden = !edit;
            $('bandeau').hidden = !edit;
        }
        $('diametre').addEventListener('input', calculer);
        $('longueur').addEventListener('input', calculer);

        function commencerModif(id) {
            const d = dos(), i = d.grumes.findIndex((g) => g.id === id), g = d.grumes[i];
            edit = id;
            $('num-modif').textContent = i + 1;
            $('diametre').value = brut(g.d);
            $('longueur').value = brut(g.l);
            afficherDossier();
            $('diametre').scrollIntoView({ block: 'center', behavior: 'smooth' });
        }
        function finirModif() {
            edit = null;
            $('diametre').value = ''; $('longueur').value = '';
        }

        $('ajouter').addEventListener('click', () => {
            const dd = num($('diametre').value), l = num($('longueur').value);
            if (!(dd > 0 && l > 0)) return;
            const d = dos();
            if (edit) {
                const g = d.grumes.find((x) => x.id === edit);
                g.d = dd; g.l = l;
                finirModif();
            } else {
                d.grumes.push({ id: uid(), d: dd, l });
                $('diametre').value = ''; $('longueur').value = '';
            }
            save(); afficherDossier();
            $('diametre').focus();
        });
        $('annuler').addEventListener('click', () => { finirModif(); afficherDossier(); });

        $('renommer').addEventListener('click', () => {
            const d = dos();
            const nom = prompt('Nouveau nom du dossier :', d.nom);
            if (nom && nom.trim()) { d.nom = nom.trim().slice(0, 60); save(); afficherDossier(); }
        });

        $('suppr-dossier').addEventListener('click', () => {
            const d = dos();
            if (confirm('Supprimer le dossier « ' + d.nom + ' » et ses ' + pluriel(d.grumes.length) + ' ?\nCette action est définitive.')) {
                data = data.filter((x) => x.id !== d.id); save();
                location.hash = '';
            }
        });

        $('retour').addEventListener('click', () => { venuDeAccueil ? history.back() : (location.hash = ''); venuDeAccueil = false; });

        route();
    })();
</script>
</body>
</html>
