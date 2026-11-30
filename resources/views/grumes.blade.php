<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#2f5d3a">
<title>Cubage grumes</title>
<style>
  :root {
    --fond: #e8ece1;
    --carte: #ffffff;
    --encre: #1c271c;
    --doux: #5b6a58;
    --foret: #2f5d3a;
    --coupe: #e0a526;
    --trait: #c9d2c0;
    --danger: #a33a2a;
  }
  * { box-sizing: border-box; }
  html { -webkit-text-size-adjust: 100%; }
  body {
    margin: 0;
    background: var(--fond);
    color: var(--encre);
    font-family: "Trebuchet MS", "Segoe UI", system-ui, sans-serif;
    padding: max(16px, env(safe-area-inset-top)) 16px max(24px, env(safe-area-inset-bottom));
  }
  main { max-width: 480px; margin: 0 auto; display: grid; gap: 14px; }
  h1 { font-size: 1.4rem; margin: 4px 0 0; letter-spacing: .01em; }
  .sous { margin: 0; color: var(--doux); font-size: .95rem; }

  .carte { background: var(--carte); border-radius: 14px; padding: 16px; border: 1px solid var(--trait); }

  .champs { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  label { display: block; font-weight: 700; font-size: .95rem; margin-bottom: 6px; }
  .saisie { position: relative; }
  input {
    width: 100%;
    font: inherit;
    font-size: 1.6rem;
    font-weight: 700;
    padding: 14px 44px 14px 12px;
    border: 2px solid var(--trait);
    border-radius: 10px;
    background: #fafbf8;
    color: var(--encre);
    min-height: 60px;
  }
  input:focus-visible { outline: 3px solid var(--coupe); outline-offset: 1px; border-color: var(--foret); }
  .unite { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: var(--doux); font-weight: 700; pointer-events: none; }

  /* Le résultat : l'élément qu'on regarde en plein soleil */
  .resultat {
    background: var(--foret);
    color: #fff;
    border-radius: 14px;
    padding: 18px 16px;
    text-align: center;
    border-bottom: 6px solid var(--coupe);
  }
  .resultat small { display: block; opacity: .85; font-size: .95rem; }
  .resultat strong { display: block; font-size: 3.2rem; line-height: 1.1; margin: 4px 0; font-variant-numeric: tabular-nums; }

  button {
    font: inherit; font-weight: 700; cursor: pointer;
    min-height: 56px; border-radius: 12px; border: 0; width: 100%;
    font-size: 1.1rem;
  }
  button:focus-visible { outline: 3px solid var(--coupe); outline-offset: 2px; }
  .ajouter { background: var(--coupe); color: var(--encre); }
  .ajouter:disabled { opacity: .45; cursor: not-allowed; }
  .ajouter:active:not(:disabled) { transform: scale(.98); }

  .entete { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px; }
  .entete h2 { margin: 0; font-size: 1.1rem; }
  .total { font-weight: 700; font-size: 1.2rem; font-variant-numeric: tabular-nums; }
  ul { list-style: none; margin: 0; padding: 0; }
  li {
    display: grid; grid-template-columns: 1fr auto auto; gap: 10px; align-items: center;
    padding: 10px 0; border-top: 1px solid var(--trait);
    font-variant-numeric: tabular-nums;
  }
  li .dim { color: var(--doux); font-size: .92rem; }
  li .vol { font-weight: 700; font-size: 1.1rem; }
  li button {
    width: 44px; min-height: 44px; background: transparent; color: var(--danger);
    font-size: 1.4rem; border: 1px solid var(--trait); border-radius: 10px;
  }
  .vide { color: var(--doux); margin: 4px 0 0; }
  .vider { background: transparent; color: var(--danger); border: 1px solid var(--trait); min-height: 48px; margin-top: 12px; font-size: 1rem; }
  .note { font-size: .82rem; color: var(--doux); margin: 0; }
  [hidden] { display: none !important; }
</style>
</head>
<body>
<main>
  <header>
    <h1>Cubage de grumes</h1>
    <p class="sous">Diamètre et longueur, le volume sort en m³.</p>
  </header>

  <section class="carte" aria-label="Saisie">
    <div class="champs">
      <div>
        <label for="diametre">Diamètre</label>
        <div class="saisie">
          <input id="diametre" type="text" inputmode="decimal" autocomplete="off" placeholder="0">
          <span class="unite">cm</span>
        </div>
      </div>
      <div>
        <label for="longueur">Longueur</label>
        <div class="saisie">
          <input id="longueur" type="text" inputmode="decimal" autocomplete="off" placeholder="0">
          <span class="unite">m</span>
        </div>
      </div>
    </div>
  </section>

  <section class="resultat" aria-live="polite">
    <small>Volume de la grume</small>
    <strong id="volume">0,000 m³</strong>
  </section>

  <button class="ajouter" id="ajouter" disabled>Ajouter à la liste</button>

  <section class="carte" aria-label="Liste des grumes">
    <div class="entete">
      <h2>Mes grumes (<span id="nb">0</span>)</h2>
      <span class="total" id="total">0,000 m³</span>
    </div>
    <p class="vide" id="vide">Aucune grume pour l'instant.</p>
    <ul id="liste"></ul>
    <button class="vider" id="vider" hidden>Vider la liste</button>
  </section>

  <p class="note">Calcul : volume du cylindre, avec le diamètre mesuré au milieu de la grume. Volume = π × (diamètre ÷ 2)² × longueur.</p>
</main>

<script>
(function () {
  const $ = (id) => document.getElementById(id);
  const dia = $('diametre'), lon = $('longueur');
  const KEY = 'grumes';
  let grumes = [];

  try { grumes = JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { grumes = []; }

  const num = (s) => parseFloat(String(s).replace(',', '.'));
  const fmt = (n, d = 3) => n.toLocaleString('fr-FR', { minimumFractionDigits: d, maximumFractionDigits: d });
  const volume = (d, l) => Math.PI * Math.pow(d / 200, 2) * l; // d en cm -> rayon en m

  function calculer() {
    const d = num(dia.value), l = num(lon.value);
    const ok = d > 0 && l > 0;
    $('volume').textContent = fmt(ok ? volume(d, l) : 0) + ' m³';
    $('ajouter').disabled = !ok;
  }

  function sauver() {
    try { localStorage.setItem(KEY, JSON.stringify(grumes)); } catch (e) {}
  }

  function afficher() {
    const ul = $('liste');
    ul.innerHTML = '';
    let total = 0;
    grumes.forEach((g, i) => {
      total += g.v;
      const li = document.createElement('li');
      li.innerHTML = '<span class="dim"></span><span class="vol"></span><button type="button" aria-label="Supprimer cette grume">×</button>';
      li.children[0].textContent = fmt(g.d, 0).replace(/\s/g, '') === String(g.d) ? g.d + ' cm × ' + fmt(g.l, 2) + ' m' : g.d + ' cm × ' + fmt(g.l, 2) + ' m';
      li.children[1].textContent = fmt(g.v) + ' m³';
      li.children[2].addEventListener('click', () => { grumes.splice(i, 1); sauver(); afficher(); });
      ul.appendChild(li);
    });
    $('nb').textContent = grumes.length;
    $('total').textContent = fmt(total) + ' m³';
    $('vide').hidden = grumes.length > 0;
    $('vider').hidden = grumes.length === 0;
  }

  $('ajouter').addEventListener('click', () => {
    const d = num(dia.value), l = num(lon.value);
    if (!(d > 0 && l > 0)) return;
    grumes.unshift({ d, l, v: volume(d, l) });
    sauver(); afficher();
    dia.value = ''; lon.value = '';
    calculer();
    dia.focus();
  });

  $('vider').addEventListener('click', () => {
    if (confirm('Vider toute la liste ?')) { grumes = []; sauver(); afficher(); }
  });

  dia.addEventListener('input', calculer);
  lon.addEventListener('input', calculer);
  afficher(); calculer();
})();
</script>
</body>
</html>
